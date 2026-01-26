<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use PhpParser\Error;
use PhpParser\Lexer\Emulative as EmulativeLexer;
use PhpParser\Node;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use PhpParser\ParserFactory;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RegexIterator;
use SplFileInfo;

class ExtractModelScopes extends Command
{
    protected $signature = 'scopes:extract
        {--only= : Limit to a single model class name (without namespace)}
        {--dry : Dry run (no files will be changed)}
        {--force : Overwrite existing traits if they exist}';

    protected $description = 'Extract local scopes from Eloquent models into traits under app/Models/Scopes';

    protected string $modelsPath = 'app/Models';

    protected string $scopesPath = 'app/Models/Scopes';

    public function handle(): int
    {
        $only = (string) ($this->option('only') ?? '');
        $dry = (bool) $this->option('dry');
        $force = (bool) $this->option('force');

        $this->ensureDir(base_path($this->scopesPath));

        $files = $this->discoverModelFiles($only ?: null);
        if (!$files) {
            $this->info('No model files found that match criteria.');

            return self::SUCCESS;
        }

        $lexer = new EmulativeLexer(['usedAttributes' => ['startFilePos','endFilePos','startLine','endLine','comments']]);
        $parser = (new ParserFactory())->create(ParserFactory::PREFER_PHP7, $lexer);

        foreach ($files as $f) {
            $path = $f->getRealPath();
            $code = file_get_contents($path);
            $eol = Str::contains($code, "\r\n") ? "\r\n" : "\n";

            try {
                $lexer->startLexing($code);
                $ast = $parser->parse($code);
            } catch (Error $e) {
                $this->error("Parse error in {$path}: {$e->getMessage()}");

                continue;
            }

            // Collect ns, top uses, class, and scope* methods (public)
            $collector = new class() extends NodeVisitorAbstract {
                public ?Node\Stmt\Namespace_ $ns = null;

                /** @var Node\Stmt\Use_[] */
                public array $uses = [];

                public ?Node\Stmt\Class_ $class = null;

                /** @var Node\Stmt\ClassMethod[] */
                public array $scopes = [];

                public function enterNode(Node $n)
                {
                    if ($n instanceof Node\Stmt\Namespace_) {
                        $this->ns = $n;
                    }
                    if ($n instanceof Node\Stmt\Use_) {
                        $this->uses[] = $n;
                    }
                    if ($n instanceof Node\Stmt\Class_ && !$this->class) {
                        $this->class = $n;
                    }
                    if ($n instanceof Node\Stmt\ClassMethod && $n->isPublic()) {
                        $name = $n->name->toString();
                        if (strpos($name, 'scope') === 0 && strlen($name) > 5) {
                            $this->scopes[] = $n;
                        }
                    }

                    return;
                }
            };
            $tr = new NodeTraverser();
            $tr->addVisitor($collector);
            $tr->traverse($ast);

            if (!$collector->class) {
                $this->line("Skip (no class): {$path}");

                continue;
            }
            $modelName = $collector->class->name?->toString() ?? null;
            if (!$modelName) {
                $this->line("Skip (anonymous class): {$path}");

                continue;
            }
            if (!count($collector->scopes)) {
                $this->line("No scopes in {$modelName}");

                continue;
            }

            $this->info('Found '.count($collector->scopes)." scope(s) in {$modelName}");

            // Build trait with verbatim methods
            $traitName = "{$modelName}Scopes";
            $traitNs = 'App\\Models\\Scopes';
            $traitFqn = "{$traitNs}\\{$traitName}";
            $traitPath = base_path($this->scopesPath . '/' . $traitName . '.php');

            $methodTexts = array_map(fn ($m) => $this->raw($code, $m), $collector->scopes);
            $imports = $this->collectTraitImports($collector->ns, $collector->uses, $collector->scopes);
            $traitCode = $this->renderTrait($traitNs, $traitName, $imports, $methodTexts, $eol);

            // Text patches for the model file
            $patches = [];

            // 1) Remove scope methods (expand to full lines)
            foreach ($collector->scopes as $m) {
                $s = $m->getStartFilePos();
                $e = $m->getEndFilePos();
                if ($s < 0 || $e < 0) {
                    continue;
                }

                // Expand to start-of-line and end-of-line (consume trailing blank line if present)
                $start = $this->lineStart($code, $s);
                $end = $this->lineEnd($code, $e);
                // If next line is blank, swallow it too (to avoid extra empty lines)
                $end = $this->maybeSwallowNextBlankLine($code, $end, $eol);

                $patches[] = [$start, $end, ''];
            }

            // 2) Insert or merge "use TraitName;" inside the class body
            $classStart = $collector->class->getStartFilePos();
            $classEnd = $collector->class->getEndFilePos();

            // Find class opening brace position
            $bracePos = strpos($code, '{', $classStart);
            if ($bracePos === false || $bracePos > $classEnd) {
                $this->error("Could not locate class opening brace in {$path}");

                continue;
            }
            // Look for existing trait use inside class
            $classBody = substr($code, $bracePos + 1, $classEnd - ($bracePos + 1));
            $classBodyOffset = $bracePos + 1;

            if (preg_match('/(^\h*)use\s+([^;]+);/m', $classBody, $m, PREG_OFFSET_CAPTURE)) {
                // Merge into existing list
                $indent = $m[1][0];
                $useList = $m[2][0];
                $useAbsStart = $classBodyOffset + $m[0][1] + strlen($m[1][0]); // after indent, at "use ..."
                $useAbsEnd = $useAbsStart + strlen('use ') + strlen($useList);

                // If already present, do nothing
                if (!preg_match('/(^|,)\s*'.preg_quote($traitName, '/').'\s*(,|$)/', $useList)) {
                    $newUse = 'use ' . $useList . ', ' . $traitName;
                    // replace "use X, Y" portion (keep trailing ';' untouched)
                    $patches[] = [$useAbsStart, $useAbsEnd, $newUse];
                }
            } else {
                // Insert a new "use TraitName;" line after opening brace
                $afterBraceNewline = strpos($code, $eol, $bracePos);
                $insertPos = ($afterBraceNewline === false) ? $bracePos + 1 : $afterBraceNewline + strlen($eol);

                // Detect indentation from the next non-empty line; fallback to 4 spaces
                $indent = $this->detectIndentAfter($code, $insertPos) ?? '    ';
                $line = $indent . 'use ' . $traitName . ';' . $eol;
                // Try adding a blank line after for readability if next line is not blank
                $nextIsBlank = $this->nextLineIsBlank($code, $insertPos, $eol);
                $replace = $line . ($nextIsBlank ? '' : $eol);

                $patches[] = [$insertPos, $insertPos, $replace];
            }

            // 3) Ensure top "use App\Models\Scopes\{TraitName};"
            if (!$this->hasTopImport($code, $collector->ns, $traitFqn)) {
                [$impPos, $impText] = $this->computeTopImportInsertion($code, $collector->ns, $traitFqn, $eol);
                $patches[] = [$impPos, $impPos, $impText];
            }

            // Apply patches back-to-front
            usort($patches, fn ($a, $b) => $a[0] <=> $b[0]);
            for ($i = count($patches) - 1; $i >= 0; $i--) {
                [$s, $e, $r] = $patches[$i];
                $code = substr($code, 0, $s) . $r . substr($code, $e);
            }

            // ---- Write files ----
            $this->line("→ Trait: {$traitPath}");
            if ($dry) {
                $this->comment('DRY RUN: no files written.');
                $this->newLine();

                continue;
            }

            if (file_exists($traitPath) && !$force) {
                $this->warn("Trait already exists: {$traitPath} (use --force to overwrite)");
            } else {
                file_put_contents($traitPath, $traitCode);
                $this->info("Wrote trait: {$traitPath}");
            }

            file_put_contents($path, $code);
            $this->info("Updated model: {$path}");
            $this->newLine();
        }

        $this->info('Done.');

        return self::SUCCESS;
    }

    /* ---------------- text helpers (format-safe) ---------------- */

    private function raw(string $file, Node $node): string
    {
        $a = $node->getStartFilePos();
        $b = $node->getEndFilePos();

        return ($a >= 0 && $b >= 0) ? substr($file, $a, $b - $a + 1) : '';
    }

    private function lineStart(string $s, int $pos): int
    {
        $nl = strrpos(substr($s, 0, $pos), "\n");
        $cr = strrpos(substr($s, 0, $pos), "\r");
        $cut = max($nl ?? -1, $cr ?? -1);

        return $cut < 0 ? 0 : $cut + 1;
    }

    private function lineEnd(string $s, int $pos): int
    {
        $nl = strpos($s, "\n", $pos);
        $cr = strpos($s, "\r", $pos);
        $c1 = $nl === false ? PHP_INT_MAX : $nl;
        $c2 = $cr === false ? PHP_INT_MAX : $cr;
        $end = min($c1, $c2);

        return $end === PHP_INT_MAX ? strlen($s) : $end + 1;
    }

    private function maybeSwallowNextBlankLine(string $s, int $end, string $eol): int
    {
        $len = strlen($s);
        if ($end >= $len) {
            return $end;
        }
        $nextLineEnd = strpos($s, $eol, $end);
        if ($nextLineEnd === false) {
            return $end;
        }
        $line = substr($s, $end, ($nextLineEnd + strlen($eol)) - $end);
        if (trim($line) === '') {
            return $nextLineEnd + strlen($eol);
        }

        return $end;
    }

    private function detectIndentAfter(string $s, int $pos): ?string
    {
        if (preg_match('/\G[ \t]*/A', substr($s, $pos), $m)) {
            return $m[0] ?: null;
        }

        return null;
    }

    private function nextLineIsBlank(string $s, int $pos, string $eol): bool
    {
        $end = strpos($s, $eol, $pos);
        if ($end === false) {
            return false;
        }
        $nextEnd = strpos($s, $eol, $end + strlen($eol));
        $line = substr($s, $end + strlen($eol), ($nextEnd === false ? strlen($s) : $nextEnd) - ($end + strlen($eol)));

        return trim($line) === '';
    }

    private function hasTopImport(string $code, ?Node\Stmt\Namespace_ $ns, string $fqn): bool
    {
        $pattern = '/^\s*use\s+' . preg_quote(ltrim($fqn, '\\'), '/') . '\s*;/m';
        if ($ns) {
            $start = $ns->getStartFilePos();
            $end = $ns->getEndFilePos();

            return (bool) preg_match($pattern, substr($code, $start, $end - $start + 1));
        }

        return (bool) preg_match($pattern, $code);
    }

    private function computeTopImportInsertion(string $code, ?Node\Stmt\Namespace_ $ns, string $fqn, string $eol): array
    {
        $line = 'use ' . ltrim($fqn, '\\') . ';';

        if ($ns) {
            $start = $ns->getStartFilePos();
            $end = $ns->getEndFilePos();
            $block = substr($code, $start, $end - $start + 1);

            // If there are existing imports inside the namespace, insert BEFORE the first one.
            if (preg_match('/^\s*use\s+[^;]+;/m', $block, $m, PREG_OFFSET_CAPTURE)) {
                $insertPos = $start + $m[0][1];

                return [$insertPos, $line . $eol];
            }

            // Otherwise, insert right AFTER the "namespace ...;" line.
            if (preg_match('/^namespace\s+[^;]+;[ \t]*(\R?)/m', $block, $m2, PREG_OFFSET_CAPTURE)) {
                $pos = $start + $m2[0][1] + strlen($m2[0][0]);

                // keep a blank line after the import for readability
                return [$pos, $eol . $line . $eol];
            }

            // Rare fallback (braced namespace or unusual layout): put at start of ns block.
            return [$start + 1, $line . $eol];
        }

        // No namespace: if there are existing top-level imports, insert BEFORE the first one.
        if (preg_match('/^\s*use\s+[^;]+;/m', $code, $m, PREG_OFFSET_CAPTURE)) {
            $insertPos = $m[0][1];

            return [$insertPos, $line . $eol];
        }

        // Otherwise, insert after the PHP open tag, optional header comments, and declare()s.
        $pos = 0;
        if (preg_match('/\A<\?php\b/s', $code, $m0)) {
            $pos = strlen($m0[0]);
        }

        // Skip whitespace
        if (preg_match('/\G\s+/A', substr($code, $pos), $mws)) {
            $pos += strlen($mws[0]);
        }

        // Skip leading comments (//, #, /* ... */), repeatedly
        while (preg_match('/\G(?:(?:\/\/|#)[^\r\n]*|\/\*.*?\*\/)\s*/As', substr($code, $pos), $mc)) {
            $pos += strlen($mc[0]);
        }

        // Skip declare(...) statements
        if (preg_match('/\G(?:declare\s*\(.*?\)\s*;\s*)+/A', substr($code, $pos), $md)) {
            $pos += strlen($md[0]);
        }

        // Keep a blank line after the import when we create a new import block
        return [$pos, $line . $eol . $eol];
    }

    /* ---------------- imports for trait ---------------- */

    private function collectTraitImports(?Node\Stmt\Namespace_ $ns, array $useStmts, array $methods): array
    {
        $nsName = $ns?->name?->toString() ?? '';
        $useMap = $this->buildUseMap($useStmts);

        // Find class-like names referenced
        $visitor = new class() extends NodeVisitorAbstract {
            /** @var Node\Name[] */
            public array $names = [];

            public function enterNode(Node $n)
            {
                if ($n instanceof Node\Expr\New_ && $n->class instanceof Node\Name) {
                    $this->names[] = $n->class;
                } elseif ($n instanceof Node\Expr\StaticCall && $n->class instanceof Node\Name) {
                    $this->names[] = $n->class;
                } elseif ($n instanceof Node\Expr\ClassConstFetch && $n->class instanceof Node\Name) {
                    $this->names[] = $n->class;
                } elseif ($n instanceof Node\Expr\StaticPropertyFetch && $n->class instanceof Node\Name) {
                    $this->names[] = $n->class;
                } elseif ($n instanceof Node\Expr\Instanceof_ && $n->class instanceof Node\Name) {
                    $this->names[] = $n->class;
                } elseif ($n instanceof Node\Stmt\Catch_) {
                    foreach ($n->types ?? [] as $t) {
                        if ($t instanceof Node\Name) {
                            $this->names[] = $t;
                        }
                    }
                }

                return;
            }
        };
        $tr = new NodeTraverser();
        $tr->addVisitor($visitor);
        $tr->traverse($methods);

        // Include parameter & return types
        foreach ($methods as $m) {
            foreach ($m->params as $p) {
                $this->collectTypeNames($p->type, $visitor->names);
            }
            $this->collectTypeNames($m->returnType ?? null, $visitor->names);
        }

        $facadeSkip = [
            'App','Arr','Artisan','Auth','Blade','Broadcast','Bus','Cache','Config','Cookie','Crypt',
            'DB','Date','Event','File','Gate','Hash','Http','Lang','Log','Mail','Notification','Password',
            'Queue','RateLimiter','Redirect','Request','Response','Route','Schema','Session','Storage',
            'Str','URL','Validator','View',
        ];
        $builtins = ['Closure','stdClass','Exception','Throwable','array','string','int','float','bool','mixed','object','callable','iterable'];

        $out = [];
        foreach ($visitor->names as $nameNode) {
            $short = $nameNode->toString();
            $low = strtolower($short);
            if (in_array($low, ['self','static','parent'], true)) {
                continue;
            }
            if ($nameNode->isFullyQualified()) {
                continue;
            }
            if (in_array($short, $facadeSkip, true)) {
                continue;
            }

            if (isset($useMap[$low])) {
                $out[] = $useMap[$low];

                continue;
            }
            if (Str::contains($short, '\\')) {
                $out[] = $short;

                continue;
            }

            // Assume app model if file is in App\Models namespace
            if (stripos($nsName, 'App\\Models') === 0) {
                $out[] = 'App\\Models\\' . $short;
            }
        }

        $out = array_values(array_unique(array_filter(array_map(fn ($x) => ltrim($x, '\\'), $out), function ($fqn) use ($builtins) {
            $base = basename(str_replace('\\', '/', $fqn));

            return !in_array($base, $builtins, true);
        })));

        sort($out, SORT_NATURAL | SORT_FLAG_CASE);

        return $out;
    }

    private function buildUseMap(array $useStmts): array
    {
        $map = [];
        foreach ($useStmts as $u) {
            foreach ($u->uses as $uu) {
                $alias = $uu->alias?->toString() ?? basename(str_replace('\\', '/', $uu->name->toString()));
                $map[strtolower($alias)] = ltrim($uu->name->toString(), '\\');
            }
        }

        return $map;
    }

    private function collectTypeNames($type, array &$out): void
    {
        if (!$type) {
            return;
        }
        if ($type instanceof Node\NullableType) {
            $this->collectTypeNames($type->type, $out);

            return;
        }
        if ($type instanceof Node\UnionType || $type instanceof Node\IntersectionType) {
            foreach ($type->types as $t) {
                $this->collectTypeNames($t, $out);
            }

            return;
        }
        if ($type instanceof Node\Name) {
            $out[] = $type;
        }
    }

    /* ---------------- fs utils ---------------- */

    protected function discoverModelFiles(?string $only): array
    {
        $dir = new RecursiveDirectoryIterator(base_path($this->modelsPath));
        $it = new RecursiveIteratorIterator($dir);
        $rx = new RegexIterator($it, '/^.+\.php$/i', RegexIterator::GET_MATCH);
        $out = [];
        foreach ($rx as $m) {
            $file = new SplFileInfo($m[0]);
            if ($only && $file->getBasename('.php') !== $only) {
                continue;
            }
            $out[] = $file;
        }

        return $out;
    }

    protected function ensureDir(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0775, true);
        }
    }

    private function renderTrait(string $ns, string $name, array $imports, array $methods, string $eol): string
    {
        $imports = array_values(array_unique(array_map(fn ($x) => ltrim($x, '\\'), $imports)));
        sort($imports, SORT_NATURAL | SORT_FLAG_CASE);

        $lines = ['<?php', '', "namespace {$ns};", ''];
        foreach ($imports as $u) {
            $lines[] = 'use ' . $u . ';';
        }
        if ($imports) {
            $lines[] = '';
        }
        $lines[] = "trait {$name}";
        $lines[] = '{';
        foreach ($methods as $i => $m) {
            if ($i) {
                $lines[] = '';
            }
            $lines[] = rtrim($m, "\r\n");
        }
        $lines[] = '}';
        $lines[] = '';

        return implode($eol, $lines);
    }
}

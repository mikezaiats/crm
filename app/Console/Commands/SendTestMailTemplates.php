<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Mail\Mailable;
use Illuminate\Database\Eloquent\Model;
use ReflectionClass;
use ReflectionNamedType;
use Throwable;

class SendTestMailTemplates extends Command
{
    protected $signature = 'mail:send-mail-templates
        {--to= : Receiver email}
        {--only= : Comma-separated class short names to send (e.g. WelcomeMail,ResetPasswordMail)}
        {--except= : Comma-separated class short names to skip}
        {--ignore= : Comma-separated class short names to ALWAYS ignore (hard skip)}
        {--dry : Do not send, only render/build to validate}
        {--fail-fast : Stop on first failure}
        {--debug : Print constructor params + built arg types on failure}';

    protected $description = 'Discover all App\\Mail mailables, build sample params, and send samples.';

    /**
     * Always ignore these mailables (short class names), regardless of CLI flags.
     * Add/remove freely.
     */
    protected array $alwaysIgnore = [
        'AdminApproveAttach',
        'AdminApproveClientAttach',
        'AdminApproveClientDetach',
        'AdminApproveDetach',
        'DynamicMailable',
        'NewsletterMail',
        'NotifyAgentAttachRequest',
        'NotifyAgentDetachRequest',
        'NotifyNewVacationRequest',
        'OfferActionNotification',
        'NotifyMarketReportMail',
    ];

    /**
     * If some mailables need specific param types (because constructor is untyped/mixed),
     * force them here by param name -> class.
     *
     * Example:
     * \App\Mail\AdminApproveAttach::class => [
     *   'userHolder' => \App\Models\UserHolder::class,
     *   'admin' => \App\Models\User::class,
     * ],
     */
    protected array $paramOverrides = [
        // \App\Mail\MailName::class => [
        //     'userHolder' => 'App\\Models\\UserHolder',
        //     'holder'     => 'App\\Models\\UserHolder',
        //     'client'     => 'App\\Models\\Client',
        //     'user'       => 'App\\Models\\User',
        //     'admin'      => 'App\\Models\\User',
        // ],
    ];

    public function handle(): int
    {
        $to = $this->option('to') ?: $this->ask('Enter receiver email', 'qa@ingotbrokers.com');

        $only = $this->csvOption('only');
        $except = $this->csvOption('except');

        $ignore = array_values(array_unique(array_merge(
            $this->alwaysIgnore,
            $this->csvOption('ignore')
        )));

        $classes = $this->discoverMailables();

        if (empty($classes)) {
            $this->warn('No mailables found in app/Mail.');

            return self::SUCCESS;
        }

        $this->info('Discovered ' . count($classes) . ' mailables in app/Mail.');
        $this->info('Skipping ' . count($ignore) . ' mailables (ignore list).');

        $ok = 0;
        $failed = 0;
        $skipped = 0;

        foreach ($classes as $fqcn) {
            $short = class_basename($fqcn);

            if (!empty($ignore) && in_array($short, $ignore, true)) {
                $skipped++;
                $this->line("SKIP (ignore): {$fqcn}");

                continue;
            }

            if (!empty($only) && !in_array($short, $only, true)) {
                continue;
            }

            if (!empty($except) && in_array($short, $except, true)) {
                continue;
            }

            try {
                [$mailable, $debugInfo] = $this->buildMailable($fqcn);

                if ($this->option('dry')) {
                    $mailable->render();

                    $this->info("OK (dry): {$fqcn}");
                } else {
                    Mail::to($to)->send($mailable);

                    $this->info("SENT: {$fqcn} -> {$to}");
                }

                $ok++;
            } catch (Throwable $e) {
                $failed++;
                $this->error("FAILED: {$fqcn} :: {$e->getMessage()}");

                if ($this->option('debug')) {
                    $this->line('--- DEBUG (constructor params / arg types) ---');

                    try {
                        $this->dumpCtorDebug($fqcn);
                    } catch (Throwable $de) {
                        $this->line('DEBUG FAILED: ' . $de->getMessage());
                    }
                    $this->line('--- END DEBUG ---');
                }

                if ($this->option('fail-fast')) {
                    return self::FAILURE;
                }
            }
        }

        $this->line("Done. OK/Sent: {$ok}, Skipped: {$skipped}, Failed: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function csvOption(string $name): array
    {
        $v = trim((string) $this->option($name));
        if ($v === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $v))));
    }

    /**
     * Discover all PHP classes in app/Mail and return their FQCNs.
     */
    private function discoverMailables(): array
    {
        $dir = app_path('Mail');

        if (!File::exists($dir)) {
            return [];
        }

        $files = File::allFiles($dir);

        $classes = [];
        foreach ($files as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            // app/Mail/Foo/BarMail.php => App\Mail\Foo\BarMail
            $relative = Str::after($file->getRealPath(), app_path() . DIRECTORY_SEPARATOR);
            $relative = str_replace([DIRECTORY_SEPARATOR, '.php'], ['\\', ''], $relative);
            $fqcn = 'App\\' . $relative;

            if (class_exists($fqcn)) {
                $ref = new ReflectionClass($fqcn);

                if ($ref->isInstantiable() && is_subclass_of($fqcn, Mailable::class)) {
                    $classes[] = $fqcn;
                }
            }
        }

        sort($classes);

        return $classes;
    }

    /**
     * Build a mailable instance by reflecting its constructor args.
     *
     * @return array{0:\Illuminate\Mail\Mailable,1:array} [$mailable, $debugInfo]
     */
    private function buildMailable(string $fqcn): array
    {
        $ref = new ReflectionClass($fqcn);
        $ctor = $ref->getConstructor();

        if (!$ctor) {
            /** @var Mailable $m */
            $m = $ref->newInstance();

            return [$m, []];
        }

        $args = [];
        $debug = [];

        foreach ($ctor->getParameters() as $param) {
            $pName = $param->getName();

            // Default value wins
            if ($param->isDefaultValueAvailable()) {
                $val = $param->getDefaultValue();
                $args[] = $val;
                $debug[] = $this->debugRow($pName, $val, 'default');

                continue;
            }

            // 1) Per-mailable overrides (MOST reliable for your failing ones)
            $override = $this->resolveOverride($fqcn, $pName);
            if ($override !== null) {
                $args[] = $override;
                $debug[] = $this->debugRow($pName, $override, 'override');

                continue;
            }

            $type = $param->getType();

            // 2) If NO type-hint, infer from name (prefer objects first)
            if (!$type) {
                $val = $this->resolveUntypedParam($pName);
                $args[] = $val;
                $debug[] = $this->debugRow($pName, $val, 'untyped');

                continue;
            }

            // 3) Class type-hint
            if ($type instanceof ReflectionNamedType && !$type->isBuiltin()) {
                $className = $type->getName();
                $val = $this->resolveObjectParam($className, $pName);
                $args[] = $val;
                $debug[] = $this->debugRow($pName, $val, "object<{$className}>");

                continue;
            }

            // 4) Builtins
            $typeName = $type instanceof ReflectionNamedType ? $type->getName() : null;
            $val = $this->resolveScalarParam($typeName, $pName);
            $args[] = $val;
            $debug[] = $this->debugRow($pName, $val, "scalar<{$typeName}>");
        }

        /** @var Mailable $mailable */
        $mailable = $ref->newInstanceArgs($args);

        return [$mailable, $debug];
    }

    private function resolveOverride(string $fqcn, string $paramName): mixed
    {
        $map = $this->paramOverrides[$fqcn] ?? null;
        if (!$map) {
            return null;
        }

        // Try exact param name, then snake_case, then lower
        $candidates = [
            $paramName,
            Str::snake($paramName),
            Str::lower($paramName),
        ];

        foreach ($candidates as $key) {
            if (!array_key_exists($key, $map)) {
                continue;
            }

            $class = $map[$key];

            // If they put a class string, build object
            if (is_string($class) && class_exists($class)) {
                return $this->resolveObjectParam($class, $paramName);
            }

            // Or they can directly return a value/object
            return $class;
        }

        return null;
    }

    private function resolveObjectParam(string $className, string $paramName): mixed
    {
        // Eloquent Models
        if (is_subclass_of($className, Model::class)) {
            /** @var class-string<Model> $className */
            $model = $className::query()->first();

            if (!$model && method_exists($className, 'factory')) {
                try {
                    $model = $className::factory()->create();
                } catch (Throwable) {
                    // ignore
                }
            }

            if ($model) {
                return $model;
            }

            return new $className();
        }

        // Enums
        if (enum_exists($className)) {
            $cases = $className::cases();

            return $cases[0] ?? null;
        }

        // Container services/interfaces
        if (interface_exists($className) || class_exists($className)) {
            try {
                return app()->make($className);
            } catch (Throwable) {
                // fall through
            }
        }

        // Last resort
        return new $className();
    }

    /**
     * If a constructor parameter has NO type-hint, try to infer a model/object from its name
     * BEFORE falling back to strings like "QA Test".
     */
    private function resolveUntypedParam(string $paramName): mixed
    {
        $snake = Str::snake($paramName);

        // If it's anything like userHolderName / holderName => should STILL be a holder object
        // because your templates call ->getUserHolderName()
        $objectHints = [
            'user_holder', 'holder', 'client',
            'user', 'admin', 'approver', 'owner',
            'account', 'customer', 'profile',
        ];

        foreach ($objectHints as $hint) {
            if (Str::contains($snake, $hint)) {
                $model = $this->guessModelFromHint($hint);
                if ($model) {
                    return $model;
                }
            }
        }

        // Map paramName to App\Models\Studly if exists
        $studly = Str::studly($paramName);
        $candidate = "App\\Models\\{$studly}";
        if (class_exists($candidate) && is_subclass_of($candidate, Model::class)) {
            return $this->resolveObjectParam($candidate, $paramName);
        }

        // Fallback to scalar
        return $this->resolveScalarParam(null, $paramName);
    }

    /**
     * Adjust this map to YOUR real model class names.
     * If your UserHolder is not App\Models\UserHolder, change it here (and/or in $paramOverrides).
     */
    private function guessModelFromHint(string $hint): ?Model
    {
        $map = [
            'user' => 'App\\Models\\User',
            'admin' => 'App\\Models\\User',
            'userObj' => 'App\\Models\\User',
            'approver' => 'App\\Models\\User',
            'owner' => 'App\\Models\\User',
            'client' => 'App\\Models\\Client',
            'customer' => 'App\\Models\\Customer',
            'account' => 'App\\Models\\Account',
            'profile' => 'App\\Models\\Profile',
            'holder' => 'App\\Models\\UserHolder',
            'user_holder' => 'App\\Models\\UserHolder',
        ];

        $fqcn = $map[$hint] ?? null;
        if (!$fqcn || !class_exists($fqcn) || !is_subclass_of($fqcn, Model::class)) {
            return null;
        }

        /** @var class-string<Model> $fqcn */
        return $this->resolveObjectParam($fqcn, $hint);
    }

    private function resolveScalarParam(?string $typeName, string $paramName): mixed
    {
        $name = Str::lower($paramName);

        // Heuristics by name
        if (Str::contains($name, 'email')) {
            return 'qa@ingotbrokers.com';
        }

        // IMPORTANT: if you have params like userHolderName that are actually objects,
        // resolveUntypedParam() runs BEFORE this, so we won't end up here for those.
        if (Str::contains($name, 'name')) {
            return 'QA Test';
        }

        if (Str::contains($name, 'amount')) {
            return 10;
        }

        if (Str::contains($name, 'url') || Str::contains($name, 'link')) {
            return 'https://portal.ingotbrokers.com';
        }

        if (Str::contains($name, 'lang')) {
            return 'en';
        }

        // By type
        return match ($typeName) {
            'int' => 1,
            'float' => 10.5,
            'bool' => true,
            'array' => [],
            'string', null => 'test',
            default => 'test',
        };
    }

    private function debugRow(string $param, mixed $value, string $source): array
    {
        $type = is_object($value) ? get_class($value) : gettype($value);

        return [
            'param' => $param,
            'source' => $source,
            'type' => $type,
            'value_preview' => is_scalar($value) ? (string) $value : (is_null($value) ? 'null' : '[object]'),
        ];
    }

    private function dumpCtorDebug(string $fqcn): void
    {
        $ref = new ReflectionClass($fqcn);
        $ctor = $ref->getConstructor();

        if (!$ctor) {
            $this->line('No constructor.');

            return;
        }

        $this->line('Constructor: ' . $fqcn . '::__construct(');

        foreach ($ctor->getParameters() as $param) {
            $type = $param->getType();
            $t = $type ? (string) $type : 'NO_TYPE';
            $this->line("  - \${$param->getName()} : {$t}");
        }

        $this->line(')');

        // Also show what we would build
        [$m, $debug] = $this->buildMailable($fqcn);
        foreach ($debug as $row) {
            $this->line("  build \${$row['param']} => {$row['type']} ({$row['source']})");
        }
        unset($m);
    }
}

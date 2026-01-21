<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class GitInfo
{
    public static function info(): array
    {
        return Cache::remember('git_info', 300, function () {
            $repo = base_path();

            // Must be a git repo (many deployments don't include .git)
            if (!is_dir($repo . DIRECTORY_SEPARATOR . '.git')) {
                return ['branch' => null, 'tag' => null];
            }

            // shell_exec might be disabled in production
            if (!self::canExec()) {
                return ['branch' => null, 'tag' => null];
            }

            $git = self::resolveGitBinary();
            if ($git === null) {
                return ['branch' => null, 'tag' => null];
            }

            return [
                'branch' => self::run($git, $repo, 'rev-parse --abbrev-ref HEAD'),
                // returns null if no tags (e.g. fatal: No names found, cannot describe anything.)
                'tag' => self::run($git, $repo, 'describe --tags --abbrev=0'),
            ];
        });
    }

    private static function canExec(): bool
    {
        // If disabled_functions contains shell_exec, it will never work
        $disabled = (string) ini_get('disable_functions');
        if ($disabled !== '') {
            $list = array_map('trim', explode(',', $disabled));
            if (in_array('shell_exec', $list, true)) {
                return false;
            }
        }

        return function_exists('shell_exec');
    }

    private static function resolveGitBinary(): ?string
    {
        // Try PATH directly
        $v = trim((string) shell_exec('git --version 2>&1'));
        if ($v !== '' && self::notMissingBinary($v)) {
            return 'git';
        }

        // Try OS discovery (no hardcoded install paths) + fallback paths
        if (PHP_OS_FAMILY === 'Windows') {
            $where = trim((string) shell_exec('where git 2>&1'));
            if ($where !== '' && self::notMissingBinary($where)) {
                $first = preg_split("/\r\n|\n|\r/", $where)[0] ?? '';
                $first = trim($first);
                if ($first !== '' && file_exists($first)) {
                    return $first; // return raw path (escape later)
                }
            }

            return null;
        }

        // Linux/macOS: command -v
        $path = trim((string) shell_exec('command -v git 2>&1'));
        if ($path !== '' && file_exists($path) && is_executable($path)) {
            return $path; // return raw path (escape later)
        }

        // Fallback common locations (helps when php-fpm has a restricted PATH)
        foreach (['/usr/bin/git', '/usr/local/bin/git', '/bin/git'] as $p) {
            if (file_exists($p) && is_executable($p)) {
                return $p;
            }
        }

        return null;
    }

    private static function run(string $git, string $repo, string $command): ?string
    {
        // Escape git binary only if it's a path
        $gitBin = ($git === 'git') ? 'git' : escapeshellarg($git);

        $out = trim((string) shell_exec(
            $gitBin . ' -C ' . escapeshellarg($repo) . ' ' . $command . ' 2>&1'
        ));

        if ($out === '') {
            return null;
        }

        $low = strtolower($out);

        // Typical git failures:
        // - fatal: ...
        // - error: ...
        // - No names found, cannot describe anything. (when no tags exist)
        if (str_starts_with($low, 'fatal:') || str_starts_with($low, 'error:')) {
            return null;
        }

        if (strpos($low, 'cannot describe anything') !== false) {
            return null;
        }

        return $out;
    }

    private static function notMissingBinary(string $output): bool
    {
        $low = strtolower($output);

        // Windows: "'git' is not recognized..."
        // Linux: "git: not found" / "command not found"
        if (strpos($low, 'not recognized') !== false) {
            return false;
        }

        if (strpos($low, 'not found') !== false) {
            return false;
        }
        
        if (strpos($low, 'command not found') !== false) {
            return false;
        }

        return true;
    }
}

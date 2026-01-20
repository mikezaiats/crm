<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class GitInfo
{
    public static function info(): array
    {
        return Cache::remember('git_info', 300, function () {
            $repo = base_path();

            // Must be a git repo
            if (!is_dir($repo . DIRECTORY_SEPARATOR . '.git')) {
                return ['branch' => null, 'tag' => null];
            }

            $git = self::resolveGitBinary();
            if ($git === null) {
                return ['branch' => null, 'tag' => null];
            }

            return [
                'branch' => self::run($git, $repo, 'rev-parse --abbrev-ref HEAD'),
                'tag' => self::run($git, $repo, 'describe --tags --abbrev=0'), // null if no tags
            ];
        });
    }

    private static function resolveGitBinary(): ?string
    {
        // 1) Try PATH directly
        $v = trim((string) shell_exec('git --version 2>&1'));
        if ($v !== '' && self::notMissingBinary($v)) {
            return 'git';
        }

        // 2) Try OS discovery (no hardcoded install paths)
        if (PHP_OS_FAMILY === 'Windows') {
            $where = trim((string) shell_exec('where git 2>&1'));
            if ($where !== '' && self::notMissingBinary($where)) {
                $first = preg_split("/\r\n|\n|\r/", $where)[0] ?? '';
                $first = trim($first);
                if ($first !== '' && file_exists($first)) {
                    return '"' . $first . '"';
                }
            }

            return null;
        }

        // Linux/macOS
        $path = trim((string) shell_exec('command -v git 2>&1'));
        if ($path !== '' && file_exists($path)) {
            return escapeshellarg($path);
        }

        return null;
    }

    private static function run(string $git, string $repo, string $command): ?string
    {
        $out = trim((string) shell_exec(
            $git . ' -C ' . escapeshellarg($repo) . ' ' . $command . ' 2>&1'
        ));

        if ($out === '') {
            return null;
        }

        $low = strtolower($out);
        if (strpos($low, 'fatal:') === 0 || strpos($low, 'error:') === 0) {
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

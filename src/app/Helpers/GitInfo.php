<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class GitInfo
{
    public static function info(): array
    {
        return Cache::remember('git_info', 300, function () {
            $repo = base_path();

            if (!is_dir($repo . DIRECTORY_SEPARATOR . '.git')) {
                return [
                    'branch' => 'ERROR: .git directory not found',
                    'tag' => 'ERROR: .git directory not found',
                ];
            }

            $git = self::resolveGitBinary();
            if ($git === null) {
                return [
                    'branch' => 'ERROR: git binary not found or not executable',
                    'tag' => 'ERROR: git binary not found or not executable',
                ];
            }

            return [
                'branch' => self::run($git, $repo, 'rev-parse --abbrev-ref HEAD'),
                'tag' => self::run($git, $repo, 'describe --tags --abbrev=0'),
            ];
        });
    }

    private static function resolveGitBinary(): ?string
    {
        $v = trim((string) shell_exec('git --version 2>&1'));
        if ($v !== '' && self::notMissingBinary($v)) {
            return 'git';
        }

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

        $path = trim((string) shell_exec('command -v git 2>&1'));
        if ($path !== '' && file_exists($path)) {
            return escapeshellarg($path);
        }

        return null;
    }

    private static function run(string $git, string $repo, string $command): string
    {
        $cmd = $git . ' -C ' . escapeshellarg($repo) . ' ' . $command . ' 2>&1';
        $out = trim((string) shell_exec($cmd));

        if ($out === '') {
            return 'ERROR: empty output (command executed but returned nothing)';
        }

        $low = strtolower($out);
        if (str_starts_with($low, 'fatal:') || str_starts_with($low, 'error:')) {
            return 'ERROR: ' . $out;
        }

        return $out;
    }

    private static function notMissingBinary(string $output): bool
    {
        $low = strtolower($output);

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

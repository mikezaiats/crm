<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;

class GitInfo
{
    public static function info(): array
    {
        return Cache::remember('git_info', 300, function () {
            $repo  = base_path();
            $gitDir = $repo . DIRECTORY_SEPARATOR . '.git';

            if (!is_dir($gitDir)) {
                return ['branch' => null, 'tag' => null];
            }

            [$branch, $headHash] = self::readHeadInfo($gitDir);

            // If HEAD is detached, try to map HEAD hash back to a branch
            if ($branch === null && $headHash) {
                $branch = self::findBranchForHash($gitDir, $headHash);
            }

            $tag = $headHash ? self::findTagForHash($gitDir, $headHash) : null;

            return [
                'branch' => $branch,
                'tag'    => $tag,
            ];
        });
    }

    private static function readHeadInfo(string $gitDir): array
    {
        $headFile = $gitDir . DIRECTORY_SEPARATOR . 'HEAD';
        if (!is_file($headFile) || !is_readable($headFile)) {
            return [null, null];
        }

        $head = trim((string) file_get_contents($headFile));
        if ($head === '') {
            return [null, null];
        }

        // Normal case: "ref: refs/heads/main"
        if (str_starts_with($head, 'ref:')) {
            $ref = trim(substr($head, 4)); // after "ref:"
            $branch = self::branchFromRef($ref);

            $refPath = $gitDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $ref);

            $hash = null;
            if (is_file($refPath) && is_readable($refPath)) {
                $hash = trim((string) file_get_contents($refPath));
            } else {
                $hash = self::hashFromPackedRefs($gitDir, $ref);
            }

            return [$branch, self::normalizeHash($hash)];
        }

        // Detached HEAD: HEAD contains commit hash
        return [null, self::normalizeHash($head)];
    }

    private static function branchFromRef(string $ref): ?string
    {
        $ref = trim($ref);
        if ($ref === '') return null;

        $prefix = 'refs/heads/';
        if (str_starts_with($ref, $prefix)) {
            return substr($ref, strlen($prefix));
        }

        $parts = explode('/', $ref);
        return end($parts) ?: null;
    }

    private static function normalizeHash(?string $hash): ?string
    {
        if (!$hash) return null;
        $hash = trim($hash);
        return preg_match('/^[0-9a-f]{40}$/i', $hash) ? strtolower($hash) : null;
    }

    /**
     * Resolve detached HEAD hash to a branch by scanning:
     * - .git/refs/heads/*
     * - .git/packed-refs (refs/heads/*)
     */
    private static function findBranchForHash(string $gitDir, string $hash): ?string
    {
        // 1) Loose refs: .git/refs/heads/*
        $headsDir = $gitDir . DIRECTORY_SEPARATOR . 'refs' . DIRECTORY_SEPARATOR . 'heads';
        if (is_dir($headsDir)) {
            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($headsDir, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($it as $file) {
                /** @var \SplFileInfo $file */
                if (!$file->isFile() || !$file->isReadable()) continue;

                $content = trim((string) file_get_contents($file->getPathname()));
                $h = self::normalizeHash($content);

                if ($h && $h === $hash) {
                    $relative = str_replace($headsDir . DIRECTORY_SEPARATOR, '', $file->getPathname());
                    return str_replace(DIRECTORY_SEPARATOR, '/', $relative);
                }
            }
        }

        // 2) Packed refs: .git/packed-refs
        $packed = $gitDir . DIRECTORY_SEPARATOR . 'packed-refs';
        if (!is_file($packed) || !is_readable($packed)) {
            return null;
        }

        $lines = file($packed, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) return null;

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '#' || $line[0] === '^') continue;

            $parts = preg_split('/\s+/', $line, 2);
            if (count($parts) !== 2) continue;

            $lineHash = self::normalizeHash($parts[0]);
            $ref = trim($parts[1]);

            if ($lineHash === $hash && str_starts_with($ref, 'refs/heads/')) {
                return substr($ref, strlen('refs/heads/'));
            }
        }

        return null;
    }

    private static function findTagForHash(string $gitDir, string $hash): ?string
    {
        $tag = self::findLooseTagForHash($gitDir, $hash);
        if ($tag) return $tag;

        return self::findPackedTagForHash($gitDir, $hash);
    }

    private static function findLooseTagForHash(string $gitDir, string $hash): ?string
    {
        $tagsDir = $gitDir . DIRECTORY_SEPARATOR . 'refs' . DIRECTORY_SEPARATOR . 'tags';
        if (!is_dir($tagsDir)) {
            return null;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($tagsDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            /** @var \SplFileInfo $file */
            if (!$file->isFile() || !$file->isReadable()) continue;

            $content = trim((string) file_get_contents($file->getPathname()));
            $tagHash = self::normalizeHash($content);

            if ($tagHash && $tagHash === $hash) {
                $relative = str_replace($tagsDir . DIRECTORY_SEPARATOR, '', $file->getPathname());
                return str_replace(DIRECTORY_SEPARATOR, '/', $relative);
            }
        }

        return null;
    }

    private static function findPackedTagForHash(string $gitDir, string $hash): ?string
    {
        $packed = $gitDir . DIRECTORY_SEPARATOR . 'packed-refs';
        if (!is_file($packed) || !is_readable($packed)) {
            return null;
        }

        $lines = file($packed, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) return null;

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '#' || $line[0] === '^') continue;

            $parts = preg_split('/\s+/', $line, 2);
            if (count($parts) !== 2) continue;

            $lineHash = self::normalizeHash($parts[0]);
            $ref = trim($parts[1]);

            if ($lineHash === $hash && str_starts_with($ref, 'refs/tags/')) {
                return substr($ref, strlen('refs/tags/'));
            }
        }

        return null;
    }

    private static function hashFromPackedRefs(string $gitDir, string $ref): ?string
    {
        $packed = $gitDir . DIRECTORY_SEPARATOR . 'packed-refs';
        if (!is_file($packed) || !is_readable($packed)) {
            return null;
        }

        $lines = file($packed, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) return null;

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '#' || $line[0] === '^') continue;

            $parts = preg_split('/\s+/', $line, 2);
            if (count($parts) !== 2) continue;

            $lineHash = self::normalizeHash($parts[0]);
            $lineRef  = trim($parts[1]);

            if ($lineRef === $ref) {
                return $lineHash;
            }
        }

        return null;
    }
}

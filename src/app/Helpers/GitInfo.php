<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class GitInfo
{
    public static function info(): array
    {
        return Cache::remember('git_info', 300, function () {
            $repo = base_path();
            $gitDir = $repo . DIRECTORY_SEPARATOR . '.git';

            // Must be a git repo
            if (!is_dir($gitDir)) {
                return ['branch' => null, 'tag' => null];
            }

            // 1) Pure-PHP: read branch + HEAD hash from .git
            [$branch, $headHash] = self::readHeadInfo($gitDir);

            // 2) Pure-PHP: find a tag that points to HEAD (if any)
            $tag = $headHash ? self::findTagForHash($gitDir, $headHash) : null;

            return [
                'branch' => $branch,
                'tag' => $tag,
            ];
        });
    }

    /**
     * Returns [branchName|null, headHash|null]
     */
    private static function readHeadInfo(string $gitDir): array
    {
        $headFile = $gitDir . DIRECTORY_SEPARATOR . 'HEAD';
        if (!is_file($headFile) || !is_readable($headFile)) {
            return [null, null];
        }

        $head = trim((string) @file_get_contents($headFile));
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
                $hash = trim((string) @file_get_contents($refPath));
            } else {
                // If refs are packed, get hash from packed-refs
                $hash = self::hashFromPackedRefs($gitDir, $ref);
            }

            $hash = self::normalizeHash($hash);

            return [$branch, $hash];
        }

        // Detached HEAD case: HEAD contains commit hash directly
        $hash = self::normalizeHash($head);

        return [null, $hash];
    }

    private static function branchFromRef(string $ref): ?string
    {
        // refs/heads/main -> main
        $ref = trim($ref);
        if ($ref === '') {
            return null;
        }

        $prefix = 'refs/heads/';
        if (str_starts_with($ref, $prefix)) {
            return substr($ref, strlen($prefix));
        }

        // fallback: last segment
        $parts = explode('/', $ref);

        return end($parts) ?: null;
    }

    private static function normalizeHash(?string $hash): ?string
    {
        if (!$hash) {
            return null;
        }
        $hash = trim($hash);
        // Basic validation: 40-hex (sha1) typical for git commit
        if (preg_match('/^[0-9a-f]{40}$/i', $hash)) {
            return strtolower($hash);
        }

        return null;
    }

    /**
     * Try to find a tag name that points to the given commit hash.
     * Returns tag name like "v1.2.3" or null.
     */
    private static function findTagForHash(string $gitDir, string $hash): ?string
    {
        // 1) Loose tags in .git/refs/tags/*
        $tag = self::findLooseTagForHash($gitDir, $hash);
        if ($tag) {
            return $tag;
        }

        // 2) Packed tags in .git/packed-refs
        return self::findPackedTagForHash($gitDir, $hash);
    }

    private static function findLooseTagForHash(string $gitDir, string $hash): ?string
    {
        $tagsDir = $gitDir . DIRECTORY_SEPARATOR . 'refs' . DIRECTORY_SEPARATOR . 'tags';
        if (!is_dir($tagsDir)) {
            return null;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($tagsDir, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            /** @var SplFileInfo $file */
            if (!$file->isFile() || !$file->isReadable()) {
                continue;
            }

            $content = trim((string) @file_get_contents($file->getPathname()));
            $tagHash = self::normalizeHash($content);
            if ($tagHash && $tagHash === $hash) {
                // Build tag name relative to refs/tags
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

        $lines = @file($packed, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            return null;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            // skip comments and peeled lines
            if ($line === '' || $line[0] === '#' || $line[0] === '^') {
                continue;
            }

            // Format: "<hash> <ref>"
            // Example: "a1b2... refs/tags/v1.2.3"
            $parts = preg_split('/\s+/', $line, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $lineHash = self::normalizeHash($parts[0]);
            $ref = trim($parts[1]);

            if ($lineHash === $hash && str_starts_with($ref, 'refs/tags/')) {
                return substr($ref, strlen('refs/tags/'));
            }
        }

        return null;
    }

    /**
     * Used when HEAD points to a ref but that ref is packed (not present as a file).
     */
    private static function hashFromPackedRefs(string $gitDir, string $ref): ?string
    {
        $packed = $gitDir . DIRECTORY_SEPARATOR . 'packed-refs';
        if (!is_file($packed) || !is_readable($packed)) {
            return null;
        }

        $lines = @file($packed, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            return null;
        }

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || $line[0] === '#' || $line[0] === '^') {
                continue;
            }

            $parts = preg_split('/\s+/', $line, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $lineHash = self::normalizeHash($parts[0]);
            $lineRef = trim($parts[1]);

            if ($lineRef === $ref) {
                return $lineHash;
            }
        }

        return null;
    }
}

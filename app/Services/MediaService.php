<?php

namespace App\Services;

use Intervention\Image\Facades\Image;
use Throwable;

class MediaService
{
    /**
     * Resize image to meet size and dimension requirements.
     *
     * @param  string  $imageData  The raw image data
     * @param  string  $mimeType  The current MIME type
     * @param  string  $filename  The filename
     * @param  int  $maxSizeBytes  Maximum file size in bytes
     * @param  int  $minWidth  Minimum width in pixels
     * @param  int  $minHeight  Minimum height in pixels
     * @param  array  $compressionQualities  Array of quality levels to try
     * @return array Returns array with 'data', 'mime', and 'filename' keys
     */
    public function resizeImage(
        string $imageData,
        string $mimeType,
        string $filename,
        int $maxSizeBytes,
        int $minWidth,
        int $minHeight,
        array $compressionQualities = [75, 70, 65, 60]
    ): array {
        $currentSize = strlen($imageData);

        if ($currentSize <= $maxSizeBytes) {
            return [
                'data' => $imageData,
                'mime' => $mimeType,
                'filename' => $filename,
            ];
        }

        try {
            $image = Image::make($imageData);
            $targetDimensions = $this->calculateTargetDimensions($image, $maxSizeBytes, $minWidth, $minHeight);

            $image->resize($targetDimensions['width'], $targetDimensions['height'], function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $resizedData = $this->compressImage($image, $imageData, $maxSizeBytes, $compressionQualities);
            $filename = $this->ensureJpegExtension($filename);

            return [
                'data' => $resizedData,
                'mime' => 'image/jpeg',
                'filename' => $filename,
            ];
        } catch (Throwable $e) {
            report_error(['table_name' => 'image_resize_compression'], $e);

            return [
                'data' => $imageData,
                'mime' => $mimeType,
                'filename' => $filename,
            ];
        }
    }

    /**
     * Calculate target dimensions for image resize based on size requirements.
     */
    private function calculateTargetDimensions($image, int $maxSizeBytes, int $minWidth, int $minHeight): array
    {
        $currentSize = strlen($image->encode('jpg', 75));
        $reductionRatio = sqrt($maxSizeBytes / $currentSize);

        $targetWidth = (int) ($image->width() * $reductionRatio);
        $targetHeight = (int) ($image->height() * $reductionRatio);

        if ($targetWidth < $minWidth || $targetHeight < $minHeight) {
            $widthRatio = $minWidth / $targetWidth;
            $heightRatio = $minHeight / $targetHeight;
            $limitingRatio = max($widthRatio, $heightRatio);

            $targetWidth = (int) ($targetWidth * $limitingRatio);
            $targetHeight = (int) ($targetHeight * $limitingRatio);
        }

        return ['width' => $targetWidth, 'height' => $targetHeight];
    }

    /**
     * Compress image by trying different quality levels.
     */
    private function compressImage($image, string $originalImageData, int $maxSizeBytes, array $compressionQualities): string
    {
        foreach ($compressionQualities as $quality) {
            $testData = (string) $image->encode('jpg', $quality);

            if (strlen($testData) <= $maxSizeBytes) {
                return $testData;
            }
        }

        // If still too large, reduce dimensions by 20% and try again
        $image = Image::make($originalImageData);
        $image->resize((int) ($image->width() * 0.8), (int) ($image->height() * 0.8), function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        return (string) $image->encode('jpg', 70);
    }

    /**
     * Ensure filename has a JPEG extension.
     */
    private function ensureJpegExtension(string $filename): string
    {
        if (!str_ends_with(strtolower($filename), '.jpg') && !str_ends_with(strtolower($filename), '.jpeg')) {
            return preg_replace('/\.[^.]+$/', '.jpg', $filename);
        }

        return $filename;
    }
}

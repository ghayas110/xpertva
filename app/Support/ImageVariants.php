<?php

namespace App\Support;

/**
 * Makes the WebP copies that <x-img> looks for next to a JPEG or PNG:
 * name.webp (at most 1600px wide), name-w1024.webp and name-w640.webp.
 *
 * Used when a blog cover is uploaded, and by `php artisan blogs:optimize-images`
 * for covers already on the server. The original file is never changed; it
 * stays as the fallback and the social sharing image.
 *
 * Needs PHP's GD extension with WebP support. Without it nothing is made and
 * the page simply keeps using the original.
 */
class ImageVariants
{
    private const FULL = 1600;
    private const SIZES = [1024, 640];
    private const QUALITY = 78;

    public static function supported(): bool
    {
        return function_exists('imagewebp') && (imagetypes() & IMG_WEBP);
    }

    /**
     * Write any missing copies for one image. Returns the paths written.
     */
    public static function make(string $file, bool $force = false): array
    {
        if (! self::supported() || ! preg_match('/\.(jpe?g|png)$/i', $file) || ! is_file($file)) {
            return [];
        }

        $size = @getimagesize($file);
        if (! $size) {
            return [];
        }

        $base = preg_replace('/\.[^.]+$/', '', $file);
        $targets = ["$base.webp" => min($size[0], self::FULL)];
        foreach (self::SIZES as $width) {
            // Only when the original is meaningfully wider than the copy.
            if ($size[0] > $width + 100) {
                $targets["$base-w$width.webp"] = $width;
            }
        }
        if (! $force) {
            $targets = array_filter($targets, fn ($path) => ! is_file($path), ARRAY_FILTER_USE_KEY);
        }
        if (! $targets) {
            return [];
        }

        // Decoded pixels take about 5 bytes each, twice over while resizing.
        // Skip an image that would run PHP out of memory.
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));
        if ($limit > 0 && $size[0] * $size[1] * 10 > $limit - memory_get_usage(true)) {
            return [];
        }

        $source = $size[2] === IMAGETYPE_PNG ? @imagecreatefrompng($file)
            : ($size[2] === IMAGETYPE_JPEG ? @imagecreatefromjpeg($file) : false);
        if (! $source) {
            return [];
        }
        imagepalettetotruecolor($source);

        $written = [];
        foreach ($targets as $path => $width) {
            $height = max(1, (int) round($size[1] * $width / $size[0]));
            $copy = imagecreatetruecolor($width, $height);
            imagealphablending($copy, false);
            imagesavealpha($copy, true);
            imagecopyresampled($copy, $source, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
            if (@imagewebp($copy, $path, self::QUALITY)) {
                $written[] = $path;
            }
        }

        return $written;
    }

    /** Delete the copies made for an image, not the image itself. */
    public static function delete(string $file): void
    {
        if (! preg_match('/\.(jpe?g|png)$/i', $file)) {
            return;
        }

        $base = preg_replace('/\.[^.]+$/', '', $file);
        foreach (['', ...array_map(fn ($w) => "-w$w", self::SIZES)] as $suffix) {
            if (is_file("$base$suffix.webp")) {
                @unlink("$base$suffix.webp");
            }
        }
    }
}

<?php

namespace App\Support;

class ImageService
{
    /**
     * Generate a thumbnail for a public image path.
     * Source path is relative to public/ (e.g. "images/foo.jpg").
     * Target will be same folder with suffix _thumb before extension.
     * Returns target relative path or null on failure.
     */
    public static function generateThumbnail(string $relativePath, int $maxWidth = 400): ?string
    {
        $publicPath = public_path($relativePath);
        if (!file_exists($publicPath)) {
            return null;
        }

        $info = pathinfo($publicPath);
        $ext = strtolower($info['extension'] ?? '');
        $dir = $info['dirname'];
        $name = $info['filename'];

        $target = $dir . DIRECTORY_SEPARATOR . $name . '_thumb.' . $ext;

        // If thumbnail already exists, return its relative path
        $relativeTarget = dirname($relativePath) . '/' . $name . '_thumb.' . $ext;
        if (file_exists($target)) {
            return str_replace('\\', '/', $relativeTarget);
        }

        // Load source image
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                $src = @imagecreatefromjpeg($publicPath);
                break;
            case 'png':
                $src = @imagecreatefrompng($publicPath);
                break;
            case 'gif':
                $src = @imagecreatefromgif($publicPath);
                break;
            case 'webp':
                if (function_exists('imagecreatefromwebp')) {
                    $src = @imagecreatefromwebp($publicPath);
                } else {
                    $src = null;
                }
                break;
            default:
                $src = null;
        }

        if (!$src) {
            return null;
        }

        $width = imagesx($src);
        $height = imagesy($src);

        if ($width <= $maxWidth) {
            imagedestroy($src);
            // copy original as thumb to keep consistent naming
            copy($publicPath, $target);
            return str_replace('\\', '/', $relativeTarget);
        }

        $ratio = $height / $width;
        $newWidth = $maxWidth;
        $newHeight = (int) round($newWidth * $ratio);

        $dst = imagecreatetruecolor($newWidth, $newHeight);

        // preserve PNG transparency
        if ($ext === 'png') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Save
        $saved = false;
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                $saved = imagejpeg($dst, $target, 85);
                break;
            case 'png':
                // quality: 0 (no compression) - 9
                $saved = imagepng($dst, $target, 6);
                break;
            case 'gif':
                $saved = imagegif($dst, $target);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    $saved = imagewebp($dst, $target, 80);
                }
                break;
        }

        imagedestroy($src);
        imagedestroy($dst);

        return $saved ? str_replace('\\', '/', $relativeTarget) : null;
    }
}

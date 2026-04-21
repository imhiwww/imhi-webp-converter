<?php
namespace Imhi\WebPConverter\Engines;

use Exception;

defined('ABSPATH') || exit;

/**
 * WebP Conversion Engine
 */
readonly class WebPEngine implements EngineInterface {
    
    public function __construct(
        private int $quality = 85
    ) {}

    public function isSupported(): bool {
        // Cek apakah ekstensi GD aktif dan mendukung WebP
        return extension_loaded('gd') && function_exists('imagewebp');
    }

    public function convert(string $sourcePath, string $destinationPath): bool {
        if (!$this->isSupported()) {
            return false;
        }

        $mime_type = mime_content_type($sourcePath);
        $image = match ($mime_type) {
            'image/jpeg' => imagecreatefromjpeg($sourcePath),
            'image/png'  => $this->createPngWithAlpha($sourcePath),
            default      => false,
        };

        if (!$image) return false;

        try {
            // Generate WebP
            $result = imagewebp($image, $destinationPath, $this->quality);
            imagedestroy($image);
            return $result;
        } catch (Exception $e) {
            error_log('Imhi WebP Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Memastikan gambar PNG dengan transparansi (alpha channel) 
     * background-nya nggak berubah jadi hitam.
     */
    private function createPngWithAlpha(string $source): \GdImage|false {
        $image = imagecreatefrompng($source);
        if ($image) {
            imagepalettetotruecolor($image);
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }
        return $image;
    }
}
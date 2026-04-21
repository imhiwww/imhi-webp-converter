<?php
namespace Imhi\WebPConverter\Engines;

use Exception;

defined('ABSPATH') || exit;

/**
 * AVIF Conversion Engine (Fitur Baru)
 */
readonly class AvifEngine implements EngineInterface {
    
    // PHP 8 Constructor Property Promotion
    public function __construct(
        private int $quality = 85
    ) {}

    public function isSupported(): bool {
        // Cek support server untuk AVIF
        return extension_loaded('gd') && function_exists('imageavif');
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

        // Proses render AVIF
        try {
            $result = imageavif($image, $destinationPath, $this->quality);
            imagedestroy($image);
            return $result;
        } catch (Exception $e) {
            error_log('Imhi AVIF Error: ' . $e->getMessage());
            return false;
        }
    }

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
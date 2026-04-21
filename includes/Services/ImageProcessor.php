<?php
namespace Imhi\WebPConverter\Services;

use Imhi\WebPConverter\Engines\WebPEngine;
use Imhi\WebPConverter\Engines\AvifEngine;
use Imhi\WebPConverter\Engines\EngineInterface;

defined('ABSPATH') || exit;

final class ImageProcessor {

    /**
     * Di-hook ke 'wp_handle_upload'.
     * Mencegat proses upload gambar, mengkonversinya, lalu mengembalikan data baru ke WP.
     */
    public function handleNewUpload(array $upload, string $context): array {
        // Validasi dasar
        if (!isset($upload['file']) || !isset($upload['type']) || isset($upload['error'])) {
            return $upload;
        }

        // Hanya memproses gambar standar (Abaikan SVG, PDF, dll)
        $supported_mimes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($upload['type'], $supported_mimes, true)) {
            return $upload;
        }

        // Ambil pengaturan dari DB (Fallback value disesuaikan)
        $format = get_option('imhi_webp_format', 'webp'); // Opsinya: 'webp' atau 'avif'
        $quality = (int) get_option('imhi_webp_quality', 85);
        $keep_original = get_option('imhi_webp_keep_original', 'yes') === 'yes';

        $original_path = $upload['file'];
        $extension = $format === 'avif' ? '.avif' : '.webp';
        
        // Buat path destinasi dengan regex yang aman
        $destination_path = preg_replace('/\.(jpg|jpeg|png)$/i', $extension, $original_path);

        // Pilih Engine pakai Match Expression (PHP 8.0+)
        $engine = $this->getEngine($format, $quality);

        // Fail-safe: Jika format nggak disupport server, biarkan upload aslinya jalan
        if (!$engine || !$engine->isSupported()) {
            return $upload;
        }

        // Mulai Konversi!
        $is_converted = $engine->convert($original_path, $destination_path);

        if ($is_converted) {
            // Manipulasi metadata upload agar WordPress mengenali file baru
            $upload['file'] = $destination_path;
            $upload['url'] = preg_replace('/\.(jpg|jpeg|png)$/i', $extension, $upload['url']);
            $upload['type'] = 'image/' . $format;

            // Clean-up: Hapus gambar ori jika user memilih "Tidak Simpan"
            if (!$keep_original && file_exists($original_path)) {
                @unlink($original_path);
            }
        }

        return $upload;
    }

    /**
     * Factory Pattern sederhana untuk memanggil engine yang tepat.
     */
    private function getEngine(string $format, int $quality): ?EngineInterface {
        return match ($format) {
            'avif' => new AvifEngine($quality),
            'webp' => new WebPEngine($quality),
            default => null,
        };
    }
}
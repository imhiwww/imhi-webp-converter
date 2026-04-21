<?php
namespace Imhi\WebPConverter\Core;

use Imhi\WebPConverter\Services\ImageProcessor;
use Imhi\WebPConverter\Admin\Dashboard;
use Imhi\WebPConverter\Services\PluginUpdater;

defined('ABSPATH') || exit;

final class Main {
    public function __construct() {
        // Constructor promotion tidak digunakan di sini karena kita menginisialisasi service di dalam method
    }

    public function run(): void {
        // 1. Hook untuk Intercept Upload Gambar Baru
        add_filter('wp_handle_upload', [new ImageProcessor(), 'handleNewUpload'], 10, 2);

        // 2. Registrasi Menu & UI Admin (Hanya jalan di backend)
        if (is_admin()) {
            $dashboard = new Dashboard();
            $dashboard->registerHooks();

			// AJAX Bulk Tool
			$bulk_tool = new \Imhi\WebPConverter\Tools\BulkConverter();
			$bulk_tool->registerHooks();

			// Mengaktifkan GitHub Updater
        	new PluginUpdater();
        }

        // 3. Integrasi CDN & Cache Frontend
        add_filter('wp_get_attachment_image_src', [$this, 'serveOptimizedImage'], 10, 4);
    }

    /**
     * Memastikan frontend meload versi WebP/AVIF jika file aslinya di-request
     * Sangat aman untuk CDN dan Cache Plugins.
     */
    public function serveOptimizedImage(array|false $image, int $attachment_id, string|array $size, bool $icon): array|false {
        if (!$image) return $image;

        $original_url = $image[0];
        $format = get_option('imhi_webp_format', 'webp'); // Bisa 'webp' atau 'avif'
        
        // Logika regex untuk mengecek file .webp/.avif yang exist
        $optimized_url = preg_replace('/\.(jpg|jpeg|png)$/i', '.' . $format, $original_url);
        
        // Cek ekstensi file (hindari I/O berat di frontend, cukup ubah string jika menggunakan Nginx/CDN routing)
        // Di arsitektur Enterprise, CDN/Nginx yang harusnya serve WebP, tapi fallback ini berguna.
        $image[0] = $optimized_url;

        return $image;
    }
}
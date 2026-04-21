<?php
/**
 * Plugin Name: Imhi WebP & AVIF Converter
 * Plugin URI: https://imhiwww.com/plugins/imhi-webp-converter
 * Description: Enterprise-grade image optimizer. Otomatis mengkonversi gambar ke format Next-Gen (WebP/AVIF) dengan arsitektur modern.
 * Version: 2.0.0
 * Author: Iman Himawan
 * Author URI: https://imanhimawan.com
 * Text Domain: imhi-webp
 */

declare(strict_types=1);

// Keluar jika diakses langsung
defined('ABSPATH') || exit;

// Definisikan konstanta plugin
define('IMHI_WEBP_VERSION', '2.0.0');
define('IMHI_WEBP_DIR', plugin_dir_path(__FILE__));
define('IMHI_WEBP_URL', plugin_dir_url(__FILE__));

// Require PSR-4 Autoloader khusus plugin ini
require_once IMHI_WEBP_DIR . 'autoload.php';

use Imhi\WebPConverter\Core\Main;

/**
 * Bootstrapper Class (Opsional untuk menyimpan metadata environment)
 */
final class Imhi_WebP_Bootstrap {
    // Sesuai update terbaru, set Github User
    private string $github_user = 'imhiwww';

    public static function init(): void {
        // Inisialisasi Core Class
        $core = new Main();
        $core->run();
    }
}

// Jalankan plugin setelah semua plugin lain dimuat
add_action('plugins_loaded', ['Imhi_WebP_Bootstrap', 'init']);
<?php
declare(strict_types=1);

defined('ABSPATH') || exit;

spl_autoload_register(function (string $class) {
    // Project-specific namespace prefix
    $prefix = 'Imhi\\WebPConverter\\';

    // Base directory untuk namespace prefix
    $base_dir = IMHI_WEBP_DIR . 'includes/';

    // Cek apakah class menggunakan namespace kita
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // Dapatkan nama class relatif
    $relative_class = substr($class, $len);

    // Ganti separator namespace dengan directory separator
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    // Jika file ada, require!
    if (file_exists($file)) {
        require_once $file;
    }
});
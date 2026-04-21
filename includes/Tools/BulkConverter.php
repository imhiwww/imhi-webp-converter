<?php
namespace Imhi\WebPConverter\Tools;

use Imhi\WebPConverter\Engines\WebPEngine;
use Imhi\WebPConverter\Engines\AvifEngine;

defined('ABSPATH') || exit;

final class BulkConverter {
    
    public function registerHooks(): void {
        // Daftarkan endpoint AJAX untuk mengambil list gambar
        add_action('wp_ajax_imhi_get_attachments', [$this, 'getAttachments']);
        // Daftarkan endpoint AJAX untuk memproses satu gambar
        add_action('wp_ajax_imhi_process_attachment', [$this, 'processAttachment']);
    }

    public function getAttachments(): void {
        // Validasi keamanan (Nonce)
        check_ajax_referer('imhi_bulk_action_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        // Ambil semua attachment bertipe image (JPG & PNG)
        $query = new \WP_Query([
            'post_type'      => 'attachment',
            'post_mime_type' => ['image/jpeg', 'image/jpg', 'image/png'],
            'post_status'    => 'inherit',
            'posts_per_page' => -1, // Ambil semua ID
            'fields'         => 'ids' // Cukup ID-nya saja biar performa enteng
        ]);

        if (empty($query->posts)) {
            wp_send_json_error('Tidak ada gambar yang perlu dikonversi.');
        }

        wp_send_json_success(['ids' => $query->posts]);
    }

    public function processAttachment(): void {
        check_ajax_referer('imhi_bulk_action_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorized');
        }

        $attachment_id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        
        if (!$attachment_id) {
            wp_send_json_error('ID tidak valid');
        }

        $file_path = get_attached_file($attachment_id);
        
        if (!$file_path || !file_exists($file_path)) {
            wp_send_json_error('File aslinya tidak ditemukan.');
        }

        // Ambil pengaturan
        $format = get_option('imhi_webp_format', 'webp');
        $quality = (int) get_option('imhi_webp_quality', 85);
        
        $engine = match ($format) {
            'avif' => new AvifEngine($quality),
            default => new WebPEngine($quality)
        };

        if (!$engine->isSupported()) {
            wp_send_json_error("Engine $format tidak disupport server.");
        }

        $extension = $format === 'avif' ? '.avif' : '.webp';
        $destination_path = preg_replace('/\.(jpg|jpeg|png)$/i', $extension, $file_path);

        // Eksekusi Konversi
        $is_converted = $engine->convert($file_path, $destination_path);

        if ($is_converted) {
            // Berhasil
            wp_send_json_success("Gambar ID $attachment_id sukses dikonversi.");
        } else {
            // Gagal
            wp_send_json_error("Gagal memproses gambar ID $attachment_id.");
        }
    }
}
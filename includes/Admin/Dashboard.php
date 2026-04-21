<?php
/**
 * Imhi Optimizer - Admin Dashboard Dashboard UI
 * Menangani pembuatan menu, registrasi pengaturan WordPress, 
 * dan rendering antarmuka pengguna (UI) bergaya SPA (Single Page Application).
 *
 * @package Imhi\WebPConverter
 * @author  Iman Himawan (Imhiwww Studio)
 */

declare(strict_types=1);

namespace Imhi\WebPConverter\Admin;

use Imhi\WebPConverter\Engines\WebPEngine;
use Imhi\WebPConverter\Engines\AvifEngine;

// Keamanan: Keluar jika file diakses langsung dari URL browser
defined('ABSPATH') || exit;

/**
 * Class Dashboard
 * Bertanggung jawab atas semua logika di area wp-admin (Backend).
 */
final class Dashboard {
    
    /**
     * Mendaftarkan semua hook WordPress yang dibutuhkan untuk Admin.
     * Dipanggil dari Core/Main.php.
     *
     * @return void
     */
    public function registerHooks(): void {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    /**
     * Menambahkan halaman menu ke sidebar wp-admin (Settings > Imhi Optimizer).
     *
     * @return void
     */
    public function addMenuPage(): void {
        add_options_page(
            'Imhi Optimizer',       // Judul halaman (Tag <title>)
            'Imhi Optimizer',       // Nama menu di sidebar kiri
            'manage_options',       // Capability (Hanya untuk Admin)
            'imhi-webp-converter',  // Menu slug (URL)
            [$this, 'renderPage']   // Callback fungsi untuk merender HTML
        );
    }

    /**
     * Mendaftarkan pengaturan ke sistem Options API WordPress.
     * Memastikan data yang disimpan aman (Sanitized) tanpa perlu query DB manual.
     *
     * @return void
     */
    public function registerSettings(): void {
        // 1. Pengaturan Format Output (WebP / AVIF)
        register_setting('imhi_webp_settings', 'imhi_webp_format', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'webp'
        ]);

        // 2. Pengaturan Kualitas Kompresi (1 - 100)
        register_setting('imhi_webp_settings', 'imhi_webp_quality', [
            'type'              => 'integer',
            'sanitize_callback' => 'absint',
            'default'           => 85
        ]);

        // 3. Pengaturan Simpan File Original (yes / no)
        register_setting('imhi_webp_settings', 'imhi_webp_keep_original', [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => 'yes'
        ]);
    }

    /**
     * Memuat file CSS dan JS khusus untuk halaman plugin ini saja.
     * Mencegah bentrok (konflik) dengan plugin lain.
     *
     * @param string $hook Nama hook halaman saat ini.
     * @return void
     */
    public function enqueueAssets(string $hook): void {
        // Hanya muat aset jika user berada di halaman plugin kita
        if ($hook !== 'settings_page_imhi-webp-converter') {
            return;
        }

        // Muat CSS Dashboard
        wp_enqueue_style(
            'imhi-webp-admin', 
            IMHI_WEBP_URL . 'assets/css/admin-dashboard.css', 
            [], 
            IMHI_WEBP_VERSION
        );

        // Muat JS Dashboard & Bulk Logic
        wp_enqueue_script(
            'imhi-webp-admin', 
            IMHI_WEBP_URL . 'assets/js/admin-bulk.js', 
            [], 
            IMHI_WEBP_VERSION, 
            true // Load di footer
        );

        // Kirim data penting (AJAX URL & Nonce) dari PHP ke JavaScript
        wp_localize_script('imhi-webp-admin', 'imhiWebPData', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('imhi_bulk_action_nonce') // Token keamanan
        ]);
    }

    /**
     * Merender seluruh antarmuka HTML untuk halaman pengaturan.
     * Menggunakan desain modern dengan navigasi Tab (SPA).
     *
     * @return void
     */
    public function renderPage(): void {
        // Proteksi lapis kedua: Pastikan user adalah admin
        if (!current_user_can('manage_options')) {
            wp_die(__('Anda tidak memiliki izin untuk mengakses halaman ini.'));
        }

        // Cek apakah user baru saja menekan tombol simpan
        $is_saved = isset($_GET['settings-updated']) && $_GET['settings-updated'];

        // Ambil data pengaturan dari database
        $format        = get_option('imhi_webp_format', 'webp');
        $quality       = get_option('imhi_webp_quality', 85);
        $keep_original = get_option('imhi_webp_keep_original', 'yes');
        ?>
        <div class="wrap">
            <div class="imhi-dashboard">
                
                <header class="imhi-header">
                    <div class="imhi-brand">
                        <h2>Imhiwww <span>Optimizer</span></h2>
                    </div>
                    <div class="imhi-header-right">
                        <div class="imhi-social-links">
                            <a href="https://instagram.com/imhiwww.id" target="_blank" class="imhi-social-item" title="Instagram">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                            </a>
                            <a href="https://facebook.com/iman.himawan.30835" target="_blank" class="imhi-social-item" title="Facebook">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                            </a>
                            <a href="https://youtube.com/imhiw" target="_blank" class="imhi-social-item" title="YouTube">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.42a2.78 2.78 0 0 0-1.94 2C1 8.11 1 12 1 12s0 3.89.46 5.58a2.78 2.78 0 0 0 1.94 2c1.72.42 8.6.42 8.6.42s6.88 0 8.6-.42a2.78 2.78 0 0 0 1.94-2C23 15.89 23 12 23 12s0-3.89-.46-5.58z"></path><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"></polygon></svg>
                            </a>
                        </div>
                    </div>
                </header>

                <?php if ($is_saved): ?>
                    <div class="imhi-notice success">
                        <p>✨ <strong>Sukses!</strong> Pengaturan optimasi gambar berhasil disimpan.</p>
                    </div>
                <?php endif; ?>

                <div class="imhi-dashboard-layout">
                    
                    <aside class="imhi-sidebar">
                        <button class="imhi-tab-btn active" data-target="tab-settings">General</button>
                        <button class="imhi-tab-btn" data-target="tab-bulk">Bulk Convert</button>
                        <button class="imhi-tab-btn" data-target="tab-health">System Health</button>
                        <button class="imhi-tab-btn" data-target="tab-developer">Developer & Studio</button>
                    </aside>

                    <main class="imhi-content">
                        
                        <div id="tab-settings" class="imhi-tab-panel active">
                            <h3>Pengaturan Kompresi</h3>
                            <p class="text-muted">Optimalkan kecepatan website Anda dengan format gambar Next-Gen. Pilih format dan kualitas yang paling sesuai untuk keseimbangan antara visual dan performa.</p>
                            
                            <form method="post" action="options.php">
                                <?php settings_fields('imhi_webp_settings'); ?>
                                
                                <div class="imhi-form-group">
                                    <label>Format Output</label>
                                    <select name="imhi_webp_format" class="imhi-input" style="border: 1px solid var(--imhi-border) !important; border-radius: var(--imhi-radius-sm); padding: 10px;">
                                        <option value="webp" <?php selected($format, 'webp'); ?>>WebP (Recommended & Safe)</option>
                                        <option value="avif" <?php selected($format, 'avif'); ?>>AVIF (Ukuran Ekstra Kecil)</option>
                                    </select>
                                    <p class="text-muted">Pastikan server mendukung ekstensi AVIF jika memilih format tersebut.</p>
                                </div>

                                <div class="imhi-form-group">
                                    <label>Kualitas Gambar: <span id="imhi_quality_val" style="color: var(--imhi-primary);"><?php echo esc_html($quality); ?></span>%</label>
                                    <input type="range" name="imhi_webp_quality" id="imhi_webp_quality" min="1" max="100" value="<?php echo esc_attr($quality); ?>" style="width: 100%;">
                                    <p class="text-muted">Rekomendasi: 80 - 85%.</p>
                                </div>

                                <div class="imhi-toggle-row">
                                    <div>
                                        <h4>Simpan File Original</h4>
                                        <p class="text-muted">Jika dinonaktifkan, file JPG/PNG asli akan dihapus setelah dikonversi untuk menghemat disk space hosting.</p>
                                    </div>
                                    <label class="imhi-switch">
                                        <input type="checkbox" name="imhi_webp_keep_original" value="yes" <?php checked($keep_original, 'yes'); ?>>
                                        <span class="imhi-slider"></span>
                                    </label>
                                </div>

                                <div class="imhi-form-actions">
                                    <button type="submit" class="imhi-btn imhi-btn-primary">Simpan Konfigurasi</button>
                                </div>
                            </form>
                        </div>

                        <div id="tab-bulk" class="imhi-tab-panel">
                            <h3>Konversi Massal</h3>
                            <p class="text-muted">Fitur ini akan memindai Media Library dan mengkonversi gambar-gambar lama Anda ke format <strong>WebP/AVIF</strong> sesuai pengaturan di tab General.</p>
                            
                            <div class="imhi-brand-box" style="margin-bottom: 24px;">
                                <h4>Perhatian Penting:</h4>
                                <p>Proses ini berjalan di latar belakang (AJAX). Jangan tutup halaman ini selama proses berlangsung. Pastikan Anda telah membackup media website Anda jika memilih opsi "Hapus File Original".</p>
                                <button id="imhi-start-bulk" class="imhi-btn imhi-btn-primary">Mulai Konversi Massal Sekarang</button>
                            </div>

                            <div id="imhi-bulk-progress-container" style="display:none; border-radius: var(--imhi-radius-sm); overflow: hidden; background: var(--imhi-border); height: 24px; margin-bottom: 12px;">
                                <div id="imhi-bulk-progress-bar" style="height: 100%; width: 0%; background: var(--imhi-primary); transition: width 0.3s; text-align: center; color: white; font-size: 12px; line-height: 24px; font-weight: bold;">0%</div>
                            </div>
                            <p id="imhi-bulk-status" class="text-muted" style="font-weight: 600;"></p>
                        </div>

                        <div id="tab-health" class="imhi-tab-panel">
                            <h3>Status Server</h3>
                            <p class="text-muted">Pengecekan modul PHP yang dibutuhkan agar plugin dapat berjalan maksimal.</p>
                            
                            <?php
                            // Inisialisasi engine untuk mengecek dukungan server
                            $webp_engine = new WebPEngine();
                            $avif_engine = new AvifEngine();
                            ?>
                            <div class="imhi-brand-box">
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    <li style="padding: 12px 0; border-bottom: 1px solid var(--imhi-border); display: flex; justify-content: space-between;">
                                        <strong>PHP GD Extension</strong> 
                                        <span style="color: <?php echo extension_loaded('gd') ? 'var(--imhi-success-text)' : '#dc2626'; ?>">
                                            <?php echo extension_loaded('gd') ? '✅ Aktif' : '❌ Inaktif'; ?>
                                        </span>
                                    </li>
                                    <li style="padding: 12px 0; border-bottom: 1px solid var(--imhi-border); display: flex; justify-content: space-between;">
                                        <strong>WebP Rendering</strong> 
                                        <span style="color: <?php echo $webp_engine->isSupported() ? 'var(--imhi-success-text)' : '#dc2626'; ?>">
                                            <?php echo $webp_engine->isSupported() ? '✅ Support' : '❌ Not Support'; ?>
                                        </span>
                                    </li>
                                    <li style="padding: 12px 0; border-bottom: 1px solid var(--imhi-border); display: flex; justify-content: space-between;">
                                        <strong>AVIF Rendering</strong> 
                                        <span style="color: <?php echo $avif_engine->isSupported() ? 'var(--imhi-success-text)' : '#dc2626'; ?>">
                                            <?php echo $avif_engine->isSupported() ? '✅ Support' : '❌ Not Support'; ?>
                                        </span>
                                    </li>
                                    <li style="padding: 12px 0; display: flex; justify-content: space-between;">
                                        <strong>PHP Memory Limit</strong> 
                                        <span><?php echo esc_html(ini_get('memory_limit')); ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div id="tab-developer" class="imhi-tab-panel">
                            <div class="imhi-dev-profile">
                                <div class="imhi-dev-header">
                                    <div class="imhi-dev-avatar">
                                        <span>IH</span>
                                    </div>
                                    <div class="imhi-dev-info">
                                        <h3>Iman Himawan</h3>
                                        <p>Senior WordPress Developer & Digital Strategist</p>
                                    </div>
                                </div>

                                <div class="imhi-dev-bio">
                                    <p>Halo! Saya adalah *freelance web developer* spesialis WordPress dengan pengalaman mendalam di industri digital. Melalui <strong>Imhiwww Studio</strong>, saya mendesain dan membangun solusi web yang tidak hanya cepat dan aman, tapi juga berorientasi kuat pada Konversi.</p>
                                </div>

                                <div class="imhi-brand-box">
                                    <h4>Tentang Imhiwww Studio</h4>
                                    <p><strong>Imhiwww Studio</strong> adalah personal agensi digital profesional yang berfokus pada penyediaan jasa pengembangan <i>website</i> performa tinggi, optimasi mesin pencari (SEO), dan manajemen kampanye Google Ads. Kami hadir untuk membantu bisnis Anda tumbuh, mendapatkan lebih banyak prospek, dan mendominasi pasar digital dengan strategi yang terukur serta berorientasi pada ROI (<i>Return on Investment</i>).</p>
                                    <div class="imhi-dev-actions">
                                        <a href="https://imhiwww.com/layanan" target="_blank" class="imhi-btn-outline">Lihat Layanan Kami</a>
                                        <a href="https://imhiwww.com/portofolio" target="_blank" class="imhi-btn-outline">Portfolio Proyek</a>
                                    </div>
                                </div>

                                <div class="imhi-dev-footer">
                                    <p>Butuh bantuan kustomisasi *website*, desain arsitektur plugin, atau kolaborasi proyek?<br> Jangan ragu untuk menghubungi saya di <strong>work@imhiwww.com</strong>.</p>
                                </div>
                            </div>
                        </div>

                    </main>
                </div>
            </div>
        </div>
        <?php
    }
}
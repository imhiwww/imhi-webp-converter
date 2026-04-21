<?php
/**
 * Service: GitHub Plugin Updater
 * Menarik update otomatis dari halaman rilis GitHub Imhiwww.
 *
 * @package Imhi\WebPConverter
 */

declare(strict_types=1);

namespace Imhi\WebPConverter\Services;

// Cegah akses langsung
defined('ABSPATH') || exit;

final class PluginUpdater {

    // Konfigurasi Repositori GitHub
    private string $github_user = 'imhiwww';
    private string $github_repo = 'imhi-webp-converter';
    private string $slug_name   = 'imhi-webp-converter';
    private string $plugin_slug;

    public function __construct() {
        // Path mengarah ke file utama plugin Imhi Optimizer
        $this->plugin_slug = plugin_basename(IMHI_WEBP_DIR . 'imhi-webp-converter.php');
        $this->initHooks();
    }

    private function initHooks(): void {
        add_filter('site_transient_update_plugins', [$this, 'checkForUpdate']);
        add_filter('plugins_api', [$this, 'pluginInfoPopup'], 20, 3);
        add_action('upgrader_process_complete', [$this, 'purgeUpdateCache'], 10, 2);
        
        // Memperbaiki nama folder saat WP mengekstrak ZIP dari GitHub
        add_filter('upgrader_source_selection', [$this, 'renameGithubFolder'], 10, 3);
    }

    /**
     * Mengambil data rilis terbaru dari GitHub API.
     */
    private function getGithubRelease(): ?\stdClass {
        $cache_key = 'imhi_webp_updater_cache';
        $cache = get_transient($cache_key);

        if ($cache !== false) {
            return $cache;
        }

        $api_url = "https://api.github.com/repos/{$this->github_user}/{$this->github_repo}/releases/latest";

        $response = wp_remote_get($api_url, [
            'timeout' => 10,
            'headers' => [
                'Accept'     => 'application/vnd.github.v3+json',
                'User-Agent' => 'Imhiwww-WordPress-Updater'
            ]
        ]);

        if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
            return null;
        }

        $data = json_decode(wp_remote_retrieve_body($response));

        if (!$data || !isset($data->tag_name)) {
            return null;
        }

        // Simpan cache selama 3 jam
        set_transient($cache_key, $data, 3 * HOUR_IN_SECONDS);

        return $data;
    }

    /**
     * Mengecek apakah ada versi baru di GitHub.
     */
    public function checkForUpdate($transient) {
        if (empty($transient->checked)) {
            return $transient;
        }

        $release = $this->getGithubRelease();
        if (!$release) {
            return $transient;
        }

        $latest_version = ltrim($release->tag_name, 'v');

        // Membandingkan dengan versi plugin saat ini
        if (version_compare(IMHI_WEBP_VERSION, $latest_version, '<')) {
            $update = new \stdClass();
            $update->slug        = $this->slug_name;
            $update->plugin      = $this->plugin_slug;
            $update->new_version = $latest_version;
            $update->url         = $release->html_url;
            $update->package     = $release->zipball_url; 

            $transient->response[$this->plugin_slug] = $update;
        }

        return $transient;
    }

    /**
     * Menampilkan pop-up detail versi dari GitHub Changelog.
     */
    public function pluginInfoPopup($false, string $action, \stdClass $args) {
        if ($action !== 'plugin_information' || $args->slug !== $this->slug_name) {
            return $false;
        }

        $release = $this->getGithubRelease();
        if (!$release) {
            return $false;
        }

        $latest_version = ltrim($release->tag_name, 'v');
        $changelog = nl2br(esc_html($release->body));

        $info = new \stdClass();
        $info->name          = 'Imhi Optimizer';
        $info->slug          = $this->slug_name;
        $info->version       = $latest_version;
        $info->author        = 'Iman Himawan (Imhiwww Studio)';
        $info->author_profile= 'https://imhiwww.com';
        $info->download_link = $release->zipball_url;
        $info->sections      = [
            'description' => '<p>Pembaruan terbaru ditarik langsung dari server repositori resmi Imhiwww Studio.</p>',
            'changelog'   => $changelog,
        ];

        return $info;
    }

    /**
     * Memperbaiki nama folder ZIP bawaan GitHub agar tidak ada string acak.
     */
    public function renameGithubFolder(string $source, string $remote_source, \WP_Upgrader $upgrader): string {
        global $wp_filesystem;

        if (str_contains($source, $this->github_repo)) {
            $new_source = trailingslashit($remote_source) . $this->slug_name;
            $wp_filesystem->move($source, $new_source, true);
            return trailingslashit($new_source);
        }

        return $source;
    }

    /**
     * Hapus cache ketika update selesai.
     */
    public function purgeUpdateCache($upgrader_object, array $options): void {
        if ($options['action'] === 'update' && $options['type'] === 'plugin') {
            delete_transient('imhi_webp_updater_cache');
        }
    }
}
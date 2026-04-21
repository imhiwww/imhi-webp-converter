=== Imhi Optimizer ===
Contributors: imhiwww
Tags: image optimizer, webp, avif, image compression, bulk convert, imhiwww
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 8.2
Stable tag: 2.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Plugin kompresi gambar enterprise-grade untuk WordPress. Konversi JPG/PNG ke WebP & AVIF otomatis dengan arsitektur modern dan Bulk Converter AJAX.

== Description ==

Imhi Optimizer (sebelumnya Imhi WebP Converter) adalah solusi optimasi gambar premium yang didesain khusus oleh Imhiwww Studio. Plugin ini secara cerdas mengintersepsi proses upload gambar di WordPress dan mengkonversinya ke format generasi terbaru (WebP atau AVIF) tanpa mengorbankan kualitas visual.

= Kenapa Memilih Imhi Optimizer? =
* **Performa Maksimal:** Dibangun menggunakan standar koding PHP 8.2+ (SOLID & DRY) memastikan *backend* tetap ringan.
* **Format AVIF & WebP:** Mendukung format gambar AVIF yang ukurannya jauh lebih kecil dari WebP (bergantung pada dukungan server).
* **Bulk Converter Aman:** Mengkonversi gambar lama Anda dengan sistem AJAX Chunking, menjamin server Anda tidak akan *crash* atau *timeout* saat memproses ribuan gambar.
* **UI Modern (SPA):** Dashboard pengaturan yang estetik dan intuitif, tanpa perlu *loading* ulang halaman setiap pindah menu.
* **Auto Update via GitHub:** Dapatkan pembaruan fitur terbaru langsung dari *dashboard* WP Anda, terhubung dengan repositori GitHub Imhiwww.

Tingkatkan skor Core Web Vitals (Google PageSpeed) situs Anda, hemat ruang *hosting* klien Anda, dan berikan pengalaman *browsing* secepat kilat!

== Installation ==

1. Unduh rilis versi terbaru (file .zip) dari repositori GitHub Imhiwww.
2. Masuk ke Dashboard WordPress -> Plugins -> Add New -> Upload Plugin.
3. Unggah file .zip tersebut dan klik 'Install Now'.
4. Aktifkan plugin melalui menu 'Plugins' di WordPress.
5. Akses menu 'Settings' -> 'Imhi Optimizer' untuk mulai mengatur kualitas dan format gambar.

== Frequently Asked Questions ==

= Apakah format AVIF didukung di semua hosting? =
Tidak. Fitur AVIF membutuhkan ekstensi PHP GD atau Imagick yang dikompilasi dengan dukungan AVIF. Jika server klien Anda belum mendukungnya, Anda bisa menggunakan tab "System Health" di dalam plugin untuk mengeceknya, dan selalu gunakan format WebP yang kompatibel di 99% server saat ini.

= Apakah gambar original saya akan aman? =
Tergantung pengaturan Anda! Anda bisa memilih opsi "Simpan File Original" (Aman) atau "Hapus File Original" (Menghemat Space Hosting) di tab Pengaturan.

= Apakah kompatibel dengan CDN seperti Cloudflare? =
Sangat kompatibel! Plugin ini memanipulasi *routing* URL dengan aman menggunakan hook bawaan WordPress sehingga *cache* CDN akan menangkap versi gambar yang sudah dioptimasi.

== Screenshots ==

1. Tampilan Tab General Settings dengan desain modern ala SaaS.
2. Tab Bulk Converter yang aman digunakan untuk ribuan gambar.
3. Tab System Health untuk memantau modul server PHP.

== Changelog ==

= 2.0.1 (April 2026) =
* **Docs:** Menambahkan README.md dan readme.txt, bump versi ke 2.0.1 

= 2.0.0 =
* Rombak total arsitektur kode ke standar PHP 8.2 (Readonly Classes, Match Expressions).
* Redesign UI Dashboard menjadi Single Page Application (SPA).
* Rilis Engine baru: Tambahan fitur kompresi format AVIF.
* Rilis Fitur baru: Bulk Converter berbasis AJAX *chunking* dengan *progress bar* interaktif.
* Rilis Sistem baru: Integrasi Auto-Updater langsung dari Repositori GitHub Imhiwww.
* Penyempurnaan: *Namespacing* penuh untuk menghindari konflik dengan plugin lain.

= 1.0.0 =
* Versi rilis perdana untuk konversi WebP basic.
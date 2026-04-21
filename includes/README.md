# Imhiwww Optimizer (WebP & AVIF Converter)

**Imhiwww Optimizer** adalah plugin WordPress *enterprise-grade* yang dibangun khusus untuk platform [Imhiwww](https://imhiwww.com). Plugin ini secara otomatis mengkonversi gambar unggahan (JPG/PNG) ke format *Next-Gen* (WebP atau AVIF) secara *on-the-fly*, membantu website mencapai skor Google PageSpeed maksimal.

Dibangun dengan arsitektur modern (SOLID, DRY, PHP 8.2+ Readonly Classes) dan antarmuka *Single Page Application* (SPA) yang super *slick*.

## Fitur Utama

- **Konversi WebP & AVIF:** Pilih format kompresi modern terbaik sesuai dukungan server.
- **Bulk Converter (AJAX Engine):** Konversi ribuan gambar lama di *Media Library* tanpa bikin server *down* atau terkena limit *timeout*.
- **Modern SPA Dashboard:** UI/UX admin *dashboard* tanpa *refresh* halaman (SPA), lengkap dengan *progress bar* interaktif.
- **System Health Monitor:** Fitur bawaan untuk mengecek status PHP GD, batas memori, dan dukungan format gambar di server klien.
- **GitHub Auto-Updater:** Terintegrasi langsung dengan rilis GitHub. Klien bisa langsung klik "Update" dari *dashboard* WordPress mereka tanpa perlu *upload* ZIP manual.
- **Clean & Secure Code:** Menggunakan sistem *Namespacing*, *PSR-4 Autoloader*, *Match Expressions*, dan *Nonces* untuk keamanan maksimal.

## Persyaratan Sistem

- **WordPress:** Versi 6.2 atau lebih baru.
- **PHP:** Versi 8.2 atau lebih baru.
- **Ekstensi PHP:** GD atau Imagick aktif di server.
- **Dukungan AVIF:** Server harus memiliki versi GD/Imagick terbaru yang dikompilasi dengan dukungan AVIF (Opsional, fitur WebP akan selalu menjadi *fallback*).

## Instalasi

Karena plugin ini tidak (atau belum) di-hosting di *repository* resmi WordPress.org, berikut cara instalasinya:

1. Buka halaman [Releases](https://github.com/imhiwww/imhi-webp-converter/releases) di repositori ini.
2. Unduh file `imhi-webp-converter.zip` dari versi terbaru.
3. Masuk ke *dashboard* WordPress Anda > **Plugins** > **Add New** > **Upload Plugin**.
4. Pilih file `.zip` yang baru saja diunduh, klik **Install Now**, lalu **Activate**.
5. Masuk ke menu **Settings > Imhi Optimizer** untuk mulai mengatur kualitas gambar dan menjalankan *Bulk Convert*.

## Tentang Developer

Plugin ini dirancang dan dikembangkan oleh **Iman Himawan** dari **Imhiwww Studio**. 

Kami adalah personal agensi digital yang berfokus pada:
- *WordPress Custom Development* (Coding & Non-Coding)
- *Search Engine Optimization* (SEO) & Web Performance
- Edukasi karir *freelance* digital

Kunjungi saya di: [imanhimawan.com](https://imanhimawan.com) | [imhiwww.com](https://imhiwww.com)  
Instagram: [@imhiwww.id](https://instagram.com/imhiwww.id)

---
*Dibuat dengan kopi dan dedikasi untuk performa web yang lebih baik.*
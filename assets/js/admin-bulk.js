/**
 * Imhi Optimizer - Core Admin Script
 * Menangani navigasi tab SPA, interaktivitas UI form, dan AJAX Bulk Converter.
 * Ditulis menggunakan Vanilla JS ES6+ Class Architecture untuk performa maksimal.
 * * @package Imhi\WebPConverter
 * @author  Iman Himawan (Imhiwww Studio)
 */

document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    /**
     * Class Utama ImhiOptimizerAdmin
     * Membungkus seluruh fungsionalitas agar tidak mencemari global scope (window).
     */
    class ImhiOptimizerAdmin {
        
        /**
         * Konstruktor: Inisialisasi variabel dasar dan state aplikasi.
         */
        constructor() {
            // 1. Kamus Selektor DOM (Memudahkan jika ada perubahan nama class HTML)
            this.selectors = {
                tabBtn: '.imhi-tab-btn',
                tabPanel: '.imhi-tab-panel',
                sidebar: '.imhi-sidebar',
                qualitySlider: '#imhi_webp_quality',
                qualityVal: '#imhi_quality_val',
                btnBulk: '#imhi-start-bulk',
                progressContainer: '#imhi-bulk-progress-container',
                progressBar: '#imhi-bulk-progress-bar',
                statusText: '#imhi-bulk-status',
                noticeBox: '.imhi-notice.success'
            };

            // 2. State Data untuk Mesin Bulk Converter
            this.bulkState = {
                ids: [],             // Menyimpan array ID gambar yang akan diproses
                currentIndex: 0,     // Indeks gambar yang sedang diproses saat ini
                total: 0,            // Total gambar yang ditemukan
                success: 0,          // Jumlah gambar yang sukses dikonversi
                fail: 0,             // Jumlah gambar yang gagal
                isProcessing: false  // Flag status apakah proses sedang berjalan
            };

            // 3. Kunci untuk menyimpan tab aktif di browser SessionStorage
            this.storageKey = 'imhi_webp_active_tab';

            // Jalankan seluruh fungsi inisialisasi
            this.init();
        }

        /**
         * Method inisialisasi utama yang memanggil sub-sistem lainnya.
         */
        init() {
            this.initTabs();
            this.initUI();
            this.initBulkConverter();
        }

        /* ==========================================================================
           SISTEM 1: NAVIGASI TAB SPA (SINGLE PAGE APPLICATION)
           ========================================================================== */

        /**
         * Mengatur logika perpindahan tab menggunakan Event Delegation.
         * Ini memperbaiki bug klik yang tidak responsif pada versi sebelumnya.
         */
        initTabs() {
            // Cari elemen pembungkus (sidebar) dari tombol tab
            const sidebar = document.querySelector(this.selectors.sidebar);
            
            if (!sidebar) {
                console.warn('Imhi Optimizer: Sidebar navigasi tidak ditemukan di DOM.');
                return;
            }

            // 1. Auto-Restore Tab: Cek apakah user sebelumnya ada di tab tertentu (misal abis refresh/save)
            const savedTab = sessionStorage.getItem(this.storageKey) || 'tab-settings';
            this.activateTab(savedTab);

            // 2. Event Delegation: Pasang listener di parent (sidebar), bukan di masing-masing tombol
            sidebar.addEventListener('click', (e) => {
                // Cari apakah elemen yang diklik (atau anak elemennya) adalah tombol tab
                const btn = e.target.closest(this.selectors.tabBtn);
                
                if (!btn) return; // Abaikan jika yang diklik bukan tombol tab

                e.preventDefault();
                
                // PROTEKSI UX: Jangan biarkan user pindah tab kalau Bulk Convert sedang berjalan!
                if (this.bulkState.isProcessing) {
                    alert('Sabar Mas! Proses konversi massal sedang berjalan. Tolong jangan pindah tab atau menutup halaman ini.');
                    return;
                }

                // Dapatkan ID target dari atribut data-target
                const targetId = btn.getAttribute('data-target');
                if (targetId) {
                    this.activateTab(targetId);
                    
                    // Simpan jejak ke SessionStorage
                    sessionStorage.setItem(this.storageKey, targetId);
                }
            });
        }

        /**
         * Mengubah visibilitas panel konten secara visual.
         * @param {string} targetId - ID dari panel yang ingin ditampilkan.
         */
        activateTab(targetId) {
            const buttons = document.querySelectorAll(this.selectors.tabBtn);
            const panels = document.querySelectorAll(this.selectors.tabPanel);
            const targetPanel = document.getElementById(targetId);

            // Validasi: Jangan lakukan apa-apa jika panel target tidak ada
            if (!targetPanel) return;

            // Bersihkan semua class 'active' dari tombol dan panel
            buttons.forEach(btn => btn.classList.remove('active'));
            panels.forEach(panel => panel.classList.remove('active'));

            // Tambahkan class 'active' ke tombol yang ditekan
            const activeBtn = document.querySelector(`${this.selectors.tabBtn}[data-target="${targetId}"]`);
            if (activeBtn) activeBtn.classList.add('active');
            
            // Tampilkan panel target
            targetPanel.classList.add('active');
        }

        /* ==========================================================================
           SISTEM 2: INTERAKTIVITAS UI UMUM
           ========================================================================== */

        /**
         * Mengatur UI statis seperti Slider Kualitas dan Notifikasi sukses.
         */
        initUI() {
            // 1. Live Update angka pada Slider Kualitas WebP
            const slider = document.querySelector(this.selectors.qualitySlider);
            const valDisplay = document.querySelector(this.selectors.qualityVal);

            if (slider && valDisplay) {
                slider.addEventListener('input', (e) => {
                    valDisplay.textContent = e.target.value;
                });
            }

            // 2. Auto-dismiss (menghilangkan otomatis) pesan "Pengaturan Berhasil Disimpan"
            const noticeBox = document.querySelector(this.selectors.noticeBox);
            if (noticeBox) {
                setTimeout(() => {
                    noticeBox.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    noticeBox.style.opacity = '0';
                    noticeBox.style.transform = 'translateY(-10px)';
                    
                    setTimeout(() => noticeBox.remove(), 500); // Hapus dari DOM setelah animasi selesai
                }, 4000);
            }
        }

        /* ==========================================================================
           SISTEM 3: MESIN AJAX BULK CONVERTER
           ========================================================================== */

        /**
         * Menginisialisasi event listener untuk tombol "Mulai Konversi Massal".
         */
        initBulkConverter() {
            const btnBulk = document.querySelector(this.selectors.btnBulk);
            
            if (!btnBulk) return;

            // Validasi keamanan: Pastikan objek imhiWebPData dari PHP sudah diload
            if (typeof imhiWebPData === 'undefined') {
                console.error('Imhi Optimizer: Data lokalisasi AJAX tidak ditemukan.');
                return;
            }

            btnBulk.addEventListener('click', (e) => {
                e.preventDefault();

                // Konfirmasi user sebelum mengeksekusi proses berat
                if (!confirm('Proses ini akan memindai dan mengkonversi gambar-gambar lama Anda. Pastikan Anda sudah membackup web jika memilih opsi "Hapus File Original". Lanjutkan?')) {
                    return;
                }

                this.startBulkProcess(btnBulk);
            });
        }

        /**
         * Mempersiapkan UI dan meminta daftar ID gambar dari backend.
         * @param {HTMLElement} btnBulk - Elemen tombol trigger
         */
        async startBulkProcess(btnBulk) {
            const progressContainer = document.querySelector(this.selectors.progressContainer);
            const progressBar = document.querySelector(this.selectors.progressBar);
            const statusText = document.querySelector(this.selectors.statusText);

            // 1. Kunci UI agar tidak diganggu user
            this.bulkState.isProcessing = true;
            btnBulk.disabled = true;
            btnBulk.textContent = 'Mempersiapkan data...';
            
            progressContainer.style.display = 'block';
            progressBar.style.width = '0%';
            progressBar.textContent = '0%';
            
            statusText.style.color = 'var(--imhi-text-muted)';
            statusText.textContent = 'Memindai Media Library, harap tunggu...';

            // 2. Lakukan request AJAX untuk mengambil list ID (Fetch API)
            try {
                const formData = new FormData();
                formData.append('action', 'imhi_get_attachments');
                formData.append('nonce', imhiWebPData.nonce);

                const response = await fetch(imhiWebPData.ajax_url, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();

                if (result.success) {
                    // Populate state dengan data dari backend
                    this.bulkState.ids = result.data.ids;
                    this.bulkState.total = this.bulkState.ids.length;
                    this.bulkState.currentIndex = 0;
                    this.bulkState.success = 0;
                    this.bulkState.fail = 0;

                    // Jika media library kosong atau tidak ada JPG/PNG
                    if (this.bulkState.total === 0) {
                        this.finishBulkProcess('Tidak ada gambar JPG/PNG yang perlu dikonversi saat ini.');
                        return;
                    }

                    // Ubah text tombol dan mulai looping proses per-gambar
                    btnBulk.textContent = 'Sedang Memproses... (Jangan tutup halaman)';
                    this.processNextImage();
                } else {
                    // Jika PHP mengembalikan wp_send_json_error
                    this.finishBulkProcess(`Gagal memindai: ${result.data}`, true);
                }
            } catch (error) {
                // Jika terjadi server error 500 atau timeout
                this.finishBulkProcess('Terjadi kesalahan jaringan (Server Error) saat mengambil data.', true);
            }
        }

        /**
         * Fungsi rekursif (berulang) untuk memproses gambar SATU PER SATU.
         * Ini adalah teknik "Chunking" untuk menghindari server down / timeout.
         */
        async processNextImage() {
            // Base Case: Jika semua gambar sudah diproses, hentikan rekursi
            if (this.bulkState.currentIndex >= this.bulkState.total) {
                this.finishBulkProcess(`🎉 Selesai! Berhasil: ${this.bulkState.success} | Gagal/Dilewati: ${this.bulkState.fail}`);
                return;
            }

            // Ambil ID gambar saat ini
            const currentId = this.bulkState.ids[this.bulkState.currentIndex];
            const statusText = document.querySelector(this.selectors.statusText);
            const progressBar = document.querySelector(this.selectors.progressBar);

            statusText.textContent = `Memproses gambar ${this.bulkState.currentIndex + 1} dari ${this.bulkState.total} (Media ID: ${currentId})...`;

            try {
                // Siapkan data request konversi 1 gambar
                const formData = new FormData();
                formData.append('action', 'imhi_process_attachment');
                formData.append('nonce', imhiWebPData.nonce);
                formData.append('id', currentId);

                // Kirim request ke backend
                const response = await fetch(imhiWebPData.ajax_url, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();

                // Catat hasil ke statistik
                if (result.success) {
                    this.bulkState.success++;
                } else {
                    this.bulkState.fail++;
                    console.warn(`Imhi Optimizer: Gagal konversi ID ${currentId} - Detail: ${result.data}`);
                }
            } catch (error) {
                // Tangani jika terjadi error koneksi di tengah jalan
                this.bulkState.fail++;
                console.error(`Imhi Optimizer: Network Error terputus saat memproses ID ${currentId}`);
            }

            // 1. Update Progress Bar UI
            this.bulkState.currentIndex++;
            let percentage = Math.round((this.bulkState.currentIndex / this.bulkState.total) * 100);
            
            if (progressBar) {
                progressBar.style.width = percentage + '%';
                progressBar.textContent = percentage + '%';
            }

            // 2. Panggil dirinya sendiri untuk memproses gambar berikutnya
            this.processNextImage();
        }

        /**
         * Fungsi yang dijalankan saat semua proses selesai atau terjadi error fatal.
         * Membuka kunci UI kembali.
         * * @param {string} message - Pesan akhir untuk ditampilkan
         * @param {boolean} isError - Apakah diakhiri karena error
         */
        finishBulkProcess(message, isError = false) {
            const btnBulk = document.querySelector(this.selectors.btnBulk);
            const statusText = document.querySelector(this.selectors.statusText);
            const progressContainer = document.querySelector(this.selectors.progressContainer);

            // Buka kembali akses UI
            this.bulkState.isProcessing = false;
            
            if (btnBulk) {
                btnBulk.disabled = false;
                btnBulk.textContent = 'Mulai Konversi Massal Sekarang';
            }

            // Set pesan status
            if (statusText) {
                statusText.style.color = isError ? '#dc2626' : 'var(--imhi-success-text)';
                statusText.innerHTML = `<strong>${message}</strong>`;
            }
            
            // Sembunyikan progress bar jika sukses (setelah 5 detik)
            if (!isError && progressContainer) {
                setTimeout(() => {
                    progressContainer.style.display = 'none';
                }, 5000);
            }
        }
    }

    // Inisiasi sistem saat DOM sudah siap sepenuhnya
    new ImhiOptimizerAdmin();
});
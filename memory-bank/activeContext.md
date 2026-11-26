# Active Context

> **Terakhir Diperbarui:** 2026-10-29  
> **Status:** Aktif  
> **Peran Dokumen:** Catatan konteks dinamis mengenai fokus pekerjaan, status terkini, dan panduan kerja aktif.

---

## 1. Fokus Saat Ini (Current Work)
- Pembuatan menu dan fitur "Reccount Stok" pada modul Pengaturan di bawah Migrasi Kode Barang.
- Fitur "Hitung Ulang Riwayat Stok" untuk menghapus dan mencatat ulang baris mutasi `riwayatstokbarang` berdasarkan seluruh transaksi (saldo awal, penerimaan, pemakaian) secara kronologis sesuai tahun anggaran aktif.
- Pembaruan tampilan visual halaman login (`application/views/login.php`) dengan tema modern, floating glassmorphism card di sisi kiri-tengah berlatar gambar `images/bgloginnew.jfif`.
- Backup file login asli tersimpan di `application/views/login_backup.php`.

<!-- UPDATE: Perbarui saat beralih ke tugas teknis baru -->

---

## 2. Perubahan Terbaru (Changelog)
- **2026-11-26:** Pemisahan view dashboard `Home` per hak akses pengguna: logika pengecekan `akseslevel != '1'` dipindahkan ke controller `application/controllers/Home.php`, view `application/views/home.php` difokuskan untuk admin/level non-1, dan view baru `application/views/home_ruangan.php` dibuat khusus untuk pengguna ruangan (`akseslevel == '1'`).
- **2026-10-29:** Penambahan menu "Reccount Stok" di bawah "Migrasi Kode Barang" pada `application/views/template/sidemenu.php` (khusus level admin 9).
- **2026-10-29:** Pembuatan view `application/views/pengaturan/recountstok.php` dengan UI card tools penyesuaian stok, konfirmasi SweetAlert dialog, serta tombol "Hitung Ulang Riwayat Stok".
- **2026-10-29:** Penambahan method `recountstok()` dan endpoint AJAX `hitung_ulang_riwayat_stok()` pada controller `application/controllers/Pengaturan.php`.
- **2026-10-29:** Penambahan fungsi `get_total_riwayat_stok($tahunanggaran)` dan `hitung_ulang_riwayat_stok($tahunanggaran)` pada model `application/models/Pengaturan_model.php` dengan transaksi database terproteksi, kalkulasi kronologis per ruangan & barang, serta batch insert.
- **2026-10-29:** Implementasi ulang halaman login modern di `application/views/login.php` menggunakan background `images/bgloginnew.jfif`. Form login dibuat sebagai card elegan semi-transparan (glassmorphism teal/cyan glow) dengan logo Tut Wuri Handayani, toggle password eye, Google reCAPTCHA, dan responsivitas mobile.
- **2026-10-29:** Backup file login asli ke `application/views/login_backup.php`.
- **2026-10-29:** Konfigurasi `.github/copilot-instructions.md` untuk mengarahkan AI selalu membaca Memory Bank.
- **2026-10-29:** Pembuatan fondasi Memory Bank (`projectbrief.md`, `productContext.md`, `systemPatterns.md`, `techContext.md`).
- **2026-10-29:** Penyusunan panduan kondisional generasi laporan PDF dan konvensi template cetak.
- **2026-10-29:** Penyesuaian aturan framework-agnostic pada dokumen inti.
- **2026-10-29:** Inventarisasi struktur direktori aplikasi dan modul transaksi persediaan barang.
- **2026-10-29:** Dokumentasi pola filter multi-parameter pada controller pelaporan.

<!-- UPDATE: Tambahkan 5-10 catatan progres perubahan terkini -->

---

## 3. Langkah Selanjutnya (Next Steps)
1. Verifikasi kelengkapan seluruh berkas dalam `memory-bank/`.
2. Validasi konsistensi data transaksi persediaan (saldo awal, penerimaan, pemakaian) terhadap kalkulasi kartu stok.
3. Review implementasi library pencetakan dokumen PDF untuk memastikan stabilitas format tata letak cetak.
4. Uji coba fungsionalitas batas waktu penginputan data per ruangan/unit kerja.

---

## 4. Keputusan Aktif & Pertimbangan
- **Isolasi Dokumentasi Laporan:** Panduan pembuatan laporan (`report-generation.md`) dan aturan styling cetak (`template-conventions.md`) dipisahkan menjadi file kondisional agar konteks percakapan tetap efisien dan tidak dimuat saat pengerjaan modul non-laporan.
- **Pendekatan Framework-Agnostic pada Dokumen Inti:** Deskripsi arsitektur dan teknis dibuat netral dan fokus pada konsep desain sistem agar relevan lintas pembaruan teknologi.
- **Validasi Terpusat di Base Controller:** Pengecekan otentikasi login dan batas waktu mutasi diwajibkan melewati controller turunan utama sebelum mengeksekusi logika bisnis.

---

## 5. Pola / Preferensi yang Sedang Berlaku
- Gunakan pola filter parameter URI/query string yang seragam pada modul pelaporan (`ruangan`, `kelompok_barang`, `barang`, `rentang_tanggal`).
- Format respon AJAX wajib konsisten dengan payload status boolean dan deskripsi pesan.
- Setiap dokumen cetak wajib menyertakan blok penandatangan resmi sesuai referensi tabel penandatangan/pengaturan.

---

## 6. Hal Penting yang Harus Diingat Assistant
- **Batas Waktu Penginputan:** Selalu periksa apakah aksi penambahan/pengubahan data transaksi dibatasi oleh aturan `bataswaktuperruangan` atau `pengaturan`.
- **Integritas Stok FIFO:** Perubahan pada penerimaan atau pemakaian barang berdampak langsung pada kalkulasi sisa stok dan histori kartu stok.
- **Windows Path Handling:** Pada environment operasi Windows, perhatikan separator berkas dan path sistem.
- **Jangan Muat Berkas Laporan Jika Bukan Tugas Laporan:** Jangan memanggil atau membaca `report-generation.md` dan `template-conventions.md` kecuali tugas secara spesifik melibatkan pembuatan/modifikasi laporan.

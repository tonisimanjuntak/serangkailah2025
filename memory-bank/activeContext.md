# Active Context

> **Terakhir Diperbarui:** 2026-12-15  
> **Status:** Aktif  
> **Peran Dokumen:** Catatan konteks dinamis mengenai fokus pekerjaan, status terkini, dan panduan kerja aktif.

---

## 1. Fokus Saat Ini (Current Work)
- Penyesuaian tampilan dan format Laporan BA Persediaan (PDF `application/views/laporan/bapersediaan/cetak.php`, Excel `application/views/laporan/bapersediaan/excel.php`, dan controller `application/controllers/Laporan.php` method `bapersediaan_cetak()`): filter item volume `<= 0` sambil mempertahankan kelompok barang, penghapusan kop surat dengan spasi atas `40 mm` di PDF untuk kertas berkop, serta pembaruan judul, paragraf pembuka tanggal terbilang, dan kalimat penutup.
- Perancangan ulang halaman dashboard `Home` untuk user **Admin/Dinas/UPT** (`application/views/home.php`) dan user **Sekolah** (`application/views/home_ruangan.php`) agar lebih informatif, elegan, dan responsif.
- Optimasi query dashboard pada model baru `application/models/Home_model.php` (agregasi langsung dari `penerimaanbarangdetail`, `pengeluaranbarangdetail`, dan `pengeluaranbarangdetail_noterima` untuk menghindari ketergantungan pada view cross-join `v_lap_mutasi`).
- Pembuatan file backup dashboard sebelum perubahan (`Home_backup.php`, `home_backup.php`, `home_ruangan_backup.php`).

<!-- UPDATE: Perbarui saat beralih ke tugas teknis baru -->

---

## 2. Perubahan Terbaru (Changelog)
- **2026-12-15:** Penyesuaian format template Laporan BA Persediaan pada `application/views/laporan/bapersediaan/cetak.php` dan `application/views/laporan/bapersediaan/excel.php`:
  - Menghapus blok kop surat dan menambah margin atas PDF menjadi `40 mm` (`SetMargins(15, 40, 15)`) agar tersedia ruang untuk kertas berkop surat.
  - Mengubah judul menjadi `BERITA ACARA PEMERIKSAAN FISIK PERSEDIAAN` / nama sekolah / `PER <TANGGAL LENGKAP>`.
  - Mengubah deskripsi pembuka menggunakan tanggal terbilang (`terbilang()` & `bulan()` dari `mdata_helper.php`) serta kalimat penutup menjadi `Demikian Berita Acara Pemeriksaan Fisik Persediaan ini kami buat untuk dapat dipergunakan sebagaimana mestinya.`.
- **2026-12-15:** Penyesuaian Laporan BA Persediaan di `application/controllers/Laporan.php` (`bapersediaan_cetak()`): melewati item barang yang memiliki volume `<= 0` agar tidak ditampilkan di PDF (`cetak.php`) maupun Excel (`excel.php`), sementara kelompok barang yang pernah memiliki transaksi pada sekolah/periode tersebut tetap dipertahankan di `$kelompok_list` meskipun subtotalnya `0`.
- **2026-12-12:** Redesign Dashboard Home untuk Admin/Dinas/UPT & Sekolah:
  - Pembuatan backup sebelum modifikasi: `application/controllers/Home_backup.php`, `application/views/home_backup.php`, dan `application/views/home_ruangan_backup.php`.
  - Pembuatan `application/models/Home_model.php` untuk menyediakan ringkasan KPI keuangan & stok FIFO, tren bulanan 12 bulan, komposisi per kelompok barang, top 10 sekolah, riwayat aktivitas admin, kesiapan administrasi sekolah, 6 transaksi terakhir sekolah, dan daftar stok barang sekolah tanpa query lambat `v_lap_mutasi`.
  - Pembaruan `application/controllers/Home.php` untuk memuat `Home_model` dan menyuplai seluruh data analitik ke view masing-masing hak akses.
  - Desain ulang `application/views/home.php` (Admin/Dinas/UPT) dengan hero banner, quick actions, 8 KPI cards, grafik Chart.js v2.9.3 (tren bulanan & komposisi kelompok), tabel top 10 sekolah, status kontrol periode input, dan timeline aktivitas terbaru.
  - Desain ulang `application/views/home_ruangan.php` (User Sekolah) dengan hero banner status input, quick actions, notifikasi batas waktu input, 4 KPI cards, grafik Chart.js v2.9.3, checklist kesiapan administrasi sekolah (Saldo Awal, TTD Kepala Sekolah, TTD Pengurus Barang), 6 transaksi terakhir, serta DataTable stok persediaan dengan filter status stok.
- **2026-12-12:** Penambahan Laporan BA Persediaan (Berita Acara Persediaan):
  - Penambahan query `get_bapersediaan($tahunanggaran, $kdruangan, $tglpersediaan)` di `application/models/Laporan_model.php` yang menghitung `SUM(qty)` dari `riwayatstokbarang` s/d tanggal persediaan (menampilkan seluruh barang yang pernah bertransaksi termasuk sisa stok `0`) dan mengambil `hargabelisatuan` terakhir s/d tanggal persediaan dari `penerimaanbarangdetail`.
  - Penambahan method `bapersediaan()` dan `bapersediaan_cetak()` di `application/controllers/Laporan.php` dengan penegakan filter sekolah sesuai `akseslevel` sesi dan pengelompokan data per `kdkelompok`.
  - Pembuatan view filter `application/views/laporan/bapersediaan/index.php`, template PDF TCPDF `application/views/laporan/bapersediaan/cetak.php`, dan ekspor Excel `application/views/laporan/bapersediaan/excel.php`.
  - Penambahan item menu `Laporan BA Persediaan` pada `application/views/template/sidemenu.php`.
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

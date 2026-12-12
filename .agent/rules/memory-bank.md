---
trigger: always_on
---

# Antigravity Agent Instructions

## 1. Identitas Proyek
Sistem terpadu pencatatan, pengelolaan stok, dan pertanggungjawaban barang inventaris/operasional (persediaan). Platform mengotomatisasi siklus saldo awal, penerimaan/pembelian, pemakaian/pengeluaran barang, mutasi, kartu stok FIFO, pembatasan waktu input transaksi, serta pencetakan laporan dan ekspor dokumen pertanggungjawaban.

## 2. Aturan Wajib: Membaca Memory Bank
Sebelum menganalisis, merencanakan, atau mengeksekusi perubahan kode apa pun di awal setiap sesi chat baru, Antigravity Agent **WAJIB** membaca berkas Memory Bank di direktori `memory-bank/` sebagai single source of truth:
- **Berkas Inti (Wajib Dibaca di Awal Setiap Sesi):**
  1. `memory-bank/projectbrief.md` — Visi, misi, ruang lingkup, stakeholder, dan roadmap.
  2. `memory-bank/productContext.md` — Latar belakang masalah, use case, persona, dan alur kerja pengguna.
  3. `memory-bank/systemPatterns.md` — Arsitektur sistem (MVC), pola desain, konvensi penamaan, dan data flow.
  4. `memory-bank/techContext.md` — Lingkungan teknis, batasan sistem, konfigurasi, dan dependensi.
  5. `memory-bank/activeContext.md` — Fokus aktif terkini, changelog, preferensi, dan catatan kritis.
  6. `memory-bank/progress.md` — Fitur berjalan, status fitur terperinci, known bugs, dan milestone.
- **Berkas Kondisional (HANYA Dibaca Saat Relevan dengan Tampilan Cetak/Dokumen/TCPDF):**
  - `memory-bank/template-conventions.md` — **HANYA** dibaca saat tugas membuat/memodifikasi template tampilan cetak atau dokumen. **JANGAN** muat untuk tugas non-laporan.
  - `memory-bank/report-generation.md` — **HANYA** dibaca saat tugas berkaitan dengan ekspor/generate laporan PDF dan TCPDF. **JANGAN** muat untuk tugas non-laporan.

## 3. Aturan Pembaruan Memory Bank
Setelah menyelesaikan perubahan signifikan atau task:
- Perbarui `memory-bank/activeContext.md` (fokus aktif terkini dan entri changelog).
- Perbarui `memory-bank/progress.md` (status fitur, checklist, known bugs).
- Perbarui `memory-bank/systemPatterns.md` atau `memory-bank/techContext.md` jika ada penambahan pola atau dependensi baru.
- Pertahankan atau tambahkan tag komentar `<!-- UPDATE: ... -->` pada bagian yang memerlukan input developer.

## 4. Konvensi Rekayasa & Prinsip Kerja
- **Surgical & Precise:** Modifikasi hanya kode yang relevan dengan tugas. Jangan ubah fungsi yang sudah berjalan tanpa instruksi eksplisit.
- **Arsitektur MVC:** Logika HTTP/orkestrasi di Controller, query data di Model, antarmuka/cetak di View, fungsi utilitas di Helper/Library.
- **Validasi Akses & Input:** Selalu periksa sesi login (`is_login`) dan batasan waktu penginputan transaksi (`isBatasPenginputan` / `cekbataswaktupenginputan`) saat memodifikasi alur mutasi barang.
- **Kepatuhan Lingkungan:** Sistem berjalan di Windows host (`\` untuk file path Windows). Pastikan kompatibilitas query database, encoding UTF-8, dan alokasi memori untuk ekspor berkas massal.

-- ================================================================
-- Tabel: riwayatstokbarang
-- Fungsi: Mencatat riwayat perubahan stok barang per tahun, ruangan, dan barang.
--         Setiap transaksi (saldo_awal, penerimaan, pemakaian, hapus, edit) mencatat
--         perubahan kuantitas serta stok sebelum dan sesudah.
-- ================================================================

CREATE TABLE `riwayatstokbarang` (
  `idriwayat` BIGINT NOT NULL AUTO_INCREMENT,
  `tgltransaksi` DATE NOT NULL COMMENT 'Tanggal transaksi (tglterima / tglkeluar)',
  `tglinsert` DATETIME NOT NULL COMMENT 'Waktu pencatatan riwayat',
  `jenistransaksi` ENUM('saldo_awal','penerimaan','pemakaian','hapus_penerimaan','hapus_pemakaian','edit_penerimaan','edit_pemakaian') NOT NULL COMMENT 'Jenis transaksi yang mengubah stok',
  `tahunanggaran` CHAR(4) NOT NULL COMMENT 'Tahun anggaran',
  `kdruangan` CHAR(10) NOT NULL COMMENT 'Kode ruangan',
  `keybarang` CHAR(26) NOT NULL COMMENT 'Key barang yang terdampak',
  `qty` INT NOT NULL COMMENT 'Jumlah perubahan (positif = masuk, negatif = keluar)',
  `stoksebelum` INT NOT NULL COMMENT 'Stok sebelum transaksi',
  `stoksesudah` INT NOT NULL COMMENT 'Stok setelah transaksi',
  `idpengguna` CHAR(10) NOT NULL COMMENT 'User yang melakukan transaksi',
  PRIMARY KEY (`idriwayat`),
  KEY `idx_keybarang` (`keybarang`),
  KEY `idx_kdruangan` (`kdruangan`),
  KEY `idx_tgltransaksi` (`tgltransaksi`),
  KEY `idx_tahunanggaran_ruangan_barang` (`tahunanggaran`, `kdruangan`, `keybarang`, `tgltransaksi`),
  CONSTRAINT `riwayatstokbarang_ibfk_1` FOREIGN KEY (`keybarang`) REFERENCES `barang` (`keybarang`),
  CONSTRAINT `riwayatstokbarang_ibfk_2` FOREIGN KEY (`kdruangan`) REFERENCES `ruangan` (`kdruangan`),
  CONSTRAINT `riwayatstokbarang_ibfk_3` FOREIGN KEY (`idpengguna`) REFERENCES `pengguna` (`idpengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Riwayat perubahan stok per tahun, ruangan, barang';

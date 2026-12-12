<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {

    /**
     * Ringkasan statistik global untuk Admin / Dinas / UPT.
     */
    public function get_admin_summary($tahunanggaran, $kdupt = '')
    {
        $hasUpt = !empty($kdupt);

        if ($hasUpt) {
            $jumlahupt = 1;
            $jumlahsekolah = (int) $this->db->query(
                "SELECT COUNT(*) AS jml FROM ruangan WHERE statusaktif = '1' AND kdupt = ?",
                array($kdupt)
            )->row()->jml;
            $jumlahpengguna = (int) $this->db->query(
                "SELECT COUNT(*) AS jml
                 FROM pengguna p
                 LEFT JOIN ruangan r ON r.kdruangan = p.kdruangan
                 WHERE p.akseslevel <> '9' AND p.statusaktif = '1'
                   AND (p.kdupt = ? OR r.kdupt = ?)",
                array($kdupt, $kdupt)
            )->row()->jml;
        } else {
            $jumlahupt = (int) $this->db->query("SELECT COUNT(*) AS jml FROM upt")->row()->jml;
            $jumlahsekolah = (int) $this->db->query(
                "SELECT COUNT(*) AS jml FROM ruangan WHERE statusaktif = '1'"
            )->row()->jml;
            $jumlahpengguna = (int) $this->db->query(
                "SELECT COUNT(*) AS jml FROM pengguna WHERE akseslevel <> '9' AND statusaktif = '1'"
            )->row()->jml;
        }

        $jumlahbarang = (int) $this->db->query(
            "SELECT COUNT(*) AS jml FROM barang WHERE tahunanggaran = ?",
            array($tahunanggaran)
        )->row()->jml;

        $joinRuangan = $hasUpt ? " JOIN ruangan r ON r.kdruangan = pb.kdruangan " : "";
        $whereUptPb  = $hasUpt ? " AND r.kdupt = ? " : "";

        $paramsPb = $hasUpt ? array($tahunanggaran, $kdupt) : array($tahunanggaran);

        $rowPenerimaan = $this->db->query(
            "SELECT
                SUM(CASE WHEN pb.jenispenerimaan = 'Saldo Awal' THEN 1 ELSE 0 END) AS trx_saldoawal,
                COALESCE(SUM(CASE WHEN pb.jenispenerimaan = 'Saldo Awal' THEN pb.totalbeli ELSE 0 END), 0) AS nilai_saldoawal,
                SUM(CASE WHEN pb.jenispenerimaan = 'Penerimaan' THEN 1 ELSE 0 END) AS trx_pembelian,
                COALESCE(SUM(CASE WHEN pb.jenispenerimaan = 'Penerimaan' THEN pb.totalbeli ELSE 0 END), 0) AS nilai_pembelian,
                COUNT(DISTINCT pb.kdruangan) AS sekolah_input_masuk
             FROM penerimaanbarang pb
             {$joinRuangan}
             WHERE pb.tahunanggaran = ? {$whereUptPb}",
            $paramsPb
        )->row();

        $joinRuanganKel = $hasUpt ? " JOIN ruangan r ON r.kdruangan = pk.kdruangan " : "";
        $whereUptPk     = $hasUpt ? " AND r.kdupt = ? " : "";

        $rowPemakaian = $this->db->query(
            "SELECT
                COUNT(DISTINCT pk.nokeluar) AS trx_pemakaian,
                COUNT(DISTINCT pk.kdruangan) AS sekolah_input_keluar,
                COALESCE(SUM(pdn.qtykeluar * pdn.hargabelisatuan), 0) AS nilai_pemakaian,
                COALESCE(SUM(pdn.qtykeluar), 0) AS qty_pemakaian
             FROM pengeluaranbarang pk
             {$joinRuanganKel}
             LEFT JOIN pengeluaranbarangdetail_noterima pdn ON pdn.nokeluar = pk.nokeluar
             WHERE pk.tahunanggaran = ? {$whereUptPk}",
            $paramsPb
        )->row();

        $rowStok = $this->db->query(
            "SELECT
                COALESCE(SUM(pbd.stokbarang), 0) AS total_unit_sisa,
                COALESCE(SUM(pbd.stokbarang * pbd.hargabelisatuan), 0) AS nilai_sisa_stok,
                COUNT(DISTINCT CASE WHEN pbd.stokbarang > 0 THEN pbd.keybarang END) AS jenis_barang_tersedia
             FROM penerimaanbarangdetail pbd
             JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
             {$joinRuangan}
             WHERE pb.tahunanggaran = ? {$whereUptPb}",
            $paramsPb
        )->row();

        $sekolahAktifTransaksi = (int) $this->db->query(
            "SELECT COUNT(*) AS jml FROM (
                SELECT pb.kdruangan FROM penerimaanbarang pb {$joinRuangan} WHERE pb.tahunanggaran = ? {$whereUptPb}
                UNION
                SELECT pk.kdruangan FROM pengeluaranbarang pk {$joinRuanganKel} WHERE pk.tahunanggaran = ? {$whereUptPk}
             ) t",
            $hasUpt ? array($tahunanggaran, $kdupt, $tahunanggaran, $kdupt) : array($tahunanggaran, $tahunanggaran)
        )->row()->jml;

        $jumlahBatasKhusus = (int) $this->db->query(
            $hasUpt
                ? "SELECT COUNT(*) AS jml FROM bataswaktuperruangan b JOIN ruangan r ON r.kdruangan = b.kdruangan WHERE r.kdupt = ?"
                : "SELECT COUNT(*) AS jml FROM bataswaktuperruangan",
            $hasUpt ? array($kdupt) : array()
        )->row()->jml;

        return array(
            'jumlahupt'               => $jumlahupt,
            'jumlahsekolah'           => $jumlahsekolah,
            'jumlahpengguna'          => $jumlahpengguna,
            'jumlahbarang'            => $jumlahbarang,
            'trx_saldoawal'           => (int) ($rowPenerimaan->trx_saldoawal ?? 0),
            'nilai_saldoawal'         => (float) ($rowPenerimaan->nilai_saldoawal ?? 0),
            'trx_pembelian'           => (int) ($rowPenerimaan->trx_pembelian ?? 0),
            'nilai_pembelian'         => (float) ($rowPenerimaan->nilai_pembelian ?? 0),
            'trx_pemakaian'           => (int) ($rowPemakaian->trx_pemakaian ?? 0),
            'nilai_pemakaian'         => (float) ($rowPemakaian->nilai_pemakaian ?? 0),
            'total_unit_sisa'         => (int) ($rowStok->total_unit_sisa ?? 0),
            'nilai_sisa_stok'         => (float) ($rowStok->nilai_sisa_stok ?? 0),
            'jenis_barang_tersedia'   => (int) ($rowStok->jenis_barang_tersedia ?? 0),
            'sekolah_aktif_transaksi' => $sekolahAktifTransaksi,
            'jumlah_batas_khusus'     => $jumlahBatasKhusus,
        );
    }

    /**
     * Tren bulanan pembelian dan pemakaian (Jan - Des) untuk grafik.
     */
    public function get_monthly_trend($tahunanggaran, $kdruangan = '', $kdupt = '')
    {
        $pembelian = array_fill(1, 12, 0.0);
        $pemakaian = array_fill(1, 12, 0.0);

        $wherePb = " pb.tahunanggaran = ? AND pb.jenispenerimaan = 'Penerimaan' ";
        $paramsPb = array($tahunanggaran);
        $joinPb = "";

        if (!empty($kdruangan)) {
            $wherePb .= " AND pb.kdruangan = ? ";
            $paramsPb[] = $kdruangan;
        } elseif (!empty($kdupt)) {
            $joinPb = " JOIN ruangan r ON r.kdruangan = pb.kdruangan ";
            $wherePb .= " AND r.kdupt = ? ";
            $paramsPb[] = $kdupt;
        }

        $rsPb = $this->db->query(
            "SELECT MONTH(pb.tglterima) AS bulan, COALESCE(SUM(pb.totalbeli), 0) AS total
             FROM penerimaanbarang pb
             {$joinPb}
             WHERE {$wherePb}
             GROUP BY MONTH(pb.tglterima)",
            $paramsPb
        );
        foreach ($rsPb->result() as $row) {
            $b = (int) $row->bulan;
            if ($b >= 1 && $b <= 12) {
                $pembelian[$b] = (float) $row->total;
            }
        }

        $wherePk = " pk.tahunanggaran = ? ";
        $paramsPk = array($tahunanggaran);
        $joinPk = "";

        if (!empty($kdruangan)) {
            $wherePk .= " AND pk.kdruangan = ? ";
            $paramsPk[] = $kdruangan;
        } elseif (!empty($kdupt)) {
            $joinPk = " JOIN ruangan r ON r.kdruangan = pk.kdruangan ";
            $wherePk .= " AND r.kdupt = ? ";
            $paramsPk[] = $kdupt;
        }

        $rsPk = $this->db->query(
            "SELECT MONTH(pk.tglkeluar) AS bulan, COALESCE(SUM(pdn.qtykeluar * pdn.hargabelisatuan), 0) AS total
             FROM pengeluaranbarang pk
             {$joinPk}
             JOIN pengeluaranbarangdetail_noterima pdn ON pdn.nokeluar = pk.nokeluar
             WHERE {$wherePk}
             GROUP BY MONTH(pk.tglkeluar)",
            $paramsPk
        );
        foreach ($rsPk->result() as $row) {
            $b = (int) $row->bulan;
            if ($b >= 1 && $b <= 12) {
                $pemakaian[$b] = (float) $row->total;
            }
        }

        return array(
            'labels'    => array('Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'),
            'pembelian' => array_values($pembelian),
            'pemakaian' => array_values($pemakaian),
        );
    }

    /**
     * Komposisi nilai perolehan & sisa stok per kelompok barang (Top 6 + Lainnya).
     */
    public function get_kelompok_breakdown($tahunanggaran, $kdruangan = '', $kdupt = '')
    {
        $where = " pb.tahunanggaran = ? ";
        $params = array($tahunanggaran);
        $joinRuangan = "";

        if (!empty($kdruangan)) {
            $where .= " AND pb.kdruangan = ? ";
            $params[] = $kdruangan;
        } elseif (!empty($kdupt)) {
            $joinRuangan = " JOIN ruangan r ON r.kdruangan = pb.kdruangan ";
            $where .= " AND r.kdupt = ? ";
            $params[] = $kdupt;
        }

        $rows = $this->db->query(
            "SELECT
                COALESCE(kb.namakelompok, 'Tanpa Kelompok') AS namakelompok,
                COALESCE(SUM(pbd.qtyterima * pbd.hargabelisatuan), 0) AS nilai_masuk,
                COALESCE(SUM(pbd.stokbarang * pbd.hargabelisatuan), 0) AS nilai_sisa
             FROM penerimaanbarangdetail pbd
             JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
             {$joinRuangan}
             JOIN barang b ON b.keybarang = pbd.keybarang
             LEFT JOIN kelompokbarang kb ON kb.kdkelompok = b.kdkelompok
             WHERE {$where}
             GROUP BY COALESCE(kb.namakelompok, 'Tanpa Kelompok')
             HAVING nilai_masuk > 0
             ORDER BY nilai_masuk DESC",
            $params
        )->result();

        $labels = array();
        $values = array();
        $sisaValues = array();
        $lainnyaMasuk = 0.0;
        $lainnyaSisa  = 0.0;

        foreach ($rows as $idx => $r) {
            if ($idx < 6) {
                $labels[] = $r->namakelompok;
                $values[] = (float) $r->nilai_masuk;
                $sisaValues[] = (float) $r->nilai_sisa;
            } else {
                $lainnyaMasuk += (float) $r->nilai_masuk;
                $lainnyaSisa  += (float) $r->nilai_sisa;
            }
        }

        if ($lainnyaMasuk > 0) {
            $labels[] = 'Lainnya';
            $values[] = $lainnyaMasuk;
            $sisaValues[] = $lainnyaSisa;
        }

        return array(
            'labels'      => $labels,
            'nilai_masuk' => $values,
            'nilai_sisa'  => $sisaValues,
        );
    }

    /**
     * Top 6 sekolah dengan nilai transaksi terbesar pada tahun anggaran aktif.
     */
    public function get_top_sekolah($tahunanggaran, $kdupt = '', $limit = 6)
    {
        $hasUpt = !empty($kdupt);
        $whereUpt = $hasUpt ? " AND r.kdupt = ? " : "";
        $params = $hasUpt ? array($tahunanggaran, $kdupt, (int) $limit) : array($tahunanggaran, (int) $limit);

        return $this->db->query(
            "SELECT
                r.kdruangan,
                r.namaruangan,
                COALESCE(u.namaupt, '-') AS namaupt,
                COUNT(pb.noterima) AS jml_transaksi,
                COALESCE(SUM(CASE WHEN pb.jenispenerimaan = 'Saldo Awal' THEN pb.totalbeli ELSE 0 END), 0) AS total_saldoawal,
                COALESCE(SUM(CASE WHEN pb.jenispenerimaan = 'Penerimaan' THEN pb.totalbeli ELSE 0 END), 0) AS total_pembelian,
                COALESCE(SUM(pb.totalbeli), 0) AS total_nilai
             FROM penerimaanbarang pb
             JOIN ruangan r ON r.kdruangan = pb.kdruangan
             LEFT JOIN upt u ON u.kdupt = r.kdupt
             WHERE pb.tahunanggaran = ? {$whereUpt}
             GROUP BY r.kdruangan, r.namaruangan, u.namaupt
             ORDER BY total_nilai DESC
             LIMIT ?",
            $params
        )->result();
    }

    /**
     * Aktivitas pengguna terbaru (untuk admin/UPT/Dinas).
     */
    public function get_recent_activities($limit = 12)
    {
        return $this->db->query(
            "SELECT id, deskripsi, idpengguna, namapengguna, inserted_date, namatabel, namafunction
             FROM riwayataktifitas
             ORDER BY inserted_date DESC
             LIMIT ?",
            array((int) $limit)
        )->result();
    }

    /**
     * Informasi detail ruangan/sekolah beserta nama UPT.
     */
    public function get_sekolah_info($kdruangan)
    {
        return $this->db->query(
            "SELECT r.*, COALESCE(u.namaupt, '-') AS namaupt
             FROM ruangan r
             LEFT JOIN upt u ON u.kdupt = r.kdupt
             WHERE r.kdruangan = ?",
            array($kdruangan)
        )->row();
    }

    /**
     * Ringkasan KPI untuk satu sekolah (akseslevel == '1').
     */
    public function get_sekolah_summary($tahunanggaran, $kdruangan)
    {
        $rowMasuk = $this->db->query(
            "SELECT
                SUM(CASE WHEN jenispenerimaan = 'Saldo Awal' THEN 1 ELSE 0 END) AS jml_saldoawal,
                COALESCE(SUM(CASE WHEN jenispenerimaan = 'Saldo Awal' THEN totalbeli ELSE 0 END), 0) AS nilai_saldoawal,
                SUM(CASE WHEN jenispenerimaan = 'Penerimaan' THEN 1 ELSE 0 END) AS jml_pembelian,
                COALESCE(SUM(CASE WHEN jenispenerimaan = 'Penerimaan' THEN totalbeli ELSE 0 END), 0) AS nilai_pembelian
             FROM penerimaanbarang
             WHERE tahunanggaran = ? AND kdruangan = ?",
            array($tahunanggaran, $kdruangan)
        )->row();

        $rowKeluar = $this->db->query(
            "SELECT
                COUNT(DISTINCT pk.nokeluar) AS jml_pemakaian,
                COALESCE(SUM(pdn.qtykeluar * pdn.hargabelisatuan), 0) AS nilai_pemakaian,
                COALESCE(SUM(pdn.qtykeluar), 0) AS qty_pemakaian
             FROM pengeluaranbarang pk
             LEFT JOIN pengeluaranbarangdetail_noterima pdn ON pdn.nokeluar = pk.nokeluar
             WHERE pk.tahunanggaran = ? AND pk.kdruangan = ?",
            array($tahunanggaran, $kdruangan)
        )->row();

        $rowStok = $this->db->query(
            "SELECT
                COALESCE(SUM(pbd.stokbarang), 0) AS total_unit_sisa,
                COALESCE(SUM(pbd.stokbarang * pbd.hargabelisatuan), 0) AS nilai_sisa_stok,
                COUNT(DISTINCT pbd.keybarang) AS total_jenis_barang,
                COUNT(DISTINCT CASE WHEN pbd.stokbarang > 0 THEN pbd.keybarang END) AS jenis_barang_tersedia
             FROM penerimaanbarangdetail pbd
             JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
             WHERE pb.tahunanggaran = ? AND pb.kdruangan = ?",
            array($tahunanggaran, $kdruangan)
        )->row();

        $rowTtd = $this->db->query(
            "SELECT
                SUM(CASE WHEN kdttd = 'KS' AND statusaktif = '1' THEN 1 ELSE 0 END) AS ttd_ks,
                SUM(CASE WHEN kdttd = 'PB' AND statusaktif = '1' THEN 1 ELSE 0 END) AS ttd_pb
             FROM penandatangan
             WHERE kdruangan = ?",
            array($kdruangan)
        )->row();

        return array(
            'jml_saldoawal'         => (int) ($rowMasuk->jml_saldoawal ?? 0),
            'nilai_saldoawal'       => (float) ($rowMasuk->nilai_saldoawal ?? 0),
            'jml_pembelian'         => (int) ($rowMasuk->jml_pembelian ?? 0),
            'nilai_pembelian'       => (float) ($rowMasuk->nilai_pembelian ?? 0),
            'jml_pemakaian'         => (int) ($rowKeluar->jml_pemakaian ?? 0),
            'nilai_pemakaian'       => (float) ($rowKeluar->nilai_pemakaian ?? 0),
            'qty_pemakaian'         => (int) ($rowKeluar->qty_pemakaian ?? 0),
            'total_unit_sisa'       => (int) ($rowStok->total_unit_sisa ?? 0),
            'nilai_sisa_stok'       => (float) ($rowStok->nilai_sisa_stok ?? 0),
            'total_jenis_barang'    => (int) ($rowStok->total_jenis_barang ?? 0),
            'jenis_barang_tersedia' => (int) ($rowStok->jenis_barang_tersedia ?? 0),
            'has_ttd_ks'            => ((int) ($rowTtd->ttd_ks ?? 0)) > 0,
            'has_ttd_pb'            => ((int) ($rowTtd->ttd_pb ?? 0)) > 0,
        );
    }

    /**
     * Daftar stok persediaan sekolah berbasis agregasi langsung (cepat & akurat FIFO).
     */
    public function get_stok_sekolah($tahunanggaran, $kdruangan)
    {
        $sql = "
            SELECT
                b.keybarang,
                b.kdbarang,
                b.namabarang,
                b.satuan,
                COALESCE(kb.namakelompok, 'Tanpa Kelompok') AS namakelompok,
                masuk.qty_saldoawal,
                masuk.qty_pembelian,
                COALESCE(keluar.qty_keluar, 0) AS qty_pemakaian,
                masuk.sisa_stok,
                ROUND(masuk.nilai_masuk / NULLIF(masuk.qty_masuk, 0), 0) AS harga_rata,
                masuk.nilai_sisa
            FROM (
                SELECT
                    pbd.keybarang,
                    SUM(CASE WHEN pb.jenispenerimaan = 'Saldo Awal' THEN pbd.qtyterima ELSE 0 END) AS qty_saldoawal,
                    SUM(CASE WHEN pb.jenispenerimaan = 'Penerimaan' THEN pbd.qtyterima ELSE 0 END) AS qty_pembelian,
                    SUM(pbd.qtyterima) AS qty_masuk,
                    SUM(pbd.stokbarang) AS sisa_stok,
                    SUM(pbd.qtyterima * pbd.hargabelisatuan) AS nilai_masuk,
                    SUM(pbd.stokbarang * pbd.hargabelisatuan) AS nilai_sisa
                FROM penerimaanbarangdetail pbd
                JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
                WHERE pb.tahunanggaran = ?
                  AND pb.kdruangan = ?
                GROUP BY pbd.keybarang
            ) masuk
            LEFT JOIN (
                SELECT
                    pkd.keybarang,
                    SUM(pkd.qtykeluar) AS qty_keluar
                FROM pengeluaranbarangdetail pkd
                JOIN pengeluaranbarang pk ON pk.nokeluar = pkd.nokeluar
                WHERE pk.tahunanggaran = ?
                  AND pk.kdruangan = ?
                GROUP BY pkd.keybarang
            ) keluar ON keluar.keybarang = masuk.keybarang
            JOIN barang b ON b.keybarang = masuk.keybarang
            LEFT JOIN kelompokbarang kb ON kb.kdkelompok = b.kdkelompok
            ORDER BY b.kdkelompok ASC, b.namabarang ASC
        ";

        return $this->db->query($sql, array($tahunanggaran, $kdruangan, $tahunanggaran, $kdruangan))->result();
    }

    /**
     * 6 transaksi terakhir milik sekolah (gabungan penerimaan dan pemakaian).
     */
    public function get_recent_transactions_sekolah($tahunanggaran, $kdruangan, $limit = 6)
    {
        $sql = "
            SELECT * FROM (
                SELECT
                    pb.noterima AS nomor,
                    pb.tglterima AS tanggal,
                    pb.uraian,
                    pb.jenispenerimaan AS jenis,
                    COALESCE(pb.totalbeli, 0) AS nilai,
                    pb.tglinsert
                FROM penerimaanbarang pb
                WHERE pb.tahunanggaran = ? AND pb.kdruangan = ?
                UNION ALL
                SELECT
                    pk.nokeluar AS nomor,
                    pk.tglkeluar AS tanggal,
                    pk.uraian,
                    'Pemakaian' AS jenis,
                    COALESCE((
                        SELECT SUM(pdn.qtykeluar * pdn.hargabelisatuan)
                        FROM pengeluaranbarangdetail_noterima pdn
                        WHERE pdn.nokeluar = pk.nokeluar
                    ), 0) AS nilai,
                    pk.tglinsert
                FROM pengeluaranbarang pk
                WHERE pk.tahunanggaran = ? AND pk.kdruangan = ?
            ) trx
            ORDER BY trx.tanggal DESC, trx.tglinsert DESC
            LIMIT ?
        ";

        return $this->db->query($sql, array($tahunanggaran, $kdruangan, $tahunanggaran, $kdruangan, (int) $limit))->result();
    }

}

/* End of file Home_model.php */
/* Location: ./application/models/Home_model.php */

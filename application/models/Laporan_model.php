<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_model extends CI_Model
{

    public function get_laporanstokfifo($where)
    {
        return $this->db->query("select * from v_penerimaanbarangdetail " . $where . " order by namabarang asc, tglterima asc, noterima asc");
    }

    public function get_laporanpembelian($where)
    {
        return $this->db->query("select * from v_penerimaanbarangdetail " . $where . " order by tglterima asc, noterima asc, namabarang asc");
    }

    public function get_laporanpemakaian($where)
    {
        return $this->db->query("select * from v_pengeluaranbarangdetail " . $where . " order by tglkeluar asc, nokeluar asc, namabarang asc");
    }

    public function get_daftarmutasipersediaan($where)
    {
        return $this->db->query("select * from v_lap_mutasi " . $where . " order by kdkelompok asc, namabarang asc");
    }

    public function get_daftarmutasipersediaan_fifo($where, $kdruangan, $kdupt)
    {
        if ($kdruangan!='-') {
            
            return $this->db->query("SELECT keybarang, hargabelisatuan, kdruangan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, namaruangan, kdupt, namaupt
                FROM v_penerimaanbarangdetail_all
                " . $where . "
                GROUP BY keybarang, hargabelisatuan, kdruangan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, namaruangan, kdupt, namaupt
                ORDER BY kdkelompok ASC, namabarang ASC");

        }else{
            if ($kdupt!='') {
                
                return $this->db->query("SELECT keybarang, hargabelisatuan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, kdupt
                    FROM v_penerimaanbarangdetail_all
                    " . $where . "
                    GROUP BY keybarang, hargabelisatuan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, kdupt
                    ORDER BY kdkelompok ASC, namabarang ASC");

            }else{

                // echo "SELECT keybarang, hargabelisatuan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`
                //     FROM v_penerimaanbarangdetail_all
                //     " . $where . "
                //     GROUP BY keybarang, hargabelisatuan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`
                //     ORDER BY kdkelompok ASC, namabarang ASC";
                // exit();

                return $this->db->query("SELECT keybarang, hargabelisatuan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, kdupt, namaupt
                    FROM v_penerimaanbarangdetail_all
                    " . $where . "
                    GROUP BY keybarang, hargabelisatuan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, kdupt, namaupt
                    ORDER BY namaupt ASC, kdkelompok ASC, namabarang ASC");

            }
        }
        
    }

    /**
     * Ambil data Berita Acara Persediaan dari tabel riwayatstokbarang per tanggal persediaan dan sekolah.
     */
    public function get_bapersediaan($tahunanggaran, $kdruangan, $tglpersediaan)
    {
        $sql = "
            SELECT
                b.keybarang,
                b.kdbarang,
                b.namabarang,
                b.satuan,
                COALESCE(b.kdkelompok, '-') AS kdkelompok,
                COALESCE(kb.namakelompok, 'TANPA KELOMPOK') AS namakelompok,
                stok.volume,
                COALESCE(
                    (
                        SELECT pbd.hargabelisatuan
                        FROM penerimaanbarangdetail pbd
                        JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
                        WHERE pb.tahunanggaran = ?
                          AND pb.kdruangan = ?
                          AND pbd.keybarang = b.keybarang
                          AND pb.tglterima <= ?
                        ORDER BY pb.tglterima DESC, pb.noterima DESC
                        LIMIT 1
                    ),
                    (
                        SELECT pbd2.hargabelisatuan
                        FROM penerimaanbarangdetail pbd2
                        JOIN penerimaanbarang pb2 ON pb2.noterima = pbd2.noterima
                        WHERE pb2.tahunanggaran = ?
                          AND pb2.kdruangan = ?
                          AND pbd2.keybarang = b.keybarang
                        ORDER BY pb2.tglterima DESC, pb2.noterima DESC
                        LIMIT 1
                    ),
                    0
                ) AS hargasatuan
            FROM (
                SELECT
                    r.keybarang,
                    SUM(r.qty) AS volume
                FROM riwayatstokbarang r
                WHERE r.tahunanggaran = ?
                  AND r.kdruangan = ?
                  AND r.tgltransaksi <= ?
                GROUP BY r.keybarang
            ) stok
            JOIN barang b ON b.keybarang = stok.keybarang
            LEFT JOIN kelompokbarang kb ON kb.kdkelompok = b.kdkelompok
            ORDER BY COALESCE(b.kdkelompok, '-') ASC, b.namabarang ASC
        ";

        return $this->db->query($sql, array(
            $tahunanggaran, $kdruangan, $tglpersediaan,
            $tahunanggaran, $kdruangan,
            $tahunanggaran, $kdruangan, $tglpersediaan
        ));
    }

}

/* End of file Laporan_model.php */
/* Location: ./application/models/Laporan_model.php */

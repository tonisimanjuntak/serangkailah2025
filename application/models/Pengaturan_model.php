<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengaturan_model extends CI_Model
{

    public function update($data)
    {
        return $this->db->update('pengaturan', $data);
    }

    public function progress_migrasi($tahunanggaran, $kdruangan, $keybarangasal, $keybarangtujuan, $namabarangasal, $namabarangtujuan)
    {
        $this->db->trans_begin();

        $kdupt = $this->session->userdata('kdupt');
        if (!empty($kdruangan)) {
            $kdupt = null;
        }

        $datariwayat = array(
            'tglmigrasi'       => date('Y-m-d H:i:s'),
            'kdruangan'        => $kdruangan,
            'kdupt'            => $kdupt,
            'keybarangasal'    => $keybarangasal,
            'namabarangasal'   => $namabarangasal,
            'keybarangtujuan'  => $keybarangtujuan,
            'namabarangtujuan' => $namabarangtujuan,
            'tahunanggaran'    => $tahunanggaran,
            'idpengguna'       => $this->session->userdata('idpengguna'),
        );

        $this->db->insert("migrasibarang", $datariwayat);

        $andWhere = "";

        if (!empty($kdruangan)) {
            $andWhere = " and ruangan.kdruangan='$kdruangan'";
        } else {
            if ($this->session->userdata('akseslevel') == '2') {
                $andWhere = " and ruangan.kdupt='$kdupt'";
            }
        }

        $this->db->query("update pengeluaranbarangdetail_noterima set keybarang='$keybarangtujuan' where keybarang='$keybarangasal' and nokeluar in
                            (select nokeluar from pengeluaranbarang
                                join ruangan on pengeluaranbarang.kdruangan=ruangan.kdruangan where tahunanggaran='$tahunanggaran' " . $andWhere . " )
            ");

        $this->db->query("update pengeluaranbarangdetail set keybarang='$keybarangtujuan' where keybarang='$keybarangasal' and nokeluar in
                            (select nokeluar from pengeluaranbarang
                                join ruangan on pengeluaranbarang.kdruangan=ruangan.kdruangan where tahunanggaran='$tahunanggaran' " . $andWhere . " )
            ");

        $this->db->query("update penerimaanbarangdetail set keybarang='$keybarangtujuan' where keybarang='$keybarangasal' and noterima in
                            (select noterima from penerimaanbarang
                                join ruangan on penerimaanbarang.kdruangan=ruangan.kdruangan  where tahunanggaran='$tahunanggaran' " . $andWhere . " )
            ");

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function updatePengguna($data, $idpengguna)
    {
        $this->db->where('idpengguna', $idpengguna);
        return $this->db->update('pengguna', $data);
    }

    public function simpanbataswaktuperruangan($data)
    {
        try {
            $this->db->trans_begin();
            
            

            $this->db->insert('bataswaktuperruangan', $data);
            $this->App->riwayatAktifitas($data, 'bataswaktuperruangan', 'simpanbataswaktusekolah');

        
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            } else {
                $this->db->trans_commit();
                return true;
            }
        } catch (\Throwable $th) {
            $this->db->trans_rollback();
            return false;
        }
    }

    public function hapusbataswaktuperruangan($kdruangan)
    {
        try {
            $this->db->trans_begin();
            
            $data = $this->db->query("select * from v_bataswaktuperruangan where kdruangan='" . $kdruangan . "'")->row();

            $this->db->where('kdruangan', $kdruangan);
            $this->db->delete('bataswaktuperruangan');

            $this->App->riwayatAktifitas($data, 'bataswaktuperruangan', 'hapusbataswaktusekolah');


            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            } else {
                $this->db->trans_commit();
                return true;
            }
        } catch (\Throwable $th) {
            $this->db->trans_rollback();
            return false;
        }
        
    }

    public function get_total_riwayat_stok($tahunanggaran)
    {
        return $this->db->where('tahunanggaran', $tahunanggaran)->count_all_results('riwayatstokbarang');
    }

    public function hitung_ulang_riwayat_stok($tahunanggaran)
    {
        $idpengguna_session = $this->session->userdata('idpengguna');

        $this->db->trans_begin();

        try {
            // 1. Hapus semua riwayat stok sesuai tahun anggaran
            $this->db->where('tahunanggaran', $tahunanggaran);
            $this->db->delete('riwayatstokbarang');

            // 2. Ambil semua transaksi secara kronologis
            $sql = "
                SELECT * FROM (
                    SELECT 
                        pb.noterima AS idtransaksi,
                        pb.tglterima AS tgltransaksi,
                        COALESCE(pb.tglinsert, pb.tglterima) AS tglinsert,
                        pb.tahunanggaran,
                        pb.kdruangan,
                        COALESCE(u.idpengguna, ?) AS idpengguna,
                        pbd.keybarang,
                        pbd.qtyterima AS qty,
                        CASE 
                            WHEN pb.jenispenerimaan = 'Saldo Awal' THEN 'saldo_awal'
                            ELSE 'penerimaan'
                        END AS jenistransaksi,
                        CASE 
                            WHEN pb.jenispenerimaan = 'Saldo Awal' THEN 1
                            ELSE 2
                        END AS urutan
                    FROM penerimaanbarang pb
                    JOIN penerimaanbarangdetail pbd ON pb.noterima = pbd.noterima
                    JOIN barang b ON pbd.keybarang = b.keybarang
                    JOIN ruangan r ON pb.kdruangan = r.kdruangan
                    LEFT JOIN pengguna u ON pb.idpengguna = u.idpengguna
                    WHERE pb.tahunanggaran = ? AND pbd.qtyterima > 0

                    UNION ALL

                    SELECT 
                        pk.nokeluar AS idtransaksi,
                        pk.tglkeluar AS tgltransaksi,
                        COALESCE(pk.tglinsert, pk.tglkeluar) AS tglinsert,
                        pk.tahunanggaran,
                        pk.kdruangan,
                        COALESCE(u.idpengguna, ?) AS idpengguna,
                        pkd.keybarang,
                        -pkd.qtykeluar AS qty,
                        'pemakaian' AS jenistransaksi,
                        3 AS urutan
                    FROM pengeluaranbarang pk
                    JOIN pengeluaranbarangdetail pkd ON pk.nokeluar = pkd.nokeluar
                    JOIN barang b ON pkd.keybarang = b.keybarang
                    JOIN ruangan r ON pk.kdruangan = r.kdruangan
                    LEFT JOIN pengguna u ON pk.idpengguna = u.idpengguna
                    WHERE pk.tahunanggaran = ? AND pkd.qtykeluar > 0
                ) trx
                ORDER BY 
                    trx.tgltransaksi ASC, 
                    trx.urutan ASC, 
                    trx.tglinsert ASC, 
                    trx.idtransaksi ASC
            ";

            $query = $this->db->query($sql, array($idpengguna_session, $tahunanggaran, $idpengguna_session, $tahunanggaran));
            $transactions = $query->result();

            $running_stock = array();
            $batch_insert = array();
            $total_inserted = 0;

            foreach ($transactions as $row) {
                $group_key = $row->kdruangan . '|' . $row->keybarang;
                if (!isset($running_stock[$group_key])) {
                    $running_stock[$group_key] = 0;
                }

                $stoksebelum = $running_stock[$group_key];
                $stoksesudah = $stoksebelum + (int)$row->qty;
                $running_stock[$group_key] = $stoksesudah;

                $batch_insert[] = array(
                    'tgltransaksi'   => $row->tgltransaksi,
                    'tglinsert'      => !empty($row->tglinsert) ? $row->tglinsert : date('Y-m-d H:i:s'),
                    'jenistransaksi' => $row->jenistransaksi,
                    'tahunanggaran'  => $row->tahunanggaran,
                    'kdruangan'      => $row->kdruangan,
                    'keybarang'      => $row->keybarang,
                    'qty'            => (int)$row->qty,
                    'stoksebelum'    => $stoksebelum,
                    'stoksesudah'    => $stoksesudah,
                    'idpengguna'     => $row->idpengguna
                );

                if (count($batch_insert) >= 500) {
                    $this->db->insert_batch('riwayatstokbarang', $batch_insert);
                    $total_inserted += count($batch_insert);
                    $batch_insert = array();
                }
            }

            if (!empty($batch_insert)) {
                $this->db->insert_batch('riwayatstokbarang', $batch_insert);
                $total_inserted += count($batch_insert);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $err = $this->db->error();
                return array(
                    'success' => false,
                    'message' => 'Gagal menghitung ulang riwayat stok: ' . $err['message']
                );
            } else {
                $this->db->trans_commit();
                return array(
                    'success' => true,
                    'message' => 'Berhasil menghitung ulang riwayat stok (' . $total_inserted . ' baris riwayat dicatat)',
                    'total'   => $total_inserted
                );
            }
        } catch (\Throwable $th) {
            $this->db->trans_rollback();
            return array(
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $th->getMessage()
            );
        }
    }

}

/* End of file Pengaturan_model.php */
/* Location: ./application/models/Pengaturan_model.php */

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
        $paramsScope = array($tahunanggaran);

        if (!empty($kdruangan)) {
            $andWhere = " and ruangan.kdruangan=?";
            $paramsScope[] = $kdruangan;
        } else {
            if ($this->session->userdata('akseslevel') == '2') {
                $andWhere = " and ruangan.kdupt=?";
                $paramsScope[] = $kdupt;
            }
        }

        // Kumpulkan ruangan terdampak sebelum update agar riwayatstokbarang ikut diperbarui
        $affectedRuangan = array();
        $rsRuangan = $this->db->query("
            SELECT DISTINCT kdruangan FROM (
                SELECT pb.kdruangan
                FROM penerimaanbarang pb
                JOIN penerimaanbarangdetail pbd ON pb.noterima = pbd.noterima
                JOIN ruangan ON pb.kdruangan = ruangan.kdruangan
                WHERE pb.tahunanggaran = ? {$andWhere} AND pbd.keybarang IN (?, ?)
                UNION
                SELECT pk.kdruangan
                FROM pengeluaranbarang pk
                JOIN pengeluaranbarangdetail pkd ON pk.nokeluar = pkd.nokeluar
                JOIN ruangan ON pk.kdruangan = ruangan.kdruangan
                WHERE pk.tahunanggaran = ? {$andWhere} AND pkd.keybarang IN (?, ?)
                UNION
                SELECT r.kdruangan
                FROM riwayatstokbarang r
                JOIN ruangan ON r.kdruangan = ruangan.kdruangan
                WHERE r.tahunanggaran = ? {$andWhere} AND r.keybarang IN (?, ?)
            ) t
        ", array_merge(
            $paramsScope, array($keybarangasal, $keybarangtujuan),
            $paramsScope, array($keybarangasal, $keybarangtujuan),
            $paramsScope, array($keybarangasal, $keybarangtujuan)
        ));
        foreach ($rsRuangan->result() as $rRow) {
            $affectedRuangan[] = $rRow->kdruangan;
        }

        // 1. Gabungkan jika ada duplikat (nokeluar, noterima) pada pengeluaranbarangdetail_noterima sebelum update
        $dupPkdn = $this->db->query("
            SELECT a.nokeluar, a.noterima, a.qtykeluar AS qty_asal
            FROM pengeluaranbarangdetail_noterima a
            JOIN pengeluaranbarangdetail_noterima b
              ON a.nokeluar = b.nokeluar AND a.noterima = b.noterima
             AND b.keybarang = ?
            JOIN pengeluaranbarang pk ON pk.nokeluar = a.nokeluar
            JOIN ruangan ON pk.kdruangan = ruangan.kdruangan
            WHERE a.keybarang = ? AND pk.tahunanggaran = ? {$andWhere}
        ", array_merge(array($keybarangtujuan, $keybarangasal), $paramsScope))->result();

        foreach ($dupPkdn as $d) {
            $this->db->query("
                UPDATE pengeluaranbarangdetail_noterima
                SET qtykeluar = qtykeluar + ?
                WHERE nokeluar = ? AND noterima = ? AND keybarang = ?
            ", array($d->qty_asal, $d->nokeluar, $d->noterima, $keybarangtujuan));
            $this->db->query("
                DELETE FROM pengeluaranbarangdetail_noterima
                WHERE nokeluar = ? AND noterima = ? AND keybarang = ?
            ", array($d->nokeluar, $d->noterima, $keybarangasal));
        }

        $this->db->query("
            UPDATE pengeluaranbarangdetail_noterima
            SET keybarang = ?
            WHERE keybarang = ?
              AND nokeluar IN (
                  SELECT nokeluar FROM pengeluaranbarang
                  JOIN ruangan ON pengeluaranbarang.kdruangan = ruangan.kdruangan
                  WHERE tahunanggaran = ? {$andWhere}
              )
        ", array_merge(array($keybarangtujuan, $keybarangasal), $paramsScope));

        // 2. Update pengeluaranbarangdetail
        $this->db->query("
            UPDATE pengeluaranbarangdetail
            SET keybarang = ?
            WHERE keybarang = ?
              AND nokeluar IN (
                  SELECT nokeluar FROM pengeluaranbarang
                  JOIN ruangan ON pengeluaranbarang.kdruangan = ruangan.kdruangan
                  WHERE tahunanggaran = ? {$andWhere}
              )
        ", array_merge(array($keybarangtujuan, $keybarangasal), $paramsScope));

        // 3. Gabungkan jika ada duplikat (noterima, hargabelisatuan) pada penerimaanbarangdetail sebelum update
        $dupPbd = $this->db->query("
            SELECT a.noterima, a.hargabelisatuan, a.qtyterima AS qty_asal, a.stokbarang AS stok_asal
            FROM penerimaanbarangdetail a
            JOIN penerimaanbarangdetail b
              ON a.noterima = b.noterima AND a.hargabelisatuan = b.hargabelisatuan
             AND b.keybarang = ?
            JOIN penerimaanbarang pb ON pb.noterima = a.noterima
            JOIN ruangan ON pb.kdruangan = ruangan.kdruangan
            WHERE a.keybarang = ? AND pb.tahunanggaran = ? {$andWhere}
        ", array_merge(array($keybarangtujuan, $keybarangasal), $paramsScope))->result();

        foreach ($dupPbd as $d) {
            $this->db->query("
                UPDATE penerimaanbarangdetail
                SET qtyterima = qtyterima + ?, stokbarang = stokbarang + ?
                WHERE noterima = ? AND keybarang = ? AND hargabelisatuan = ?
            ", array($d->qty_asal, $d->stok_asal, $d->noterima, $keybarangtujuan, $d->hargabelisatuan));
            $this->db->query("
                DELETE FROM penerimaanbarangdetail
                WHERE noterima = ? AND keybarang = ? AND hargabelisatuan = ?
            ", array($d->noterima, $keybarangasal, $d->hargabelisatuan));
        }

        $this->db->query("
            UPDATE penerimaanbarangdetail
            SET keybarang = ?
            WHERE keybarang = ?
              AND noterima IN (
                  SELECT noterima FROM penerimaanbarang
                  JOIN ruangan ON penerimaanbarang.kdruangan = ruangan.kdruangan
                  WHERE tahunanggaran = ? {$andWhere}
              )
        ", array_merge(array($keybarangtujuan, $keybarangasal), $paramsScope));

        // 4. Hitung ulang riwayatstokbarang untuk ruangan & keybarang yang terdampak migrasi
        if (!empty($affectedRuangan)) {
            $this->_recount_riwayat_stok_scope($tahunanggaran, $affectedRuangan, array($keybarangasal, $keybarangtujuan));
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    /**
     * Hitung ulang riwayatstokbarang untuk scope ruangan dan keybarang tertentu di dalam transaksi aktif.
     */
    private function _recount_riwayat_stok_scope($tahunanggaran, $kdruanganList, $keybarangList)
    {
        if (empty($kdruanganList) || empty($keybarangList)) {
            return 0;
        }

        $idpengguna_session = $this->session->userdata('idpengguna');
        $ruanganPh = implode(',', array_fill(0, count($kdruanganList), '?'));
        $barangPh  = implode(',', array_fill(0, count($keybarangList), '?'));

        $this->db->query("
            DELETE FROM riwayatstokbarang
            WHERE tahunanggaran = ?
              AND kdruangan IN ({$ruanganPh})
              AND keybarang IN ({$barangPh})
        ", array_merge(array($tahunanggaran), $kdruanganList, $keybarangList));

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
                WHERE pb.tahunanggaran = ?
                  AND pb.kdruangan IN ({$ruanganPh})
                  AND pbd.keybarang IN ({$barangPh})
                  AND pbd.qtyterima > 0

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
                WHERE pk.tahunanggaran = ?
                  AND pk.kdruangan IN ({$ruanganPh})
                  AND pkd.keybarang IN ({$barangPh})
                  AND pkd.qtykeluar > 0
            ) trx
            ORDER BY 
                trx.tgltransaksi ASC, 
                trx.urutan ASC, 
                trx.tglinsert ASC, 
                trx.idtransaksi ASC
        ";

        $params = array_merge(
            array($idpengguna_session, $tahunanggaran), $kdruanganList, $keybarangList,
            array($idpengguna_session, $tahunanggaran), $kdruanganList, $keybarangList
        );
        $transactions = $this->db->query($sql, $params)->result();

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

        return $total_inserted;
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

    public function get_total_selisih_stok($tahunanggaran)
    {
        $sql = "
            SELECT COUNT(*) AS cnt FROM (
                SELECT k.kdruangan, k.keybarang
                FROM (
                    SELECT DISTINCT pb.kdruangan, pbd.keybarang
                    FROM penerimaanbarang pb
                    JOIN penerimaanbarangdetail pbd ON pb.noterima = pbd.noterima
                    WHERE pb.tahunanggaran = ?
                    UNION
                    SELECT DISTINCT pk.kdruangan, pkd.keybarang
                    FROM pengeluaranbarang pk
                    JOIN pengeluaranbarangdetail pkd ON pk.nokeluar = pkd.nokeluar
                    WHERE pk.tahunanggaran = ?
                ) k
                LEFT JOIN (
                    SELECT pb.kdruangan, pbd.keybarang,
                           SUM(pbd.qtyterima) AS total_terima,
                           SUM(pbd.stokbarang) AS stok_pbd
                    FROM penerimaanbarang pb
                    JOIN penerimaanbarangdetail pbd ON pb.noterima = pbd.noterima
                    WHERE pb.tahunanggaran = ?
                    GROUP BY pb.kdruangan, pbd.keybarang
                ) pbd_agg ON pbd_agg.kdruangan = k.kdruangan AND pbd_agg.keybarang = k.keybarang
                LEFT JOIN (
                    SELECT pk.kdruangan, pkd.keybarang, SUM(pkd.qtykeluar) AS total_keluar
                    FROM pengeluaranbarang pk
                    JOIN pengeluaranbarangdetail pkd ON pk.nokeluar = pkd.nokeluar
                    WHERE pk.tahunanggaran = ?
                    GROUP BY pk.kdruangan, pkd.keybarang
                ) pkd_agg ON pkd_agg.kdruangan = k.kdruangan AND pkd_agg.keybarang = k.keybarang
                WHERE COALESCE(pbd_agg.stok_pbd, 0) != (COALESCE(pbd_agg.total_terima, 0) - COALESCE(pkd_agg.total_keluar, 0))
            ) x
        ";
        return (int)$this->db->query($sql, array($tahunanggaran, $tahunanggaran, $tahunanggaran, $tahunanggaran))->row()->cnt;
    }

    /**
     * Sinkronisasi ulang penerimaanbarangdetail.stokbarang dan pengeluaranbarangdetail_noterima
     * secara FIFO untuk barang-barang yang mengalami selisih pada tahunanggaran tertentu.
     */
    public function sinkronisasi_stok_penerimaan($tahunanggaran)
    {
        @set_time_limit(0);
        $this->db->trans_begin();

        try {
            // 1. Cari semua pasangan (kdruangan, keybarang) yang memiliki selisih atau anomali per-nota
            $discrepantPairs = $this->db->query("
                SELECT DISTINCT kdruangan, keybarang FROM (
                    SELECT k.kdruangan, k.keybarang
                    FROM (
                        SELECT DISTINCT pb.kdruangan, pbd.keybarang
                        FROM penerimaanbarang pb
                        JOIN penerimaanbarangdetail pbd ON pb.noterima = pbd.noterima
                        WHERE pb.tahunanggaran = ?
                        UNION
                        SELECT DISTINCT pk.kdruangan, pkd.keybarang
                        FROM pengeluaranbarang pk
                        JOIN pengeluaranbarangdetail pkd ON pk.nokeluar = pkd.nokeluar
                        WHERE pk.tahunanggaran = ?
                    ) k
                    LEFT JOIN (
                        SELECT pb.kdruangan, pbd.keybarang,
                               SUM(pbd.qtyterima) AS total_terima,
                               SUM(pbd.stokbarang) AS stok_pbd
                        FROM penerimaanbarang pb
                        JOIN penerimaanbarangdetail pbd ON pb.noterima = pbd.noterima
                        WHERE pb.tahunanggaran = ?
                        GROUP BY pb.kdruangan, pbd.keybarang
                    ) pbd_agg ON pbd_agg.kdruangan = k.kdruangan AND pbd_agg.keybarang = k.keybarang
                    LEFT JOIN (
                        SELECT pk.kdruangan, pkd.keybarang, SUM(pkd.qtykeluar) AS total_keluar
                        FROM pengeluaranbarang pk
                        JOIN pengeluaranbarangdetail pkd ON pk.nokeluar = pkd.nokeluar
                        WHERE pk.tahunanggaran = ?
                        GROUP BY pk.kdruangan, pkd.keybarang
                    ) pkd_agg ON pkd_agg.kdruangan = k.kdruangan AND pkd_agg.keybarang = k.keybarang
                    WHERE COALESCE(pbd_agg.stok_pbd, 0) != (COALESCE(pbd_agg.total_terima, 0) - COALESCE(pkd_agg.total_keluar, 0))

                    UNION

                    SELECT pb.kdruangan, pbd.keybarang
                    FROM penerimaanbarangdetail pbd
                    JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
                    LEFT JOIN (
                        SELECT noterima, keybarang, hargabelisatuan, SUM(qtykeluar) AS qtykeluar
                        FROM pengeluaranbarangdetail_noterima
                        GROUP BY noterima, keybarang, hargabelisatuan
                    ) pkdn ON pkdn.noterima = pbd.noterima
                           AND pkdn.keybarang = pbd.keybarang
                           AND pkdn.hargabelisatuan = pbd.hargabelisatuan
                    WHERE pb.tahunanggaran = ?
                      AND (pbd.stokbarang != (pbd.qtyterima - COALESCE(pkdn.qtykeluar, 0)) OR pbd.stokbarang < 0)
                ) d
            ", array($tahunanggaran, $tahunanggaran, $tahunanggaran, $tahunanggaran, $tahunanggaran))->result();

            $fixed_items = 0;
            $skipped_negative = array();

            foreach ($discrepantPairs as $pair) {
                $kdruangan = $pair->kdruangan;
                $keybarang = $pair->keybarang;

                $receipts = $this->db->query("
                    SELECT pbd.noterima, pbd.keybarang, pbd.hargabelisatuan, pbd.qtyterima
                    FROM penerimaanbarangdetail pbd
                    JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
                    WHERE pb.tahunanggaran = ?
                      AND pb.kdruangan = ?
                      AND pbd.keybarang = ?
                    ORDER BY pb.tglterima ASC, pbd.noterima ASC, pbd.hargabelisatuan ASC
                    FOR UPDATE
                ", array($tahunanggaran, $kdruangan, $keybarang))->result();

                $issuances = $this->db->query("
                    SELECT pk.nokeluar, SUM(pkd.qtykeluar) AS qtykeluar
                    FROM pengeluaranbarangdetail pkd
                    JOIN pengeluaranbarang pk ON pk.nokeluar = pkd.nokeluar
                    WHERE pk.tahunanggaran = ?
                      AND pk.kdruangan = ?
                      AND pkd.keybarang = ?
                    GROUP BY pk.nokeluar, pk.tglkeluar
                    ORDER BY pk.tglkeluar ASC, pk.nokeluar ASC
                    FOR UPDATE
                ", array($tahunanggaran, $kdruangan, $keybarang))->result();

                $totalTerima = 0;
                foreach ($receipts as $rc) {
                    $rc->sisa = (int)$rc->qtyterima;
                    $totalTerima += (int)$rc->qtyterima;
                }

                $totalKeluar = 0;
                foreach ($issuances as $is) {
                    $totalKeluar += (int)$is->qtykeluar;
                }

                if ($totalTerima < $totalKeluar) {
                    $skipped_negative[] = "{$kdruangan}|{$keybarang} (terima={$totalTerima}, keluar={$totalKeluar})";
                    continue;
                }

                // Hapus alokasi lama pada pengeluaranbarangdetail_noterima untuk scope ini
                $this->db->query("
                    DELETE pkdn FROM pengeluaranbarangdetail_noterima pkdn
                    JOIN pengeluaranbarang pk ON pk.nokeluar = pkdn.nokeluar
                    WHERE pk.tahunanggaran = ?
                      AND pk.kdruangan = ?
                      AND pkdn.keybarang = ?
                ", array($tahunanggaran, $kdruangan, $keybarang));

                // Alokasi ulang secara FIFO
                $insertRows = array();
                foreach ($issuances as $is) {
                    $sisaKeluar = (int)$is->qtykeluar;
                    if ($sisaKeluar <= 0) {
                        continue;
                    }
                    foreach ($receipts as $rc) {
                        if ($sisaKeluar <= 0) {
                            break;
                        }
                        if ($rc->sisa <= 0) {
                            continue;
                        }
                        $potong = ($rc->sisa >= $sisaKeluar) ? $sisaKeluar : $rc->sisa;
                        $rc->sisa -= $potong;
                        $sisaKeluar -= $potong;

                        $insertRows[] = array(
                            'nokeluar'        => $is->nokeluar,
                            'noterima'        => $rc->noterima,
                            'keybarang'       => $keybarang,
                            'qtykeluar'       => $potong,
                            'hargabelisatuan' => $rc->hargabelisatuan
                        );
                    }
                }

                if (!empty($insertRows)) {
                    $this->db->insert_batch('pengeluaranbarangdetail_noterima', $insertRows);
                }

                foreach ($receipts as $rc) {
                    $this->db->query("
                        UPDATE penerimaanbarangdetail
                        SET stokbarang = ?
                        WHERE noterima = ? AND keybarang = ? AND hargabelisatuan = ?
                    ", array($rc->sisa, $rc->noterima, $keybarang, $rc->hargabelisatuan));
                }

                $fixed_items++;
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                $err = $this->db->error();
                return array(
                    'success' => false,
                    'message' => 'Gagal sinkronisasi stok penerimaan: ' . $err['message']
                );
            } else {
                $this->db->trans_commit();
                $msg = "Berhasil menyinkronkan {$fixed_items} pasangan barang/ruangan pada Tahun Anggaran {$tahunanggaran}.";
                if (!empty($skipped_negative)) {
                    $msg .= " Dilewati (" . count($skipped_negative) . " item dengan total keluar > total terima): " . implode(', ', $skipped_negative);
                }
                return array(
                    'success'          => true,
                    'message'          => $msg,
                    'fixed'            => $fixed_items,
                    'skipped_negative' => $skipped_negative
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

    public function get_total_riwayat_stok($tahunanggaran)
    {
        return $this->db->where('tahunanggaran', $tahunanggaran)->count_all_results('riwayatstokbarang');
    }

    public function hitung_ulang_riwayat_stok($tahunanggaran)
    {
        @set_time_limit(0);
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

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemakaianbarang_model extends CI_Model {

	// ------------------------- >   Ubah Data Disini Aja

	var $tabelview = 'v_pengeluaranbarang';
	var $tabel     = 'pengeluaranbarang';
	var $nokeluar = 'nokeluar';

    var $column_order = array(null, 'nokeluar', 'tglkeluar', 'uraian', null); //set nama field yang bisa diurutkan
    var $column_search = array('nokeluar','tglkeluar', 'uraian'); //set nama field yang akan di cari
    var $order = array('nokeluar' => 'desc'); // default order 

    // ----------------------------


	function get_datatables()
    {
        $this->_get_datatables_query();
        if($_POST['length'] != -1)
        $this->db->limit($_POST['length'], $_POST['start']);
        return $this->db->get();        
    }

	private function _get_datatables_query()
    {
    	$this->db->where('tahunanggaran', $this->session->userdata('tahunanggaran'));
    	$this->db->where('kdruangan', $this->session->userdata('kdruangan'));
    	
        $this->db->from($this->tabelview);
        $i = 0;
     
        foreach ($this->column_search as $item) 
        {
            if($_POST['search']['value']) 
            {
                if($i===0) {
                    $this->db->group_start(); // Untuk Menggabung beberapa kondisi "AND"
                    $this->db->like($item, $_POST['search']['value']);
                }else{
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); 
            }
            $i++;
        }
        
        // -------------------------> Proses Order by        
        if(isset($_POST['order'])){
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }else if(isset($this->order)){
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }

    }

    function count_filtered()
    {
        $this->db->select('count(*) as jlh');
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->row()->jlh;
    }
 
    public function count_all()
    {
        $this->db->select('count(*) as jlh');
        return $this->db->get($this->tabelview)->row()->jlh;
    }

    public function get_all()
    {
        return $this->db->get($this->tabelview);
    }

    public function get_by_id($id)
    {
        $this->db->where('nokeluar', $id);
        return $this->db->get($this->tabelview);
    }

    public function hapus($id)
    {

        try {
            $this->db->trans_begin();
            
            $data = $this->db->query("SELECT * FROM pengeluaranbarang WHERE nokeluar=? FOR UPDATE", array($id))->row();
            if (!$data) {
                $this->db->trans_rollback();
                return [
                    'status' => 'error',
                    'message' => "Data pengeluaran tidak ditemukan!"
                ];
            }
            
            $this->kembalikan_stok_penerimaan($id);

            $this->db->query('delete from pengeluaranbarangdetail where nokeluar=?', array($id));
            $this->db->where('nokeluar', $id);		
            $this->db->delete('pengeluaranbarang');

            $this->App->riwayatAktifitas($data, 'pengeluaranbarang', 'hapusPengeluaranBarang');

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $error = $this->db->error();
                return [
                    'status' => 'error',
                    'message' => "Terjadi kesalahan: " . $error['message']
                ];
            } else {
                $this->db->trans_commit();
                return ['status' => 'success', 'message' => "Data berhasil dihapus"];
            }
        } catch (\Throwable $th) {
            $this->db->trans_rollback();
            return [
                'status' => 'error',
                'message' => "Terjadi kesalahan: " . $th->getMessage()
            ];
        }
    }

    public function simpan($arrayhead, $arraydetail, $nokeluar)
    {    	

        try {
            $this->db->trans_begin(); 

            $this->db->insert('pengeluaranbarang', $arrayhead);
            $this->db->query('delete from pengeluaranbarangdetail where nokeluar=?', array($nokeluar));
            $this->db->insert_batch('pengeluaranbarangdetail', $arraydetail);

            //update stok fifo
            $this->kurangi_stok_penerimaan($arrayhead, $arraydetail);

            $this->App->riwayatAktifitas($arrayhead, 'pengeluaranbarang', 'simpanPengeluaranBarang');

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $error = $this->db->error();
                return [
                    'status' => 'error',
                    'message' => "Terjadi kesalahan: " . $error['message']
                ];
            } else {
                $this->db->trans_commit();
                return ['status' => 'success', 'message' => "Data berhasil disimpan"];
            }
        } catch (\Throwable $th) {
            $this->db->trans_rollback();
            return [
                'status' => 'error',
                'message' => "Terjadi kesalahan: " . $th->getMessage()
            ];
        }
    }

    public function update($arrayhead, $arraydetail, $nokeluar)
    {

        try {
            $this->db->trans_begin();

            $dataLama = $this->db->query("SELECT * FROM pengeluaranbarang WHERE nokeluar=? FOR UPDATE", array($nokeluar))->row();
            if (!$dataLama) {
                $this->db->trans_rollback();
                return [
                    'status' => 'error',
                    'message' => "Data pengeluaran tidak ditemukan!"
                ];
            }

            // Pastikan kdruangan & tahunanggaran konsisten dengan header asli
            $arrayhead['kdruangan']     = $dataLama->kdruangan;
            $arrayhead['tahunanggaran'] = $dataLama->tahunanggaran;
            
            //update stok fifo
            $this->kembalikan_stok_penerimaan($nokeluar, 'edit_pemakaian');
            $this->kurangi_stok_penerimaan($arrayhead, $arraydetail);

            $this->db->where('nokeluar', $nokeluar);
            $this->db->update('pengeluaranbarang', $arrayhead);

            $this->db->query('delete from pengeluaranbarangdetail where nokeluar=?', array($nokeluar));
            $this->db->insert_batch('pengeluaranbarangdetail', $arraydetail);

            $this->App->riwayatAktifitas($arrayhead, 'pengeluaranbarang', 'updatePengeluaranBarang');
        
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $error = $this->db->error();
                return [
                    'status' => 'error',
                    'message' => "Terjadi kesalahan: " . $error['message']
                ];
            } else {
                $this->db->trans_commit();
                return ['status' => 'success', 'message' => "Data berhasil disimpan"];
            }
        } catch (\Throwable $th) {
            $this->db->trans_rollback();
            return [
                'status' => 'error',
                'message' => "Terjadi kesalahan: " . $th->getMessage()
            ];
        }
    }

    function kurangi_stok_penerimaan($arrayhead, $arraydetail)
    {
        $nokeluar           = $arrayhead['nokeluar'];
        $tahunanggaran      = $arrayhead['tahunanggaran'];
        $kdruangan          = !empty($arrayhead['kdruangan']) ? $arrayhead['kdruangan'] : $this->session->userdata('kdruangan');
        $idpengguna         = $arrayhead['idpengguna'];

        foreach ($arraydetail as $row) {

            $keybarang = $row['keybarang'];
            $qtykeluar = (int)$row['qtykeluar'];

            if ($qtykeluar <= 0) {
                throw new \RuntimeException("Qty pemakaian untuk barang {$keybarang} harus lebih dari 0.");
            }

            // Kunci baris penerimaanbarangdetail yang relevan untuk mencegah race condition FIFO
            $rowsPenerimaan = $this->db->query("
                SELECT pbd.noterima, pbd.keybarang, pbd.hargabelisatuan, pbd.stokbarang
                FROM penerimaanbarangdetail pbd
                JOIN penerimaanbarang pb ON pb.noterima = pbd.noterima
                WHERE pbd.stokbarang > 0
                  AND pbd.keybarang = ?
                  AND pb.kdruangan = ?
                  AND pb.tahunanggaran = ?
                ORDER BY pbd.noterima ASC
                FOR UPDATE
            ", array($keybarang, $kdruangan, $tahunanggaran))->result();

            $totalTersedia = 0;
            foreach ($rowsPenerimaan as $rp) {
                $totalTersedia += (int)$rp->stokbarang;
            }

            if ($totalTersedia < $qtykeluar) {
                throw new \RuntimeException("Stok barang {$keybarang} tidak mencukupi (tersedia: {$totalTersedia}, diminta: {$qtykeluar}).");
            }

            // catat riwayat pemakaian stok per barang
            $stoksebelum = $this->db->query("SELECT stoksesudah FROM riwayatstokbarang WHERE tahunanggaran=? AND kdruangan=? AND keybarang=? ORDER BY idriwayat DESC LIMIT 1", array($tahunanggaran, $kdruangan, $keybarang))->row();
            $stoksebelum = $stoksebelum ? (int)$stoksebelum->stoksesudah : 0;
            $riwayat = array(
                'tgltransaksi'   => $arrayhead['tglkeluar'],
                'tglinsert'      => date('Y-m-d H:i:s'),
                'jenistransaksi' => 'pemakaian',
                'tahunanggaran'  => $tahunanggaran,
                'kdruangan'      => $kdruangan,
                'keybarang'      => $keybarang,
                'qty'            => -$qtykeluar,
                'stoksebelum'    => $stoksebelum,
                'stoksesudah'    => $stoksebelum - $qtykeluar,
                'idpengguna'     => $idpengguna
            );
            $this->db->insert('riwayatstokbarang', $riwayat);

            // update stok fifo dari baris yang stokbarang > 0
            foreach ($rowsPenerimaan as $rowpenerimaan) {
                if ($qtykeluar <= 0) {
                    break;
                }

                $stokBaris = (int)$rowpenerimaan->stokbarang;
                $potong = ($stokBaris >= $qtykeluar) ? $qtykeluar : $stokBaris;

                $this->db->query("
                    INSERT INTO pengeluaranbarangdetail_noterima(nokeluar, noterima, keybarang, qtykeluar, hargabelisatuan)
                    VALUES(?, ?, ?, ?, ?)
                ", array($nokeluar, $rowpenerimaan->noterima, $rowpenerimaan->keybarang, $potong, $rowpenerimaan->hargabelisatuan));

                $this->db->query("
                    UPDATE penerimaanbarangdetail
                    SET stokbarang = stokbarang - ?
                    WHERE noterima = ? AND keybarang = ? AND hargabelisatuan = ?
                ", array($potong, $rowpenerimaan->noterima, $rowpenerimaan->keybarang, $rowpenerimaan->hargabelisatuan));

                $qtykeluar -= $potong;
            }
        }
    }


    function kembalikan_stok_penerimaan($nokeluar, $jenistransaksi = 'hapus_pemakaian')
    {
        $head = $this->db->query("select * from pengeluaranbarang where nokeluar=?", array($nokeluar))->row();
        if ($head) {
            $tahunanggaran = $head->tahunanggaran;
            $kdruangan     = $head->kdruangan;
            $tgltransaksi  = $head->tglkeluar;
            $idpengguna    = $this->session->userdata('idpengguna');

            // catat riwayat pengembalian per keybarang
            $rsDetail = $this->db->query("select keybarang, sum(qtykeluar) as totalqty from pengeluaranbarangdetail where nokeluar=? group by keybarang", array($nokeluar));
            foreach ($rsDetail->result() as $rowdetail) {
                $stoksebelum = $this->db->query("SELECT stoksesudah FROM riwayatstokbarang WHERE tahunanggaran=? AND kdruangan=? AND keybarang=? ORDER BY idriwayat DESC LIMIT 1", array($tahunanggaran, $kdruangan, $rowdetail->keybarang))->row();
                $stoksebelum = $stoksebelum ? (int)$stoksebelum->stoksesudah : 0;
                $riwayat = array(
                    'tgltransaksi'   => $tgltransaksi,
                    'tglinsert'      => date('Y-m-d H:i:s'),
                    'jenistransaksi' => $jenistransaksi,
                    'tahunanggaran'  => $tahunanggaran,
                    'kdruangan'      => $kdruangan,
                    'keybarang'      => $rowdetail->keybarang,
                    'qty'            => $rowdetail->totalqty,
                    'stoksebelum'    => $stoksebelum,
                    'stoksesudah'    => $stoksebelum + (int)$rowdetail->totalqty,
                    'idpengguna'     => $idpengguna
                );
                $this->db->insert('riwayatstokbarang', $riwayat);
            }
        }

        $rsbarangkeluar = $this->db->query("
                    select * from pengeluaranbarangdetail_noterima where nokeluar=?
                ", array($nokeluar));

        if ($rsbarangkeluar->num_rows()>0) {
            foreach ($rsbarangkeluar->result() as $row) {
                $noterima = $row->noterima;
                $keybarang = $row->keybarang;
                $qtykeluar = $row->qtykeluar;
                $hargabelisatuan = $row->hargabelisatuan;

                $this->db->query("
                        update penerimaanbarangdetail set stokbarang=stokbarang+? where noterima=? and keybarang=? and hargabelisatuan=?
                    ", array($qtykeluar, $noterima, $keybarang, $hargabelisatuan));

            }
        }

        $this->db->query("delete from pengeluaranbarangdetail_noterima where nokeluar=?", array($nokeluar));
    }

}

/* End of file Pemakaianbarang_model.php */
/* Location: ./application/models/Pemakaianbarang_model.php */
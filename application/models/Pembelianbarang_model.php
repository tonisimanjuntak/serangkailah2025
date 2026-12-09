<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembelianbarang_model extends CI_Model {

	// ------------------------- >   Ubah Data Disini Aja

	var $tabelview = 'v_penerimaanbarang';
	var $tabel     = 'penerimaanbarang';
	var $noterima = 'noterima';

    var $column_order = array(null, 'noterima', 'tglterima', 'uraian', 'totalbeli', null); //set nama field yang bisa diurutkan
    var $column_search = array('noterima','tglterima', 'uraian'); //set nama field yang akan di cari
    var $order = array('noterima' => 'desc'); // default order 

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
        $this->db->where('jenispenerimaan', 'Penerimaan');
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
        $this->db->where('noterima', $id);
        return $this->db->get($this->tabelview);
    }

    public function hapus($id)
    {
        try {
            $this->db->trans_begin();
            
            $data = $this->db->query("SELECT * FROM penerimaanbarang WHERE noterima=? FOR UPDATE", array($id))->row();
            if (!$data) {
                $this->db->trans_rollback();
                return ['status' => 'error', 'message' => 'Data penerimaan tidak ditemukan!'];
            }

            $cekPemakaian = $this->db->query("SELECT COUNT(*) AS cnt FROM pengeluaranbarangdetail_noterima WHERE noterima=?", array($id))->row()->cnt;
            if ($cekPemakaian > 0) {
                $this->db->trans_rollback();
                return ['status' => 'error', 'message' => 'Barang ini sudah digunakan tidak bisa dihapus lagi!'];
            }

            $kdruangan = $data->kdruangan;
            $tahunanggaran = $data->tahunanggaran;
            $idpengguna = $this->session->userdata('idpengguna');

            // catat riwayat hapus penerimaan
            $rsDetail = $this->db->query("select * from penerimaanbarangdetail where noterima=?", array($id));
            foreach ($rsDetail->result() as $rowdetail) {
                $stoksebelum = $this->db->query("SELECT stoksesudah FROM riwayatstokbarang WHERE tahunanggaran=? AND kdruangan=? AND keybarang=? ORDER BY idriwayat DESC LIMIT 1", array($tahunanggaran, $kdruangan, $rowdetail->keybarang))->row();
                $stoksebelum = $stoksebelum ? $stoksebelum->stoksesudah : 0;
                $riwayat = array(
                    'tgltransaksi'   => $data->tglterima,
                    'tglinsert'      => date('Y-m-d H:i:s'),
                    'jenistransaksi' => 'hapus_penerimaan',
                    'tahunanggaran'  => $tahunanggaran,
                    'kdruangan'      => $kdruangan,
                    'keybarang'      => $rowdetail->keybarang,
                    'qty'            => -$rowdetail->qtyterima,
                    'stoksebelum'    => $stoksebelum,
                    'stoksesudah'    => $stoksebelum - $rowdetail->qtyterima,
                    'idpengguna'     => $idpengguna
                );
                $this->db->insert('riwayatstokbarang', $riwayat);
            }

            $this->db->query('delete from penerimaanbarangdetail where noterima=?', array($id));

            $this->db->where('noterima', $id);		
            $this->db->delete('penerimaanbarang');

            $this->App->riwayatAktifitas($data, 'penerimaanBarang', 'hapusPenerimaanBarang');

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

    public function simpan($arrayhead, $arraydetail, $noterima)
    {    	
        try {
            $this->db->trans_begin(); 

            $this->db->insert('penerimaanbarang', $arrayhead);

            $this->db->query('delete from penerimaanbarangdetail where noterima=?', array($noterima));

            $this->db->insert_batch('penerimaanbarangdetail', $arraydetail);

            // catat riwayat penerimaan
            foreach ($arraydetail as $detail) {
                $keybarang = $detail['keybarang'];
                $qty       = $detail['qtyterima'];
                $stoksebelum = $this->db->query("SELECT stoksesudah FROM riwayatstokbarang WHERE tahunanggaran=? AND kdruangan=? AND keybarang=? ORDER BY idriwayat DESC LIMIT 1", array($arrayhead['tahunanggaran'], $arrayhead['kdruangan'], $keybarang))->row();
                $stoksebelum = $stoksebelum ? $stoksebelum->stoksesudah : 0;
                $riwayat = array(
                    'tgltransaksi'   => $arrayhead['tglterima'],
                    'tglinsert'      => date('Y-m-d H:i:s'),
                    'jenistransaksi' => 'penerimaan',
                    'tahunanggaran'  => $arrayhead['tahunanggaran'],
                    'kdruangan'      => $arrayhead['kdruangan'],
                    'keybarang'      => $keybarang,
                    'qty'            => $qty,
                    'stoksebelum'    => $stoksebelum,
                    'stoksesudah'    => $stoksebelum + $qty,
                    'idpengguna'     => $arrayhead['idpengguna']
                );
                $this->db->insert('riwayatstokbarang', $riwayat);
            }

            $this->App->riwayatAktifitas($arrayhead, 'penerimaanbarang', 'simpanPenerimaanBarang');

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

    public function update($arrayhead, $arraydetail, $noterima)
    {
        try {
            $this->db->trans_begin();

            $dataLama = $this->db->query("SELECT * FROM penerimaanbarang WHERE noterima=? FOR UPDATE", array($noterima))->row();
            if (!$dataLama) {
                $this->db->trans_rollback();
                return [
                    'status' => 'error',
                    'message' => "Data penerimaan tidak ditemukan!"
                ];
            }

            $cekPemakaian = $this->db->query("SELECT COUNT(*) AS cnt FROM pengeluaranbarangdetail_noterima WHERE noterima=?", array($noterima))->row()->cnt;
            if ($cekPemakaian > 0) {
                $this->db->trans_rollback();
                return [
                    'status' => 'error',
                    'message' => "Barang ini sudah digunakan pada transaksi pemakaian, tidak bisa diedit lagi!"
                ];
            }

            $kdruangan = $dataLama->kdruangan;
            $tahunanggaran = $dataLama->tahunanggaran;
            $idpengguna = $arrayhead['idpengguna'];

            // catat pembatalan detail lama
            $rsDetailLama = $this->db->query("select * from penerimaanbarangdetail where noterima=?", array($noterima));
            foreach ($rsDetailLama->result() as $rowdetail) {
                $stoksebelum = $this->db->query("SELECT stoksesudah FROM riwayatstokbarang WHERE tahunanggaran=? AND kdruangan=? AND keybarang=? ORDER BY idriwayat DESC LIMIT 1", array($tahunanggaran, $kdruangan, $rowdetail->keybarang))->row();
                $stoksebelum = $stoksebelum ? $stoksebelum->stoksesudah : 0;
                $riwayat = array(
                    'tgltransaksi'   => $arrayhead['tglterima'],
                    'tglinsert'      => date('Y-m-d H:i:s'),
                    'jenistransaksi' => 'edit_penerimaan',
                    'tahunanggaran'  => $tahunanggaran,
                    'kdruangan'      => $kdruangan,
                    'keybarang'      => $rowdetail->keybarang,
                    'qty'            => -$rowdetail->qtyterima,
                    'stoksebelum'    => $stoksebelum,
                    'stoksesudah'    => $stoksebelum - $rowdetail->qtyterima,
                    'idpengguna'     => $idpengguna
                );
                $this->db->insert('riwayatstokbarang', $riwayat);
            }

            $this->db->where('noterima', $noterima);
            $this->db->update('penerimaanbarang', $arrayhead);

            $this->db->query('delete from penerimaanbarangdetail where noterima=?', array($noterima));

            $this->db->insert_batch('penerimaanbarangdetail', $arraydetail);

            // catat penambahan detail baru
            foreach ($arraydetail as $detail) {
                $keybarang = $detail['keybarang'];
                $qty       = $detail['qtyterima'];
                $stoksebelum = $this->db->query("SELECT stoksesudah FROM riwayatstokbarang WHERE tahunanggaran=? AND kdruangan=? AND keybarang=? ORDER BY idriwayat DESC LIMIT 1", array($tahunanggaran, $kdruangan, $keybarang))->row();
                $stoksebelum = $stoksebelum ? $stoksebelum->stoksesudah : 0;
                $riwayat = array(
                    'tgltransaksi'   => $arrayhead['tglterima'],
                    'tglinsert'      => date('Y-m-d H:i:s'),
                    'jenistransaksi' => 'edit_penerimaan',
                    'tahunanggaran'  => $tahunanggaran,
                    'kdruangan'      => $kdruangan,
                    'keybarang'      => $keybarang,
                    'qty'            => $qty,
                    'stoksebelum'    => $stoksebelum,
                    'stoksesudah'    => $stoksebelum + $qty,
                    'idpengguna'     => $idpengguna
                );
                $this->db->insert('riwayatstokbarang', $riwayat);
            }

            $this->App->riwayatAktifitas($arrayhead, 'penerimaanbarang', 'updatePenerimaanBarang');
        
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

}

/* End of file Pembelianbarang_model.php */
/* Location: ./application/models/Pembelianbarang_model.php */
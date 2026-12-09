<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengaturan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->is_login();
        $this->load->model('Pengaturan_model');
    }

    public function is_login()
    {
        $idpengguna = $this->session->userdata('idpengguna');
        if (empty($idpengguna)) {
            $pesan = '<div class="alert alert-danger">Session telah berakhir. Silahkan login kembali . . . </div>';
            $this->session->set_flashdata('pesan', $pesan);
            redirect('Login');
            exit();
        }
    }

    public function cek_akses()
    {
        if ($this->session->userdata('akseslevel') != '9' || $this->session->userdata('akseslevel') != '9') {
            $pesan = '<div>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong> Maaf!</strong> Anda tidak dapat mengakses halaman ini!
                        </div>
                    </div>';
            $this->session->set_flashdata('pesan', $pesan);
            redirect('Home');
            exit();
        }
    }

    public function bataspenginputan()
    {
        $this->cek_akses();
        $data['rsRuangan'] = $this->App->getRuangan();
        $data['rowpengaturan'] = $this->db->query("select * from pengaturan")->row();
        $data['rsPerruangan'] = $this->db->query("select * from v_bataswaktuperruangan order by namaruangan");
        $data['menu']          = 'bataspenginputan';
        $this->load->view('pengaturan/bataspenginputan', $data);
    }

    public function simpanbataswaktupenginputan()
    {
        $aktifbataspenginputan = $this->input->post('aktifbataspenginputan');
        $tglbataspenginputan   = date('Y-m-d', strtotime($this->input->post('tglbataspenginputan'))) . ' ' . date('H:i', strtotime($this->input->post('timebataspenginputan')));
        $sekolahbisalogin      = $this->input->post('sekolahbisalogin');
        $uptbisalogin          = $this->input->post('uptbisalogin');
        $tahunanggaran         = $this->session->userdata('tahunanggaran');

        if (empty($aktifbataspenginputan)) {$aktifbataspenginputan = 0;}
        if (empty($sekolahbisalogin)) {$sekolahbisalogin = 0;}
        if (empty($uptbisalogin)) {$uptbisalogin = 0;}

        if ($aktifbataspenginputan == '1') {

            $data = array(
                'aktifbataspenginputan' => $aktifbataspenginputan,
                'tglbataspenginputan'   => $tglbataspenginputan,
            );
        } else {
            $data = array(
                'aktifbataspenginputan' => $aktifbataspenginputan,
            );

        }
        $simpan = $this->Pengaturan_model->update($data);

        if ($simpan) {
            $pesan = '<div>
                        <div class="alert alert-success alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong>Berhasil!</strong> Data berhasil disimpan!
                        </div>
                    </div>';
        } else {
            $eror  = $this->db->error();
            $pesan = '<div>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong>Gagal!</strong> Data gagal disimpan! <br>
                            Pesan Error : ' . $eror['code'] . ' ' . $eror['message'] . '
                        </div>
                    </div>';
        }

        $this->session->set_flashdata('pesan', $pesan);
        redirect('pengaturan/bataspenginputan');
    }

    public function simpanbataswaktuperruangan()
    {
        $kdruangan = $this->input->post('kdruangan');

        $tglruangan   = date('Y-m-d', strtotime($this->input->post('tglruangan'))) . ' ' . date('H:i', strtotime($this->input->post('timeruangan')));

        $rowBatas = $this->db->query("select * from bataswaktuperruangan where kdruangan = '$kdruangan'");

        if ($rowBatas->num_rows() > 0) {
            $pesan = '<div>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong> Maaf!</strong> Batas waktu sekolah sudah ada!
                        </div>
                    </div>';
            $this->session->set_flashdata('pesan', $pesan);
            redirect('pengaturan/bataspenginputan');
            exit();
        }


        $data = array(
            'kdruangan' => $kdruangan,
            'tglruangan' => $tglruangan,
            'tglinsert' => date('Y-m-d H:i:s'),
            'idpengguna' => $this->session->userdata('idpengguna'),
        );

        $simpan = $this->Pengaturan_model->simpanbataswaktuperruangan($data);

        if ($simpan) {
            $pesan = '<div>
                        <div class="alert alert-success alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong>Berhasil!</strong> Data Perruangan berhasil disimpan!
                        </div>
                    </div>';
        } else {
            $eror  = $this->db->error();
            $pesan = '<div>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong>Gagal!</strong> Data gagal disimpan! <br>
                            Pesan Error : ' . $eror['code'] . ' ' . $eror['message'] . '
                        </div>
                    </div>';
        }

        $this->session->set_flashdata('pesan', $pesan);
        redirect('pengaturan/bataspenginputan');
    }

    public function hapusbataswaktuperruangan($kdruangan)
    {
        $kdruangan = $this->encrypt->decode($kdruangan);

        $hapus = $this->Pengaturan_model->hapusbataswaktuperruangan($kdruangan);
		if ($hapus) {
			$pesan = '<div>
                        <div class="alert alert-success alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong>Berhasil!</strong> Data berhasil dihapus!
                        </div>
                    </div>';
            
		}else{
            $pesan = '<div>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <strong>Gagal!</strong> Data gagal dihapus! <br>
                            Pesan Error : ' . $eror['code'] . ' ' . $eror['message'] . '
                        </div>
                    </div>';
		}

        $this->session->set_flashdata('pesan', $pesan);
        redirect('pengaturan/bataspenginputan');
    }

    public function ttd()
    {
        $rsks = $this->db->query("select * from penandatangan
                    where kdruangan='" . $this->session->userdata('kdruangan') . "' and kdttd='KS'");
        if ($rsks->num_rows() > 0) {
            $idpenandatangan_kepsek = $rsks->row()->idpenandatangan;
        } else {
            $idpenandatangan_kepsek = '';
        }

        $rspb = $this->db->query("select * from penandatangan where kdruangan='" . $this->session->userdata('kdruangan') . "' and kdttd='PB'");
        if ($rspb->num_rows() > 0) {
            $idpenandatangan_pengurusbarang = $rspb->row()->idpenandatangan;
        } else {
            $idpenandatangan_pengurusbarang = '';
        }

        $data['idpenandatangan_kepsek']         = $idpenandatangan_kepsek;
        $data['idpenandatangan_pengurusbarang'] = $idpenandatangan_pengurusbarang;
        $data['rowpengaturan']                  = $this->db->query("select * from pengaturan")->row();
        $data['menu']                           = 'pengaturan';
        $this->load->view('pengaturan/pengaturanttd', $data);
    }

    public function simpanttd()
    {
        $idpenandatangan_kepsek         = $this->input->post('idpenandatangan_kepsek');
        $idpenandatangan_pengurusbarang = $this->input->post('idpenandatangan_pengurusbarang');

        $tahunanggaran = $this->session->userdata('tahunanggaran');

        $this->db->query("update penandatangan set kdttd=NULL where kdruangan='" . $this->session->userdata('kdruangan') . "'");

        if (!empty($idpenandatangan_kepsek)) {
            $this->db->query("update penandatangan set kdttd='KS' where kdruangan='" . $this->session->userdata('kdruangan') . "'
                            and idpenandatangan = '" . $idpenandatangan_kepsek . "'
                ");
        }

        if (!empty($idpenandatangan_pengurusbarang)) {
            $this->db->query("update penandatangan set kdttd='PB' where kdruangan='" . $this->session->userdata('kdruangan') . "'
                            and idpenandatangan = '" . $idpenandatangan_pengurusbarang . "'
                ");
        }
        
        echo json_encode(array('success' => true));
    }

    public function migrasibarang()
    {
        $data['menu'] = 'migrasibarang';
        $this->load->view('pengaturan/migrasibarang', $data);
    }

    public function get_data_barang()
    {
        $kdkelompok    = $this->input->get("kdkelompok");
        $tahunanggaran = $this->session->userdata('tahunanggaran');

        $rsbarang     = $this->db->query("select * from barang where kdkelompok='$kdkelompok' and tahunanggaran='$tahunanggaran' order by kdbarang");
        $resultbarang = array();
        if ($rsbarang->num_rows() > 0) {
            foreach ($rsbarang->result() as $row) {
                array_push($resultbarang, array(
                    'keybarang'  => $row->keybarang,
                    'kdbarang'   => $row->kdbarang,
                    'namabarang' => $row->namabarang,
                ));
            }
        }

        echo json_encode($resultbarang);
    }

    public function progress_migrasi()
    {
        $this->load->model('Barang_model');

        $tahunanggaran   = $this->session->userdata("tahunanggaran");
        $kdruangan       = $this->input->post("kdruangan");
        $keybarangasal   = $this->input->post("keybarangasal");
        $keybarangtujuan = $this->input->post("keybarangtujuan");

        $namabarangasal   = $this->Barang_model->get_by_id($keybarangasal)->row()->namabarang;
        $namabarangtujuan = $this->Barang_model->get_by_id($keybarangtujuan)->row()->namabarang;

        $simpan = $this->Pengaturan_model->progress_migrasi($tahunanggaran, $kdruangan, $keybarangasal, $keybarangtujuan, $namabarangasal, $namabarangtujuan);
        if ($simpan) {
            echo json_encode(array('success' => true));
        } else {
            echo json_encode(array('success' => false));
        }
    }

    public function defaultsekolah()
    {
        $kdruangan = $this->session->userdata('kdruangan');
        $listsekolah = $this->db->query("select * from ruangan order by namaruangan")->result();
        $data['listsekolah'] = $listsekolah;
        $data['kdruangan'] = $kdruangan;
        $data['menu']          = 'defaultsekolah';
        $this->load->view('pengaturan/defaultsekolah', $data);
    }

    public function simpandefaultsekolah()
    {
        $idpengguna = $this->session->userdata('idpengguna');
        $kdruangan = $this->input->post('defaultsekolah');
        

        if (empty($kdruangan)) {
            $kdruangan = null;
            $this->session->set_userdata('kdruangan', '');
            $this->session->set_userdata('namaruangan', '');
        }else{
            $namaruangan = $this->App->getRuangan($kdruangan)->namaruangan;
            $this->session->set_userdata('kdruangan', $kdruangan);
            $this->session->set_userdata('namaruangan', $namaruangan);
        }
        
        $data = array(
                        'kdruangan' => $kdruangan,
                    );
        $this->Pengaturan_model->updatePengguna($data, $idpengguna);        
        echo json_encode(array('success' => true));
        // echo json_encode(array('message' => "gagal"));
    }

    public function recountstok()
    {
        $this->cek_akses();
        $tahunanggaran = $this->session->userdata('tahunanggaran');
        $data['tahunanggaran'] = $tahunanggaran;
        $data['total_riwayat'] = $this->Pengaturan_model->get_total_riwayat_stok($tahunanggaran);
        $data['total_selisih'] = $this->Pengaturan_model->get_total_selisih_stok($tahunanggaran);
        $data['menu']          = 'recountstok';
        $this->load->view('pengaturan/recountstok', $data);
    }

    public function sinkronisasi_stok_penerimaan()
    {
        $this->cek_akses();
        $tahunanggaran = $this->session->userdata('tahunanggaran');
        $result = $this->Pengaturan_model->sinkronisasi_stok_penerimaan($tahunanggaran);

        if (!empty($result['success'])) {
            $this->App->riwayatAktifitas(
                array(
                    'tahunanggaran' => $tahunanggaran,
                    'fixed'         => $result['fixed']
                ),
                'penerimaanbarangdetail',
                'sinkronisasi_stok_penerimaan'
            );
        }

        header('Content-Type: application/json');
        echo json_encode($result);
    }

    public function hitung_ulang_riwayat_stok()
    {
        $this->cek_akses();
        $tahunanggaran = $this->session->userdata('tahunanggaran');
        $result = $this->Pengaturan_model->hitung_ulang_riwayat_stok($tahunanggaran);

        if (!empty($result['success'])) {
            $this->App->riwayatAktifitas(
                array(
                    'tahunanggaran' => $tahunanggaran,
                    'total_recount' => $result['total']
                ),
                'riwayatstokbarang',
                'hitung_ulang_riwayat_stok'
            );
        }

        header('Content-Type: application/json');
        echo json_encode($result);
    }

}

/* End of file Pengaturan.php */
/* Location: ./application/controllers/Pengaturan.php */

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->is_login();
		$this->load->model('Laporan_model');
		$this->load->model('App_model', 'App');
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

	public function index()
	{
		redirect('home');
	}

	public function laporanstokfifo()
	{
		$tglawal = date('Y-m-d');
		$tglakhir = date('Y-m-d');
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['menu'] = 'laporanstokfifo';	
		$this->load->view('laporan/laporanstokfifo/index', $data);
	}

	public function laporanstokfifo_cetak()
	{
		error_reporting(0);
		$this->load->library('Pdf');

		$jenislaporan 	= $this->uri->segment(3);
		$kdruangan 		= $this->uri->segment(4);
		$kdkelompok 	= $this->uri->segment(5);
		$keybarang 		= $this->uri->segment(6);
		$namaruangan	= "";
		$subjudul = "";


		$where 			= "where tahunanggaran='".$this->session->userdata('tahunanggaran')."' ";
		if ($kdruangan!='-') {
			$where .=" and kdruangan ='".$kdruangan."' ";
			$namaruangan .= $this->db->get_where('ruangan', array('kdruangan' => $kdruangan))->row()->namaruangan;
		}else{
			if ($this->session->userdata('akseslevel')=='2') {
				
				$kdupt = $this->session->userdata('kdupt');
				$where .=" and kdupt ='".$kdupt."' ";			
				$namaruangan .= $this->db->get_where('upt', array('kdupt' => $kdupt))->row()->namaupt;
			}
		}

		if ($kdkelompok!='-') {
			$where .=" and kdkelompok ='".$kdkelompok."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Kelompok Barang : ". $this->db->get_where('kelompokbarang', array('kdkelompok' => $kdkelompok))->row()->namakelompok;
		}

		if ($keybarang!='-') {
			$where .=" and keybarang ='".$keybarang."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Nama Barang : ". $this->db->get_where('barang', array('keybarang' => $keybarang))->row()->namabarang;
		}


		$data['rslaporan'] = $this->Laporan_model->get_laporanstokfifo($where);
		$data['subjudul'] = $subjudul;
		$data['namaruangan'] = strtoupper($namaruangan);

		if ($jenislaporan=='cetak') {
			$this->load->view('laporan/laporanstokfifo/cetak', $data);
		}else{
			$this->load->view('laporan/laporanstokfifo/excel', $data);
		}
	}



	public function laporanpembelian()
	{
		$tglawal = date('Y-m-d');
		$tglakhir = date('Y-m-d');
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['menu'] = 'laporanpembelian';	
		$this->load->view('laporan/laporanpembelian/index', $data);
	}

	public function laporanpembelian_cetak()
	{
		error_reporting(0);
		$this->load->library('Pdf');

		$jenislaporan 	= $this->uri->segment(3);
		$kdruangan 		= $this->uri->segment(4);
		$tglawal 		= date('Y-m-d', strtotime($this->uri->segment(5)));
		$tglakhir 		= date('Y-m-d', strtotime($this->uri->segment(6)));
		$kdkelompok 	= $this->uri->segment(7);
		$keybarang 		= $this->uri->segment(8);
		$namaruangan	= "";
		
		$where 			= "where tahunanggaran='".$this->session->userdata('tahunanggaran')."' and tglterima between '".$tglawal."' and '".$tglakhir."' ";
		$namaruangan = '';

		if ($kdruangan!='-') {
			$where .=" and kdruangan ='".$kdruangan."' ";
			$namaruangan .= $this->db->get_where('ruangan', array('kdruangan' => $kdruangan))->row()->namaruangan;
		}else{
			if ($this->session->userdata('akseslevel')=='2') {
				
				$kdupt = $this->session->userdata('kdupt');
				$where .=" and kdupt ='".$kdupt."' ";			
				$namaruangan .= $this->db->get_where('upt', array('kdupt' => $kdupt))->row()->namaupt;
			}
		}

		if ($kdkelompok!='-') {
			$where .=" and kdkelompok ='".$kdkelompok."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Kelompok Barang : ". $this->db->get_where('kelompokbarang', array('kdkelompok' => $kdkelompok))->row()->namakelompok;
		}

		if ($keybarang!='-') {
			$where .=" and keybarang ='".$keybarang."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Nama Barang : ". $this->db->get_where('barang', array('keybarang' => $keybarang))->row()->namabarang;
		}

		$data['rslaporan'] = $this->Laporan_model->get_laporanpembelian($where);
		$data['subjudul'] = $subjudul;
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['namaruangan'] = strtoupper($namaruangan);

		if ($jenislaporan=='cetak') {
			$this->load->view('laporan/laporanpembelian/cetak', $data);
		}else{
			$this->load->view('laporan/laporanpembelian/excel', $data);
		}
	}

	public function laporanpemakaian()
	{
		$tglawal = date('Y-m-d');
		$tglakhir = date('Y-m-d');
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['menu'] = 'laporanpemakaian';	
		$this->load->view('laporan/laporanpemakaian/index', $data);
	}

	public function laporanpemakaian_cetak()
	{
		error_reporting(0);
		$this->load->library('Pdf');

		$jenislaporan 	= $this->uri->segment(3);
		$kdruangan 		= $this->uri->segment(4);
		$tglawal 		= date('Y-m-d', strtotime($this->uri->segment(5)));
		$tglakhir 		= date('Y-m-d', strtotime($this->uri->segment(6)));
		$kdkelompok 	= $this->uri->segment(7);
		$keybarang 		= $this->uri->segment(8);
		$namaruangan	= "";
		
		$where 			= "where tahunanggaran='".$this->session->userdata('tahunanggaran')."' and tglkeluar between '".$tglawal."' and '".$tglakhir."' ";
		if ($kdruangan!='-') {
			$where .=" and kdruangan ='".$kdruangan."' ";
			$namaruangan .= $this->db->get_where('ruangan', array('kdruangan' => $kdruangan))->row()->namaruangan;
		}else{
			if ($this->session->userdata('akseslevel')=='2') {
				
				$kdupt = $this->session->userdata('kdupt');
				$where .=" and kdupt ='".$kdupt."' ";			
				$namaruangan .= $this->db->get_where('upt', array('kdupt' => $kdupt))->row()->namaupt;
			}
		}

		if ($kdkelompok!='-') {
			$where .=" and kdkelompok ='".$kdkelompok."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Kelompok Barang : ". $this->db->get_where('kelompokbarang', array('kdkelompok' => $kdkelompok))->row()->namakelompok;
		}

		if ($keybarang!='-') {
			$where .=" and keybarang ='".$keybarang."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Nama Barang : ". $this->db->get_where('barang', array('keybarang' => $keybarang))->row()->namabarang;
		}

		$data['rslaporan'] = $this->Laporan_model->get_laporanpemakaian($where);
		$data['subjudul'] = $subjudul;
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['namaruangan'] = strtoupper($namaruangan);

		if ($jenislaporan=='cetak') {
			$this->load->view('laporan/laporanpemakaian/cetak', $data);
		}else{
			$this->load->view('laporan/laporanpemakaian/excel', $data);
		}
	}


	public function daftarmutasipersediaan()
	{
		$tglawal = date('Y-m-d');
		$tglakhir = date('Y-m-d');
		$data['akseslevel'] = $this->session->userdata('akseslevel');
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['menu'] = 'daftarmutasipersediaan';	
		$this->load->view('laporan/daftarmutasipersediaan/index', $data);
	}

	public function daftarmutasipersediaan_cetak()
	{
		error_reporting(0);
		$this->load->library('Pdf');

		$jenislaporan 	= $this->uri->segment(3);
		$tglawal 	= $this->uri->segment(4);
		$tglakhir 	= $this->uri->segment(5);
		
		$kdruangan 		= $this->uri->segment(6);
		$kdkelompok 	= $this->uri->segment(7);
		$keybarang 		= $this->uri->segment(8);
		$namaruangan	= "";
		

		/**
			DAFTAR PERSEDIAAN LAMA MENGGUNAKAN HARGA BELI AVERAGE
		**/

		/**
		$where 			= "where tahunanggaran='".$this->session->userdata('tahunanggaran')."' and keybarang is not null and jumlahunit_saldoawal+jumlahunit_penambahan+jumlahunit_pemakaian>0 ";
		if ($kdruangan!='-') {
			$where .=" and kdruangan ='".$kdruangan."' ";
			$namaruangan .= $this->db->get_where('ruangan', array('kdruangan' => $kdruangan))->row()->namaruangan;
		}else{
			if ($this->session->userdata('akseslevel')=='2') {
				
				$kdupt = $this->session->userdata('kdupt');
				$where .=" and kdupt ='".$kdupt."' ";			
				$namaruangan .= $this->db->get_where('upt', array('kdupt' => $kdupt))->row()->namaupt;
			}
		}

		if ($kdkelompok!='-') {
			$where .=" and kdkelompok ='".$kdkelompok."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Kelompok Barang : ". $this->db->get_where('kelompokbarang', array('kdkelompok' => $kdkelompok))->row()->namakelompok;
		}

		if ($keybarang!='-') {
			$where .=" and keybarang ='".$keybarang."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Nama Barang : ". $this->db->get_where('barang', array('keybarang' => $keybarang))->row()->namabarang;
		}

		$data['rslaporan'] = $this->Laporan_model->get_daftarmutasipersediaan($where);
		$data['subjudul'] = $subjudul;
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['namaruangan'] = strtoupper($namaruangan);
		if ($jenislaporan=='cetak') {
			$this->load->view('laporan/daftarmutasipersediaan/cetak', $data);
		}else{
			$this->load->view('laporan/daftarmutasipersediaan/excel', $data);
		}
		**/


		/**
		DAFTAR PERSEDIAAN SEBELUM GROUPING
		$where 			= "where tahunanggaran='".$this->session->userdata('tahunanggaran')."' and keybarang is not null and qtysaldoawal+qtypenerimaan+qtypengeluaran>0 ";
		if ($kdruangan!='-') {
			$where .=" and kdruangan ='".$kdruangan."' ";
			$namaruangan .= $this->db->get_where('ruangan', array('kdruangan' => $kdruangan))->row()->namaruangan;
		}else{
			if ($this->session->userdata('akseslevel')=='2') {
				
				$kdupt = $this->session->userdata('kdupt');
				$where .=" and kdupt ='".$kdupt."' ";			
				$namaruangan .= $this->db->get_where('upt', array('kdupt' => $kdupt))->row()->namaupt;
			}
		}

		if ($kdkelompok!='-') {
			$where .=" and kdkelompok ='".$kdkelompok."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Kelompok Barang : ". $this->db->get_where('kelompokbarang', array('kdkelompok' => $kdkelompok))->row()->namakelompok;
		}

		if ($keybarang!='-') {
			$where .=" and keybarang ='".$keybarang."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Nama Barang : ". $this->db->get_where('barang', array('keybarang' => $keybarang))->row()->namabarang;
		}

		$data['rslaporan'] = $this->Laporan_model->get_daftarmutasipersediaan_fifo($where);
		$data['subjudul'] = $subjudul;
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['namaruangan'] = strtoupper($namaruangan);
		if ($jenislaporan=='cetak') {
			$this->load->view('laporan/daftarmutasipersediaan/cetak_fifo', $data);
		}else{
			$this->load->view('laporan/daftarmutasipersediaan/excel_fifo', $data);
		}
		**/


		$kdupt = '';
		$where 			= "where tahunanggaran='".$this->session->userdata('tahunanggaran')."' and keybarang is not null";
		if ($kdruangan!='-') {
			$where .=" and kdruangan ='".$kdruangan."' ";
			$namaruangan .= $this->db->get_where('ruangan', array('kdruangan' => $kdruangan))->row()->namaruangan;
			$kdupt = '';
		}else{
			if ($this->session->userdata('akseslevel')=='2') {
				
				$kdupt = $this->session->userdata('kdupt');
				$where .=" and kdupt ='".$kdupt."' ";			
				$namaruangan .= $this->db->get_where('upt', array('kdupt' => $kdupt))->row()->namaupt;
			}else{
				$where .= '';
				$namaruangan = '';
			}
		}

		if ($kdkelompok!='-') {
			$where .=" and kdkelompok ='".$kdkelompok."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Kelompok Barang : ". $this->db->get_where('kelompokbarang', array('kdkelompok' => $kdkelompok))->row()->namakelompok;
		}

		if ($keybarang!='-') {
			$where .=" and keybarang ='".$keybarang."' ";
			if (!empty($subjudul)) { $subjudul .= " | "; }
			$subjudul .= "Nama Barang : ". $this->db->get_where('barang', array('keybarang' => $keybarang))->row()->namabarang;
		}
		
		// echo "SELECT keybarang, hargabelisatuan, kdruangan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, namaruangan, kdupt
		// 		FROM v_penerimaanbarangdetail_all
		// 		" . $where . "
		// 		GROUP BY keybarang, hargabelisatuan, kdruangan, tahunanggaran, kdbarang, kdkelompok, keyakun5, merk, namabarang, satuan, `type`, namaruangan, kdupt
		// 		ORDER BY kdkelompok ASC, namabarang ASC, tglterima ASC";

		// exit();

		$data['rslaporan'] = $this->Laporan_model->get_daftarmutasipersediaan_fifo($where, $kdruangan, $kdupt);
		$data['subjudul'] = $subjudul;
		$data['tglawal'] = $tglawal;
		$data['tglakhir'] = $tglakhir;
		$data['namaruangan'] = strtoupper($namaruangan);
		$data['kdruangan'] = $kdruangan;
		$data['kdupt'] = $kdupt;
		$data['tahunanggaran'] = $this->session->userdata('tahunanggaran');

		if ($jenislaporan=='cetak') {
			$this->load->view('laporan/daftarmutasipersediaan/cetak_fifo_grouping', $data);
		}else{
			$this->load->view('laporan/daftarmutasipersediaan/excel_fifo_grouping', $data);
		}


	}

	public function bapersediaan()
	{
		$data['tglpersediaan'] = date('Y-m-d');
		$data['akseslevel']    = $this->session->userdata('akseslevel');
		$data['menu']          = 'laporanbapersediaan';
		$this->load->view('laporan/bapersediaan/index', $data);
	}

	public function bapersediaan_cetak()
	{
		error_reporting(0);
		$this->load->library('Pdf');

		$jenislaporan  = $this->uri->segment(3);
		$tglraw        = $this->uri->segment(4);
		$kdruangan     = $this->uri->segment(5);

		$tglpersediaan = (!empty($tglraw) && strtotime($tglraw)) ? date('Y-m-d', strtotime($tglraw)) : date('Y-m-d');
		$akseslevel    = $this->session->userdata('akseslevel');
		$tahunanggaran = $this->session->userdata('tahunanggaran');

		if ($akseslevel == '1') {
			$kdruangan = $this->session->userdata('kdruangan');
		}

		if (empty($kdruangan) || $kdruangan == '-') {
			$pesan = '<div class="alert alert-warning alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>Nama sekolah belum dipilih!</div>';
			$this->session->set_flashdata('pesan', $pesan);
			redirect('laporan/bapersediaan');
			exit();
		}

		$whereRuangan = array('kdruangan' => $kdruangan);
		if ($akseslevel == '2') {
			$whereRuangan['kdupt'] = $this->session->userdata('kdupt');
		}
		$rowruangan = $this->db->get_where('ruangan', $whereRuangan)->row();
		if (!$rowruangan) {
			$pesan = '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>Data sekolah tidak ditemukan atau tidak memiliki akses!</div>';
			$this->session->set_flashdata('pesan', $pesan);
			redirect('laporan/bapersediaan');
			exit();
		}

		$rslaporan = $this->Laporan_model->get_bapersediaan($tahunanggaran, $kdruangan, $tglpersediaan);
		$kelompok_list = array();
		$total_keseluruhan = 0;

		if ($rslaporan->num_rows() > 0) {
			foreach ($rslaporan->result() as $row) {
				$kdkelompok = $row->kdkelompok;
				if (!isset($kelompok_list[$kdkelompok])) {
					$kelompok_list[$kdkelompok] = array(
						'kdkelompok'   => $kdkelompok,
						'namakelompok' => $row->namakelompok,
						'subtotal'     => 0,
						'items'        => array(),
					);
				}

				$volume      = (int)$row->volume;
				if ($volume <= 0) {
					continue;
				}
				$hargasatuan = (float)$row->hargasatuan;
				$jumlahharga = $volume * $hargasatuan;

				$kelompok_list[$kdkelompok]['items'][] = (object)array(
					'namabarang'  => $row->namabarang,
					'volume'      => $volume,
					'satuan'      => $row->satuan,
					'hargasatuan' => $hargasatuan,
					'jumlahharga' => $jumlahharga,
					'ket'         => '',
				);
				$kelompok_list[$kdkelompok]['subtotal'] += $jumlahharga;
				$total_keseluruhan += $jumlahharga;
			}
		}

		$data['kelompok_list']     = $kelompok_list;
		$data['total_keseluruhan'] = $total_keseluruhan;
		$data['tglpersediaan']     = $tglpersediaan;
		$data['tahunanggaran']     = $tahunanggaran;
		$data['kdruangan']         = $kdruangan;
		$data['namaruangan']       = strtoupper($rowruangan->namaruangan);
		$data['alamatruangan']     = $rowruangan->alamat;
		$data['ttd_ks']            = $this->db->query("SELECT * FROM penandatangan WHERE kdruangan = ? AND kdttd = 'KS' ORDER BY statusaktif DESC, idpenandatangan DESC LIMIT 1", array($kdruangan))->row();
		$data['ttd_pb']            = $this->db->query("SELECT * FROM penandatangan WHERE kdruangan = ? AND kdttd = 'PB' ORDER BY statusaktif DESC, idpenandatangan DESC LIMIT 1", array($kdruangan))->row();

		if ($jenislaporan == 'cetak') {
			$this->load->view('laporan/bapersediaan/cetak', $data);
		} else {
			$this->load->view('laporan/bapersediaan/excel', $data);
		}
	}


}

/* End of file Laporan.php */
/* Location: ./application/controllers/Laporan.php */
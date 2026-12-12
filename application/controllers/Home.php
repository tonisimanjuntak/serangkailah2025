<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->is_login();
		$this->load->model('Home_model');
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
		$tahunanggaran = $this->session->userdata('tahunanggaran');
		$akseslevel    = $this->session->userdata('akseslevel');
		$kdruangan     = $this->session->userdata('kdruangan');
		$kdupt         = ($akseslevel == '2') ? $this->session->userdata('kdupt') : '';

		$rsPerruangan = $this->db->query(
			"SELECT * FROM bataswaktuperruangan WHERE kdruangan = ?",
			array($kdruangan)
		);

		$data['rsPerruangan']       = $rsPerruangan;
		$data['rowpengaturan']      = $this->db->query("SELECT * FROM pengaturan LIMIT 1")->row();
		$data['is_batas_terlewati'] = $this->isBatasPenginputan();
		$data['tahunanggaran']      = $tahunanggaran;
		$data['akseslevel']         = $akseslevel;
		$data['menu']               = 'home';

		if ($akseslevel != '1') {
			$summary = $this->Home_model->get_admin_summary($tahunanggaran, $kdupt);
			$data['jumlahupt']         = $summary['jumlahupt'];
			$data['jumlahsekolah']     = $summary['jumlahsekolah'];
			$data['jumlahpengguna']    = $summary['jumlahpengguna'];
			$data['summary']           = $summary;
			$data['trend']             = $this->Home_model->get_monthly_trend($tahunanggaran, '', $kdupt);
			$data['kelompok_chart']    = $this->Home_model->get_kelompok_breakdown($tahunanggaran, '', $kdupt);
			$data['top_sekolah']       = $this->Home_model->get_top_sekolah($tahunanggaran, $kdupt, 6);
			$data['recent_activities'] = $this->Home_model->get_recent_activities(10);

			$this->load->view('home', $data);
		} else {
			$data['sekolah']        = $this->Home_model->get_sekolah_info($kdruangan);
			$data['summary']        = $this->Home_model->get_sekolah_summary($tahunanggaran, $kdruangan);
			$data['trend']          = $this->Home_model->get_monthly_trend($tahunanggaran, $kdruangan, '');
			$data['kelompok_chart'] = $this->Home_model->get_kelompok_breakdown($tahunanggaran, $kdruangan, '');
			$data['rsStok']         = $this->Home_model->get_stok_sekolah($tahunanggaran, $kdruangan);
			$data['recent_trx']     = $this->Home_model->get_recent_transactions_sekolah($tahunanggaran, $kdruangan, 6);

			$this->load->view('home_ruangan', $data);
		}
	}


	public function riwayataktifitas()
	{		
		$data['menu'] = 'home';	
		$this->load->view('riwayataktifitas', $data);
	}


	public function listriwayat()
	{
		$this->db->reset_query();
		$Datatables = new $this->Datatables;
		$Datatables->tabelview = 'riwayataktifitas';
		$Datatables->column_order = array('id', 'deskripsi', 'namapengguna', 'namatabel', 'namafunction', null);
		$Datatables->column_search = array('deskripsi', 'namapengguna', 'namatabel', 'namafunction');
		$Datatables->order_array = array('inserted_date' => 'desc');

		
		//Where Condition
		$idpengguna = $_POST['idpengguna'];
		$tglawal = $_POST['tglawal'];
		$tglakhir = $_POST['tglakhir'];
		
		
		
		$where = " CAST(inserted_date as date) between '$tglawal' and '$tglakhir' ";
		if (!empty($idpengguna)) {
			$where .= " and idpengguna = '" . $idpengguna . "' ";
		}

		// echo json_encode(['error' => $where]);
		// exit();

		$Datatables->where_condition = $where;


		// static value
		$Datatables->search_value = $this->input->post('search')['value'];
		$Datatables->length_row = $this->input->post('length');
		$Datatables->start_row = $this->input->post('start');
		$urutkan = $this->input->post('order');
		if (isset($urutkan)) {
			$Datatables->num_order_colomn = $urutkan['0']['column'];
			$Datatables->num_order_dir = $urutkan['0']['dir'];
		} else {
			$Datatables->num_order_colomn = NULL;
			$Datatables->num_order_colomn = NULL;
		}
		//-- 

		$RsData = $Datatables->get_datatables();
		$no = $this->input->post('start');
		$data = array();

		if ($RsData->num_rows() > 0) {
			foreach ($RsData->result() as $rowdata) {
				$no++;
				$row = array();
				$row[] = $rowdata->id;
				$row[] = $rowdata->deskripsi;
				$row[] = $rowdata->namapengguna;
				$row[] = $rowdata->namatabel;
				$row[] = $rowdata->namafunction;
				$row[] = since($rowdata->inserted_date);
				$data[] = $row;
			}
		}

		$output = array(
			"draw" => $this->input->post('draw'),
			"recordsTotal" => $Datatables->count_all(),
			"recordsFiltered" => $Datatables->count_filtered(),
			"data" => $data,
		);

		//output to json format
		echo json_encode($output);
	}
}

/* End of file Home.php */
/* Location: ./application/controllers/Home.php */
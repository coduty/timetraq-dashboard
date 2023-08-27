<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends MX_Controller {

	public $data = array();

	public function __construct() {
		parent::__construct();
		if(!$this->session->userdata('logged_in')) {
			redirect('login');
		}
		$this->load->model('M_home');
	}

	public function index() {
		$data = $this->data;
		$data['user'] = $this->M_home->getUserByID($this->session->userdata('logged_in')['USER_ID']);
		$data['absensi'] = $this->M_home->list_absensi($this->session->userdata('logged_in')['USER_ID']);
		$data['last_absensi'] = $this->M_home->get_last_absen($this->session->userdata('logged_in')['USER_ID']);
		$this->load->view('v_home',$data);
	}

	public function success() {
		$data = $this->data;
		$this->load->view('v_thanks',$data);
	}



	public function submit_absen() {
		$user = array();

		$tipe = $this->input->post('absen_type');
		$id_schedule = $this->input->post('employee_schedule_id');
		$date = $this->input->post('tanggal');
		$notes = $this->input->post('notes');
		
		if ($tipe=="clockin"){
			if(!$this->M_home->get_absen_sekarang($id_schedule,$date)){
				if ($this->M_home->absen_masuk($id_schedule,$date,$notes)) {
					$this->session->set_flashdata('success', ' <i class="material-icons small">warning</i> Selamat, Anda berhasil absen masuk!');
					redirect('home');
				}else{
					$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Maaf ada kesalahan system. silahkan coba lagi');
					redirect('home');
				}
			}else{
				$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i>Anda sudah absen masuk');
				redirect('home');
			}
		}else{
			if ($this->M_home->absen_pulang($id_schedule,$date,$notes)) {
				$this->session->set_flashdata('success', ' <i class="material-icons small">warning</i> Selamat, Anda berhasil absen pulang!');
				redirect('home');
			}else{
				$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Maaf ada kesalahan system. silahkan coba lagi');
				redirect('home');
			}
		}
	}

}
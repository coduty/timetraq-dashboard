<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Profile extends MX_Controller {

	public $data = array();

	public function __construct() {
		parent::__construct();		
		if(!$this->session->userdata('logged_in')) {
			redirect('login');
		}
		$this->load->model('home/M_home');
	}

	public function index() {
		$data = $this->data;
		$data['user'] = $this->M_home->getUserByID($this->session->userdata('logged_in')['USER_ID']);
		$this->load->view('v_profile',$data);
	}
	
	public function dashboard() {
		$data = $this->data;
		$userID = $this->session->userdata('logged_in')['USER_ID'];
		$data['courses'] = $this->M_member->list_course("",5);
		if ($this->session->userdata('logged_in')['ADMIN']==false){
			redirect('member');
		}else{
			if($this->session->userdata('logged_in')['PENGAJAR']==true){
				$data['course_dashboard'] = $this->M_member->list_komisi_kelas($userID);
				$data['course_summary'] = $this->M_member->info_pengajar($userID);
			}else{
				redirect('member');
			}
		}
		$this->load->view('v_dashboard',$data);
	}

	public function req_referal() {
		$msg = "";
		if ($this->M_member->req_referal()) {
			$msg = "Terima kash, Pengajuan anda akan segera kami proses.";
			$this->session->set_flashdata('success', $msg);
			redirect('member');
		}
		else {
			$msg = "Maaf ada kesalahan sistem, silahkan ulangi lagi";
			$this->session->set_flashdata('failed', $msg);
			redirect('member');
		}
	}
}
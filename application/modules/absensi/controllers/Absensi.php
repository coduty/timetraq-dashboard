<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Absensi extends MX_Controller {

	public $data = array();

	public function __construct() {
		parent::__construct();
		$metapage = "kelas";
		$this->data['title'] = "Recook - Kelas Baking Online Terbesar di Indonesia";
		$this->data['metatitle'] = "Recook - Kelas Baking Online Terbesar di Indonesia";
		$this->data['metakeywords'] = "";
		$this->data['metadescription'] = "";
		$this->data['metaabstract'] = "";
		$this->data['metamytopic'] = "";
		
		$this->load->model('M_courses');
	}

	public function index() {
		$data = $this->data;
		$this->load->view('v_absensi',$data);
	}
	
	public function detail($id_kelas,$voucher_code=0) {
		$data = $this->data;
		$data['detail_kelas'] = $this->M_courses->list_courses($id_kelas);
		$data['voucher'] = array();
		if($voucher_code!==0){
			$data['voucher'] = $this->M_payment->getReferal($voucher_code);
			if($data['voucher']){
				$data['voucher']['total_potongan'] = $data['detail_kelas']["harga"]-($data['voucher']['referal_value']/100*$data['detail_kelas']["harga"]);
			}else{
				$data['voucher'] = $this->M_payment->getVoucher($voucher_code);
				if($data['voucher']){
					$data['voucher']['total_potongan'] = $data['detail_kelas']["harga"]-($data['voucher']['voucher_value']/100*$data['detail_kelas']["harga"]);
				}	
			}
		}
		
		$data['jumlah_kelas'] = count($this->M_courses->count_courses($data['detail_kelas']['id_pengajar']));
		if($this->session->userdata('logged_in')) {
			if(empty($this->session->userdata('logged_in')['ADMIN'])){
				$paid_class = $this->M_courses->paid_courses($id_kelas);
				if($paid_class){
					$this->load->view('v_detail_paid',$data);
				}else{
					$this->load->view('v_detail',$data);
				}
			}else{
				if ($this->session->userdata('logged_in')['ADMIN']==true){
					$this->load->view('v_detail_admin',$data);
				}else{
					$paid_class = $this->M_courses->paid_courses($id_kelas);
					if($paid_class){
						$this->load->view('v_detail_paid',$data);
					}else{
						$this->load->view('v_detail',$data);
					}
				}
			}
		}else{
			$this->load->view('v_detail',$data);
		}
	}
	
}
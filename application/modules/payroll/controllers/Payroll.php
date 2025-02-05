<?php
defined('BASEPATH') or exit('no direct script access allowed');

class Payroll extends MX_Controller
{
	
	public function __construct()
	{

		parent::__construct();
		if (!$this->session->userdata('logged_in')) {
			redirect('login', 'index');
		}
		$this->load->library('form_validation');

		$this->data = array();
		
		$this->data['user_profile'] = $this->session->userdata('logged_in');

		//--Start Get User Group Privillege
		$this->load->model('menu/M_menu');
		$this->load->model('user_group/M_user_group');

		//Group Menu Privillege
		$menuPrivillege = $this->M_menu->getMenuByGroup($this->session->userdata('logged_in')['USER_GROUP_ID']);
		$this->data['menu_privillege'] = $menuPrivillege;

		//Get Group Action Privillege
		$menu_id = $this->M_menu->getSubMenuId($menuPrivillege, $this->uri->segment(1));
		$this->data['access_privillege'] = $this->M_menu->getAccessPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'], $menu_id);
		$this->data['element_privillege'] = $this->M_menu->getAccessElementPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'], $menu_id);
		//--End User Group Privillege

		$this->data['msg'] = "";

		$this->load->model('M_Payroll');
		$this->load->model('user/M_user');

	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->data["Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'],getenv('HOST_API')."/v1/account/1"),true);
			$this->data["payroll"] = $this->data["Payroll_list"]["config"]["payroll"];
			$this->data["deduction"] = $this->data["Payroll_list"]["config"]["payroll"]["deduction"];
			$this->data["allowance"] = $this->data["Payroll_list"]["config"]["payroll"]["allowance"];
			$this->load->view('v_list', $this->data);
		}
	}

	public function detail_location($location_id=0)
	{
		$this->data["location_detail"] = $this->M_client_sgr->getLocationById($location_id);
		$this->data["employee_list"] = $this->M_client_sgr->getListEmployeeByLocationId($location_id);
		//print_r($this->data["employee_list"]);echo '<br>';
		$this->data["pinpoint"] = json_decode($this->data["location_detail"]["pinpoint"], true);
		//print_r($this->data["pinpoint"]);die;
		$this->data["shift"] = json_decode($this->data["location_detail"]["available_shifts"], true);
		$this->load->view('v_detail_location', $this->data);
	}

	public function add()
	{
		$this->load->library('form_validation');
		$this->data["user_group_list"] = $this->M_user_group->getList();
		$this->load->view('v_form', $this->data);
	}

	public function edit($user_id = 0)
	{
		$this->load->library('form_validation');
		$this->data["data"] = $this->M_user->getById($user_id);
		$this->data["user_group_list"] = $this->M_user_group->getList();
		$this->load->view('v_form', $this->data);
	}

	public function save()
	{

		$btnSubmit = $this->input->post('btnSubmit');
		$name = $this->input->post('judul');
		$content = $this->input->post('content');
		$active = ($this->input->post('active')=='on' ? "active" : "inactive");
		$date_range = $this->input->post('daterange');
		$date_range_exp = explode(' - ',(string)$date_range);
		$active_start = $date_range_exp[0];
		$active_end = $date_range_exp[1];

		if ($btnSubmit == 'save') {

			//process insert
			$dataInsert = array();
			$dataInsert['name'] = $name;
			$dataInsert['content'] = $content;
			$dataInsert['status'] = $active;
			$dataInsert['active_start'] = $active_start;
			$dataInsert['active_end'] = $active_end;

			$body_str=json_encode($dataInsert,true);
			$url=getenv('HOST_API')."/v1/Payroll";
			$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"POST",$body_str),true);
			if($result['status']==true){
				$this->session->set_flashdata('success', 'Selamat, Pengumuman Berhasil Diinput!');
			}else{
				$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
			}
			redirect('Payroll');
		}
	}

	public function del($id)
	{
		$url=getenv('HOST_API')."/v1/Payroll/".$id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"DELETE"),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Pengumuman berhasil dihapus');
		} else {
			$this->session->set_flashdata('failed', 'Maaf, Ada kesalahan. Data tidak berhasil dihapus.');
		}
		redirect('Payroll');
	}

	public function publish($id, $tipe)
	{
		$dataInsert['status'] = $tipe;
		$body_str=json_encode($dataInsert,true);
		$url=getenv('HOST_API')."/v1/Payroll/".$id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$body_str),true);
		if($result['status']==true){
			if ($tipe == 'active') {
				$this->session->set_flashdata('success', 'Selamat, Pengumuman sukses diaktifkan');
			} else {
				$this->session->set_flashdata('failed', 'Selamat, Pengumuman sukses di non-aktifkan');
			}
		} else {
			$this->session->set_flashdata('failed', 'Maaf, Ada kesalahan. Data tidak berhasil diubah.');
		}
		redirect('Payroll');
	}

	function view_data_query()
	{
		$query  = "SELECT a.*, b.jumlah_location
					from clients a 
					Left JOIN (
						SELECT account_client_id, count(id) as jumlah_location
						FROM client_locations GROUP BY account_client_id) b on a.id=b.account_client_id";
		$search = array('name', 'email');
		$where = null;
		$isWhere = null;
		$isGroupBy = null;
		header('Content-Type: application/json');
		echo $this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy);
	}
}

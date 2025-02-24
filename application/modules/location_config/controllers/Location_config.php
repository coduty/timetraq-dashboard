<?php
defined('BASEPATH') or exit('no direct script access allowed');

class Location_config extends MX_Controller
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

		$this->load->model('M_location_config');
		$this->load->model('user/M_user');
		$this->load->model('client/M_client');

	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->data["location_list"] = $this->M_location_config->getListLocation(0);
			
			$this->load->view('v_list', $this->data);
		}
	}

	public function detail_location($location_id=0)
	{
		$this->data["location_detail"] = $this->M_client->getLocationById($location_id);
		$this->data["location_id"] = $location_id;
		// Master Config
		$this->data["Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/account/config"), true);
		$this->data["allowance"] = isset($this->data["Payroll_list"]["payroll"]["allowance"]) ? $this->data["Payroll_list"]["payroll"]["allowance"] : [];
		$this->data["deduction"] = isset($this->data["Payroll_list"]["payroll"]["deduction"]) ? $this->data["Payroll_list"]["payroll"]["deduction"] : [];

		// Location Config
		$this->data["Location_Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/location/config/" . $location_id), true);
		$this->data["location_allowance"] = isset($this->data["Location_Payroll_list"]["payroll"]["allowance"]) ? $this->data["Location_Payroll_list"]["payroll"]["allowance"] : [];
		$this->data["location_deduction"] = isset($this->data["Location_Payroll_list"]["payroll"]["deduction"]) ? $this->data["Location_Payroll_list"]["payroll"]["deduction"] : [];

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
		$data["payroll"]["allowance"] = json_decode($this->input->post('checked_allowance'), true);
		$data["payroll"]["deduction"] = json_decode($this->input->post('checked_deduction'), true);
		$location_id = $this->input->post('location_id');
		$data = json_encode($data,1);

		// Hit update config
		$url=getenv('HOST_API')."/v1/location/config/".$location_id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$data),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Config Lokasi Berhasil Diubah!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('location_config/detail_location/'.$location_id);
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
		$location = $this->input->post('location');
		$query  = "SELECT *
					from vw_employee_placement_location_resign";
		$search = array('fullname', 'email');
		$where = null;
		$isWhere = "location_id=".$location." AND resign_date is null";
		$isGroupBy = null;
		header('Content-Type: application/json');
		echo $this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy);
	}

	function get_allowance_deduction()
	{
		$location_id = $this->input->post('location');

		// Location Config
		$this->data["Location_Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'], getenv('HOST_API') . "/v1/location/config/" . $location_id), true);
		$this->data["location_allowance"] = isset($this->data["Location_Payroll_list"]["payroll"]["allowance"]) ? $this->data["Location_Payroll_list"]["payroll"]["allowance"] : [];
		$this->data["location_deduction"] = isset($this->data["Location_Payroll_list"]["payroll"]["deduction"]) ? $this->data["Location_Payroll_list"]["payroll"]["deduction"] : [];
		
		// Set header response sebagai JSON
		header('Content-Type: application/json');
		echo json_encode($this->data["Location_Payroll_list"]);
		exit; // Pastikan tidak ada output tambahan
	}
}

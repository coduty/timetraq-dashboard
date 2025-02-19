<?php
defined('BASEPATH') or exit('no direct script access allowed');

class Payroll_config extends MX_Controller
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

		$this->load->model('M_payroll_config');
		$this->load->model('user/M_user');

	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->data["Payroll_list"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'],getenv('HOST_API')."/v1/account/config"),true);
			
			$this->data["approver_max_level"] = $this->data["Payroll_list"]["approver_max_level"];
			$this->data["feature_flag"] = $this->data["Payroll_list"]["feature_flag"];
			$this->data["payroll"] = $this->data["Payroll_list"]["payroll"];
			$this->data["deduction"] = $this->data["Payroll_list"]["payroll"]["deduction"];
			if($this->data["deduction"] != null){
				$this->data["deduction_string"] = implode(", ", $this->data["Payroll_list"]["payroll"]["deduction"]);
			}else{
				$this->data["deduction_string"] = "";
			}
			$this->data["allowance"] = $this->data["Payroll_list"]["payroll"]["allowance"];
			if($this->data["allowance"] != null){
				$this->data["allowance_string"] = implode(", ", $this->data["Payroll_list"]["payroll"]["allowance"]);
			}else{
				$this->data["allowance_string"] = "";
			}
			$this->load->view('v_list', $this->data);
		}
	}

	public function save()
	{

		$btnSubmit = $this->input->post('btnSubmit');
		$type = $this->input->post('type');
		$x=2;if($type=="allowance"){$x=1;}
		$objectsAllowance = $this->input->post('objectsAllowance'.$x);
		$objectsDeduction = $this->input->post('objectsDeduction'.$x);
		$approver_max_level = (int)$this->input->post('approver_max_level');
		$feature_flag = ($this->input->post('feature_flag') === "") ? null : $this->input->post('feature_flag');
		
		// convert value
		if ($objectsAllowance!=null){
			$objectsAllowance = json_encode(str_getcsv($objectsAllowance),1);
		}
		if ($objectsDeduction!=null){
			$objectsDeduction = json_encode(str_getcsv($objectsDeduction),1);
		}
		// join for param
		$config=array();
		$config['approver_max_level']=$approver_max_level;
		$config['feature_flag']=$feature_flag;
		$config['payroll']['allowance']=json_decode($objectsAllowance,true);
		$config['payroll']['deduction']=json_decode($objectsDeduction,true);
		$config= json_encode($config,true);

		// Hit update config
		$url=getenv('HOST_API')."/v1/account/config";
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$config),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Config Berhasil Diubah!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}

		redirect('payroll_config');
	}
}

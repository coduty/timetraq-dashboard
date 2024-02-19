<?php
defined('BASEPATH') or exit('no direct script access allowed');

class User extends MX_Controller
{

	public function __construct()
	{

		parent::__construct();
		if (!$this->session->userdata('logged_in')) {
			redirect('login', 'index');
		}
		$this->load->library('form_validation');

		$this->data = array();

		$this->load->model('user/M_user');
		
		$this->data['user_profile'] = $this->session->userdata('logged_in');

		//--Start Get User Group Privillege
		$this->load->model('menu/M_menu');
		$this->load->model('user_group/M_user_group');

		//Group Menu Privillege
		$menuPrivillege = $this->M_menu->getMenuByGroup($this->session->userdata('logged_in')['USER_GROUP_ID']);
		$this->data['menu_privillege'] = $menuPrivillege;

		//Get Group Action Privillege
		$menu_id = $this->M_menu->getSubMenuId($menuPrivillege, $this->uri->segment(1));
		$accessPrivillege = $this->M_menu->getAccessPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'], $menu_id);
		$this->data['access_privillege'] = $accessPrivillege;
		//--End User Group Privillege

		$this->data['msg'] = "";

		$this->load->model('client/M_client');
	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->load->view('v_list', $this->data);
		}
	}
	
	public function detail($user_id = 0)
	{
		$url=getenv('HOST_API')."/v1/employee/".$user_id;
		$this->data["data"] = json_decode($this->httpGet($url),true);
		if (empty($this->data['data'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->data["absences"] = $this->M_user->getAbsenceById($user_id,date('n'),date('Y'));
			// $this->data["phone"] = json_decode($this->data["data"]["phone_number"], true);
			// $this->data["address"] = json_decode($this->data["data"]["address"], true);
			// $this->data["document"] = json_decode($this->data["data"]["document"], true);
			$this->data["phone"] = $this->data["data"]["phone_number"];
			$this->data["address"] = $this->data["data"]["address"];
			$this->data["document"] = $this->data["data"]["document"];
			$this->load->view('v_detail', $this->data);
		}
	}
	
	public function absence_detail($absence_id)
	{
		$this->data["absence"] = $this->M_user->getAbsenceByAbsenceId($absence_id);
		$this->data["event"] = $this->M_user->getEventByAbsenceId($absence_id);
		$v=0;
		foreach ($this->data["event"] as $key => $ev) {
			$w=0;
			$evidence = json_decode($ev["evidence"], true);
			foreach ($evidence as $key => $evev) {
				$break_ev=explode(";",$evev);
				if(empty($break_ev[1])){
					$break_ev[1]="";
				}
				$url=getenv('HOST_API')."/v1/document/download?key=".$break_ev[0];
				$response_evev=json_decode($this->httpGet($url),true);
				if(!empty($response_evev['url'])){
					$this->data["event"][$v]['gambar_evidence'][$w]['url']=$response_evev['url'];
					$this->data["event"][$v]['gambar_evidence'][$w]['time']=$break_ev[1];
				}else{
					$this->data["event"][$v]['gambar_evidence'][$w]['url']="";
					$this->data["event"][$v]['gambar_evidence'][$w]['time']=$break_ev[1];
				}
				$w=$w+1;
			}
			$v=$v+1;
		}
		$this->data["data"] = $this->M_user->getById($this->data["absence"]["user_id"]);
		$this->data["phone"] = json_decode($this->data["data"]["phone_number"], true);
		$this->data["address"] = json_decode($this->data["data"]["address"], true);
		$this->data["document"] = json_decode($this->data["data"]["document"], true);
		$this->data["pinpoint"] = json_decode($this->data["absence"]["pinpoint"], true);
		$this->data["evidence"] = json_decode($this->data["absence"]["evidence"], true);
		if(!empty($this->data["evidence"]['in'])){
			$x=0;
			foreach ($this->data["evidence"]['in'] as $key => $dtin) {
				$url=getenv('HOST_API')."/v1/document/download?key=".$dtin;
				$response_in=json_decode($this->httpGet($url),true);
				if(!empty($response_in['url'])){
					$this->data["evidence"]['in'][$x]=$response_in['url'];
				}else{
					$this->data["evidence"]['in'][$x]="";
				}
				$x=$x+1;
			}
		}
		if(!empty($this->data["evidence"]['out'])){
			$y=0;
			foreach ($this->data["evidence"]['out'] as $key => $dtout) {
				$url=getenv('HOST_API')."/v1/document/download?key=".$dtout;
				$response_out=json_decode($this->httpGet($url),true);
				if(!empty($response_in['url'])){
					$this->data["evidence"]['out'][$y]=$response_out['url'];
				}else{
					$this->data["evidence"]['out'][$y]="";
				}
				$y=$y+1;
			}
		}
		$this->load->view('v_detail_absence', $this->data);
	}

	public function report_absence_detail($absence_id)
	{
		$this->data["absence"] = $this->M_user->getAbsenceByAbsenceId($absence_id);
		$this->data["event"] = $this->M_user->getEventByAbsenceId($absence_id);
		$v=0;
		foreach ($this->data["event"] as $key => $ev) {
			$w=0;
			$evidence = json_decode($ev["evidence"], true);
			foreach ($evidence as $key => $evev) {
				$break_ev=explode(";",$evev);
				if(empty($break_ev[1])){
					$break_ev[1]="";
				}
				$url=getenv('HOST_API')."/v1/document/download?key=".$break_ev[0];
				$response_evev=json_decode($this->httpGet($url),true);
				if(!empty($response_evev['url'])){
					$this->data["event"][$v]['gambar_evidence'][$w]['url']=$response_evev['url'];
					$this->data["event"][$v]['gambar_evidence'][$w]['time']=$break_ev[1];
				}else{
					$this->data["event"][$v]['gambar_evidence'][$w]['url']="";
					$this->data["event"][$v]['gambar_evidence'][$w]['time']=$break_ev[1];
				}
				$w=$w+1;
			}
			$v=$v+1;
		}
		$this->data["data"] = $this->M_user->getById($this->data["absence"]["user_id"]);
		$this->data["phone"] = json_decode($this->data["data"]["phone_number"], true);
		$this->data["address"] = json_decode($this->data["data"]["address"], true);
		$this->data["document"] = json_decode($this->data["data"]["document"], true);
		$this->data["pinpoint"] = json_decode($this->data["absence"]["pinpoint"], true);
		$this->data["evidence"] = json_decode($this->data["absence"]["evidence"], true);
		if(!empty($this->data["evidence"]['in'])){
			$x=0;
			foreach ($this->data["evidence"]['in'] as $key => $dtin) {
				$url=getenv('HOST_API')."/v1/document/download?key=".$dtin;
				$response_in=json_decode($this->httpGet($url),true);
				if(!empty($response_in['url'])){
					$this->data["evidence"]['in'][$x]=$response_in['url'];
				}else{
					$this->data["evidence"]['in'][$x]="";
				}
				$x=$x+1;
			}
		}
		if(!empty($this->data["evidence"]['out'])){
			$y=0;
			foreach ($this->data["evidence"]['out'] as $key => $dtout) {
				$url=getenv('HOST_API')."/v1/document/download?key=".$dtout;
				$response_out=json_decode($this->httpGet($url),true);
				if(!empty($response_out['url'])){
					$this->data["evidence"]['out'][$y]=$response_out['url'];
				}else{
					$this->data["evidence"]['out'][$y]="";
				}
				$y=$y+1;
			}
		}
		$this->load->view('v_download_detail', $this->data);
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
		$user_id = $this->input->post('user_id');
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$description = $this->input->post('description');
		$active = $this->input->post('active');
		$user_group_id = $this->input->post('user_group_id');

		$email = $this->input->post('email');
		$first_name = $this->input->post('first_name');
		$last_name = $this->input->post('last_name');
		$mobile_number = $this->input->post('mobile_number');
		$address = $this->input->post('address');

		if ($btnSubmit == 'save') {
			$this->load->library('form_validation');
			$conf_rules = array(
				array(
					'field' => 'username',
					'label' => 'Username',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'password',
					'label' => 'Password',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'description',
					'label' => 'Description',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'email',
					'label' => 'Email User',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'first_name',
					'label' => 'First Name',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'last_name',
					'label' => 'Last Name',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'mobile_number',
					'label' => 'Mobile Number',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'address',
					'label' => 'Address',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
				array(
					'field' => 'user_group_id',
					'label' => 'User Group',
					'rules' => 'required',
					'errors' => array(
						'required' => "<small class='form-control-feedback'>Please insert %s</small>"
					)
				),
			);
			$this->form_validation->set_rules($conf_rules);

			if ($this->form_validation->run() == false) {
				$this->load->library('form_validation');
				if ($user_id != 0) {
					$this->data["data"] = $this->M_user->getById($user_id);
				}
				$this->load->view('v_form', $this->data);
			} else   if ($user_id == 0) {
				//process insert
				$dataInsert = array();
				$dataInsert['username'] = $username;
				$dataInsert['password'] = $password;
				$dataInsert['description'] = $description;
				$dataInsert['active'] = $active;
				$dataInsert['user_group_id'] = $user_group_id;

				if ($this->M_user->insert_user($dataInsert)) {
					$userid = $this->M_user->getUserByUsername($dataInsert['username']);
					$dataInsert1 = array();
					$dataInsert1['email'] = $email;
					$dataInsert1['first_name'] = $first_name;
					$dataInsert1['last_name'] = $last_name;
					$dataInsert1['mobile_number'] = $mobile_number;
					$dataInsert1['address'] = $address;
					$dataInsert1['user_id'] = $userid['user_id'];

					if ($this->M_user->insert_user_profile($dataInsert1)) {
						redirect('user');
					}
				} else {
					$this->load->library('form_validation');
					$this->load->view('v_form', $this->data);
				}
			} else {
				//process update
				$dataUpdate = array();
				$dataUpdate['user_id'] = $user_id;
				$dataUpdate['user_group_id'] = $user_group_id;

				if ($this->M_user->update_user($dataUpdate)) {
					$dataUpdate1 = array();
					$dataUpdate1['user_id'] = $user_id;
					$dataUpdate1['email'] = $email;
					$dataUpdate1['first_name'] = $first_name;
					$dataUpdate1['last_name'] = $last_name;
					$dataUpdate1['mobile_number'] = $mobile_number;
					$dataUpdate1['address'] = $address;

					if ($this->M_user->update($dataUpdate1)) {
						redirect('user');
					}
				} else {
					$this->load->library('form_validation');
					$this->data["data"] = $this->M_user->getById($user_id);
					$this->load->view('v_form', $this->data);
				}
			}
		} else {
			redirect('user');
		}
	}

	public function reset_device($id)
	{

		$arr_data = $this->M_user->getById($id);
		if (count($arr_data) > 0) {

			$reset = $this->M_user->reset_device($id);

			if ($reset) {
				$this->session->set_userdata("success", "Device ". $arr_data["name"] . " sukses direset");
				//$this->data["msg"] = "Device ". $arr_data["name"] . " sukses direset";
				redirect('user/detail/'.$id);
			} else {
				$this->session->set_userdata("failed", "Device ". $arr_data["name"] . " sukses direset");
				//$this->data["msg"] = "Device ". $arr_data["name"] . " gagal direset";
				redirect('user/detail/'.$id);
			}
		} else {
			redirect('user/detail/'.$id);
		}
	}

	public function del($id)
	{

		$arr_data = $this->M_user->getById($id);
		if (count($arr_data) > 0) {

			$delete = $this->M_user->delete($id);

			if ($delete) {
				$this->data["msg"] = $arr_data["username"] . " sukses dihapus";
				$this->data["list"] = $this->M_user->getList();
				$this->load->view('v_list', $this->data);
			} else {
				$this->data["msg"] = $arr_data["username"] . " gagal dihapus";
				$this->data["list"] = $this->M_user->getList();
				$this->load->view('v_list', $this->data);
			}
		} else {
			$this->data["msg"] = "Data gagal dihapus";
			$this->data["list"] = $this->M_user->getList();
			$this->load->view('v_list', $this->data);
		}
	}

	// public function import_user()
	// {
	// 	$tmpfile = $_FILES['userfile']['tmp_name'];
	// 	$filename = basename($_FILES['userfile']['name']);
	// 	$data1 = array(
	// 		'uploaded_file' => curl_file_create($tmpfile, $_FILES['userfile']['type'], $filename)
	// 	);
	// 	$data = array('uploaded_file'=> new CURLFILE($tmpfile.'/'.$_FILES['userfile']['tmp_name']));
	// 	$url=getenv('HOST_API')."/v1/user/import";
	// 	print_r($_FILES);
	// 	echo "<br>";
	// 	$curl = curl_init($url);
	// 	$token= array('Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']);
	// 	curl_setopt($curl, CURLOPT_POST, true);
	// 	curl_setopt($curl, CURLOPT_POSTFIELDS, $data1);
	// 	curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
	// 	curl_setopt($curl, CURLOPT_HTTPHEADER, $token);
	// 	$response = curl_exec($curl);
	// 	curl_close($curl);
	// 	var_dump($response);die;
		
	// 	if($result['message']=="device id successful to reset"){
	// 		$this->session->set_flashdata('success', 'Selamat, Reset Device Berhasil!');
	// 	}else{
	// 		$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
	// 	}
	// 	redirect('user/detail/'.$user_id);
	// }
	
	public function import_user()
	{
		$this->session->set_flashdata('failed', 'Maaf fitur sedang dalam pengembangan.');
		redirect('user');
	}
	
	public function import_approval()
	{
		$this->session->set_flashdata('failed', 'Maaf fitur sedang dalam pengembangan.');
		redirect('user');
	}

	public function reset($user_id)
	{
		$body=array();
		$body['user_id']=(int)$user_id;
		$body_str=json_encode($body,true);
		$url=getenv('HOST_API')."/v1/user/device/reset";
		$result=json_decode($this->httpSend($url,"POST",$body_str),true);
		if($result['message']=="device id successful to reset"){
			$this->session->set_flashdata('success', 'Selamat, Reset Device Berhasil!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$user_id);
	}

	public function resign($employee_id,$user_id)
	{
	   	$url=getenv('HOST_API')."/v1/employee/resign?nik=".$employee_id;
		$token=json_decode($this->httpSend($url,"PUT"),true);
		if(!empty($token['status'])){
			$this->session->set_flashdata('success', 'Selamat, Pegawai berhasil diubah menjadi resign!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$user_id);
	}

	public function reactivate($employee_id,$user_id)
	{
	   	$url=getenv('HOST_API')."/v1/employee/re-activate?nik=".$employee_id;
		$token=json_decode($this->httpSend($url,"PUT"),true);
		if(!empty($token['status'])){
			$this->session->set_flashdata('success', 'Selamat, Pegawai berhasil di aktifkan kembali!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$user_id);
	}

	//Chained select dropdown for Security Coverage	related with Product id
	public function publish($id, $tipe)
	{

		$arr_data = $this->M_user->getById($id);
		//print_r($arr_data);die;
		if (count($arr_data) > 0) {
			if ($tipe == 1) {
				$publish = $this->M_user->publish($id, $tipe);

				if ($publish) {
					$this->data["msg"] = "Selamat, " . $arr_data["username"] . " sukses diaktifkan";
					$this->data["list"] = $this->M_user->getList();
					$this->load->view('v_list', $this->data);
				} else {
					$this->data["msg"] = "Maaf, " . $arr_data["username"] . " gagal diaktifkan";
					$this->data["list"] = $this->M_user->getList();
					$this->load->view('v_list', $this->data);
				}
			} else {
				$publish = $this->M_user->publish($id, $tipe);
				if ($publish) {
					$this->data["msg"] = "Selamat, " . $arr_data["username"] . " sukses di non-aktifkan";
					$this->data["list"] = $this->M_user->getList();
					$this->load->view('v_list', $this->data);
				} else {
					$this->data["msg"] = "Maaf, " . $arr_data["username"] . " gagal di non-aktifkan";
					$this->data["list"] = $this->M_user->getList();
					$this->load->view('v_list', $this->data);
				}
			}
		} else {
			$this->data["msg"] = "Data gagal diubah";
			$this->data["list"] = $this->M_user->getList();
			$this->load->view('v_list', $this->data);
		}
	}

	function view_data_query()
	{
		$query  = "SELECT a.*, b.join_date, d.name as position_name, e.name as position_level_name, g.name as location_name
					from users a 
					Left JOIN employees b ON b.user_id=a.id 
					Left JOIN job_position_level c on b.position_level_id=c.id 
					Left JOIN job_positions d on c.position_id=d.id 
					Left JOIN job_levels e on c.level_id=e.id 
					Left JOIN employee_placements f on f.employee_id=b.id 
					Left JOIN client_locations g on g.id=f.location_id 
					";
		$search = array('a.name', 'email', 'd.name', 'e.name', 'g.name');
		$where  = array('b.deleted_at' => 'is null');
		$isWhere = null;
		$isGroupBy = null;
		header('Content-Type: application/json');
		echo $this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy);
	}

	function view_data_query_absence()
	{
		$user_id = $this->input->post('user_id');
		if($month=0){
			$month=date('n');
			$year=date('Y');
		}else{
			$month = $this->input->post('month');
			$year = $this->input->post('year');	
		}
		
		$query  = "SELECT * 
					FROM vw_employee_absences";

		$search = array('location_name');
		$where  = array('user_id' => '='.$user_id, 'EXTRACT(MONTH FROM absence_date)' => '='.$month, 'EXTRACT(YEAR FROM absence_date)' => '='.$year);
		$isWhere = null;
		$isGroupBy = null;
		header('Content-Type: application/json');
		echo $this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy);
	}

	public function export(){
		$user_id = $this->input->post('user_id');
		$date_range = $this->input->post('daterange');
		
		$date_range_exp = explode(' - ',(string)$date_range);
		$date_start = $date_range_exp[0];
		$date_end = $date_range_exp[1];

		$period = new DatePeriod( new DateTime($date_start), new DateInterval('P1D'), new DateTime($date_end));
		
		$this->data["date_range"] = $date_range;
		$this->data["period"] = $period;
	    $this->data["data"] = $this->M_user->getById($user_id);
		$this->data["data_absence"] = $this->M_client->getExportAbsences(0,$date_start,$date_end,$user_id);
		$this->data["title"] = "Detail Absence ".$this->data["data"]["name"]." - ".$date_range;
		$this->load->view('v_download',$this->data);
   }

	public function httpGet($url)
	{
		$curl = curl_init();

		curl_setopt_array($curl, array(
		CURLOPT_URL => $url,
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_CUSTOMREQUEST => 'GET',
		CURLOPT_HTTPHEADER => array(
			'Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']
		),
		));

		$response = curl_exec($curl);

		curl_close($curl);
		return $response;
	}
	
	public function httpSend($url,$method, $data="")
	{
		$curl = curl_init($url);
		$token= array('Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']);
		if($method=="POST"){
			curl_setopt($curl, CURLOPT_POST, true);
			curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
		}else{
			curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
		}
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($curl, CURLOPT_HTTPHEADER, $token);
		$response = curl_exec($curl);
		curl_close($curl);
		return $response;
	}
}

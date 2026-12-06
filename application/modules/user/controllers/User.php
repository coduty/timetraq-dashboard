<?php
defined('BASEPATH') or exit('no direct script access allowed');

class User extends MX_Controller
{

	public function __construct()
	{

		if (!$this->session->userdata('logged_in')) {
			if ($this->input->is_ajax_request()) {
				// kalau AJAX, kasih response JSON khusus
				echo json_encode(['session_expired' => true]);
				exit;
			} else {
				// kalau request biasa, redirect langsung
				redirect('login');
			}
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
			$this->data["alldata"] = 0;
			// $this->data["alldata"] = $this->M_user->getCountAll();
			// $this->data["activedata"] = $this->M_user->getCountActive();
			$this->load->view('v_list', $this->data);
		}
	}
	
	public function detail($employee_id = 0)
	{
		$url=getenv('HOST_API')."/v1/employee/".$employee_id;
		$this->data["data"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'],$url),true);
		$this->data["posisi"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'],getenv('HOST_API')."/v1/job/position"),true);
		$this->data["level"] = json_decode(httpGet($this->session->userdata('logged_in')['TOKEN'],getenv('HOST_API')."/v1/job/level"),true);
		if (empty($this->data['data'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$this->load->view('v_detail', $this->data);
		}
	}
	
	public function absence_detail($absence_id)
	{
		$this->data["absence"] = $this->M_user->getAbsenceByAbsenceId($absence_id);
		$this->data["event"] = $this->M_user->getEventByAbsenceId($absence_id);
		$token=$this->session->userdata('logged_in')['TOKEN'];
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
				$response_evev=json_decode(httpGet($token,$url),true);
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
		$this->data["pinpoint"] = json_decode($this->data["absence"]["pinpoint"], true);
		$this->data["evidence"] = json_decode($this->data["absence"]["evidence"], true);
		if(!empty($this->data["evidence"]['in'])){
			$x=0;
			foreach ($this->data["evidence"]['in'] as $key => $dtin) {
				$url=getenv('HOST_API')."/v1/document/download?key=".$dtin;
				$response_in=json_decode(httpGet($token,$url),true);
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
				$response_out=json_decode(httpGet($token,$url),true);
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
		$token=$this->session->userdata('logged_in')['TOKEN'];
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
				$response_evev=json_decode(httpGet($token,$url),true);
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
				$response_in=json_decode(httpGet($token,$url),true);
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
				$response_out=json_decode(httpGet($token,$url),true);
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
		$this->data['location_list'] = json_decode(httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/location/account"
		),true);
		
		$this->data['job_position_list'] =  json_decode(httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/job/position"
		),true);
		$this->data['job_level_list'] =  json_decode(httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/job/level"
		),true);
		$this->load->view('v_form', $this->data);
	}

	public function edit($user_id = 0)
	{
		$this->load->library('form_validation');
		$this->data["data"] = $this->M_user->getById($user_id);
		$this->data["user_group_list"] = $this->M_user_group->getList();
		$this->load->view('v_form', $this->data);
	}

	public function save_backup()
	{
		$btnSubmit = $this->input->post('btnSubmit');
		$emp_id = $this->input->post('emp_id');
		$user_id = $this->input->post('user_id');
		
		$body=array();
		$body['user_id']=(int)$user_id;
		if($this->input->post('nama')!=''){
			$body['name']=$this->input->post('nama');
		}
		if($this->input->post('email')!=''){
			$body['email']=$this->input->post('email');
		}
		if($this->input->post('no_hp')!=''){
			$body['phone_number']['no_hp']=$this->input->post('no_hp');
		}
		if($this->input->post('home_phone')!=''){
			$body['phone_number']['telp_rumah']=$this->input->post('home_phone');
		}
		if($this->input->post('tempat_lahir')!=''){
			$body['birthplace']=$this->input->post('tempat_lahir');
		}
		if($this->input->post('tanggal_lahir')!=''){
			$body['birthdate']=$this->input->post('tanggal_lahir');
		}
		if($this->input->post('alamat_ktp')!=''){
			$body['address']['alamat_ktp']=$this->input->post('alamat_ktp');
		}
		if($this->input->post('alamat_dom')!=''){
			$body['address']['alamat_domisili']=$this->input->post('alamat_dom');
		}
		if($this->input->post('ktp')!=''){
			$body['document']['ktp']=$this->input->post('ktp');
		}
		if($this->input->post('kk')!=''){
			$body['document']['kk']=$this->input->post('kk');
		}
		if($this->input->post('npwp')!=''){
			$body['document']['npwp']=$this->input->post('npwp');
		}
		if($this->input->post('gender')!=''){
			$body['gender']=$this->input->post('gender');
		}
		if($this->input->post('religion')!=''){
			$body['religion']=$this->input->post('religion');
		}
		if($this->input->post('marital_status')!=''){
			$body['marital_status']=$this->input->post('marital_status');
		}
		if($this->input->post('blood_type')!=''){
			$body['blood_type']=$this->input->post('blood_type');
		}
		$body_str=json_encode($body,true);
		$url=getenv('HOST_API')."/v1/user/".$user_id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$body_str),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Data Berhasil Diubah!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$emp_id);
	
	}

	public function save()
	{
		$btnSubmit = $this->input->post('btnSubmit');
		$emp_id = $this->input->post('emp_id');
		$user_id = $this->input->post('user_id');
		
		$body=array();
		$body['user_id']=(int)$user_id;
		$body['emp_id']=(int)$emp_id;
		if($this->input->post('nama')!=''){
			$body['name']=$this->input->post('nama');
		}
		if($this->input->post('email')!=''){
			$body['email']=$this->input->post('email');
		}
		if($this->input->post('no_hp')!=''){
			$body['phone_number']['no_hp']=$this->input->post('no_hp');
		}
		if($this->input->post('home_phone')!=''){
			$body['phone_number']['telp_rumah']=$this->input->post('home_phone');
		}
		if($this->input->post('tempat_lahir')!=''){
			$body['birthplace']=$this->input->post('tempat_lahir');
		}
		if($this->input->post('tanggal_lahir')!=''){
			$body['birthdate']=$this->input->post('tanggal_lahir');
		}
		if($this->input->post('alamat_ktp')!=''){
			$body['address']['alamat_ktp']=$this->input->post('alamat_ktp');
		}
		if($this->input->post('alamat_dom')!=''){
			$body['address']['alamat_domisili']=$this->input->post('alamat_dom');
		}
		$ktp = trim((string)$this->input->post('ktp'));
		if ($ktp !== '' && $ktp !== '-') {
			$body['document_updates']['ktp'] = $ktp;
		}
		$kk = trim((string)$this->input->post('kk'));
		if ($kk !== '' && $kk !== '-') {
			$body['document_updates']['kk'] = $kk;
		}
		$npwp = trim((string)$this->input->post('npwp'));
		if ($npwp !== '' && $npwp !== '-') {
			$body['document_updates']['npwp'] = $npwp;
		}
		if($this->input->post('gender')!=''){
			$body['gender']=$this->input->post('gender');
		}
		if($this->input->post('religion')!=''){
			$body['religion']=$this->input->post('religion');
		}
		if($this->input->post('marital_status')!=''){
			$body['marital_status']=$this->input->post('marital_status');
		}
		if($this->input->post('blood_type')!=''){
			$body['blood_type']=$this->input->post('blood_type');
		}
		
		if (!empty($body['address'])) {
			$body['address'] = json_encode($body['address']);
		} else {
			unset($body['address']);
		}

		if (!empty($body['phone_number'])) {
			$body['phone_number'] = json_encode($body['phone_number']);
		} else {
			unset($body['phone_number']);
		}

		if ($this->M_user->update_user_profile($body)) {
			$this->session->set_flashdata('success', 'Selamat, Data Berhasil Diubah!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}

		redirect('user/detail/'.$emp_id);
	
	}	
	
	public function save_new_emp()
	{
		$name        	= $this->input->post('name');
		$email      	= $this->input->post('email');
		$nik       		= $this->input->post('nik');
		$phone       	= $this->input->post('phone');
		$marital_status = $this->input->post('marital_status');
		$religion       = $this->input->post('religion');
		$gender       	= $this->input->post('gender');
		$join_date      = $this->input->post('join_date');
		$sign_date	= $this->input->post('sign_date');
		$employee_status= $this->input->post('employee_status');
		$location_id	= $this->input->post('location_id');
		$job_level_id   = $this->input->post('job_level_id');
		$job_position_id= $this->input->post('job_position_id');

		$body = array_filter([
			"name"              => $name,
			"email"             => $email,
			"nik"               => $nik,
			"phone"             => $phone,
			"marital_status"    => $marital_status,
			"religion"          => $religion,
			"gender"            => $gender,
			"join_date"         => $join_date,
			"sign_date" 	    => $sign_date,
			"account_id"		=> $this->session->userdata('logged_in')['ACCOUNT_ID'],	
			"employee_status"   => $employee_status,
			"location_id"       => (int)$location_id,
			"job_level_id"      => (int)$job_level_id,
			"job_position_id"   => (int)$job_position_id
		], fn($v) => $v !== null && $v !== '');


		// Convert ke JSON
		$body_str = json_encode($body);

		// Kirim ke API
		$url = getenv('HOST_API') . "/v1/employee";
		$result = json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'], $url, "POST", $body_str), true);

		if (isset($result['status']) && $result['status'] == true) {
			$this->session->set_flashdata('success', 'Selamat, Data Karyawan Berhasil Ditambahkan!');
			redirect('user');
		} else {
			// Simpan data POST ke flashdata agar tidak hilang
			$this->session->set_flashdata('old_input', $this->input->post());
			$this->session->set_flashdata('failed', 'Maaf, ada kesalahan. Coba cek apakah nik nya sudah digunakan,lalu silakan coba lagi atau hubungi admin.');
			redirect('user/add'); // Balik ke halaman sebelumnya
		}
	}

	public function save_work()
	{
		$btnSubmit = $this->input->post('btnSubmit');
		$id = $this->input->post('employee_id');
		
		$body=array();
		if($this->input->post('emp_id')!=''){
			$body['employee_id']=$this->input->post('emp_id');
		}
		if($this->input->post('status')!=''){
			$body['status']=$this->input->post('status');
		}
		if($this->input->post('join')!=''){
			$body['join_date']=$this->input->post('join');
		}
		if($this->input->post('manager_id')!=''){
			$body['manager_id']=$this->input->post('manager_id');
		}
		// if($this->input->post('end_date')!=''){
		// 	$body['end_date']=$this->input->post('end_date');
		// }

		$body_str=json_encode($body,true);
		$url=getenv('HOST_API')."/v1/employee/".$id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$body_str),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Data Berhasil Diubah!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$id);
	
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

	public function delete_comment()
	{
		$commentId = $this->input->post('comment_id');
		$url = getenv('HOST_API') . "/v1/event/comment/" . $commentId;

		$result = json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"DELETE"), true);

		echo json_encode(['status' => $result['status']]);
	}
	
	public function import_approval()
	{
		// This is the entire file that was uploaded to a temp location.
		$tmpfile = $_FILES['approval']['tmp_name'];
		$filename = basename($_FILES['approval']['name']);
		$data = array(
			'file' => curl_file_create($tmpfile, $_FILES['approval']['type'], $filename)
		);
		$data1 = array(
			'file' => '@'.$tmpfile.';filename='.$filename,
		);
		// This is the entire file that was uploaded to a temp location.
		$localFile = $_FILES['approval']['tmp_name'];

		$fp = fopen($localFile, 'r');

		$body_str=json_encode($data,true);
		$url=getenv('HOST_API')."/v1/employee/approval-line/import";

			$curl = curl_init();
			$token= array('Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']);	
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => $token,
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			$result=json_decode($response,true);
			
			if($result['message']=="ok"){
				$this->session->set_flashdata('warning', 'Upload berhasil, Silahkan tunggu beberapa saat untuk mengetahui apakah insert data berhasil atau tidak!');
			}else{
				$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
			}
			redirect('user');
	}

	public function import_user()
	{
		// This is the entire file that was uploaded to a temp location.
		$tmpfile = $_FILES['userfile']['tmp_name'];
		$filename = basename($_FILES['userfile']['name']);
		$data = array(
			'file' => curl_file_create($tmpfile, $_FILES['userfile']['type'], $filename)
		);
		$data1 = array(
			'file' => '@'.$tmpfile.';filename='.$filename,
		);
		// This is the entire file that was uploaded to a temp location.
		$localFile = $_FILES['userfile']['tmp_name'];

		$fp = fopen($localFile, 'r');

		$body_str=json_encode($data,true);
		$url=getenv('HOST_API')."/v1/user/import";

			$curl = curl_init();
			$token= array('Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']);	
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => $token,
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			
			$result=json_decode($response,true);
			
			if($result['message']=="ok"){
				$this->session->set_flashdata('warning', 'Upload berhasil, Silahkan tunggu beberapa saat untuk mengetahui apakah insert data berhasil atau tidak!');
			}else{
				$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
			}
			redirect('user');
	}

	public function reset($user_id,$emp_id)
	{
		$body=array();
		$body['user_id']=(int)$user_id;
		$body_str=json_encode($body,true);
		$url=getenv('HOST_API')."/v1/user/device/reset";
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"POST",$body_str),true);
		if($result['message']=="device id successful to reset"){
			$this->session->set_flashdata('success', 'Selamat, Reset Device Berhasil!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$emp_id);
	}

	public function resign()
	{
		$employee_id = $this->input->post('employee_id');
		
		$body=array();
		$body['resign_date']=$this->input->post('resign_date');
		$body['deleted_at']=date("Y-m-d h:i:s");
		$body_str=json_encode($body,true);
		$url=getenv('HOST_API')."/v1/employee/".$employee_id;
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$body_str),true);
		if($result['status']==true){
			$this->session->set_flashdata('success', 'Selamat, Status pegawai berhasil diubah menjadi resign!');
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
		}
		redirect('user/detail/'.$employee_id);
	}

	public function reactivate($employee_id,$user_id)
	{
	   	$url=getenv('HOST_API')."/v1/employee/re-activate?nik=".$employee_id;
		$token=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT"),true);
		if(!empty($token['status'])){
			$this->session->set_flashdata('success', 'Selamat, Status pegawai berhasil di aktifkan kembali!');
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
		$query  = "SELECT a.*, b.id as emp_id, b.join_date, d.name as position_name, e.name as position_level_name, g.name as location_name
					from users a 
					Left JOIN employees b ON b.user_id=a.id 
					Left JOIN job_position_level c on b.position_level_id=c.id 
					Left JOIN job_positions d on c.position_id=d.id 
					Left JOIN job_levels e on c.level_id=e.id 
					Left JOIN employee_placements f on f.employee_id=b.id 
					Left JOIN client_locations g on g.id=f.location_id 
					";
		$search = array('a.name', 'email', 'd.name', 'e.name', 'g.name');
		$where  = array('f.deleted_at' => 'is null');
		$isWhere = null;
		$isGroupBy = null;
		header('Content-Type: application/json');
		echo $this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy);
	}

	function view_data_query_new()
	{
		$token = $this->session->userdata('logged_in')['TOKEN'];
		$url   = getenv('HOST_API') . "/v1/employee";

		// Ambil parameter datatables
		$draw    = intval($this->input->post("draw"));
		$start   = intval($this->input->post("start"));
		$length  = intval($this->input->post("length"));
		$search  = $this->input->post("search")['value'] ?? "";
		$order   = $this->input->post("order");
		$columns = $this->input->post("columns");

		// 🔹 Fix: pastikan $columns jadi array
		if (is_string($columns)) {
			$columns = json_decode($columns, true);
		}

		$apiResult = httpGet($token, $url);
		$data = json_decode($apiResult, true);
		if (!is_array($data)) $data = [];

		// Filtering manual
		if ($search != "") {
			$data = array_filter($data, function($row) use ($search) {
				return (stripos($row['name'], $search) !== false) ||
					(stripos($row['email'], $search) !== false) ||
					(stripos($row['position'], $search) !== false) ||
					(stripos($row['level'], $search) !== false) ||
					(stripos($row['placement_location'], $search) !== false);
			});
		}

		$recordsTotal    = count($data);
		$recordsFiltered = count($data);

		// 🔹 Sorting manual
		if (!empty($order) && !empty($columns)) {
			$columnIndex = $order[0]['column'];
			$columnName  = $columns[$columnIndex]['data'] ?? null;
			$sortDir     = $order[0]['dir'];

			if ($columnName) {
				usort($data, function($a, $b) use ($columnName, $sortDir) {
					$valA = $a[$columnName] ?? '';
					$valB = $b[$columnName] ?? '';

					if (is_numeric($valA) && is_numeric($valB)) {
						return $sortDir === 'asc' ? $valA <=> $valB : $valB <=> $valA;
					}
					return $sortDir === 'asc'
						? strcmp($valA, $valB)
						: strcmp($valB, $valA);
				});
			}
		}

		// 🔹 Pagination manual
		$pagedData = array_slice(array_values($data), $start, $length);

		$rows = [];
		foreach ($pagedData as $d) {
			$rows[] = [
				"id" => $d['id'],
				"emp_id" => $d['id'],
				"name" => $d['name'],
				"email" => $d['email'],
				"position_name" => $d['position'],
				"position_level_name" => $d['level'],
				"location_name" => $d['placement_location'],
				"average_kpi" => $d['average_kpi'],
			];
		}

		$result = [
			"draw" => $draw,
			"recordsTotal" => $recordsTotal,
			"recordsFiltered" => $recordsFiltered,
			"data" => $rows
		];

		header('Content-Type: application/json');
		echo json_encode($result);
	}

	function view_data_query_absence()
	{
		$employee_id = $this->input->post('employee_id');
		$month       = $this->input->post('month');
		$year        = $this->input->post('year');

		// Default kalau kosong
		if (empty($month)) {
			$month = date('n'); // bulan sekarang
			$year  = date('Y'); // tahun sekarang
		}

		// Konversi ke date_start & date_end
		$date_start = date("Y-m-01", strtotime("$year-$month-01"));
		$date_end   = date("Y-m-t", strtotime("$year-$month-01"));

		// Hit API
		$token = $this->session->userdata('logged_in')['TOKEN'];
		$url   = getenv('HOST_API') . "/v1/employee/absence?employee_id={$employee_id}&date_start={$date_start}&date_end={$date_end}";

		$apiResult = httpGet($token, $url);
		$data = json_decode($apiResult, true);
		if (!is_array($data)) $data = [];

		// DataTables format
		$result = [
			"draw" => intval($this->input->post('draw')),
			"recordsTotal" => count($data),
			"recordsFiltered" => count($data),
			"data" => $data
		];

		header('Content-Type: application/json');
		echo json_encode($result);
	}

	function view_data_query_perform()
	{
		$employee_id = $this->input->post('employee_id');
		$period = $this->input->post('period');

		$apiResult = httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/employee/kpi/detail?employee_id={$employee_id}&period_start={$period}&period_end={$period}"
		);

		$performance = json_decode($apiResult, true);
		$data = is_array($performance) ? $performance : [];

		$result = [
			"draw" => intval($this->input->post('draw')),
			"recordsTotal" => count($data),
			"recordsFiltered" => count($data),
			"data" => $data
		];

		header('Content-Type: application/json');
		echo json_encode($result);
	}

	public function save_comment()
	{
		$event_id = $this->input->post('event_id');
		$comment = $this->input->post('comment');

		$data = [
			"event_id" => (int) $event_id,
			"comment" => $comment
		];

		$url = getenv('HOST_API') . "/v1/event/comment";
		$token = $this->session->userdata('logged_in')['TOKEN'];
		$result = json_decode(httpSend($token, $url, "POST", json_encode($data)), true);

		header('Content-Type: application/json');
		echo json_encode($result);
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
		$this->data["title"] = "Detail Absence ".$this->data["data"]["email"]." - ".$date_range;
		$this->load->view('v_download',$this->data);
   	}
	
	public function import_employee(){
		$this->data["title"] = "Import Employee";
		$this->load->view('v_import_employee', $this->data);
	}

	public function generate_kpi(){
		$this->data["title"] = "Generate KPI";
		$this->load->view('v_generate_kpi', $this->data);
	}

	public function process_generate_kpi(){
		//process insert
		$dataInsert = array();
		$dataInsert['year_period'] = intval($this->input->post('tahun'));
		$dataInsert['month_period'] = intval($this->input->post('bulan'));

		$body_str=json_encode($dataInsert,true);
		$url=getenv('HOST_API')."/v1/employee/kpi/calculate";
		$result=json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"POST",$body_str),true);
		
		log_message('error', 'DEBUG POST: '.json_encode($_POST));
		log_message('error', 'DEBUG RESULT: '.json_encode($result));

		header('Content-Type: application/json');
		echo json_encode($result);
	}

	public function save_comment_kpi()
	{
		// Ambil data dari POST
		$comment     = $this->input->post('content');
		$kpi_id      = $this->input->post('kpi_id'); 

		$payload = json_encode([
			"id"      => intval($kpi_id),
			"comment" => $comment
		]);


		// Endpoint API
		$url=getenv('HOST_API')."/v1/employee/kpi/comment";

		// Kirim ke API
		$result = json_decode(httpSend($this->session->userdata('logged_in')['TOKEN'],$url,"PUT",$payload), true);

		// Cek hasil API
		if (!empty($result) && isset($result['success']) && $result['success']) {
			$this->session->set_flashdata("msg", "<div class='alert alert-success'>Komentar berhasil disimpan.</div>");
		} else {
			$this->session->set_flashdata("msg", "<div class='alert alert-danger'>Gagal menyimpan komentar!</div>");
		}
		// Redirect balik ke halaman perform
		redirect($_SERVER['HTTP_REFERER']);
	}

   	public function download_template(){
		$this->data["title"] = "Import_Employee";
		$this->load->view('v_download_template', $this->data);
	}

	public function import_employee_val() {
		// This is the entire file that was uploaded to a temp location.
		$tmpfile = $_FILES['employee']['tmp_name'];
		$filename = basename($_FILES['employee']['name']);
		$data = array(
			'file' => curl_file_create($tmpfile, $_FILES['employee']['type'], $filename)
		);
		$data1 = array(
			'file' => '@'.$tmpfile.';filename='.$filename,
		);
		// This is the entire file that was uploaded to a temp location.
		$localFile = $_FILES['employee']['tmp_name'];
		$fp = fopen($localFile, 'r');

		$body_str=json_encode($data,true);
		$url=getenv('HOST_API')."/v1/user/import/validate";

			$curl = curl_init();
			$token= array('Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']);	
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => $token,
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			print_r($response);
	}

	public function import_employee_confirm() {
		// This is the entire file that was uploaded to a temp location.
		$tmpfile = $_FILES['employee']['tmp_name'];
		$filename = basename($_FILES['employee']['name']);
		$data = array(
			'file' => curl_file_create($tmpfile, $_FILES['employee']['type'], $filename)
		);
		$data1 = array(
			'file' => '@'.$tmpfile.';filename='.$filename,
		);
		// This is the entire file that was uploaded to a temp location.
		$localFile = $_FILES['employee']['tmp_name'];

		$fp = fopen($localFile, 'r');

		$body_str=json_encode($data,true);
		$url=getenv('HOST_API')."/v1/user/import";

			$curl = curl_init();
			$token= array('Authorization: Bearer '.$this->session->userdata('logged_in')['TOKEN']);	
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => $token,
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			$result=json_decode($response,true);
			print_r($response);
	}
}

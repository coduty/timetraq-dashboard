<?php
defined('BASEPATH') or exit('no direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Account extends MX_Controller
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
		$accessPrivillege = $this->M_menu->getAccessPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'], $menu_id);
		$this->data['access_privillege'] = $accessPrivillege;
		//--End User Group Privillege

		$this->load->model('M_account');
		$this->load->model('client/M_client');
		$this->load->model('user/M_user');
		$this->load->model('auth/M_auth');

	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$apiResult = httpGet(
				$this->session->userdata('logged_in')['TOKEN'],
				getenv('HOST_API') . "/v1/account"
			);
			$this->load->view('v_list', $this->data);
		}
	}

	public function detail($account_id)
	{
		$token = $this->session->userdata('logged_in')['TOKEN'];
		$api_url = getenv('HOST_API') . "/v1/account/" . $account_id;

		$result = httpSend($token, $api_url, "GET");
		$account = json_decode($result, true);

		if (isset($account['id'])) {
			$this->data['account'] = $account;
			$this->data['account_id'] = $account_id;
			$this->data['msg'] = '';
			$this->load->view('v_detail', $this->data);
		} else {
			// Handle error
			$this->data['msg'] = $account['message'] ?? 'Account not found';
			$this->data['account'] = [];
			$this->load->view('v_detail', $this->data);
		}
	}

	public function detail_client($client_id=0)
	{
		$this->data["client_detail"] = $this->M_client->getClientById($client_id);
		$apiResult = httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/location/account?client_id={$client_id}"
		);
		$this->data["location_list"] = json_decode($apiResult, true);
		
		$this->data["address"] = json_decode((string)$this->data["client_detail"]["address"], true);
		$this->data["pic"] = json_decode((string)$this->data["client_detail"]["pic"], true);
		$this->load->view('v_detail_client', $this->data);
	}	

	public function detail_location($location_id = 0)
	{
		$this->data["location_detail"] = $this->M_account->getLocationById($location_id);
		$this->data["employee_list"] = $this->M_account->getListEmployeeByLocationId($location_id);
		$this->data["pinpoint"] = json_decode((string)$this->data["location_detail"]["pinpoint"], true);
		$this->data["shift"] = json_decode((string)$this->data["location_detail"]["available_shifts"], true); 

		// Get performance data dari API
		$period = date('Y-m', strtotime('-1 month'));

		$apiResult = httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/employee?location_id={$location_id}"
		);

		$performanceList = json_decode($apiResult, true);

		// Buat map berdasarkan id
		$performanceMap = [];
		foreach ($performanceList ?? [] as $item) {
			if (!is_array($item)) continue; // skip kalau bukan array

			$empId = $item['id'] ?? null; // pakai id dari API
			if (!$empId) continue;

			$score = $item['average_kpi'] ?? null;

			$performanceMap[$empId] = [
				'total_score_raw' => is_numeric($score) ? (float)$score : null,
				'last_score' => is_numeric($score) ? $score . ' point' : '',
				'last_month_kpi' => $item['last_month_kpi'] ?? '-',
				'average_kpi' => $item['average_kpi'] ?? '-'
			];
		}

		// Tambahkan ke masing-masing employee
		foreach ($this->data["employee_list"] as &$employee) {
			$empId = $employee['employee_id'];

			$employee['last_score'] = $performanceMap[$empId]['last_month_kpi'] ?? '-';
			$employee['average_score'] = $performanceMap[$empId]['average_kpi'] ?? '-';
			$employee['_score'] = $performanceMap[$empId]['average_kpi'] ?? null; // for sorting
		}
		unset($employee); // safety on foreach reference

		// Urutkan berdasarkan _score (null di akhir)
		usort($this->data["employee_list"], function($a, $b) {
			if (is_null($a['_score']) && is_null($b['_score'])) return 0;
			if (is_null($a['_score'])) return 1;
			if (is_null($b['_score'])) return -1;
			return $b['_score'] <=> $a['_score'];
		});

		// Hapus field _score sebelum dikirim ke view
		foreach ($this->data["employee_list"] as &$employee) {
			unset($employee['_score']);
		}

		$this->load->view('v_detail_location', $this->data);
	}


	public function import_jadwal($location_id=0)
	{
		$this->data["location_detail"] = $this->M_account->getLocationById($location_id);
		$this->data["employee_list"] = $this->M_account->getListEmployeeByLocationId($location_id);
		// $this->data["shift"] = json_decode((string)$this->data["location_detail"]["available_shifts"], true);
		$this->load->view('v_import_jadwal', $this->data);
	}

	public function add()
	{
		$this->load->library('form_validation');
		$this->load->view('v_form', $this->data);
	}

	public function edit($account_id = 0)
	{
		$this->load->library('form_validation');
		$this->data["data"] = $this->M_account->getAccountById($account_id);
		$this->data["user_group_list"] = $this->M_account_group->getList();
		$this->load->view('v_form', $this->data);
	}

	public function save()
	{
		$btnSubmit = $this->input->post('btnSubmit');
		$account_id = $this->input->post('account_id');

		// Ambil semua input sekaligus
		$input = $this->input->post([
			'name', 'domain', 'expired', 'alias', 'color_identity', 'logo', 'pic_name', 'pic_email', 'phone_number'
		]);

		if ($btnSubmit == 'save') {
			$this->load->library('form_validation');
			$fields = [
				['name', 'Account Name'],
				['domain', 'Domain'],
				['expired', 'Expired Date'],
				['alias', 'Alias'],
				['color_identity', 'Color Identity'],
				['pic_name', 'PIC Name'],
				['pic_email', 'PIC Email'],
				['phone_number', 'Phone Number'],
			];
			foreach ($fields as $f) {
				$rules = 'required';
				if ($f[0] == 'pic_email') $rules .= '|valid_email';
				$this->form_validation->set_rules($f[0], $f[1], $rules, [
					'required' => "<small class='form-control-feedback'>Please insert %s</small>",
					'valid_email' => "<small class='form-control-feedback'>%s tidak valid</small>"
				]);
			}

			if ($this->form_validation->run() == false) {
				if ($account_id) {
					$this->data["data"] = $this->M_account->getAccountById($account_id);
				}
				$this->load->view('v_form', $this->data);
				return;
			}

			$token = $this->session->userdata('logged_in')['TOKEN'];
			$payload = [
				"name"            => $input['name'],
				"domain"          => $input['domain'],
				"expired_date"    => $input['expired'] ?: null,
				"logo"            => $input['logo'] ?: null,
				"color_identity"  => $input['color_identity'] ?: null,
				"alias_name"      => $input['alias'],
				"parent_id"       => null,
				"pic" => [
					"name"         => $input['pic_name'],
					"email"        => $input['pic_email'],
					"phone_number" => $input['phone_number']
				]
			];

			if (empty($account_id) || $account_id == 0) {
				$api_url = getenv('HOST_API') . "/v1/account";
				$method = "POST";
			} else {
				$api_url = getenv('HOST_API') . "/v1/account/" . $account_id;
				$method = "PUT";
			}

			$result = httpSend($token, $api_url, $method, json_encode($payload));
			$resultArr = json_decode($result, true);

			if (isset($resultArr['code']) && ($resultArr['code'] == 200 || $resultArr['code'] == 201)) {
				redirect('account');
			} else {
				$this->data['api_error'] = $resultArr['message'] ?? ($method == "POST" ? 'Gagal insert account' : 'Gagal update account');
				if (!empty($account_id)) {
					$this->data["data"] = $this->M_account->getAccountById($account_id);
				}
				$this->load->view('v_form', $this->data);
			}
		} else {
			redirect('account');
		}
	}
	
	public function import_jadwal_val()
	{
		// This is the entire file that was uploaded to a temp location.
		$tmpfile = $_FILES['jadwal']['tmp_name'];
		$filename = basename($_FILES['jadwal']['name']);
		$data = array(
			'file' => curl_file_create($tmpfile, $_FILES['jadwal']['type'], $filename)
		);
		$data1 = array(
			'file' => '@'.$tmpfile.';filename='.$filename,
		);
		// This is the entire file that was uploaded to a temp location.
		$localFile = $_FILES['jadwal']['tmp_name'];
		$fp = fopen($localFile, 'r');

		$body_str=json_encode($data,true);
		$url=getenv('HOST_API')."/v1/employee/schedule/import/validate";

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
				CURLOPT_CUSTOMREQUEST => 'PUT',
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => $token,
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			print_r($response);
	}

	public function import_jadwal_confirm_new()
	{
		$import_unique_key = $this->input->post('process_id');
		$postData = array('process_id' => $import_unique_key);

		$url=getenv('HOST_API')."/v2/employee/schedule/import";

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
			CURLOPT_CUSTOMREQUEST => 'PUT',
			CURLOPT_POSTFIELDS => $postData,
			CURLOPT_HTTPHEADER => $token,
		));
		
		$response = curl_exec($curl);
		curl_close($curl);
		$result=json_decode($response,true);
		print_r($response);
	}

	public function import_jadwal_confirm()
	{
		// This is the entire file that was uploaded to a temp location.
		$tmpfile = $_FILES['jadwal']['tmp_name'];
		$filename = basename($_FILES['jadwal']['name']);
		$data = array(
			'file' => curl_file_create($tmpfile, $_FILES['jadwal']['type'], $filename)
		);
		$data1 = array(
			'file' => '@'.$tmpfile.';filename='.$filename,
		);
		// This is the entire file that was uploaded to a temp location.
		$localFile = $_FILES['jadwal']['tmp_name'];

		$fp = fopen($localFile, 'r');

		$body_str=json_encode($data,true);
		$url=getenv('HOST_API')."/v1/employee/schedule/import";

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
				CURLOPT_CUSTOMREQUEST => 'PUT',
				CURLOPT_POSTFIELDS => $data,
				CURLOPT_HTTPHEADER => $token,
			));
			
			$response = curl_exec($curl);
			curl_close($curl);
			$result=json_decode($response,true);
			print_r($response);
	}

	public function save_location()
	{

		$btnSubmit = $this->input->post('btnSubmit');
		$account_id = $this->input->post('account_id');
		$location_id = $this->input->post('location_id');
		$name = $this->input->post('name');
		$address = $this->input->post('address');
		$pinpoint=array();
		for ($x = 1; $x <= 3; $x++) {
			if ($this->input->post('pinpoint_name'.$x)!=''){
				${"pinpoint_name$x"} = $this->input->post('pinpoint_name'.$x);
				${"radius$x"} = $this->input->post('radius'.$x);
				${"loc_code$x"} = explode(',',(string)$this->input->post('code'.$x));
				${"lat$x"} = ${"loc_code$x"}[0];
				${"long$x"} = ${"loc_code$x"}[1];
				$add = array("point_name"=>${"pinpoint_name$x"},"radius"=>${"radius$x"},"lat"=>${"lat$x"},"long"=>${"long$x"});
				$pinpoint[$x-1] = $add;
			}
		}
		$pinpoint_str = json_encode($pinpoint);
		$account_account = $this->M_account->getAccountAccountByAccountId($account_id);

		if ($btnSubmit == 'save') {
			$this->load->library('form_validation');
			$conf_rules = array(
				array(
					'field' => 'name',
					'label' => 'Name',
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
			);
			$this->form_validation->set_rules($conf_rules);

			if ($this->form_validation->run() == false) {
				$this->load->library('form_validation');
				if ($account_id != 0) {
					$this->data["data"] = $this->M_account->getAccountById($account_id);
				}
				$this->load->view('v_form_location', $this->data);
			} else   
			if ($location_id == 0) {
				//process insert
				$dataInsert = array();
				$dataInsert['account_account_id'] = $account_account['id'];
				$dataInsert['name'] = $name;
				$dataInsert['address'] = $address;
				$dataInsert['pinpoint'] = $pinpoint_str;
				if ($this->M_account->insert_location($dataInsert)) {
					redirect('account/detail/'.$account_id);
				} else {
					$this->load->library('form_validation');
					$this->data["location_id"] = 0;
					$this->data["data_account"] = $this->M_account->getAccountById($account_id);
					$this->load->view('v_form_location', $this->data);
				}
			} else {
				//process update
				$dataUpdate = array();
				$dataUpdate['location_id'] = $location_id;
				$dataUpdate['account_id'] = $account_id;
				$dataUpdate['name'] = $name;
				$dataUpdate['pinpoint'] = $pinpoint_str;
				$dataUpdate['address'] = $arr_address;
				if ($this->M_account->update_location($dataUpdate)) {
					redirect('account/detail/'.$account_id);
				} else {
					$this->load->library('form_validation');
					$this->data["location_id"] = 0;
					$this->data["data_account"] = $this->M_account->getAccountById($account_id);
					$this->load->view('v_form_location', $this->data);
				}
			} 
		}else{
			redirect('account/detail/'.$account_id);
		}
	}

	public function save_shift()
	{

		$btnSubmit = $this->input->post('btnSubmit');
		$location_id = $this->input->post('location_id');
		$name = $this->input->post('shift_name');
		$time_start = $this->input->post('time_start');
		$time_end = $this->input->post('time_end');
		$effective_date = $this->input->post('effective_date');
		$active = $this->input->post('active');
		
		//check name duplicate 
		$duplicate = $this->M_account->checkDuplicateName($name);

		if (empty($duplicate)) {
			//process insert
			$dataInsert = array();
			$dataInsert['name'] = $name;
			$dataInsert['time_start'] = $time_start;
			$dataInsert['time_end'] = $time_end;
			if ($this->M_account->insert_shift($dataInsert)) {
				$getLastId = $this->M_account->getLastShiftId();

				$dataInsertSL = array();
				$dataInsertSL['shift_id'] = $getLastId['id'];
				$dataInsertSL['effective_date'] = $effective_date;
				$dataInsertSL['location_id'] = $location_id;
				$dataInsertSL['active'] = $active;
				if ($this->M_account->insert_shift_location($dataInsertSL)) {
					redirect('account/detail_location/'.$location_id);
				} else {
					redirect('account/detail_location/'.$location_id);
				}
			}else{
				redirect('account/detail_location/'.$location_id);
			}
		}else{
			redirect('account/detail_location/'.$location_id);
		}
	}

	public function save_pinpoint()
	{
		$btnSubmit = $this->input->post('btnSubmit');
		$location_id = $this->input->post('location_id');
		$name = $this->input->post('point_name');
		$latlong = $this->input->post('latlong');
		$radius = $this->input->post('radius');

		$location_detail = $this->M_account->getLocationById($location_id);
		$pinpoint = json_decode((string)$location_detail["pinpoint"], true);
		$loc_code = explode(',',(string)$latlong);
		$lat = $loc_code[0];
		$long = $loc_code[1];
				
		$add = array("point_name"=>$name,"radius"=>$radius,"lat"=>$lat,"long"=>$long);
				
		$pinpoint[count($pinpoint)] = $add;
					
		$pinpoint_str = json_encode($pinpoint);
		
		if ($btnSubmit == 'save') {
			$dataUpdate = array();
			$dataUpdate['location_id'] = $location_id;
			$dataUpdate['pinpoint'] = $pinpoint_str;
			if ($this->M_account->update_pinpoint($dataUpdate)) {
				$this->session->set_flashdata('success', 'Selamat, Data Berhasil Ditambahkan!');
			} else {
				$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin.');
			}
		}else{
			$this->session->set_flashdata('failed', 'Maaf ada kesalahan, silahkan coba lagi atau hubungi admin!');
		}
		redirect('account/detail_location/'.$location_id);
	}

	public function delete_pinpoint() {
		$location_id = $this->input->post('location_id');
		$index = $this->input->post('index');

		// Ambil data lokasi dari API
		$location_detail = $this->M_account->getLocationById($location_id);
		$pinpoint = $location_detail["pinpoint"] ?? [];

		// Hapus pinpoint berdasarkan index
		$pinpoint = json_decode((string)$location_detail["pinpoint"], true);
		if (isset($pinpoint[$index])) {
			array_splice($pinpoint, $index, 1);
		}

		// Simpan kembali ke database
		$pinpoint_str = json_encode($pinpoint);
		$dataUpdate = array();
		$dataUpdate['location_id'] = $location_id;
		$dataUpdate['pinpoint'] = $pinpoint_str;
		$result = $this->M_account->update_pinpoint($dataUpdate);

		if ($result) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false]);
		}
		return;
	}

	public function update_pinpoint() {
		$location_id = $this->input->post('location_id');
		$index = $this->input->post('index');
		$point_name = $this->input->post('point_name');
		$latlong = $this->input->post('latlong');
		$radius = $this->input->post('radius');

		// Ambil data lokasi dari API
		$location_detail = $this->M_account->getLocationById($location_id);
		$pinpoint = $location_detail["pinpoint"] ?? [];
		echo "<pre>";
		echo $index;
		echo $point_name;
		echo $latlong;
		echo $radius;	
		echo "</pre>";

		print_r($pinpoint);
		// Update pinpoint berdasarkan index
		$pinpoint = json_decode((string)$location_detail["pinpoint"], true);
		if (isset($pinpoint[$index])) {
			$loc_code = explode(',', (string)$latlong);
			$lat = $loc_code[0];
			$long = $loc_code[1];
			$pinpoint[$index]['lat'] = $lat;
			$pinpoint[$index]['long'] = $long;
			$pinpoint[$index]['radius'] = $radius;
			$pinpoint[$index]['point_name'] = $point_name;
		}

		// Simpan kembali ke database
		$pinpoint_str = json_encode($pinpoint);

		$dataUpdate = array();
		$dataUpdate['location_id'] = $location_id;
		$dataUpdate['pinpoint'] = $pinpoint_str;
		$result = $this->M_account->update_pinpoint($dataUpdate);

		if ($result) {
			echo json_encode(['success' => true]);
		} else {
			echo json_encode(['success' => false]);
		}
		return;
	}

	public function del($id)
	{

		$arr_data = $this->M_account->getAccountById($id);
		if (count($arr_data) > 0) {

			$delete = $this->M_account->delete($id);

			if ($delete) {
				$this->data["msg"] = $arr_data["username"] . " sukses dihapus";
				$this->data["list"] = $this->M_account->getList();
				$this->load->view('v_list', $this->data);
			} else {
				$this->data["msg"] = $arr_data["username"] . " gagal dihapus";
				$this->data["list"] = $this->M_account->getList();
				$this->load->view('v_list', $this->data);
			}
		} else {
			$this->data["msg"] = "Data gagal dihapus";
			$this->data["list"] = $this->M_account->getList();
			$this->load->view('v_list', $this->data);
		}
	}


	//Chained select dropdown for Security Coverage	related with Product id
	public function publish($id, $tipe)
	{

		$arr_data = $this->M_account->getAccountById($id);
		//print_r($arr_data);die;
		if (count($arr_data) > 0) {
			if ($tipe == 1) {
				$publish = $this->M_account->publish($id, $tipe);

				if ($publish) {
					$this->data["msg"] = "Selamat, " . $arr_data["username"] . " sukses diaktifkan";
					$this->data["list"] = $this->M_account->getList();
					$this->load->view('v_list', $this->data);
				} else {
					$this->data["msg"] = "Maaf, " . $arr_data["username"] . " gagal diaktifkan";
					$this->data["list"] = $this->M_account->getList();
					$this->load->view('v_list', $this->data);
				}
			} else {
				$publish = $this->M_account->publish($id, $tipe);
				if ($publish) {
					$this->data["msg"] = "Selamat, " . $arr_data["username"] . " sukses di non-aktifkan";
					$this->data["list"] = $this->M_account->getList();
					$this->load->view('v_list', $this->data);
				} else {
					$this->data["msg"] = "Maaf, " . $arr_data["username"] . " gagal di non-aktifkan";
					$this->data["list"] = $this->M_account->getList();
					$this->load->view('v_list', $this->data);
				}
			}
		} else {
			$this->data["msg"] = "Data gagal diubah";
			$this->data["list"] = $this->M_account->getList();
			$this->load->view('v_list', $this->data);
		}
	}

	function view_data_query()
	{
		$token = $this->session->userdata('logged_in')['TOKEN'];
		$url   = getenv('HOST_API') . "/v1/account";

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
					(stripos($row['domain'], $search) !== false) ||
					(stripos($row['email'], $search) !== false);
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
				"name" => $d['name'],
				"domain" => $d['domain'],
				"email" => $d['pic']['email'] ,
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

	function view_data_query_client($account_id = 0)
	{
		$query  = "SELECT a.*, b.jumlah_location
					from clients a
						join account_clients ac on ac.client_id = a.id
							Left JOIN (
						SELECT account_client_id, COALESCE(count(id),0) as jumlah_location
						FROM client_locations --where deleted_at is null--
						GROUP BY account_client_id) b on ac.id=b.account_client_id";
		$search = array('LOWER(name)');
		$where  = array('a.deleted_at' => 'is null', 'ac.account_id = ' => $account_id);
		$isWhere = null;
		$isGroupBy = null;
		header('Content-Type: application/json');
		echo $this->M_user->get_tables_query($query, $search, $where, $isWhere, $isGroupBy);
	}	

	function save_employee()
	{
		$shift_location_id = $this->input->post('shift_location_id');
		$location_id = $this->input->post('location_id');
		$email = $this->input->post('email');
		$absence_type = $this->input->post('absence_type');
		$return = array();
		
		$exist = $this->M_auth->getEmployeeUserByEmail($email);
		if(!empty($exist)){
			$user_placement_exist = $this->M_account->getUserPlacementExist($exist['employee_id']);
			if($user_placement_exist){
				$dataUpdate = array();
				$dataUpdate['employee_placement_id'] = $user_placement_exist['id'];
				$dataUpdate['location_id'] = $location_id;
				$dataUpdate['absence_type'] = $absence_type;
				$dataUpdate['employee_id'] = $exist['employee_id'];
				if ($this->M_account->update_employee_placement($dataUpdate)) {
					$return = array("success"=>1,"message"=>"Selamat penempatan employee berhasil");
				} else {
					$return = array("success"=>0,"message"=>"Maaf ada kesalahan, silahkan coba lagi");
				}
			}else{
				$dataInsert = array();
				$dataInsert['location_id'] = $location_id;
				$dataInsert['absence_type'] = $absence_type;
				$dataInsert['employee_id'] = $exist['employee_id'];
				if ($this->M_account->add_employee_placement($dataInsert)) {
					$return = array("success"=>1,"message"=>"Selamat penempatan employee berhasil");
				} else {
					$return = array("success"=>0,"message"=>"Maaf ada kesalahan, silahkan coba lagi");
				}
			}
		}else{
			$return = array("success"=>0,"message"=>"Maaf email tidak ditemukan, silahkan coba lagi");
		}
		$return_str = json_encode($return);
		echo $return_str;return;

	}
	
	public function export_detail(){
		$account_id = $this->input->post('account_id');
		$location_id = $this->input->post('location_id');
		$date_range = $this->input->post('daterange');
		
		$date_range_exp = explode(' - ',(string)$date_range);
		$date_start = $date_range_exp[0];
		$date_end = $date_range_exp[1];

		$period = new DatePeriod( new DateTime($date_start), new DateInterval('P1D'), new DateTime($date_end));
		
		$this->data["date_range"] = $date_range;
		$this->data["period"] = $period;
		$this->data["data"] = $this->M_account->getLocationById($location_id);
		$this->data["title"] = "Laporan detail absence ".$this->data["data"]['location_name']." - ".$date_range;
		$this->data["employee_list"] = $this->M_account->getListEmployeeByLocationId($location_id);
		$user_list=array();
	    foreach ($this->data["employee_list"] as $users){
		   array_push($user_list,$users['email']);
	    }
		$this->data["data_absence"] = $this->M_account->getExportAbsences($user_list,$date_start,$date_end,0,1);
		
		$this->load->view('v_download_detail',$this->data);
   }

   public function download_shift(){
	   $location_id = $this->input->post('location_id');
	   $date_range = $this->input->post('daterange');
	   
	   $date_range_exp = explode(' - ',(string)$date_range);
	   $date_start = $date_range_exp[0];
	   $date_end = $date_range_exp[1];

	   $period = new DatePeriod( new DateTime($date_start), new DateInterval('P1D'), new DateTime($date_end));
	   
	   $this->data["period"] = $period;
	   $this->data["location_detail"] = $this->M_account->getLocationById($location_id);
	   $this->data["title"] = "Shift_".$this->data["location_detail"]['location_name']."_".$date_range;
	   $this->data["employee_list"] = $this->M_account->getListEmployeeByLocationId($location_id);
	   $user_list=array();
	   foreach ($this->data["employee_list"] as $users){
		   array_push($user_list,$users['email']);
	   }
	   $this->data["data_absence"] = $this->M_account->getExportAbsences($user_list,$date_start,$date_end,0);
	   
	   $this->load->view('v_download_shift',$this->data);
  }

	public function export(){
		$account_id = $this->input->post('account_id');
		$location_id = $this->input->post('location_id');
		$date_range = $this->input->post('daterange');
		
		$date_range_exp = explode(' - ',(string)$date_range);
		$date_start = $date_range_exp[0];
		$date_end = $date_range_exp[1];

		$period = new DatePeriod( new DateTime($date_start), new DateInterval('P1D'), new DateTime($date_end));
		
		$this->data["period"] = $period;
		$this->data["title"] = "Laporan ".$date_range;
	    $this->data["account_detail"] = $this->M_account->getAccountById($account_id);
		$this->data["location_detail"] = $this->M_account->getLocationById($location_id);
		$this->data["employee_list"] = $this->M_account->getListEmployeeByLocationId($location_id);
		$user_list=array();
		foreach ($this->data["employee_list"] as $users){
			array_push($user_list,$users['email']);
		}
		$this->data["data_absence"] = $this->M_account->getExportAbsences($user_list,$date_start,$date_end,0);
		
		$this->load->view('v_download',$this->data);
	}

	public function export_bck($location_id)
     {
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

        // manually set table data value
        $sheet->setCellValue('A1', 'Gipsy Danger'); 
        $sheet->setCellValue('A2', 'Gipsy Avenger');
        $sheet->setCellValue('A3', 'Striker Eureka');
 
        // $filename = 'list-of-jaegers.xlsx'; // set filename for excel file to be exported

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="Nilai Siswa.xlsx"'); // Set nama file excel nya
		header('Cache-Control: max-age=0');
		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
     }
}

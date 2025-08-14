<?php
defined('BASEPATH') or exit('no direct script access allowed');

class Client_sgr extends MX_Controller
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

		$this->load->model('M_client_sgr');
		$this->load->model('client/M_client');
		$this->load->model('user/M_user');

	}

	public function index()
	{
		if (empty($this->data['access_privillege'])) {
			$this->load->view('partial/v_forbidden', $this->data);
		} else {
			$user_detail = $this->M_client_sgr->getdetailuser($this->session->userdata('logged_in')['USER_ID']);
			$this->data["client_detail"] = $this->M_client_sgr->getClientById($user_detail['client_id']);
			$this->data["location_list"] = $this->M_client_sgr->getListClientLocation($user_detail['account_client_id']);
			$this->data["address"] = json_decode($this->data["client_detail"]["address"], true);
			$this->data["pic"] = json_decode($this->data["client_detail"]["pic"], true);
			$this->load->view('v_detail', $this->data);
		}
	}

	public function detail_location()
	{
		$location_id = $this->input->post('location_id');

		$this->data["location_detail"] = $this->M_client->getLocationById($location_id);
		$this->data["employee_list"] = $this->M_client->getListEmployeeByLocationId($location_id);
		$this->data["pinpoint"] = json_decode((string)$this->data["location_detail"]["pinpoint"], true);
		$this->data["shift"] = json_decode((string)$this->data["location_detail"]["available_shifts"], true);

		// Get performance data
		$apiResult = httpGet(
			$this->session->userdata('logged_in')['TOKEN'],
			getenv('HOST_API') . "/v1/employee/kpi/location?location_id={$location_id}"
		);
		$performanceList = json_decode($apiResult, true);

		// Buat map berdasarkan employee_id
		$performanceMap = [];
		foreach ($performanceList ?? [] as $item) {
			$empId = $item['employee_id'];
			$summary = $item['point_recap']['summary'] ?? [];

			$badge = $summary['badge'] ?? '';
			$score = $summary['total_score'] ?? null;

			$performanceMap[$empId] = [
				'badge' => $badge,
				'total_score_raw' => is_numeric($score) ? (float)$score : null,
				'total_score' => is_numeric($score) ? $score . ' point' : ''
			];
		}

		// Tambahkan ke masing-masing employee
		foreach ($this->data["employee_list"] as &$employee) {
			$empId = $employee['employee_id'];

			$employee['badge'] = $performanceMap[$empId]['badge'] ?? '-';
			$employee['total_score'] = $performanceMap[$empId]['total_score'] ?? '-';
			$employee['_score'] = $performanceMap[$empId]['total_score_raw'] ?? null; // for sorting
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

	public function export($location_id)
     {
          //$semua_pengguna = $this->M_client_sgr->getExportAbsences($location_id,"","");

          $spreadsheet = new Spreadsheet;

          $spreadsheet->setActiveSheetIndex(0)
                      ->setCellValue('A1', 'No')
                      ->setCellValue('B1', 'Nama')
                      ->setCellValue('C1', 'Jenis Kelamin')
                      ->setCellValue('D1', 'Tanggal Lahir')
                      ->setCellValue('E1', 'Umur');

          $kolom = 2;
          $nomor = 1;
          // foreach($semua_pengguna as $pengguna) {

            //    $spreadsheet->setActiveSheetIndex(0)
            //                ->setCellValue('A' . $kolom, $nomor)
            //                ->setCellValue('B' . $kolom, $pengguna['fullname'])
            //                ->setCellValue('C' . $kolom, $pengguna['nik'])
            //                ->setCellValue('D' . $kolom, date('j F Y', strtotime($pengguna['absence_date'])))
            //                ->setCellValue('E' . $kolom, $pengguna['position']);

            //    $kolom++;
            //    $nomor++;

          // }

          	$writer = new Xlsx($spreadsheet);

    	header('Content-Type: application/vnd.ms-excel');
	  	header('Content-Disposition: attachment;filename="Latihan.xlsx"');
	  	header('Cache-Control: max-age=0');

	  	$writer->save('php://output');
     }
}

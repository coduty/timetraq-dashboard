<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MX_Controller {
    public function __construct() {
        parent::__construct();
		$this->load->model('M_auth');
		$data = array();
    }

	public function index() {
		$msg = '';
		$email 	= $this->input->post('email');
		$password 	= $this->input->post('password');
		
		if (trim((string)$email) == '') {
			$msg .= 'Email harus diisi!<br />';
		}
		
		if (trim((string)$password) == '') {
			$msg .= 'Password harus diisi!';
		}
		
		if ($msg == '') {
			$result = $this->checkUser($email, $password);
			if ($result['result']) {
				redirect('homepage');
			}
			else {
				//failed
				$msg .= $result['msg'];
				$data['msg'] = $msg;
				$path = 'login/v_login';
				$this->load->view($path, $data);
			}
		}
		else {
			//failed
			$data['msg'] = $msg;
			$path = 'login/v_login';
			$this->load->view($path, $data);
		}
		
		
	}
	
	public function checkUser($email, $password) {
		
		$result = array();
		$result['result'] = false;
		$rs = $this->M_auth->checkUser($email);
		if ($rs) {
			$sess_array = array();
			if ($rs['encrypted_pass'] == $password) {
					$sess_array = array('USER_ID' => $rs['id'],
										'USERNAME' => $rs['name'],
										'EMAIL' => $rs['email'],
										'USER_GROUP_ID' => $rs['user_group_id']);
					$this->session->set_userdata('logged_in', $sess_array);
					$result['result'] = true;
				}
				else {
					$result['msg'] = 'Invalid Password!';
				}
		}else {
			$result['msg'] = 'Invalid Email!';
		}
		
		return $result;
	}
	
	public function logout() {
	   $this->session->unset_userdata('logged_in');
	   session_destroy();
	   redirect('login', 'index');
	}
}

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
		$sess_array = array();
		$body=array();
		$body['email']=$email;
		$body['password']=$password;
		$body_str=json_encode($body,true);
		$url=getenv('HOST_API')."/v1/auth";
		$token=json_decode($this->httpPost($url,$body_str),true);
		if (!empty($token['token'])){
			$rs = json_decode(httpGet($token['token'], getenv('HOST_API') . "/v1/user/sessions"), true);
			$sess_array = array('USER_ID' => $rs['user_id'],
				'USERNAME' => $rs['email'],
				'EMAIL' => $rs['email'],
				'USER_GROUP_ID' => $rs['group_id'],
				'TOKEN' => $token['token'],
				'ACCOUNT_ID' => $rs['account_id']
			);
			$this->session->set_userdata('logged_in', $sess_array);
			$result['result'] = true;
		}else{
			$result['msg'] = 'Login Gagal! Silakan ulangi.';
		}

		return $result;
	}
	
	public function logout() {
	   	
		$url=getenv('HOST_API')."/v1/auth/logout";
		echo $this->session->userdata('logged_in')['TOKEN'];

		$result = httpSendWithCode($this->session->userdata('logged_in')['TOKEN'], $url, "POST");
		if ($result['code'] == 200) {
			$this->session->unset_userdata('logged_in');
			session_destroy();
			redirect('login', 'index');
		} else {
			redirect('homepage', 'index');
		}

	}

	public function httpPost($url, $data) {
		$curl = curl_init($url);
		curl_setopt($curl, CURLOPT_POST, true);
		curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
		curl_setopt($curl, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json',
			'Referer: '.REFERER_URL
		  ));
		curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
		$response = curl_exec($curl);
		curl_close($curl);
		return $response;
	}
}

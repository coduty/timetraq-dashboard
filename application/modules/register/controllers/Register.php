<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Register extends MX_Controller {

	public $data = array();

	public function __construct() {
		parent::__construct();
		
		$ci = &get_instance();
		$ci->load->library('MyPHPMailer');
		$this->load->model('M_register');
	}

	public function index() {
		$data = $this->data;
		$this->load->view('v_register',$data);
	}
	
	public function submit() {
		$data = array();
		$email = $this->input->post('email');
		//echo $email;die;
			
		$this->load->library('form_validation');
			
			if (!$this->M_register->getUserBy($email,0)) {
				$this->session->set_flashdata('email', $email);
				$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Maaf email tidak ditemukan, Silahkan input email dengan benar. Email yang diinput adalah yang email terdaftar ditalenta. Silahkan cek aplikasi talenta anda.');
				redirect('register');
			}else{
				$alph = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ";
				$code='';
		
				for($i=0;$i<20;$i++){
				   $code .= $alph[rand(0, 35)];
				}

				if ($this->M_register->reset_user1($email, $code, 0)) {
					redirect('register/reset/'.$code);
				}else{
					$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Maaf ada kesalahan system. silahkann coba lagi');
					$this->session->set_flashdata('email', $email);
					redirect('register');
				}
			}
	}

	public function reset($code) {
		$data = array();
		$data['user'] = $this->M_register->getUserBy(0,$code);
		if(!empty($data['user'])) {
			$this->load->view('v_reset',$data);
		}else{
			$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Maaf ada kesalahan, Silahkan input email dengan benar. Email yang diinput adalah yang email terdaftar ditalenta. Silahkan cek aplikasi talenta anda.');
			redirect('register');
		}
		
	}

	public function submit_reset() {
		$user = array();

		$password = $this->input->post('password');
		$cpassword = $this->input->post('cpassword');
		$email = $this->input->post('email');
		$code = $this->input->post('code');
		//echo $password ." & ". $cpassword; 
		//die;
		if($password!==$cpassword){
			$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Password tidak sama, silahkan ulangi mengisi password.');
			redirect('register/reset/'.$code);
		}
		if(strlen($password)<8){
			$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Password harus diisi minimal 8 karakter. Silahkan ulangi.');
			redirect('register/reset/'.$code);
		}
		//Berhasil
		if ($this->M_register->reset_user($email, "", $password)) {
			$this->session->set_flashdata('success', 'Selamat anda berhasil registrasi!<br> Absen akan efektif berlaku di website ini pada 14 Agustus 2023. Silahkan login untuk masuk ke dashboard.');
			redirect('login');
		}else{
			$this->session->set_flashdata('failed', ' <i class="material-icons small">warning</i> Maaf ada kesalahan system. silahkann coba lagi');
			redirect('register/reset/'.$code);
		}

	}
	
	public function save() {
		$data = array();
		$btnSubmit = $this->input->post('btnSubmit');
		$email = $this->input->post('email');
		$code = encryptIt(genRandomString(5));
		
		if ($btnSubmit == 'save') {
			$this->load->library('form_validation');
			$nama = $this->input->post('nama');
			$domisili = $this->input->post('domisili');
			$birthdate = $this->input->post('birthdate');
			$password = $this->input->post('password');
			
			//phone format
			$phone = $this->input->post('phone');
			$phone = trim($phone, '+');
			$phone = preg_replace("/^0/", "62", $phone);
			
			$dataInsert = array();
			$dataInsert['nama'] = $nama;
			$dataInsert['email'] = $email;
			$dataInsert['phone'] = $phone;
			$dataInsert['domisili'] = $domisili;
			$dataInsert['birthdate'] = $birthdate;
			$dataInsert['password'] = $password;
			$dataInsert['activation'] = $code;
			
			if ($this->M_register->getUserByEmail($email)) {
				$this->session->set_flashdata('failed', 'Maaf email sudah terdaftar,silahkan menggunakan email lain.');
				$this->load->library('form_validation');
				$this->load->view('v_register', $this->data);
			}else{
				if ($this->M_register->insert_user($dataInsert)) {
					$user = $this->M_register->getUserByEmail($email);
					if ($user) {
						$dataInsert['user_id'] = $user["id_member"];
					}
					if ($this->M_register->insert_user_profile($dataInsert)) {
						$url = 'https://app.whacenter.com/api/send';
						$deviceIDWhacenter = "8a8968c211170b60a0f2ddc389efffe9";
                		$deviceUrl = "https://app.whacenter.com/api/statusDevice?device_id=$deviceIDWhacenter";
						$ch = curl_init($url);
                        $message = "Hai ".$nama.",\n\nSelamat anda Berhasil melakukan registrasi di Recook Indonesia,\n\nSilahkan klik url ini http://recook.id/login untuk login.\n\nSalam hangat\nRecook Indonesia";
            			$dataWhacenter = array(
            				'device_id' => $deviceIDWhacenter,
            				'number' => $phone,
            				'message' => $message,
            		    );
            
            			curl_setopt($ch, CURLOPT_POSTFIELDS, $dataWhacenter);
            			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            			$result = curl_exec($ch);
            			curl_close($ch);
            			$var = json_decode($result, TRUE);
            			
            			$ch2 = curl_init($deviceUrl);
            			curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
            			curl_setopt($ch2, CURLOPT_CUSTOMREQUEST, 'GET');
            			$result2 = curl_exec($ch2);
            			curl_close($ch2);
            			$var2 = json_decode($result2, TRUE);

						$this->session->set_flashdata('success', 'Selamat registrasi berhasil, silahkan cek whatsapp anda.');
						$this->session->unset_userdata ( 'failed' );
						redirect('login');
					}
				}
				else {
					$this->load->library('form_validation');
					$this->load->view('v_register', $this->data);
				}
			}
		}else{
			$this->session->set_flashdata('failed', 'Maaf terjadi kesalahan dalam registrasi.');
			$this->session->unset_userdata ( 'success' );
			redirect('login');
		}
	}
	
	public function curl($url, $params = '', $header = '') {
        //if ($_SERVER['SERVER_NAME'] == 'localhost') {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_VERBOSE, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        if ($header && !empty($header) && $header !== NULL) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json' , $header ));
        }
        $curl_result = curl_exec($ch);
        curl_close($ch);
        return $curl_result;
        /* } else {
          $limit_tpl_result = $this->curl->simple_get($url_limit_tpl);
          return $limit_tpl_result;
          } */
    }
	
	public function post_email($dataInsert, $code){
		$to			= strtolower($dataInsert["email"]);
		$subject	= "Aktivasi Akun kokidu.com";
		$body		= '<p>Hai mom,</p>
						<p>Selamat, anda telah berhasil melalukan registrasi.</p>
						<p>Silahkan klik link ini untuk melakukan aktivasi akun. <a href="'.base_url().'register/activation/'.$code.'"><span style="color:#d53227;"><strong>Activation Link</strong></span></a></p>
						<p>&nbsp;</p>
						<p><strong><span style="color: #d53227;">Have a nice day!</span></strong></p>
						<p><strong>Best Regard,</strong><br/></p>
						<p><a href="https://kokidu.com" style="text-decoration: none;"><span style="color:#d53227;"><strong>Recook</strong></span></a></p>';
		
		$sending = $this->send_email($to,$subject,$body);
	}
	
	public function send_email($to,$subject,$body,$attch=""){
		
		$mail = new PHPMailer();
		$mail->SMTPDebug = 2;
		//$mail->Debugoutput = 'html';

		//Set smtp
		$mail->IsMail();

		$mail->isSMTP();
		$mail->Host = 'smtp.gmail.com';
		$mail->SMTPAuth = true;
		$mail->SMTPSecure = 'tls';
		$mail->Port = 587;
		$mail->Username = "akmalgumilar@gmail.com";
		$mail->Password = "akmal3110";
		$mail->setFrom('no-reply@kokidu.com', 'Recook');

		$mail->WordWrap = 50;
		$mail->addAddress($to);

		$mail->Subject = $subject;
		$mail->IsHTML(true);
		$mail->AddEmbeddedImage("images/logo.png",'logoimg');
		$mail->Body = "<html><body style=\"color: #000;\"><img src=\"cid:logoimg\" width='196px'/><br/><br/>".$body."</body></html>";

		if(!$mail->send()){
			$result = "Mail Send Error : " .$mail->ErrorInfo;
			see($mail);die;
		}else{
			$result = "Mail Send Success";
		}
		return $result;
	}
}
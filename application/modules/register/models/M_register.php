<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_register extends CI_Model 
{

	public function getUserBy($email=0, $code=0) {
		$result = array();
		$this->db->from('users');
		if($email!=0){
			$this->db->where('email', $email);
		}
		if($code!=0){
			$this->db->where('activation_code', $code);
		}
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
	
	public function insert_user($arr){					
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();
		
			//insert to user
			$this->db->set('email', $arr['email']);
			$this->db->set('password', md5($arr['password']));
			if (!empty($arr['activation'])){
				$this->db->set('activation_code', $arr['activation']);
			}
			$this->db->set('description', "Register melalui web");
			$this->db->set('active', 1);
			$this->db->set('created_time', date("Y-m-d H:i:s"));				
			$this->db->insert('kkd_member');
			
		}
		
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		}
		else {
			$this->db->trans_commit();
			$result = true;
		}
		
		return $result;
	}
	

	public function reset_user1($email, $code, $password){					
		$result = false;

		$this->db->trans_start();
	
		//insert to user
		$this->db->set('activation_code', $code);
		if($password!=0){
			$this->db->set('password', 'PGP_SYM_ENCRYPT('.$password.','.ENCRYPTIONSTRING.')');
		}
		$this->db->where('email', $email);
		$this->db->update('users');
		
		$this->db->trans_complete();
		
		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		}
		else {
			$this->db->trans_commit();
			$result = true;
		}
		
		return $result;
	}

	public function reset_user($email, $code, $password){					
		
		$query = $this->db->query("Update users set password=PGP_SYM_ENCRYPT('".$password."','".ENCRYPTIONSTRING."') where email='".$email."'");
		$query = $this->db->query("Update users set activation_code='' where email='".$email."'");
	
		return $query;
	}
}



?>
<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_auth extends CI_Model {
	
	public function checkUser($email) {
		
        $query = $this->db->query("select *, PGP_SYM_DECRYPT(password::bytea,'".ENCRYPTIONSTRING."') as encrypted_pass from users where email='".$email."'");
		
		if($query->num_rows() == 1) {
			$row = $query->result_array();
			$result = $row[0];
			return $result;
		}
		else {
			return false;
		}
	}
	
}
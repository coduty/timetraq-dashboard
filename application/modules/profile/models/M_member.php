<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_member extends CI_Model 
{

	public function getUserByID($user_id=0) {
		$result = array();
		$this->db->select('a.*, b.*');
		$this->db->from('kkd_member a');
		$this->db->join('kkd_member_profile b', 'b.user_id=a.id_member', 'left');
		$this->db->where('id_member', $user_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
	
	public function getAdminUserByID($user_id=0) {
		$result = array();
		$this->db->select('CONCAT_WS(" ", first_name, last_name) as nama, email, phone_number');
		$this->db->from('tbl_user_profile');
		$this->db->where('user_id', $user_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
	
	public function getPengajarUserByID($user_id=0) {
		$result = array();
		$this->db->select('nama_pengajar as nama, email, photo_profile');
		$this->db->from('kkd_pengajar');
		$this->db->where('id_pengajar', $user_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
	
	function list_course($id_kelas="",$limit=0) {
		$result = null;
		$this->db->select('a.*, b.nama_pengajar, b.photo_profile');
		$this->db->from('kkd_kelas a');
		$this->db->join('kkd_pengajar b', 'b.id_pengajar=a.id_pengajar', 'left');
		if($id_kelas!=""){
			$this->db->where('id_kelas', $id_kelas);
		}
		$this->db->where('a.userid_deleted', null);
		$this->db->where('a.is_active', 1);
		if($limit!=0){
			$this->db->limit($limit);
		}
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	function list_owned_course($user_id="",$pengajar=false) {
		$result = null;
		$this->db->select('a.*, b.nama_pengajar, b.photo_profile');
		$this->db->from('kkd_kelas a');
		$this->db->join('kkd_pengajar b', 'b.id_pengajar=a.id_pengajar', 'left');
		if($user_id!="" && $pengajar==false){
		$this->db->join('kkd_transaction_kelas c', 'c.id_kelas=a.id_kelas', 'left');
			$this->db->where('c.id_member', $user_id);
			$this->db->where('c.status', 3);		
		}
		if($pengajar==true){
			$this->db->where('a.id_pengajar', $user_id);
		}
		$this->db->where('a.userid_deleted', null);
		$this->db->where('a.is_active', 1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	function list_komisi_kelas($user_id="") {
		$result = null;
		$this->db->select('a.nama_kelas, a.created_time, c.komisi ,count(b.id_transaction) as total_beli, sum(b.total_pembayaran) as total_komisi');
		$this->db->from('kkd_kelas a');
		$this->db->join('kkd_transaction_kelas b', 'b.id_kelas=a.id_kelas', 'left');
		$this->db->join('kkd_pengajar c', 'c.id_pengajar=a.id_pengajar', 'left');
		if($user_id!=""){
			$this->db->where('a.id_pengajar', $user_id);
		}
		$this->db->where('b.status', 3);
		$this->db->group_by('a.id_kelas');		
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	function info_pengajar($user_id="") {
		$result = null;
		$this->db->select('a.email, a.nama_pengajar, a.komisi , a.photo_profile ,count(c.id_transaction) as total_kelas_terjual, sum(c.total_pembayaran) as total_transaksi');
		$this->db->from('kkd_pengajar a');
		$this->db->join('kkd_kelas b', 'a.id_pengajar=b.id_pengajar', 'left');
		$this->db->join('kkd_transaction_kelas c', 'b.id_kelas=c.id_kelas', 'left');
		if($user_id!=""){
			$this->db->where('a.id_pengajar', $user_id);
		}
		$this->db->where('c.status', 3);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		return $result;
	}
	
	function getReferalHistoryByUserID($user_id="") {
		$result = null;
		$this->db->select('a.*, b.nama_kelas');
		$this->db->from('kkd_komisi_history a');
		$this->db->join('kkd_kelas b', 'b.id_kelas=a.reference_id', 'left');
		if($user_id!=""){
			$this->db->where('a.user_id', $user_id);
		}
		$this->db->where('a.deleted_time', null);
		$this->db->order_by('a.created_time', "asc");
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	function list_social($social_id="") {
		$result = null;
		$this->db->select('*');
		$this->db->from('tbl_social');
		if($social_id!=""){
			$this->db->where('social_id', $social_id);
		}
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	public function req_referal(){												
					
		$result = false;
		
		$this->db->trans_start();
	
		//update 
		$this->db->set('is_referal', 2);
		$this->db->set('updated_time', date("Y-m-d H:i:s"));
		$this->db->where('user_id', $this->session->userdata('logged_in')['USER_ID']);
		
		$this->db->update('kkd_member_profile');
		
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
}



?>
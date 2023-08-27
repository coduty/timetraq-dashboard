<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_courses extends CI_Model 
{
	
	function list_courses($id_kelas="") {
		$result = null;
		$this->db->select('a.*, b.nama_pengajar, b.photo_profile, c.nama_category');
		$this->db->from('kkd_kelas a');
		$this->db->join('kkd_pengajar b', 'b.id_pengajar=a.id_pengajar', 'left');
		$this->db->join('kkd_category_kelas c', 'c.id_category=a.id_category', 'left');
		if($id_kelas!=""){
			$this->db->where('a.id_kelas', $id_kelas);
		}
		$this->db->where('a.userid_deleted', null);
		$this->db->where('a.is_active', 1);
		$this->db->order_by('a.created_time','desc');
		$query = $this->db->get();
		if ($query->num_rows() > 1) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}else if ($query->num_rows() == 1) {
			$row = $query->result_array();
			$result = $row[0];
		}
		return $result;
	}
	
	function count_courses($id_pengajar="") {
		$result = null;
		$this->db->select('a.*');
		$this->db->from('kkd_kelas a');
		if($id_pengajar!=""){
			$this->db->where('a.id_pengajar', $id_pengajar);
		}
		$this->db->where('a.userid_deleted', null);
		$this->db->where('a.is_active', 1);
		$query = $this->db->get();
		if ($query->num_rows() > 1) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}else if ($query->num_rows() == 1) {
			$row = $query->result_array();
			$result = $row[0];
		}
		return $result;
	}
	
	public function paid_courses($id_kelas=0) {
		$result = array();
		$this->db->from('kkd_transaction_kelas');
		$this->db->where('id_member', $this->session->userdata('logged_in')['USER_ID']);
		$this->db->where('id_kelas', $id_kelas);
		$this->db->where('status', 3);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
}



?>
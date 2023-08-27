<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_detail_pengajar extends CI_Model 
{
	function list_courses($id_pengajar="") {
		$result = null;
		$this->db->select('a.*, b.nama_pengajar, b.photo_profile');
		$this->db->from('kkd_kelas a');
		$this->db->join('kkd_pengajar b', 'b.id_pengajar=a.id_pengajar', 'left');
		if($id_pengajar!=""){
			$this->db->where('a.id_pengajar', $id_pengajar);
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
	
	function detail_pengajar($id_pengajar="") {
		$result = null;
		$this->db->from('kkd_pengajar');
		$this->db->where('id_pengajar', $id_pengajar);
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
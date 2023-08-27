<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class M_home extends CI_Model 
{
	public function getUserByID($id) {
		$result = array();
		$this->db->select('a.*, b.id as employee_schedule_id');
		$this->db->from('users a');
		$this->db->join('employee_schedules b', 'b.employee_id=a.id', 'left');
		$this->db->where('a.id', $id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
	
	function list_absensi($id_employee="") {
		$result = null;
		$this->db->select('a.*');
		$this->db->from('absences a');
		$this->db->join('employee_schedules b', 'b.id=a.employee_schedule_id', 'left');
		if($id_employee!=""){
			$this->db->where('b.employee_id', $id_employee);
		}
		$this->db->order_by('a.id','desc');
		$this->db->limit(7);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}

	public function get_last_absen($id_employee="") {
		$result = array();
		$yesterday = date('m-d-Y', strtotime(' -1 day'));
		$this->db->select('a.*');
		$this->db->from('absences a');
		$this->db->join('employee_schedules b', 'b.id=a.employee_schedule_id', 'left');
		if($id_employee!=""){
			$this->db->where('b.employee_id', $id_employee);
		}
		$this->db->where("a.date >='".$yesterday."'");
		$this->db->where("a.date <=  '".date('m-d-Y')."'");
		$this->db->order_by('a.id','desc');
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}

	public function get_absen_sekarang($id_schedule,$tanggal) {
		$result = array();
		$this->db->select('*');
		$this->db->from('absences');
		$this->db->where('employee_schedule_id', $id_schedule);
		$this->db->where('date', $tanggal);
		$this->db->order_by('id','desc');
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		
		return $result;
	}
	
	public function absen_masuk($employee_schedule_id,$tanggal,$notes){
		$result = false;

		$this->db->trans_start();
	
		$this->db->set('time_in', date("H:i:s"));
		$this->db->set('notes', $notes);

		$this->db->set('date', $tanggal);
		$this->db->set('employee_schedule_id', $employee_schedule_id);
		$this->db->insert('absences');
		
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

	public function absen_pulang($employee_schedule_id,$tanggal,$notes){
		$result = false;

		$this->db->trans_start();
	
		$this->db->set('time_out', date("H:i:s"));
		$this->db->set('notes', $notes);
	
		$this->db->where('employee_schedule_id', $employee_schedule_id);
		$this->db->where('date', $tanggal);
		$this->db->update('absences');
		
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
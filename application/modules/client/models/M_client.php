<?php
defined('BASEPATH') or exit('no direct script access allowed');

class M_client extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
	}

	public function getListLocation($client_id)
	{

		$result = null;
		$this->db->select('*');
		$this->db->from('client_locations');
		$this->db->where('account_client_id', $client_id);
		$this->db->where('deleted_at is NOT NULL', NULL, FALSE);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}

	public function checkDuplicateName($name)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('shifts');
		$this->db->where('name', $name);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}
	
	public function getUserPlacementExist($employee_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('employee_placements');
		$this->db->where('employee_id', $employee_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}
	

	public function getClientById($client_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('clients');
		$this->db->where('id', $client_id);
		$this->db->where('deleted_at is NULL', NULL, FALSE);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}

	public function getLocationById($location_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('vw_client_location_shifts');
		$this->db->where('location_id', $location_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}

	public function getAccountClientByClientId($client_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('account_clients');
		$this->db->where('client_id', $client_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}

	public function getListEmployeeByLocationId($location_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('vw_employee_placement_location_resign');
		$this->db->where('location_id', $location_id);
		// $this->db->where('resign_date is NULL', NULL, FALSE);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}

	public function getListEmployeeByLocationIdRekap($location_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('vw_employee_placement_location_resign');
		$this->db->where('location_id', $location_id);
		$this->db->where('resign_date is NULL', NULL, FALSE);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}

	public function getExportAbsences($users, $date_start, $date_end,$user_id,$sort=0)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('vw_employee_absence_n_leaves');
		if($users!==0){
			$this->db->where_in('email', $users);
		}
		if($user_id!==0){
			$this->db->where('employee_id', $user_id);
		}
		$this->db->where('schedule_date >=', $date_start);
		$this->db->where('schedule_date <=', $date_end);
		if($sort==0){
			$this->db->order_by('schedule_date','asc');
		}else{
			$this->db->order_by('employee_id','asc');
			$this->db->order_by('schedule_date','asc');
		}
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}

	public function getListClientLocation($client_id)
	{
		$result = null;
		// $query = $this->db->query('
		// SELECT a.*, c.jumlah_karyawan
		// 			from client_locations a 
		// 			inner join account_clients b on a.account_client_id = b.id
		// 			Left JOIN (
		// 				SELECT location_id, count(user_id) as jumlah_karyawan
		// 				FROM vw_employee_placement_location where deleted_at is null GROUP BY location_id) c on a.id=c.location_id where a.deleted_at is null and b.client_id='.$client_id);
		$query = $this->db->query('
		SELECT a.*, c.jumlah_karyawan
					from client_locations a 
					inner join account_clients b on a.account_client_id = b.id
					Left JOIN (
						SELECT location_id, count(user_id) as jumlah_karyawan
						FROM vw_employee_placement_location GROUP BY location_id) c on a.id=c.location_id where a.deleted_at is null and b.client_id='.$client_id);

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}

	public function insert_client($arr)
	{
		if (count($arr) <= 0) {
			log_message('error', 'Data kosong');
			return false;
		}

		$this->db->trans_start();

		$this->db->set('name', $arr['name']);
		$this->db->set('email', $arr['email']);
		$this->db->set('address', $arr['address']);
		$this->db->set('phone_number', $arr['phone_number']);
		$this->db->set('created_at', date("Y-m-d H:i:s"));
		$this->db->insert('clients');

		$insert_id = $this->db->insert_id();
		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			return false;
		} else {
			return true;
		}
	}


	public function insert_location($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			//insert location
			$this->db->set('account_client_id', $arr['account_client_id']);
			$this->db->set('name', $arr['name']);
			$this->db->set('address', $arr['address']);
			$this->db->set('pinpoint', $arr['pinpoint']);
			$this->db->set('created_at', date("Y-m-d H:i:s"));
			$this->db->insert('client_locations');
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}

	public function insert_account_client($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			$this->db->set('account_id', 1);
			$this->db->set('client_id', $arr['client_id']);
			$this->db->set('created_at', date("Y-m-d H:i:s"));
			$this->db->insert('account_clients');
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}

	public function insert_shift($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			//insert shift
			$this->db->set('name', $arr['name']);
			$this->db->set('time_start', $arr['time_start']);
			$this->db->set('time_end', $arr['time_end']);
			$this->db->set('created_at', date("Y-m-d H:i:s"));
			$this->db->insert('shifts');
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}
		return $result;
	}

	public function getLastShiftId()
	{
		$result = array();
		$this->db->select('id');
		$this->db->from('shifts');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		return $result;
	}

	public function getLastClientId()
	{
		$result = array();
		$this->db->select('id');
		$this->db->from('clients');
		$this->db->order_by('id', 'DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}
		return $result;
	}

	public function add_employee_placement($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			//insert shift
			$this->db->set('employee_id', $arr['employee_id']);
			$this->db->set('location_id', $arr['location_id']);
			$this->db->set('absence_type', $arr['absence_type']);
			$this->db->set('created_at', date("Y-m-d H:i:s"));
			$this->db->insert('employee_placements');
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}

	public function update_employee_placement($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			//delete employee plcements
			$this->db->set('employee_id', $arr['employee_id']);
			$this->db->set('location_id', $arr['location_id']);
			$this->db->set('absence_type', $arr['absence_type']);
			$this->db->set('updated_at', date("Y-m-d H:i:s"));
			$this->db->where('id', $arr['employee_placement_id']);
			$this->db->update('employee_placements');
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}

	public function insert_shift_location($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			//insert shift
			$this->db->set('location_id', $arr['location_id']);
			$this->db->set('shift_id', $arr['shift_id']);
			$this->db->set('effective_date', $arr['effective_date']);
			$this->db->set('created_at', date("Y-m-d H:i:s"));
			$this->db->insert('shift_locations');
		}

		$this->db->trans_complete();

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}
	
	public function update_pinpoint($dataUpdate) {
	    if (!isset($dataUpdate['location_id']) || !isset($dataUpdate['pinpoint'])) {
	        return false;
	    }
	    $this->db->where('id', $dataUpdate['location_id']);
	    $this->db->set('pinpoint', $dataUpdate['pinpoint']);
	    $this->db->update('client_locations');
	    return $this->db->affected_rows() > 0;
	}

	public function delete($user_id = 0)
	{
		$result = false;

		if ($user_id != 0) {
			$this->db->trans_start();

			$this->db->where('user_id', $user_id);
			$this->db->delete('users');

			$this->db->trans_complete();
		}

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}

	public function publish($user_id, $publish)
	{

		$result = false;

		if ($user_id != 0) {
			$this->db->trans_start();

			$this->db->set('active', $publish);
			$this->db->where('user_id', $user_id);
			$this->db->update('users');

			$this->db->trans_complete();
		}

		if ($this->db->trans_status() === false) {
			$this->db->trans_rollback();
			$result = false;
		} else {
			$this->db->trans_commit();
			$result = true;
		}

		return $result;
	}

	public function getCountActive()
	{
		$this->db->where('deleted_at is NULL', NULL, FALSE);
		return $this->db->count_all_results('clients');
	}

	public function getTotalLocation()
	{
		$this->db->where('deleted_at is NULL', NULL, FALSE);
		return $this->db->count_all_results('client_locations');
	}
}

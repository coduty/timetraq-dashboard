<?php
defined('BASEPATH') or exit('no direct script access allowed');

class M_announcement extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
	}
	
	public function getdetailuser($user_id)
	{

		$result = null;
		$this->db->select('a.*, b.account_client_id as client_id');
		$this->db->from('vw_employee_placement_location a');
		$this->db->join('client_locations b', 'a.location_id=b.id', 'left');
		$this->db->where('a.user_id', $user_id);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}

	public function getListLocation($client_id)
	{

		$result = null;
		$this->db->select('*');
		$this->db->from('client_locations');
		$this->db->where('account_client_id', $client_id);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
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

	public function getListEmployeeByLocationId($location_id)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('vw_employee_placement_location');
		$this->db->where('location_id', $location_id);
		$this->db->where('deleted_at is NULL', NULL, FALSE);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}
	

	public function getExportAbsences($location_id, $date_start, $date_end)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('vw_employee_placement_location');
		$this->db->where('location_id', $location_id);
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
		$query = $this->db->query('
		SELECT a.*, b.jumlah_karyawan
					from client_locations a 
					Left JOIN (
						SELECT location_id, count(user_id) as jumlah_karyawan
						FROM vw_employee_placement_location where deleted_at is null GROUP BY location_id) b on a.id=b.location_id where deleted_at is null and a.account_client_id='.$client_id);

		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}

		return $result;
	}

	public function insert_user($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$active = ($arr['active'] == 'on' ? 1 : 0);
			$this->db->trans_start();

			//insert to user
			$this->db->set('username', $arr['username']);
			$this->db->set('password', md5($arr['password']));
			$this->db->set('description', $arr['description']);
			$this->db->set('user_group_id', $arr['user_group_id']);
			$this->db->set('active', $active);
			$this->db->set('user_id_inserted', $this->session->userdata('logged_in')['USER_ID']);
			$this->db->set('date_inserted', date("Y-m-d H:i:s"));
			$this->db->insert('users');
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
	
	public function update_user($arr)
	{
		$result = false;
		if (count($arr) > 0) {
			$this->db->trans_start();

			//insert to user
			$this->db->set('user_group_id', $arr['user_group_id']);
			$this->db->set('user_id_updated', $this->session->userdata('logged_in')['USER_ID']);
			$this->db->set('date_updated', date("Y-m-d H:i:s"));
			$this->db->where('user_id', $arr['user_id']);
			$this->db->update('users');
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

	public function getById($user_id = 0)
	{
		$result = array();
		$this->db->select('*');
		$this->db->from('users');
		$this->db->where('user_id', $user_id);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}

	public function getUserByUsername($username = 0)
	{
		$result = array();
		$this->db->from('users');
		$this->db->where('username', $username);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			$row = $query->result_array();
			$result = $row[0];
		}

		return $result;
	}

	public function getUserProfile($userId)
	{
		$this->db->select('*, name as USERNAME');
		$this->db->from('users');
		$this->db->where('id', $userId);
		$this->db->limit(1);
		$query = $this->db->get();
		if ($query->num_rows() == 1) {
			return $query->result();
		} else {
			return false;
		}
	}
}

<?php
	defined('BASEPATH') OR exit('no direct script access allowed');
	
	class M_homepage	extends CI_Model {
		
		public function __construct(){
			parent::__construct();
		}
		
		public function getListSlider() {
			
		$result = null;
		$this->db->select('a.*, i.username as username_inserted, j.username as username_updated');
		$this->db->from('tbl_banner a');
		$this->db->join('tbl_user i', 'i.user_id=a.userid_inserted', 'left');
		$this->db->join('tbl_user j', 'j.user_id=a.userid_updated', 'left');
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}	
		
		return $result;
		} 
		
		public function getListSocial() {
			
		$result = null;
		$this->db->select('a.*, i.username as username_inserted, j.username as username_updated');
		$this->db->from('tbl_social a');
		$this->db->join('tbl_user i', 'i.user_id=a.userid_inserted', 'left');
		$this->db->join('tbl_user j', 'j.user_id=a.userid_updated', 'left');
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}	
		
		return $result;
		} 
		
		public function getListAbout() {
			
		$result = null;
		$this->db->select('a.*, i.username as username_inserted, j.username as username_updated');
		$this->db->from('tbl_about a');
		$this->db->join('tbl_user i', 'i.user_id=a.userid_inserted', 'left');
		$this->db->join('tbl_user j', 'j.user_id=a.userid_updated', 'left');
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}	
		
		return $result;
		}
		
		public function insert_slider($arr){					
			$result = false;
			if (count($arr) > 0) {
				$active = ($arr['active'] == 'on' ? 1 : 0);
				$this->db->trans_start();
			
				//insert
				$this->db->set('sort', $arr['sort']);
				$this->db->set('judul_banner', $arr['judul_banner']);
				$this->db->set('sub_judul_banner', $arr['sub_judul_banner']);
				$this->db->set('gambar_banner', $arr['gambar_banner']);
				$this->db->set('link_banner', $arr['link_banner']);
				$this->db->set('description_banner', $arr['description_banner']);
				$this->db->set('active', $active);
				$this->db->set('userid_inserted', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_inserted', date("Y-m-d H:i:s"));
				
				$this->db->insert('tbl_banner');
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
		
		public function insert_banner($arr){					
			$result = false;
			if (count($arr) > 0) {
				$this->db->trans_start();
			
				//insert
				$this->db->set('url', $arr['url']);
				$this->db->set('picture', $arr['picture']);
				$this->db->set('userid_inserted', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_inserted', date("Y-m-d H:i:s"));
				
				$this->db->insert('tbl_iklan_banner');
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
		
		public function insert_social($arr){
			$result = false;
			if (count($arr) > 0) {
				$active = ($arr['active'] == 'on' ? 1 : 0);
				$this->db->trans_start();
			
				//insert
				$this->db->set('social_name', $arr['social_name']);
				$this->db->set('link', $arr['link']);
				$this->db->set('active', $active);
				$this->db->set('userid_inserted', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_inserted', date("Y-m-d H:i:s"));
				
				$this->db->insert('tbl_social');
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
		
		public function insert_about($arr){
			$result = false;
			if (count($arr) > 0) {
				$this->db->trans_start();
			
				//insert
				$this->db->set('company_name', $arr['company_name']);
				$this->db->set('logo', $arr['logo']);
				$this->db->set('about', $arr['about']);
				$this->db->set('email', $arr['email']);
				$this->db->set('telp', $arr['telp']);
				$this->db->set('telp2', $arr['telp2']);
				$this->db->set('alamat', $arr['alamat']);
				$this->db->set('userid_inserted', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_inserted', date("Y-m-d H:i:s"));
				
				$this->db->insert('tbl_about');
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

		public function update_slider($arr){				
					
			$result = false;
			
			if (count($arr) > 0) {
				$active = ($arr['active'] == 'on' ? 1 : 0);
				$this->db->trans_start();
			
				//update
				$this->db->set('sort', $arr['sort']);
				$this->db->set('judul_banner', $arr['judul_banner']);
				$this->db->set('sub_judul_banner', $arr['sub_judul_banner']);
				$this->db->set('gambar_banner', $arr['gambar_banner']);
				$this->db->set('link_banner', $arr['link_banner']);
				$this->db->set('description_banner', $arr['description_banner']);
				$this->db->set('active', $active);
				$this->db->set('userid_updated', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_updated', date("Y-m-d H:i:s"));
				$this->db->where('banner_id', $arr['banner_id']);
				
				$this->db->update('tbl_banner');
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

		public function update_social($arr){				
					
			$result = false;
			
			if (count($arr) > 0) {
				$active = ($arr['active'] == 'on' ? 1 : 0);
				$this->db->trans_start();
			
				//update
				$this->db->set('social_name', $arr['social_name']);
				$this->db->set('link', $arr['link']);
				$this->db->set('active', $active);
				$this->db->set('userid_updated', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_updated', date("Y-m-d H:i:s"));
				$this->db->where('social_id', $arr['social_id']);
				
				$this->db->update('tbl_social');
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

		public function update_about($arr){				
					
			$result = false;
			
			if (count($arr) > 0) {
				$this->db->trans_start();
			
				//update
				$this->db->set('company_name', $arr['company_name']);
				$this->db->set('logo', $arr['logo']);
				$this->db->set('about', $arr['about']);
				$this->db->set('email', $arr['email']);
				$this->db->set('telp', $arr['telp']);
				$this->db->set('telp2', $arr['telp2']);
				$this->db->set('alamat', $arr['alamat']);
				$this->db->set('userid_updated', $this->session->userdata('logged_in')['USER_ID']);
				$this->db->set('date_updated', date("Y-m-d H:i:s"));
				$this->db->where('about_id', $arr['about_id']);
				
				$this->db->update('tbl_about');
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
		
		public function delete_slider($banner_id=0){
			$result = false;
			
			if ($banner_id != 0) {
				$this->db->trans_start();
				
				$this->db->where('banner_id', $banner_id);
				$this->db->delete('tbl_banner');
				
				$this->db->trans_complete();
			}
			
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
		
		public function delete_social($social_id=0){
			$result = false;
			
			if ($social_id != 0) {
				$this->db->trans_start();
				
				$this->db->where('social_id', $social_id);
				$this->db->delete('tbl_social');
				
				$this->db->trans_complete();
			}
			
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
		
		public function delete_about($about_id=0){
			$result = false;
			
			if ($about_id != 0) {
				$this->db->trans_start();
				
				$this->db->where('about_id', $about_id);
				$this->db->delete('tbl_about');
				
				$this->db->trans_complete();
			}
			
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
		
		public function delete_banner($iklan_banner_id=0){
			$result = false;
			
			if ($iklan_banner_id != 0) {
				$this->db->trans_start();
				
				$this->db->where('iklan_banner_id', $iklan_banner_id);
				$this->db->delete('tbl_iklan_banner');
				
				$this->db->trans_complete();
			}
			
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

		public function publish_slider($banner_id, $publish) {

			$result = false;
			
			if ($banner_id != 0) {
				$this->db->trans_start();
				
				$this->db->set('active', $publish);
				$this->db->where('banner_id', $banner_id);
				$this->db->update('tbl_banner');
				
				$this->db->trans_complete();
			}
			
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

		public function getSliderById($banner_id=0) {
			$result = array();
			$this->db->from('tbl_banner');
			$this->db->where('banner_id', $banner_id);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() > 0) {
				$row = $query->result_array();
				$result = $row[0];
			}
			
			return $result;
		}		

		public function getBannerById($iklan_banner_id=0) {
			$result = array();
			$this->db->from('tbl_iklan_banner');
			$this->db->where('iklan_banner_id', $iklan_banner_id);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() > 0) {
				$row = $query->result_array();
				$result = $row[0];
			}
			
			return $result;
		}		

		public function getSocialById($social_id=0) {
			$result = array();
			$this->db->from('tbl_social');
			$this->db->where('social_id', $social_id);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() > 0) {
				$row = $query->result_array();
				$result = $row[0];
			}
			
			return $result;
		}		

		public function getSocialByName($social_name="") {
			$result = array();
			$this->db->from('tbl_social');
			$this->db->where('social_name', $social_name);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() > 0) {
				$row = $query->result_array();
				$result = $row[0];
			}
			
			return $result;
		}

		public function getAboutById($about_id=0) {
			$result = array();
			$this->db->from('tbl_about');
			$this->db->where('about_id', $about_id);
			$this->db->limit(1);
			$query = $this->db->get();
			if ($query->num_rows() > 0) {
				$row = $query->result_array();
				$result = $row[0];
			}
			
			return $result;
		}
		
	}
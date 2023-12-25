<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class M_menu extends CI_Model {

	
	public function getMenuIdsByUser($userId) {
		$result = array();
		$privilleges = $this->M_user->getUserPrivillege($userId);
		
		if (count($privilleges) > 0) {
			foreach ($privilleges as $keyMenu=>$priv) {
				if ($priv['is_view'] == 1) {
					$result[] = $priv['id'];
				}
			}
		}
		
		return $result;
	}
	
	public function getSubMenu($parent_id,$ids=array()) {
		$result = array();
		$this->db->select('id,name,module_name,icon,description');
		$this->db->from('menu');
		if(!empty($ids)){
			$this->db->where_in('id', $ids);
		}
		$this->db->where('active', 1);
		$this->db->where('parent_id', $parent_id);
		$this->db->order_by('sort', 'ASC');
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			$i = 0;
			foreach ($query->result_array() as $row) {
				$result[$i]['id'] = $row['id'];
				$result[$i]['name'] = $row['name'];
				$result[$i]['icon'] = $row['icon'];
				$result[$i]['module_name'] = $row['module_name'];
				$result[$i]['description'] = $row['description'];
				
				$i++;
			}
		}
		
		return $result;
	}
	
	public function getMenuByUser($userId) {
		$result = array(); 
		$ids = $this->getMenuIdsByUser($userId);
		//print_r($ids);die;
		$this->db->select('id,icon,name,module_name,description');
		$this->db->from('menu');
		$this->db->where_in('id', $ids);
		$this->db->where('active', 1);
		$this->db->where('is_parent', 1);
		$this->db->order_by('sort', 'ASC');
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			$i = 0;
			foreach ($query->result_array() as $row) {
				//print_r($row);
				$result[$i]['id'] = $row['id'];
				$result[$i]['name'] = $row['name'];
				$result[$i]['icon'] = $row['icon'];
				$result[$i]['module_name'] = $row['module_name'];
				$result[$i]['description'] = $row['description'];
				$result[$i]['subs'] = $this->getSubMenu($row['id'], $ids);
				
				$i++;
			}
		}
		
		return $result;
	}

	public function getMenuByGroup($groupId) {
		
		$result = array(); 
		$id = $this->getMenuIdsByGroup($groupId);
		$idsub = $this->getSubMenuIdsByGroup($groupId);
		//var_dump($id);die;
		$this->db->select('id,parent_id,icon,name,module_name,description');
		$this->db->from('menu');
		if(!empty($id)){
			$this->db->where_in('id', $id);
		}
		$this->db->where('active', 1);
		$this->db->where('is_parent', 1);
		$this->db->order_by('sort', 'ASC');
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			//Set Home Menu Manualy
			$home = $this->getListHome();
			$result[0]['id'] = $home[0]['id'];
			$result[0]['name'] = $home[0]['name'];
			$result[0]['icon'] = $home[0]['icon'];
			$result[0]['module_name'] = $home[0]['module_name'];
			$result[0]['description'] = $home[0]['description'];
			$result[0]['subs'] = $this->getSubMenu($home[0]['id'], $idsub);
			
			$i = 1;
			foreach ($query->result_array() as $row) {				
				$result[$i]['id'] = $row['id'];
				$result[$i]['name'] = $row['name'];
				$result[$i]['icon'] = $row['icon'];
				$result[$i]['module_name'] = $row['module_name'];
				$result[$i]['description'] = $row['description'];
				$result[$i]['subs'] = $this->getSubMenu($row['id'], $idsub);
				
				$i++;
			}
		}		
		return $result;
	}
	
	public function getListHome() {
		
		$result = array();
		$this->db->select('*');
		$this->db->from('menu');		
		$this->db->where('id', 1);
		$this->db->where('is_parent', 1);
		$this->db->where('active', 1);
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
		
	public function getMenuIdsByGroup($groupId) {
		
		$result = array();
		$privilleges = $this->M_user_group->getGroupPrivillegeView($groupId);
		
		if(count($privilleges) > 0){
			foreach ($privilleges as $keyMenu=>$priv) {
				$result[] = $priv['menu_id'];				
			}
		}
		
		return $result;
	}
	
	public function getSubMenuIdsByGroup($groupId) {
		$result = array();
		$privilleges = $this->M_user_group->getGroupPrivillege($groupId);
		//print_r($privilleges);die;
		if (is_countable($privilleges) && (count($privilleges) > 0)) {
			foreach ($privilleges as $keyMenu=>$priv) {
				if ($priv['is_view'] == 1) {
					$result[] = $priv['menu_id'];
				}
			}
		}
		
		return $result;
	}
	
	
	public function getList() {
		$result = array();
		$this->db->select('*');
		$this->db->from('menu');
		$this->db->where('active', 1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	public function getListMin() {
		$result = array();
		$this->db->select('id, name');
		$this->db->from('menu');
		$this->db->where('active', 1);
		$query = $this->db->get();
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	public function getListMinNoParent() {
		
		$result = array();
		$this->db->select('id,parent_id,name');
		$this->db->from('menu');
		$this->db->where('active', 1);
		$this->db->where('is_parent <>',1);
		$query = $this->db->get();
		
		if ($query->num_rows() > 0) {
			foreach ($query->result_array() as $row) {
				$result[] = $row;
			}
		}
		return $result;
	}
	
	public function getSubMenuId($menu,$modulname){
		
		$name = $modulname;
		$id = 0;
		if(count($menu) > 0){
			foreach($menu as $k => $v){
				foreach($v['subs'] as $k1 => $v1){					
					if(strtolower((string)$v1['module_name']) == strtolower((string)$name)){
						$id = $v1['id'];
						break;
					}
				}
			}
		}		
		return $id;
	}
	
	public function getAccessPrivellege($groupId,$menuId){
		
		$result = array(); 
		$submenu = $this->getSubMenuIdsByGroup2($groupId);
		foreach($submenu as $k => $v){			
			if($v['menu_id'] == $menuId){
				$result = $v;
			}
		} 
		return $result;		
	}
	
	public function getSubMenuIdsByGroup2($groupId) {
		
		$result = array();
		$privilleges = $this->M_user_group->getGroupPrivillege($groupId);
		
		if (is_countable($privilleges) && (count($privilleges) > 0)) {
			foreach ($privilleges as $keyMenu=>$priv) {
				if ($priv['is_view'] == 1) {
					$result[] = $priv;
				}
			}
		}		
		return $result;
	}
	
	
}



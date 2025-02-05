<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class M_menu extends CI_Model {

	public function getMenuByGroup($groupId) {
		
		$result = array(); 
		$result_sub = array(); 
		$id = $this->M_user_group->getFullById($groupId);
		$query = $this->db->query('select id,parent_id,type,icon,name,module_name,description from menu where id IN'.$id['menu']);
		
		if ($query->num_rows() > 0) {
			$i = 1;
			foreach ($query->result_array() as $row) {	
				if($row['parent_id']==0 && $row['type']==1){	
					$result_sub = array(); 		
					$result[$i]['id'] = $row['id'];
					$result[$i]['name'] = $row['name'];
					$result[$i]['icon'] = $row['icon'];
					$result[$i]['parent_id'] = $row['parent_id'];
					$result[$i]['module_name'] = $row['module_name'];
					$result[$i]['description'] = $row['description'];
					$j = 1;
					foreach ($query->result_array() as $sub_row) {	
						if($sub_row['parent_id']== $row['id'] && $sub_row['type']==1){	
							$result_sub[$j]['id'] = $sub_row['id'];
							$result_sub[$j]['name'] = $sub_row['name'];
							$result_sub[$j]['icon'] = $sub_row['icon'];
							$result_sub[$j]['module_name'] = $sub_row['module_name'];
							$result_sub[$j]['description'] = $sub_row['description'];								
							$j++;
						}
					}
					$result[$i]['subs'] = $result_sub;
				}
				$i++;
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
		$id = $this->M_user_group->getFullById($groupId);
		$query = $this->db->query('select id,parent_id,type,icon,name,module_name,description from menu where id IN'.$id['menu']);
		foreach($query->result_array() as $k => $v){			
			if($v['id'] == $menuId){
				$result = $v;
			}
		}
		return $result;
	}	

	public function getAccessElementPrivellege($groupId,$menuId){
		
		$result = array(); 
		$id = $this->M_user_group->getFullById($groupId);
		$query = $this->db->query('select id,parent_id,type,icon,name,module_name,description from menu where type=2 and id IN'.$id['menu']);
		$j=1;
		foreach($query->result_array() as $k => $v){	
			if($v['parent_id']== $menuId && $v['type']==2){	
				$result[$j] = $v;
				$j++;
			}
		}
		return $result;
	}
	
}

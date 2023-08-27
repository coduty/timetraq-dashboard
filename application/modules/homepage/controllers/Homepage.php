<?php
	defined('BASEPATH') OR exit('no direct script access allowed');

	class Homepage extends MX_Controller {

		public function __construct(){

			parent::__construct();
			if(!$this->session->userdata('logged_in')) {
				redirect('login','index');
			}
			
			$this->load->library('form_validation');

			$this->data = array();

			//--Start Get User Group Privillege
			$this->load->model('menu/M_menu');
			$this->load->model('user_group/M_user_group');
			
			//Group Menu Privillege
			$menuPrivillege = $this->M_menu->getMenuByGroup($this->session->userdata('logged_in')['USER_GROUP_ID']);
			//echo "ini nih ".$this->session->userdata('logged_in')['USER_GROUP_ID']."<br>";
			//var_dump($menuPrivillege);die;
			$this->data['menu_privillege'] = $menuPrivillege;		
			$this->data['user_profile'] = $this->session->userdata('logged_in');
			//Get Group Action Privillege
			$menu_id = $this->M_menu->getSubMenuId($menuPrivillege,$this->uri->segment(1));
			$accessPrivillege = $this->M_menu->getAccessPrivellege($this->session->userdata('logged_in')['USER_GROUP_ID'],$menu_id);
			$this->data['access_privillege'] = $accessPrivillege;
			//--End User Group Privillege
			
			$this->data['msg'] = "";

			$this->load->model('homepage/M_homepage');
			
		}

		public function index(){
			$this->load->view('v_list', $this->data);
		}

		public function add_slider(){
			$this->load->library('form_validation');
			$this->load->view('v_form', $this->data);
		}

		public function edit_slider($slider_id=0){
			$this->load->library('form_validation');
			$this->data["data"] = $this->M_homepage->getSliderById($slider_id);
			$this->load->view('v_form', $this->data);
		}

		public function save_slider() {
			
			$btnSubmit = $this->input->post('btnSubmit');
			$banner_id = $this->input->post('banner_id');
			$sort = $this->input->post('sort');
			$judul_banner = $this->input->post('judul_banner');
			$sub_judul_banner = $this->input->post('sub_judul_banner');
			$gambar_banner = $this->input->post('gambar_banner');
			$link_banner = $this->input->post('link_banner');
			$description_banner = $this->input->post('description_banner');
			$old_gambar = $this->input->post('old_gambar');
			$active = $this->input->post('active');	

			if ($btnSubmit == 'save') {
				$this->load->library('form_validation');
				$conf_rules = array(
									array(
											'field'=>'judul_banner',
											'label'=>'Judul Slider',
											'rules'=>'required',
											'errors'=>array(
															'required'=>"<small class='form-control-feedback'>Please insert %s</small>"
															)
										),
									array(
											'field'=>'sort',
											'label'=>'Urutan',
											'rules'=>'required',
											'errors'=>array(
															'required'=>"<small class='form-control-feedback'>Please insert %s</small>"
															)
										),
									array(
											'field'=>'sub_judul_banner',
											'label'=>'Sub Judul Slider',
											'rules'=>'required',
											'errors'=>array(
															'required'=>"<small class='form-control-feedback'>Please insert %s</small>"
															)
										),
								);
				$this->form_validation->set_rules($conf_rules);

				if ($this->form_validation->run() == false) {
					$this->load->library('form_validation');
					$this->load->view('v_form', $this->data);
				}
				else   if ($banner_id == 0)  {
					//process insert
					$dataInsert = array();
					$dataInsert['judul_banner'] = $judul_banner;
					$dataInsert['sort'] = $sort;
					$dataInsert['sub_judul_banner'] = $sub_judul_banner;
					$dataInsert['link_banner'] = $link_banner;
					$dataInsert['description_banner'] = $description_banner;
					$dataInsert['active'] = $active;
					if(!empty($_FILES['gambar_banner']['name'])){
						$name_image = date("Ymdgis");
						$image_name = $_FILES['gambar_banner']['name'];
						$ext = pathinfo($image_name, PATHINFO_EXTENSION);
						$gambar_name = $name_image.".".$ext;
						$dataInsert['gambar_banner'] = $gambar_name;
					}else{
						$dataInsert['gambar_banner'] = $old_gambar;
					}

					if ($this->M_homepage->insert_slider($dataInsert)) {
						if(!empty($_FILES['gambar_banner']['name'])){
							$path = './images/slider';
							$this->imageUpload('gambar_banner',$path,$name_image);
						}
						redirect('homepage');
					}else{
						$this->load->library('form_validation');
						$this->load->view('v_form', $this->data);
					}
				}else{
					//process update
					$dataUpdate = array();
					$dataUpdate['banner_id'] = $banner_id;
					$dataUpdate['sort'] = $sort;
					$dataUpdate['judul_banner'] = $judul_banner;
					$dataUpdate['sub_judul_banner'] = $sub_judul_banner;
					$dataUpdate['link_banner'] = $link_banner;
					$dataUpdate['description_banner'] = $description_banner;
					$dataUpdate['active'] = $active;
					if(!empty($_FILES['gambar_banner']['name'])){
						$name_image = date("Ymdgis");
						$image_name = $_FILES['gambar_banner']['name'];
						$ext = pathinfo($image_name, PATHINFO_EXTENSION);
						$gambar_name = $name_image.".".$ext;
						$dataUpdate['gambar_banner'] = $gambar_name;
					}else{
						$dataUpdate['gambar_banner'] = $old_gambar;
					}

					if ($this->M_homepage->update_slider($dataUpdate)) {
						if(!empty($_FILES['gambar_banner']['name'])){
							unlink("./images/slider".$old_gambar);
							$path = './images/slider';
							$this->imageUpload('gambar_banner',$path,$name_image);
						}
						redirect('homepage');
					}
					else {
						$this->load->library('form_validation');
						$this->data["data"] = $this->M_homepage->getById($homepage_id);
						$this->load->view('v_form', $this->data);
					}
				}
			}
			else {
				redirect('homepage');
			}
		}

		public function save_social() {
			
			$btnSubmit = $this->input->post('btnSubmit');
			$social_name = $this->input->post('social_name');
			$link = $this->input->post('link');
			$active = $this->input->post('active');	
			$ada = $this->M_homepage->getSocialByName($social_name);
			
			if ($btnSubmit == 'save') {
				if (count($ada)==0)  {
					//process insert
					$dataInsert = array();
					$dataInsert['social_name'] = $social_name;
					$dataInsert['link'] = $link;
					$dataInsert['active'] = $active;
					//print_r($dataInsert);die;

					if ($this->M_homepage->insert_social($dataInsert)) {
						redirect('homepage');
					}else{
						$this->data["slider_list"] = $this->M_homepage->getListSlider();
						$this->data["banner_list"] = $this->M_homepage->getListBanner();
						$this->data["about"] = $this->M_homepage->getAboutById(1);;
						$this->data["social_list"] = $this->M_homepage->getListSocial();
						$this->load->view('v_list', $this->data);
					}
				}else{
					//process update
					$dataUpdate = array();
					$dataUpdate['social_id'] = $ada['social_id'];
					$dataUpdate['social_name'] = $social_name;
					$dataUpdate['link'] = $link;
					$dataUpdate['active'] = $active;
					//print_r($dataUpdate);die;

					if ($this->M_homepage->update_social($dataUpdate)) {
						redirect('homepage');
					}else{
						$this->data["slider_list"] = $this->M_homepage->getListSlider();
						$this->data["banner_list"] = $this->M_homepage->getListBanner();
						$this->data["about"] = $this->M_homepage->getAboutById(1);;
						$this->data["social_list"] = $this->M_homepage->getListSocial();
						$this->load->view('v_list', $this->data);
					}
				}
			}else{
				redirect('homepage');
			}
		}

		public function save_about() {
			
			$btnSubmit = $this->input->post('btnSubmit');
			$about_id = 1;
			$company_name = $this->input->post('company_name');
			$about = $this->input->post('about');
			$email = $this->input->post('email');
			$telp = $this->input->post('telp');
			$telp2 = $this->input->post('telp2');
			$alamat = $this->input->post('alamat');	
			$old_logo = $this->input->post('old_logo');	

			if ($btnSubmit == 'save') {
					//process insert
					$dataUpdate = array();
					$dataUpdate['about_id'] = $about_id;
					$dataUpdate['company_name'] = $company_name;
					$dataUpdate['about'] = $about;
					$dataUpdate['email'] = $email;
					$dataUpdate['telp'] = $telp;
					$dataUpdate['telp2'] = $telp2;
					$dataUpdate['alamat'] = $alamat;
					if(!empty($_FILES['picture']['name'])){
						$name_image = date("Ymdgis");
						$image_name = $_FILES['picture']['name'];
						$ext = pathinfo($image_name, PATHINFO_EXTENSION);
						$logo_name = $name_image.".".$ext;
						$dataUpdate['logo'] = $logo_name;
					}else{
						$dataUpdate['logo'] = $old_logo;
					}

					if ($this->M_homepage->update_about($dataUpdate)) {
						if(!empty($_FILES['picture']['name'])){
							unlink("./images/".$old_logo);
							$path = './images';
							$this->imageUpload('picture',$path,$name_image);
						}						
						redirect('homepage');
					}else{
						redirect('homepage');
					}				
			}else{
				redirect('homepage');
			}
		}

		public function save_banner() {
			
			$btnSubmit = $this->input->post('btnSubmit');
			$url = $this->input->post('url');

			if ($btnSubmit == 'save') {
					//process insert					
					if(!empty($_FILES['picture']['name'])){
						$name_image = date("Ymdgis");
						$image_name = $_FILES['picture']['name'];
						$ext = pathinfo($image_name, PATHINFO_EXTENSION);
						$logo_name = $name_image.".".$ext;
						$dataInput['picture'] = $logo_name;
						$dataInput['url'] = $url;
						if ($this->M_homepage->insert_banner($dataInput)) {
							if(!empty($_FILES['picture']['name'])){
								$path = './images/banner/';
								$this->imageUpload('picture',$path,$logo_name);
							}						
							redirect('homepage');
						}else{
							redirect('homepage');
						}				
					}else{
						redirect('homepage');
					}
			}else{
				redirect('homepage');
			}
		}

		public function imageUpload($name,$path,$id=0) {
			$image_name = "";
			if ($id != 0) $image_name = $id;
			$config['file_name'] = $image_name;
			$config['upload_path'] = $path;
			$config['allowed_types'] = 'gif|jpg|png|jpeg';
			$config['max_size'] = '40000';
			$config['max_width'] = '40000';
			$config['max_height'] = '40000';
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			unset($config);
			if (!$this->upload->do_upload($name))
			{
				return false;
			}else{
				return true;
			}
		}
		
		public function del_slider($id){

			$arr_data = $this->M_homepage->getSliderById($id);
			if(count($arr_data) > 0){
				$delete = $this->M_homepage->delete_slider($id);
				if($delete){
					unlink("./images/slider/".$arr_data["gambar_banner"]);
					$this->data["msg"] = $arr_data["judul_banner"]." sukses dihapus";					
				}else{
					$this->data["msg"] = $arr_data["judul_banner"]." gagal dihapus";					
				}				
			}else{
				$this->data["msg"] = "Data gagal dihapus";				
			}
			$this->data["slider_list"] = $this->M_homepage->getListSlider();
			$this->data["banner_list"] = $this->M_homepage->getListBanner();
			$this->data["about"] = $this->M_homepage->getAboutById(1);;
			$this->data["social_list"] = $this->M_homepage->getListSocial();
			$this->load->view('v_list', $this->data);

		}
		
		public function del_banner($id){

			$arr_data = $this->M_homepage->getBannerById($id);
			if(count($arr_data) > 0){
				$delete = $this->M_homepage->delete_banner($id);
				if($delete){
					unlink("./images/banner/".$arr_data["picture"]);
					$this->data["msg"] = "Data sukses dihapus";					
				}else{
					$this->data["msg"] = "gagal dihapus";					
				}				
			}else{
				$this->data["msg"] = "Data gagal dihapus";				
			}
			$this->data["slider_list"] = $this->M_homepage->getListSlider();
			$this->data["banner_list"] = $this->M_homepage->getListBanner();
			$this->data["about"] = $this->M_homepage->getAboutById(1);;
			$this->data["social_list"] = $this->M_homepage->getListSocial();
			$this->load->view('v_list', $this->data);

		}


		//Chained select dropdown for Security Coverage	related with Product id
		public function publish_slider($id,$tipe){

			$arr_data = $this->M_homepage->getSliderById($id);
			if(count($arr_data) > 0){
				if($tipe==1){
					$publish = $this->M_homepage->publish_slider($id,$tipe);
					if($publish){
						$this->data["msg"] = "Selamat, ".$arr_data["judul_banner"]." sukses dipublish";
					}else{
						$this->data["msg"] = "Maaf, ".$arr_data["judul_banner"]." gagal dipublish";
					}
				}else{
					$publish = $this->M_homepage->publish_slider($id,$tipe);
					if($publish){
						$this->data["msg"] = "Selamat, ".$arr_data["judul_banner"]." sukses di unpublish";
					}else{
						$this->data["msg"] = "Maaf, ".$arr_data["judul_banner"]." gagal di unpublish";
					}
				}
			}else{
				$this->data["msg"] = "Data gagal diubah";
			}
			
			$this->data["slider_list"] = $this->M_homepage->getListSlider();
			$this->data["banner_list"] = $this->M_homepage->getListBanner();
			$this->data["about"] = $this->M_homepage->getAboutById(1);
			$this->data["social_list"] = $this->M_homepage->getListSocial();
			$this->load->view('v_list', $this->data);
		}

	}




<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("partial/v_html_header"); ?>

<body class="fix-header fix-sidebar card-no-border">
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
    </div>
    <div id="main-wrapper">
		<?php $this->load->view("partial/v_header", $user_profile); ?>
        <?php $this->load->view("partial/v_sidebar"); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor">Homepage Slider</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>/homepage">Slider</a></li>
                            <li class="breadcrumb-item active"><?php if(isset($data['banner_id'])){ echo "Edit"; }else{ echo "Add"; }?></li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white"><?php if(isset($data['banner_id'])){ echo "Update"; }else{ echo "Create"; }?> Slider</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="<?php echo base_url();?>homepage/save_slider" >
								<?php
								$err_judul_banner = (form_error('judul_banner') ? 'has-danger' : '');
								$err_sort = (form_error('sort') ? 'has-danger' : '');
								$err_sub_judul_banner = (form_error('sub_judul_banner') ? 'has-danger' : '');
								$err_gambar_banner = (form_error('gambar_banner') ? 'has-danger' : '');
								$err_description_banner = (form_error('description_banner') ? 'has-danger' : '');
								$err_link_banner = (form_error('link_banner') ? 'has-danger' : '');
								?>
                                    <div name="frmview" class="form-body">
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_judul_banner;?>">
													<?php $judul_banner = (set_value('judul_banner') ? set_value('judul_banner') : (isset($data['judul_banner']) ? $data['judul_banner'] : '')); ?>
                                                    <label class="control-label">Judul Slider</label>
                                                    <input type="text" id="judul_banner" name="judul_banner" class="form-control" placeholder="Isi dengan Judul Slider" value="<?php echo $judul_banner;?>">
													<?php echo form_error('judul_banner'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_sub_judul_banner;?>">
													<?php $sub_judul_banner = (set_value('sub_judul_banner') ? set_value('sub_judul_banner') : (isset($data['sub_judul_banner']) ? $data['sub_judul_banner'] : '')); ?>
                                                    <label class="control-label">Sub Judul Slider</label>
                                                    <input type="text" id="sub_judul_banner" name="sub_judul_banner" class="form-control" placeholder="Isi dengan Sub Judul Slider" value="<?php echo $sub_judul_banner;?>">
													<?php echo form_error('sub_judul_banner'); ?>
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
										<div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_link_banner;?>">
													<?php $link_banner = (set_value('link_banner') ? set_value('link_banner') : (isset($data['link_banner']) ? $data['link_banner'] : '')); ?>
                                                    <label class="control-label">Link Slider</label>
                                                    <input type="text" id="link_banner" name="link_banner" class="form-control" placeholder="Isi dengan link Slider bisa menuju link halaman/produk" value="<?php echo $link_banner;?>">
													<?php echo form_error('link_banner'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_description_banner;?>">
													<?php $description_banner = (set_value('description_banner') ? set_value('description_banner') : (isset($data['description_banner']) ? $data['description_banner'] : '')); ?>
                                                    <label class="control-label">Video Description Slider</label>
                                                    <textarea id="description_banner" name="description_banner" class="form-control"><?php echo $description_banner;?></textarea>
													<?php echo form_error('description_banner'); ?>
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_sort;?>">
													<?php $sort = (set_value('sort') ? set_value('sort') : (isset($data['sort']) ? $data['sort'] : '')); ?>
                                                    <label class="control-label">Urutan</label>
                                                    <input type="text" id="sort" name="sort" class="form-control" placeholder="Isi dengan Urutan untuk muncul di home" value="<?php echo $sort;?>">
													<?php echo form_error('sort'); ?>
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
										<div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_gambar_banner;?>">
													<?php $gambar_banner = (set_value('gambar_banner') ? set_value('gambar_banner') : (isset($data['gambar_banner']) ? $data['gambar_banner'] : '')); ?>
                                                    <label class="control-label">Gambar Artikel</label>
                                                    <input type="hidden" id="old_gambar" name="old_gambar" class="form-control" value="<?php echo $gambar_banner?>">
                                                    <input type="file" id="gambar_banner" name="gambar_banner" class="form-control" placeholder="Isi dengan Gambar artikel" <?php if(!isset($data['banner_id'])){ ?> required <?php } ?>>
													<small class="form-control-feedback"> * Disarankan 1440 x 606 pixel </small>
													<?php if(isset($data['banner_id'])){ echo "<br><small class='form-control-feedback'> ** Kosongkan bila tidak ingin diganti. </small>"; }?>
													<?php echo form_error('gambar_banner'); ?>
                                                </div>
                                            </div>
											<?php 
												if(isset($data['gambar_banner'])){
											?>
											<div class="col-md-6">
												<img src="<?php echo base_url().'images/slider/'.$data['gambar_banner']?>" width="300px" height="150px"/>
                                            </div>
											<?php } ?>
										</div>
										<div class="row">
                                            <!--/span-->
											<div class="col-md-6">
                                                <div class="form-group">
													<div class="checkbox checkbox-success">
														<?php
														$active = (set_value('active') ? "checked='checked'" : (isset($data['active']) ? "checked='checked'" : ''));														
														?>
														<input id="checkbox33" type="checkbox" id="active" name="active" <?php echo $active;?>>
														<label for="checkbox33">Active</label>
													</div>
												</div>
                                            </div>											
                                        </div>
                                        <!--/row-->
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
                                        <button type="button" class="btn btn-inverse" onClick="location.href='<?php echo base_url(). "homepage"; ?>'">Cancel</button>
                                    </div>
									<?php 
										if(isset($data['banner_id'])){
									?>
										<input type="hidden" name="banner_id" value="<?php echo $data["banner_id"]; ?>">
									<?php	
										}
									?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Row -->
            </div>
            <footer class="footer"> © 2022 Recook Admin </footer>
        </div>
    </div>
	<?php $this->load->view("partial/v_script_bottom"); ?>
</body>

</html>
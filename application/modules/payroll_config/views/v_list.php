<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("partial/v_html_header"); ?>
<link href="<?php echo base_url(); ?>plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.css" rel="stylesheet" />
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
                        <h3 class="text-themecolor">Payroll</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>homepage">Home</a></li>
                            <li class="breadcrumb-item">Payroll</li>
                            <li class="breadcrumb-item active">General Config Payroll</li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
				<!-- Error or Success Message -->
				<?php $message = $this->session->flashdata('success');
                if (isset($message)) { ?>
                    <div class="alert alert-success"> <i class="mdi mdi-comment-check"></i> <?=$message?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                    </div>
                <?php $this->session->unset_userdata('success'); } ?>
				<?php $message = $this->session->flashdata('warning');
                if (isset($message)) { ?>
                    <div class="alert alert-warning"> <i class="fa fa-exclamation-triangle"></i> <?=$message?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                    </div>
                <?php $this->session->unset_userdata('warning'); } ?>
                <?php $message = $this->session->flashdata('failed');
                if (isset($message)) { ?>
                    <div class="alert alert-danger"> <i class="mdi mdi-comment-remove-outline"></i> <?=$message?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                    </div>
                <?php $this->session->unset_userdata('failed'); } ?>
				<!-- End of Error or Success Message -->
                <div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
								<thead>
									<tr>
										<th style="width: 70px;">Config</th>
										<th style="width: 100px;">Isi Config</th>
										<th style="width: 70px;">Action</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Allowance</td>
										<td>
											<?php
											if ($allowance != null) {
												foreach ($allowance as $key=>$dt) {
													echo '<li>'.$dt.'</li>'; 
                                                }
                                            }else{
                                                echo '<li></li>';
											} ?>
                                            <div class="modal fade" id="EditAllowance" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <form method="POST" onsubmit="return submitValAllowance();" enctype="multipart/form-data" action="<?php echo base_url(); ?>payroll_config/save">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="exampleModalLabel3">Edit Allowance</h4>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div id="form-group" class="form-group">
                                                                    <input type="hidden" id="type" name="type" value="allowance">
                                                                    <input type="hidden" id="feature_flag" name="feature_flag" value=<?=$feature_flag?>>
                                                                    <input type="hidden" id="objectsDeduction1" name="objectsDeduction1" value=<?=json_encode($deduction_string)?>>
                                                                    <input type="hidden" id="approver_max_level" name="approver_max_level" value=<?=$approver_max_level?>>
                                                                    <input type="hidden" id="objectsAllowance1" name="objectsAllowance1" value=<?=json_encode($allowance)?>>
                                                                    <?php if ($allowance != null) { ?>
                                                                        <select multiple data-role="tagsinput" name="objectAllowance" id="objectAllowance">
                                                                        <?php foreach ($allowance as $key=>$dt) { ?>
                                                                                <option value='<?=$dt?>'><?=$dt?></option>
                                                                        <?php } ?>
                                                                        </select>
                                                                    <?php }else{ ?>
                                                                        <select multiple data-role="tagsinput" name="objectAllowance" id="objectAllowance"></select>
                                                                    <?php } ?>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
										</td>
										<td><a href='' data-toggle="modal" data-target="#EditAllowance" type="button" class="btn btn-success">Edit Config</a></td>
									</tr>
									<tr>
										<td>Deduction</td>
										<td>
											<?php
											if ($deduction != null){
												foreach ($deduction as $key=>$dt) {
													echo '<li>'.$dt.'</li>';
												}
                                            }else{
                                                echo '<li></li>';
											} ?>
                                            <div class="modal fade" id="EditDeduction" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <form method="POST" onsubmit="return submitValDeduction();" enctype="multipart/form-data" action="<?php echo base_url(); ?>payroll_config/save">
                                                            <div class="modal-header">
                                                                <h4 class="modal-title" id="exampleModalLabel3">Edit Deduction</h4>
                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div id="form-group" class="form-group">
                                                                    <input type="hidden" id="type" name="type" value="deduction">
                                                                    <input type="hidden" id="feature_flag" name="feature_flag" value=<?=$feature_flag?>>
                                                                    <input type="hidden" id="objectsAllowance2" name="objectsAllowance2" value=<?=json_encode($allowance_string)?>>
                                                                    <input type="hidden" id="approver_max_level" name="approver_max_level" value=<?=$approver_max_level?>>
                                                                    <input type="hidden" id="objectsDeduction2" name="objectsDeduction2" value=<?=json_encode($deduction)?>>
                                                                    <?php if ($allowance != null) { ?>
                                                                        <select multiple data-role="tagsinput" name="objectDeduction" id="objectDeduction">
                                                                        <?php foreach ($deduction as $key=>$dt) { ?>
                                                                                <option value='<?=$dt?>'><?=$dt?></option>
                                                                        <?php } ?>
                                                                        </select>
                                                                    <?php }else{ ?>
                                                                        <select multiple data-role="tagsinput" name="objectDeduction" id="objectDeduction"></select>
                                                                    <?php } ?>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
										</td>
										<td><a href='' data-toggle="modal" data-target="#EditDeduction" type="button" class="btn btn-success">Edit Config</a></td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>                         
				</div>
            </div>
            <footer class="footer"> © <?echo date("Y");?> SGR Patrol Admin </footer>
        </div>
    </div>
	<?php $this->load->view("partial/v_script_bottom"); ?>
</body>
<?php
	if($msg != ""){
		echo "<script type='text/javascript'>alertify.alert('".$msg."');</script>";
	}
?>

<!-- ============================================================== -->
<!-- This page Jquery plugins -->
<!-- ============================================================== -->
<script src="<?php echo base_url(); ?>plugins/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>

<script>
    function submitValAllowance() {
        // Allowance Value
        $('#objectsAllowance1').val($("#objectAllowance").tagsinput('items'));
       
        // Deduction
        var data = $("#deduction").val();
        const dataBaru = data.map(item => ({ name: item }));
        
        return true;
    };
    function submitValDeduction() {
        // Deduction Value
        $('#objectsDeduction2').val($("#objectDeduction").tagsinput('items'));
        
        // Allowance
        var data = $("#allowance").val();
        const dataBaru = data.map(item => ({ name: item }));
        
        return true;
    };
</script>
</html>
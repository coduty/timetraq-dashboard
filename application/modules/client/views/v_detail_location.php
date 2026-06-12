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
                        <h3 class="text-themecolor">Client</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>homepage">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>client">Client</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>client/detail/<?php echo $location_detail['client_id']; ?>">Location</a></li>
                            <li class="breadcrumb-item active"><?php echo $location_detail['location_name']; ?></li>
                        </ol>
                    </div>
                </div>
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
                <!-- Row -->
                <div class="row">
                    <!-- Column -->
                    <div class="col-lg-4 col-xlg-3 col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <center class="m-t-30"> <img src="<?php echo base_url(); ?>assets/company.png" class="img-circle" width="80" />
                                    <h4 class="card-title m-t-10"><?php echo $location_detail['location_name']; ?></h4>
                                    <h5 class="card-subtitle">Client : <?php echo $location_detail['client_name']; ?></h5>
                                </center>                                
                            </div>
                        </div>
                        <div class="button-group">
                            <a type="button" href="" data-toggle="modal" data-target="#downloadReport" class="btn waves-effect waves-light btn-outline-primary">Download Rekap</a>
                            <a type="button" href="" data-toggle="modal" data-target="#addPinpoint" class="btn waves-effect waves-light btn-outline-secondary">Add Pinpoint</a>
                            <a type="button" href="" data-toggle="modal" data-target="#downloadDetailReport" class="btn waves-effect waves-light btn-outline-primary">Download Detail Report</a>
                            <a type="button" href="" data-toggle="modal" data-target="#addShift" class="btn waves-effect waves-light btn-outline-success">Add Shift</a>
                            <a type="button" href="" data-toggle="modal" data-target="#addEmployee" class="btn waves-effect waves-light btn-outline-info">Add Employee Placement</a>
                            <a href="<?php echo base_url().'client/import_jadwal/'.$location_detail['location_id'];?>" type="button" class="btn btn-info">Import Jadwal</a>
                        </div>
                        <div class="modal fade" id="ImportJadwal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<form method="POST" enctype="multipart/form-data">                                    
										<div class="modal-header">
											<h4 class="modal-title" id="exampleModalLabel3">Input Jadwal</h4>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
										</div>
										<div class="modal-body">
											<div id="form-group" class="form-group">
												<label for="recipient-name" class="control-label">Input File</label>
												<input type="file" class="form-control" id="jadwal" name="jadwal">
                                                <span id="warningempty" class="text-warning" style="display:none;">File tidak boleh kosong</span>
											</div>
											<div id="form-group" class="form-group">
												<label for="recipient-name" class="control-label"><a target="blank" href="https://docs.google.com/spreadsheets/d/1GQfmHUZYrXiphIuVPbJ9UsZk7E2rdD7rnj26VKL6Lhs">Download Sample File</a></label>
                                                <label for="recipient-name" class="control-label">Download Sample File</a></label>
											</div>
											<div class="form-group" id="loadingbar" name="loadingbar" style="text-align:center;display:none;">
												<img src="<?php echo base_url(); ?>assets/loading3.gif" width="50%"/>
											</div>
										</div>
										<div class="modal-footer">
                                            <a onclick="valImportJadwal()" name="btnSubmit" id="btnSubmit" class="btn waves-effect waves-light btn-outline-success"> <i class="fa fa-check"></i> Processs</a>
										</div>
									</form>
								</div>
							</div>
						</div>
                        <div class="modal fade" id="addPinpoint" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="exampleModalLabel1">Add Pinpoint</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/save_pinpoint">
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="recipient-name" class="control-label">Point Name</label>
                                                <input type="text" class="form-control" name="point_name" id="point_name">
                                            </div>
                                            <div class="form-group">
                                                <label for="message-text" class="control-label">Latitude Longitude</label>
                                                <input type="text" class="form-control" name="latlong" id="latlong">
                                            </div>
                                            <div class="form-group">
                                                <label for="message-text" class="control-label">Radius</label>
                                                <input type="number" class="form-control" name="radius" id="radius">
                                                <input type="hidden" class="form-control" name="location_id" id="location_id" value="<?=$location_detail['location_id']?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                        <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="editPinpoint" tabindex="-1" role="dialog" aria-labelledby="editPinpointLabel">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="editPinpointLabel">Edit Pinpoint</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data" id="formEditPinpoint">
                                        <div class="modal-body">
                                            <input type="hidden" name="index" id="edit_pinpoint_index">
                                            <input type="hidden" name="location_id" id="edit_location_id" value="<?=$location_detail['location_id']?>">
                                            <div class="form-group">
                                                <label for="edit_point_name" class="control-label">Point Name</label>
                                                <input type="text" class="form-control" name="point_name" id="edit_point_name">
                                            </div>
                                            <div class="form-group">
                                                <label for="edit_latlong" class="control-label">Latitude Longitude</label>
                                                <input type="text" class="form-control" name="latlong" id="edit_latlong">
                                            </div>
                                            <div class="form-group">
                                                <label for="edit_radius" class="control-label">Radius</label>
                                                <input type="number" class="form-control" name="radius" id="edit_radius">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" name="btnSubmitEdit" id="btnSubmitEdit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="addShift" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel2">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title" id="exampleModalLabel2">Add Shift</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/save_shift">
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label for="recipient-name" class="control-label">Shift Name</label>
                                                <input type="text" class="form-control" id="shift_name" name="shift_name">
                                                <input type="hidden" class="form-control" id="location_id" name="location_id" value="<?php echo $location_detail['location_id']; ?>">
                                            </div>
                                            <div class="form-group">
                                                <label for="message-text" class="control-label">Time Start</label>
                                                <input class="form-control" type="time" value="13:45:00" id="example-time-input" name="time_start">
                                            </div>
                                            <div class="form-group">
                                                <label for="message-text" class="control-label">Time End</label>
                                                <input class="form-control" type="time" value="13:45:00" id="example-time-input" name="time_end">
                                            </div>
                                            <div class="form-group">
                                                <label for="message-text" class="control-label">Effective Date</label>
                                                <input type="text" class="form-control" placeholder="<?=date("Y-m-d");?>"  id="mdate" name="effective_date" value="<?=date("Y-m-d");?>">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="downloadDetailReport" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/export_detail">                                    
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel3">Download Detail Report</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="form-group" class="form-group">
                                                <label for="recipient-name" class="control-label">Date Range</label>
                                                <input type="hidden" class="form-control" id="client_id" name="client_id" value="<?php echo $location_detail['client_id']; ?>">
                                                <input type="hidden" class="form-control" id="location_id" name="location_id" value="<?php echo $location_detail['location_id']; ?>">
                                                <input class="form-control input-daterange-datepicker" type="text" name="daterange" value="<?php echo date("m/d/Y").' - '.date("m/d/Y");?>" />
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Download</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="downloadReport" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/export">                                    
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel3">Download Rekap Absence</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="form-group" class="form-group">
                                                <label for="recipient-name" class="control-label">Date Range</label>
                                                <input type="hidden" class="form-control" id="client_id" name="client_id" value="<?php echo $location_detail['client_id']; ?>">
                                                <input type="hidden" class="form-control" id="location_id" name="location_id" value="<?php echo $location_detail['location_id']; ?>">
                                                <input class="form-control input-daterange-datepicker" type="text" name="daterange" value="<?php echo date("m/d/Y").' - '.date("m/d/Y");?>" />
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Download</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal fade" id="addEmployee" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel4">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <form method="POST" enctype="multipart/form-data">                                    
                                        <div class="modal-header">
                                            <h4 class="modal-title" id="exampleModalLabel3">Add Employee Placement</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <div id="form_add_employee" class="form-group">
                                                <label for="recipient-name" class="control-label">Employee Email</label>
                                                <input type="email" id="emp_email" class="form-control" id="success" name="emp_email">
                                                <div class="form-control-feedback" id="feedback"></div>
                                            </div>
                                            <div class="form-group">
                                                <label class="control-label">Absence Type</label>
                                                <select class="form-control" name="absence_type" id="absence_type">
                                                    <option value="">Pilih Tipe Absen</option>
														<option value="fixed">Fixed</option>
                                                        <option value="flexible">Flexible</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success" onclick="addEmployee()"> <i class="fa fa-check"></i> Add</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <br>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="card">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs profile-tab" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#pinpoint" role="tab">Pin Point</a> </li>
                                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#shift" role="tab">Shift</a> </li>
                                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#employee" role="tab">Employee</a> </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="pinpoint" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 150px;">Pinpoint Name 1</th>
                                                    <th style="width: 50px;">Location</th>
                                                    <th style="width: 70px;">Radius</th>
                                                    <th style="width: 70px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (count($pinpoint) > 0 && !empty($pinpoint[0])) {
                                                    foreach ($pinpoint as $ppkey => $ppdt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $ppdt['point_name'] . "</td>";
                                                        echo "<td>" . $ppdt['lat'] . " , " . $ppdt['long'] . "<br><iframe src = 'https://maps.google.com/maps?q=" . $ppdt['lat'] . "," . $ppdt['long'] . "&hl=es;z=14&amp;output=embed'></iframe></td>";
                                                        echo "<td>" . $ppdt['radius'] . "</td>";
                                                        // Tombol Edit dan Delete pakai index
                                                        echo "<td>"
                                                            . "<a href='#' class='btn btn-warning btn-sm btn-edit-pinpoint' title='Edit' data-index='" . $ppkey . "' data-name='" . $ppdt['point_name'] . "' data-lat='" . $ppdt['lat'] . "' data-long='" . $ppdt['long'] . "' data-radius='" . $ppdt['radius'] . "'><i class='fa fa-edit'></i></a> "
                                                            . "<a href='#' class='btn btn-danger btn-sm btn-delete-pinpoint' title='Delete' data-index='" . $ppkey . "' onclick=\"return confirm('Hapus Pinpoint ini?');\"><i class='fa fa-trash'></i></a>"
                                                            . "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="shift" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 150px;">Shift Name</th>
                                                    <th style="width: 70px;">Time Start</th>
                                                    <th style="width: 70px;">Time End</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (!empty($shift)) {
                                                    foreach ($shift as $shkey => $shdt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $shdt['name'] . "</td>";
                                                        echo "<td>" . $shdt['time_start']."</td>";
                                                        echo "<td>" . $shdt['time_end'] . "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="employee" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 70px;">No</th>    
                                                    <th style="width: 70px;">Nik</th>
                                                    <th style="width: 70px;">Name</th>
                                                    <th style="width: 70px;">Email</th>
                                                    <!-- <th style="width: 70px;">Position</th> -->
                                                    <th style="width: 70px;">Position - Level</th>
                                                    <th style="width: 100px;">Last KPI</th>
                                                    <th style="width: 100px;">Average KPI</th>
                                                    <th style="width: 30px;">Status</th>
                                                    <th style="width: 30px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (count($employee_list) > 0) {
                                                    $x=1;
                                                    foreach ($employee_list as $elkey => $eldt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $x . "</td>";
                                                        echo "<td>" . $eldt['nik'] . "</td>";
                                                        echo "<td>" . $eldt['fullname'] . "</td>";
                                                        echo "<td>" . $eldt['email']."</td>";
                                                        // echo "<td>" . $eldt['position'] . "</td>";
                                                        echo "<td>" .  $eldt['position']." - ".$eldt['level'] . "</td>";
                                                        echo "<td>" . $eldt['last_score'] . "</td>";
                                                        echo "<td>" . $eldt['average_score'] . "</td>";
                                                        echo "<td><span class='badge " . ($eldt['resign_date'] === null ? "bg-success" : "bg-danger") . "'>" . ($eldt['resign_date'] === null ? "Aktif" : "Tidak Aktif") . "</span></td>";
                                                        echo "<td><a title='Detail User' href='".base_url()."user/detail/".$eldt['employee_id']."'><i class='mdi mdi-account-card-details'></i></a></td>";
                                                        echo "</tr>";
                                                        $x=$x+1;
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                </div>
                <!-- Row -->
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
<script src="<?php echo base_url(); ?>plugins/moment/moment.js"></script>
<script src="<?php echo base_url(); ?>plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Clock Plugin JavaScript -->
<script src="<?php echo base_url(); ?>plugins/clockpicker/dist/jquery-clockpicker.min.js"></script>
<!-- Color Picker Plugin JavaScript -->
<script src="<?php echo base_url(); ?>plugins/jquery-asColorPicker-master/libs/jquery-asColor.js"></script>
<script src="<?php echo base_url(); ?>plugins/jquery-asColorPicker-master/libs/jquery-asGradient.js"></script>
<script src="<?php echo base_url(); ?>plugins/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js"></script>
<!-- Date Picker Plugin JavaScript -->
<script src="<?php echo base_url(); ?>plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<!-- Date range Plugin JavaScript -->
<script src="<?php echo base_url(); ?>plugins/timepicker/bootstrap-timepicker.min.js"></script>
<script src="<?php echo base_url(); ?>plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
<script>
    // MAterial Date picker    
    $('#mdate').bootstrapMaterialDatePicker({ weekStart : 0, time: false });
         $('#timepicker').bootstrapMaterialDatePicker({ format : 'HH:mm', time: true, date: false });
    $('#date-format').bootstrapMaterialDatePicker({ format : 'dddd DD MMMM YYYY - HH:mm' });
   
        $('#min-date').bootstrapMaterialDatePicker({ format : 'DD/MM/YYYY HH:mm', minDate : new Date() });
    // Clock pickers
    $('#single-input').clockpicker({
        placement: 'bottom',
        align: 'left',
        autoclose: true,
        'default': 'now'
    });
    $('.clockpicker').clockpicker({
        donetext: 'Done',
    }).find('input').change(function() {
        console.log(this.value);
    });
    $('#check-minutes').click(function(e) {
        // Have to stop propagation here
        e.stopPropagation();
        input.clockpicker('show').clockpicker('toggleView', 'minutes');
    });
    if (/mobile/i.test(navigator.userAgent)) {
        $('input').prop('readOnly', true);
    }
    // Colorpicker
    $(".colorpicker").asColorPicker();
    $(".complex-colorpicker").asColorPicker({
        mode: 'complex'
    });
    $(".gradient-colorpicker").asColorPicker({
        mode: 'gradient'
    });
    // Date Picker
    jQuery('.mydatepicker, #datepicker').datepicker();
    jQuery('#datepicker-autoclose').datepicker({
        autoclose: true,
        todayHighlight: true
    });
    jQuery('#date-range').datepicker({
        toggleActive: true
    });
    jQuery('#datepicker-inline').datepicker({
        todayHighlight: true
    });
    // Daterange picker
    $('.input-daterange-datepicker').daterangepicker({
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse'
    });
    $('.input-daterange-timepicker').daterangepicker({
        timePicker: true,
        format: 'MM/DD/YYYY h:mm A',
        timePickerIncrement: 30,
        timePicker12Hour: true,
        timePickerSeconds: false,
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse'
    });
    $('.input-limit-datepicker').daterangepicker({
        format: 'MM/DD/YYYY',
        minDate: '06/01/2015',
        maxDate: '06/30/2015',
        buttonClasses: ['btn', 'btn-sm'],
        applyClass: 'btn-danger',
        cancelClass: 'btn-inverse',
        dateLimit: {
            days: 6
        }
    });
    </script>

    <script>
		function addEmployee() {
			var email = $("#emp_email").val();
            var shift_location_id = $("#emp_shift").val();
            var location_id = $("#location_id").val();
            var absence_type = $("#absence_type").val();
			$.ajax({
				url: "<?php echo base_url() . 'client/save_employee' ?>",
				method: "POST",
				data: {
					email: email,
                    shift_location_id: shift_location_id,
                    location_id: location_id,
                    absence_type: absence_type
				},
				success: function(data) {
                    const feedback = JSON.parse(data);
					if (feedback.success == 0) {
                        $("#form_add_employee").removeClass("has-success");
                        $("#form_add_employee").addClass("has-danger");
                        $('#feedback').text(feedback.message);
					} else {
                        $("#form_add_employee").addClass("has-success");
                        $("#form_add_employee").removeClass("has-danger");
                        $('#feedback').text(feedback.message);
					}
				},
				error: function() {
					alert("Maaf terjadi kendala dalam system kami.");
				}
			});
		}

        function valImportJadwal() {
            $("#btnSubmitLoading").show();
            $("#loadingbar").show();
            $("#btnSubmit").hide();
            var file_data = $('#jadwal').prop('files')[0];   
            
            if(file_data==undefined){
                $("#warningempty").show();
                $("#btnSubmitLoading").hide();
                $("#loadingbar").hide();
                $("#btnSubmit").show();
            }
            const fileupload = $('#jadwal').prop('files')[0];
  
            let formData = new FormData();
            formData.append('jadwal', fileupload);

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url() . 'client/import_jadwal' ?>",
                data: formData,
                cache: false,
                processData: false,
                contentType: false,
                success: function (data) {
                    const feedback = JSON.parse(data);
                    console.log(feedback);
                    //alert(feedback.error.unregister_shift);
                    $("#btnSubmitLoading").hide();
                    $("#loadingbar").hide();
                    $("#btnSubmit").show();
                },
                error: function () {
                    alert("Data Gagal Diupload");
                }
            });
        }

        $(document).on('click', '.btn-edit-pinpoint', function(e) {
            e.preventDefault();
            var index = $(this).data('index');
            var point_name = $(this).data('name');
            var lat = $(this).data('lat');
            var long = $(this).data('long');
            var radius = $(this).data('radius');
            $('#edit_pinpoint_index').val(index); // ganti jadi index
            $('#edit_point_name').val(point_name);
            $('#edit_latlong').val(lat + ',' + long);
            $('#edit_radius').val(radius);
            $('#editPinpoint').modal('show');
        });

        $(document).on('click', '.btn-delete-pinpoint', function(e) {
            e.preventDefault();
            var index = $(this).data('index');
            
            // Kirim index ke backend untuk proses delete
            $.ajax({
                url: '<?php echo base_url(); ?>client/delete_pinpoint',
                method: 'POST',
                data: { index: index, location_id: $('#location_id').val() },
                success: function(response) {
                    localStorage.setItem('pinpointActionSuccess', 'delete');
                    location.reload();
                },
                error: function() {
                    alert('Gagal menghapus Pinpoint');
                }
            });

        });

        $('#btnSubmitEdit').on('click', function(e) {
            e.preventDefault();
            var index = $('#edit_pinpoint_index').val();
            var location_id = $('#edit_location_id').val();
            var point_name = $('#edit_point_name').val();
            var latlong = $('#edit_latlong').val();
            var radius = $('#edit_radius').val();
            $.ajax({
                url: '<?php echo base_url(); ?>client/update_pinpoint',
                method: 'POST',
                data: {
                    index: index,
                    location_id: location_id,
                    point_name: point_name,
                    latlong: latlong,
                    radius: radius
                },
                success: function(response) {
                    $('#editPinpoint').modal('hide');
                    localStorage.setItem('pinpointActionSuccess', 'edit');
                    location.reload();
                },
                error: function() {
                    alert('Gagal update Pinpoint');
                }
            });
        });

        // General success alert for Pinpoint actions (edit/delete)
        $(document).ready(function() {
            var successFlag = localStorage.getItem('pinpointActionSuccess');
            if (successFlag) {
                localStorage.removeItem('pinpointActionSuccess');
                // If PHP flashdata already renders the alert, do nothing. Otherwise, show alertify
                <?php if (!$this->session->flashdata('success')) { ?>
                    if (successFlag === 'edit') {
                        alertify.success('Pinpoint berhasil diupdate');
                    } else if (successFlag === 'delete') {
                        alertify.success('Pinpoint berhasil dihapus');
                    }
                <?php } ?>
            }
        });
    </script>
</html>
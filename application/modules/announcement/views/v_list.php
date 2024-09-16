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
                        <h3 class="text-themecolor">Announcement</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url();?>homepage">Home</a></li>
                            <li class="breadcrumb-item active">Announcement</li>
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
						<div class="row">
							<div class="col-md-3 col-xs-6 b-r"> 
								<a href='' data-toggle="modal" data-target="#InputAnnouncement" type="button" class="btn btn-success"><i class="fa fa-plus"></i> Add Announcement</a>
							</div>
						</div>
					</div>
				</div>
				
				<div class="modal fade" id="InputAnnouncement" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
					<div class="modal-dialog" role="document">
						<div class="modal-content">
							<form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>announcement/save">                                    
								<div class="modal-header">
									<h4 class="modal-title" id="exampleModalLabel3">Input Announcement</h4>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
								</div>
								<div class="modal-body">
									<div id="form-group" class="form-group">
										<label for="recipient-name" class="control-label">Judul</label>
										<input type="text" class="form-control" id="judul" name="judul">
									</div>
									<div id="form-group" class="form-group">
										<label for="recipient-name" class="control-label">Isi Pengumuman</label>
										<textarea class="form-control" id="content" name="content" rows="5" placeholder="Isi Pengumuman"></textarea>
									</div>
									<div class="form-group">
										<div class="checkbox checkbox-success">
											<label for="recipient-name" class="control-label">Tanggal Aktif</label>
											<input class="form-control input-daterange-datepicker" type="text" name="daterange" value="<?php echo date("m/d/Y").' - '.date("m/d/Y");?>" />
										</div>
									</div>
									<div class="form-group">
										<div class="checkbox checkbox-success">
											<input id="checkbox33" type="checkbox" name="active">
											<label for="checkbox33">Active</label>
										</div>
									</div>
								</div>
								<div class="modal-footer">
									<button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Submit</button>
								</div>
							</form>
						</div>
					</div>
				</div>
				<div class="card">
					<!-- Nav tabs -->
					<ul class="nav nav-tabs profile-tab" role="tablist">
						<li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#active" role="tab">Active</a> </li>
						<li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#inactive" role="tab">Inactive</a> </li>
					</ul>
					<!-- Tab panes -->
					<div class="tab-content">
						<div class="tab-pane active" id="active" role="tabpanel">
							<div class="card-body">
								<div class="table-responsive">
									<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
										<thead>
											<tr>
												<th style="width: 30px;">No.</th>
												<th style="width: 150px;">Judul</th>
												<th style="width: 70px;">Isi pengumuman</th>
												<th style="width: 70px;">Tanggal mulai</th>
												<th style="width: 70px;">Tanggal akhir</th>
												<th style="width: 70px;">Status</th>
												<th style="width: 70px;">Created By</th>
												<th style="width: 100px;">Action</th>
											</tr>
										</thead>
										<tbody>
										<?php
										if (count($announcement_list) > 0) {
											$x=1;
											foreach ($announcement_list as $key=>$dt) {
												if($dt['status']=='active'){
													echo "<tr>";
													echo "<td>".$x."</td>";
													echo "<td>".$dt['name']."</td>";
													echo "<td>".substr($dt['content'], 0, 35) ."... </td>";
													echo "<td>".date_format(date_create($dt['active_start']),"d F Y")."</td>";
													echo "<td>".date_format(date_create($dt['active_end']),"d F Y")."</td>";
													echo "<td>".($dt['status']=='active' ? '<span class="label label-success">Active</span>' : '<span class="label label-danger">Not Active</span>')."</td>";
													echo "<td>".($dt['creator_name']!='' ? $dt['creator_name'] : '-')."</td>";
													echo "<td>";
													if ($dt['status'] == 'inactive') {
														echo "<a title='Activate' href='" . base_url() . "announcement/publish/" . $dt['id'] . "/active'><i class='fa fa-toggle-off'></i></a>&nbsp;&nbsp;";
													} else {
														echo "<a title='Non Active' href='" . base_url() . "announcement/publish/" . $dt['id'] . "/inactive'><i class='fa fa-toggle-on'></i></a>&nbsp;&nbsp;";
													}
													?>
													<a href="<?=base_url()."announcement/del/".$dt['id']?>" onclick="return confirm('Anda yakin akan menghapus pengumuman ini?');"><i class="fa fa-close"></i></a>
													<?php
													echo "</td>";
													echo "</tr>";
													$x=$x+1;
												}
											}
										}
										else {
											echo "<tr><td colspan='8'>Tidak ada data</td></tr>";
										}
										?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
						<div class="tab-pane" id="inactive" role="tabpanel">
							<div class="card-body">
								<div class="table-responsive">
									<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
										<thead>
											<tr>
												<th style="width: 30px;">No.</th>
												<th style="width: 150px;">Judul</th>
												<th style="width: 70px;">Isi pengumuman</th>
												<th style="width: 70px;">Tanggal mulai</th>
												<th style="width: 70px;">Tanggal akhir</th>
												<th style="width: 70px;">Status</th>
												<th style="width: 70px;">Created By</th>
												<th style="width: 100px;">Action</th>
											</tr>
										</thead>
										<tbody>
										<?php
										if (count($announcement_list) > 0) {
											$x=1;
											foreach ($announcement_list as $key=>$dt) {
												if($dt['status']!=='active'){
													echo "<tr>";
													echo "<td>".$x."</td>";
													echo "<td>".$dt['name']."</td>";
													echo "<td>".substr($dt['content'], 0, 35) ."... </td>";
													echo "<td>".date_format(date_create($dt['active_start']),"d F Y")."</td>";
													echo "<td>".date_format(date_create($dt['active_end']),"d F Y")."</td>";
													echo "<td>".($dt['status']=='active' ? '<span class="label label-success">Active</span>' : '<span class="label label-danger">Not Active</span>')."</td>";
													echo "<td>".($dt['creator_name']!='' ? $dt['creator_name'] : '-')."</td>";
													echo "<td>";
													if ($dt['status'] == 'inactive') {
														echo "<a title='Activate' href='" . base_url() . "announcement/publish/" . $dt['id'] . "/active'><i class='fa fa-toggle-off'></i></a>&nbsp;&nbsp;";
													} else {
														echo "<a title='Non Active' href='" . base_url() . "announcement/publish/" . $dt['id'] . "/inactive'><i class='fa fa-toggle-on'></i></a>&nbsp;&nbsp;";
													}
													?>
													<a href="<?=base_url()."announcement/del/".$dt['id']?>" onclick="return confirm('Anda yakin akan menghapus pengumuman ini?');"><i class="fa fa-close"></i></a>
													<?php
													echo "</td>";
													echo "</tr>";
													$x=$x+1;
												}
											}
										}
										else {
											echo "<tr><td colspan='8'>Tidak ada data</td></tr>";
										}
										?>
										</tbody>
									</table>
								</div>
							</div>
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
</html>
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
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>client_sgr">Location</a></li>
                            <li class="breadcrumb-item active"><?php echo $location_detail['location_name']; ?></li>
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
                        <br>
                    </div>
                    <!-- Column -->
                    <div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="card">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs profile-tab" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#payroll" role="tab">Config Payroll</a> </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="payroll" role="tabpanel">
                                <div class="row">
                                    <div class="card-body">
                                        <form method="POST" onsubmit="return submitVal();" enctype="multipart/form-data" action="<?php echo base_url(); ?>location_config/save">
                                        <input type="hidden" id="location_id" name="location_id" value=<?=$location_id?>>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <h4 class="card-title">Allowance</h4>
                                                <h6 class="card-subtitle">Pilih item penggajian yang terdapat di lokasi ini</h6>
                                                <div class="controls">
                                                    <?php foreach ($allowance as $dt) { ?>
                                                        <fieldset>
                                                            <label class="custom-control custom-checkbox">
                                                                <?php $checked = (!is_null($location_allowance) && in_array($dt, $location_allowance)) ? 'checked' : ''; ?>
                                                                <input type="checkbox" name="allowance_checkbox[]" class="custom-control-input" value="<?= $dt ?>" <?= $checked ?>> 
                                                                <span class="custom-control-indicator"></span> 
                                                                <span class="custom-control-description"><?= $dt ?></span> 
                                                            </label>
                                                        </fieldset>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <h4 class="card-title">Deduction</h4>
                                                <h6 class="card-subtitle">Pilih item pengurangan pada gaji yang terdapat di lokasi ini</h6>
                                                <div class="controls">
                                                    <?php foreach ($deduction as $dt1) { ?>
                                                        <fieldset>
                                                            <label class="custom-control custom-checkbox">
                                                            <?php $checked = (!is_null($location_deduction) && in_array($dt1, $location_deduction)) ? 'checked' : ''; ?>
                                                                <input type="checkbox" name="deduction_checkbox[]" class="custom-control-input" value="<?= $dt1 ?>" <?= $checked ?>> 
                                                                <span class="custom-control-indicator"></span> 
                                                                <span class="custom-control-description"><?= $dt1 ?></span> 
                                                            </label>
                                                        </fieldset>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="col-md-6">
                                            <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Submit</button>
                                        </div>
                                        </form>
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
        function submitVal() {
            var checkedAllowance = [];
            var checkedDeduction = [];

            // Ambil allowance yang dicentang
            $('input[name="allowance_checkbox[]"]:checked').each(function() {
                checkedAllowance.push($(this).val());
            });

            // Ambil deduction yang dicentang
            $('input[name="deduction_checkbox[]"]:checked').each(function() {
                checkedDeduction.push($(this).val());
            });

            // Hapus input hidden lama (jika ada)
            $('#hiddenAllowance').remove();
            $('#hiddenDeduction').remove();

            // Tambahkan input hidden allowance
            $('<input>').attr({
                type: 'hidden',
                id: 'hiddenAllowance',
                name: 'checked_allowance',
                value: JSON.stringify(checkedAllowance)
            }).appendTo('form');

            // Tambahkan input hidden deduction
            $('<input>').attr({
                type: 'hidden',
                id: 'hiddenDeduction',
                name: 'checked_deduction',
                value: JSON.stringify(checkedDeduction)
            }).appendTo('form');

            return true; // Biarkan form submit
        }
    </script>



</html>
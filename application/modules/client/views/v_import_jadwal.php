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
                        <h3 class="text-themecolor">Import Jadwal</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>homepage">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>client">Client</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>client/detail/<?php echo $location_detail['client_id']; ?>">Location</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>client/detail_location/<?php echo $location_detail['location_id']; ?>"><?php echo $location_detail['location_name']; ?></a></li>
                        </ol>
                    </div>
                </div>
                <div class="alert alert-success" id="alert_success" name="alert_success"> <i class="mdi mdi-comment-check"></i> Import jadwal sedang dalam proses, tunggu beberapa saat lalu cek kembali di data employee untuk melihat hasilnya. Terima kasih.<br> <a href="<?php echo base_url() ?>client/detail_location/<?php echo $location_detail['location_id']; ?>">Klik disini untuk kembali ke detail halaman lokasi</a>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                </div>

                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 p-10">
                                <a href="" type="button" data-toggle="modal" data-target="#ImportJadwal" class="btn btn-info">Download Sample Jadwal</a>
                                <div class="modal fade" id="ImportJadwal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/download_shift">
                                            <!-- <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/export_bck/<?= $location_detail['location_id'];?>"> -->
                                                <div class="modal-header">
                                                    <h4 class="modal-title" id="exampleModalLabel3">Input Jadwal</h4>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div id="form-group" class="form-group">
                                                        <label for="recipient-name" class="control-label">Date Range</label>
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
                                <hr>
                                <div class="card p-10">
                                    <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/export_jadwal">  
                                        <small class="text-muted p-t-10 db">Location</small>
                                        <h5><?php echo $location_detail['location_name']; ?></h5> 
                                        <div id="form-group" class="form-group">
                                            <label for="recipient-name" class="control-label">Import Jadwal</label>
                                            <input type="file" class="form-control" id="jadwal" name="jadwal" required>
                                            <span id="warningempty" class="text-danger" style="display:none;">File tidak boleh kosong</span>
                                        </div>
                                        <div class="form-group" id="loadingbar" name="loadingbar" style="text-align:center;display:none;">
                                            <img src="<?php echo base_url(); ?>assets/loading3.gif" width="50%"/>
                                        </div>
                                        <div id="form-group" class="form-group">
                                            <a type="button" onclick="valImportJadwal()" name="btnSubmitCheck" id="btnSubmitCheck" class="btn btn-success text-white">Check File</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-12 p-20" id="failed_output_area" name="failed_output_area">
                                <hr>
                                <h4>Output</h4> 
                                <div class="card p-10" id="output">
                                    <p class="text-danger">Terdapat kesalahan dalam file yang anda inputkan, silahkan cek kembali file tersebut</p>
                                    <h4>Detail</h4> 
                                    <div id="form-group" class="form-group">
                                        <textarea rows="10" class="form-control" id="error_output" name="error_output" readonly></textarea>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            <div class="col-md-12 p-20" id="success_output_area" name="success_output_area">
                                <hr>
                                <h4>Output</h4> 
                                <div class="card p-10" id="output">
                                    <p class="text-info">Tidak ada kesalahan dalam file yang anda inputkan, silahkan <b>klik tombol process</b> dibawah ini untuk melanjutkan proses import jadwal</p>
                                    <div class="form-group" id="loadingbar_import" name="loadingbar_import" style="text-align:center;display:none;">
                                        <img src="<?php echo base_url(); ?>assets/loading3.gif" width="25%"/>
                                    </div>
                                    <div id="form-group" class="form-group">
                                        <a onclick="ImportJadwal()" type="button" class="btn btn-success text-white"> <i class="fa fa-check"></i> Process</a>
                                    </div>
                                </div>
                                <hr>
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
	if($this->session->flashdata('success')){
		echo "<script type='text/javascript'>alertify.alert('".$this->session->flashdata('success')."');</script>";
        $this->session->unset_userdata('success');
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
    $("#success_output_area").hide();
    $("#failed_output_area").hide();
    $("#alert_success").hide();
    $("#loadingbar_import").hide();
    </script>

<script type="text/javascript">
     function valImportJadwal() {
            $("#loadingbar").show();
            $("#btnSubmitCheck").hide();
            var file_data = $('#jadwal').prop('files')[0];   
            
            if(file_data==undefined){
                $("#warningempty").show();
                $("#loadingbar").hide();
                $("#btnSubmitCheck").show();
            }
            const fileupload = $('#jadwal').prop('files')[0];
  
            let formData = new FormData();
            formData.append('jadwal', fileupload);

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url() . 'client/import_jadwal_val' ?>",
                data: formData,
                cache: false,
                processData: false,
                contentType: false,
                success: function (data) {
                    const feedback = JSON.parse(data);
                    // alert(feedback.error.unregistered_shift);
                    console.log(feedback.error.unregistered_shift);
                    if(feedback.error.unregistered_shift===undefined){
                        $("#btnSubmitCheck").show();
                        $("#loadingbar").hide();
                        $("#failed_output_area").hide();
                        $("#success_output_area").show();
                    }else{
                        var error= feedback.error.unregistered_shift;
                        var blkstr = [];
                        $.each(error, function(idx2,val2) {                    
                            blkstr.push(val2);
                        });

                        $("#btnSubmitCheck").show();
                        $("#error_output").text(blkstr.join("\r\n"));
                        $("#loadingbar").hide();
                        $("#failed_output_area").show();
                        $("#success_output_area").hide();
                    }
                }
            });
     }
     function ImportJadwal() {
            $("#loadingbar_import").show();
            $("#btnSubmitCheck").hide();
            var file_data = $('#jadwal').prop('files')[0];   
            
            if(file_data==undefined){
                $("#warningempty").show();
                $("#loadingbar_import").hide();
                $("#btnSubmitCheck").show();
            }
            const fileupload = $('#jadwal').prop('files')[0];
  
            let formData = new FormData();
            formData.append('jadwal', fileupload);

            $.ajax({
                type: 'POST',
                url: "<?php echo base_url() . 'client/import_jadwal_confirm' ?>",
                data: formData,
                cache: false,
                processData: false,
                contentType: false,
                success: function (data) {
                    const feedback = JSON.parse(data);
                    $("#loadingbar_import").hide();
                    $("#alert_success").show();
                    $("#success_output_area").hide();
                    console.log(feedback);
                }
            });
     }
</script>

</html>
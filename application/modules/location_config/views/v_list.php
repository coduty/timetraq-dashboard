<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("partial/v_html_header"); ?>
<link href="<?php echo base_url(); ?>plugins/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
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
                            <li class="breadcrumb-item active">Location Payroll</li>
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
                        <h4 class="card-title">Pilih Location</h4>
                        <h6 class="card-subtitle"> Pilih location untuk merubah payroll configuration</h6>
                        <select class="select2" name="location" id="location" style="width: 100%" onChange="chooseLocation()">
                            <option>Pilih Location</option>
                            <?php foreach ($location_list as $data) { ?>
                                <option value='<?=$data['id']?>'><?=$data['name']?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="card">
					<div class="card-body">
						<div class="table-responsive">
                            <h4 class="card-title" style="color:green;font-weight: bold;" name="location_name" id="location_name"></h4>
                            <button id="reloadButton" class="btn btn-sm btn-primary">Reload</button>
                            <hr>
                            <h4 class="card-title" style="font-weight:bold;">Allowance & Deduction</h4>
                            <div id="allowance-deduction-section" class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>Allowance</h5>
                                            <table id="allowance-table" class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody><tr><td colspan='2' class='text-center'>No Data Available</td></tr></tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <h5>Deduction</h5>
                                            <table id="deduction-table" class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No.</th>
                                                        <th>Name</th>
                                                    </tr>
                                                </thead>
                                                <tbody><tr><td colspan='2' class='text-center'>No Data Available</td></tr></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a name="editConfig" id="editConfig" class="btn btn-success">Edit Config Location</a>
                            <br id="myBR">
                            <hr>

                            <h4 class="card-title" style="font-weight:bold;">List Employee</h4>
                            <h5 class="card-subtitle" id="total_employee"></h5>
                            <hr>
                            <div class="card-body" id="pilih-bulan">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 class="card-title"> Pilih Bulan</h5>
                                        <h6 class="card-subtitle"> Pilih bulan untuk generate payroll</h6>
                                        <input type="text" id="monthYearPicker">
                                    </div>
                                </div>
                            </div>
                        </select>
							<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
                                <thead></thead>
								<tbody><tr><td colspan='4' class='text-center'>No Data Available</td></tr></tbody>
							</table>
						</div>
					</div>                         
				</div>
            </div>
            <footer class="footer"> © <?echo date("Y");?> SGR Patrol Admin </footer>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade bs-example-modal-lg" id="employeeDetailModal" tabindex="-1" role="dialog" aria-labelledby="employeeDetailModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeDetailModalLabel">Detail Employee</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td><strong>Name:</strong></td>
                                <td>:</td>
                                <td id="employeeName"></td>
                            </tr>
                            <tr>
                                <td><strong>NIK:</strong></td>
                                <td>:</td>
                                <td id="employeeNik"></td>
                            </tr>
                            <tr>
                                <td><strong>Email</strong></td>
                                <td>:</td>
                                <td id="employeeEmail"></td>
                            </tr>
                            <hr>
                            <tr>
                                <td><strong>Bank Name</strong></td>
                                <td>:</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td><strong>Account Number</strong></td>
                                <td>:</td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                    <hr style="border: 1px solid black;">
                    <!-- Form untuk Basic Salary dan Bank Info -->
                    <form id="salaryForm">
                        <input type="hidden" id="userId">
                        <div class="form-group">
                            <label for="basicSalary">Basic Salary</label>
                            <input type="number" class="form-control" id="basicSalary" placeholder="Enter Basic Salary">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="saveSalary">Save</button>
                </div>
            </div>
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
<script src="<?php echo base_url(); ?>plugins/select2/dist/js/select2.full.min.js" type="text/javascript"></script>
<!-- Date Picker Plugin JavaScript -->
<script src="<?php echo base_url(); ?>plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

<script>
    jQuery(document).ready(function() {
        $('#editConfig').hide();
        $('#myBR').hide();
        $('#reloadButton').hide();
        $('#pilih-bulan').hide();

        // For select 2
        $(".select2").select2();
        $('.selectpicker').selectpicker();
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
    $('#monthYearPicker').datepicker({
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'mm-yy',
        onClose: function(dateText, inst) { 
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
            $(this).val($.datepicker.formatDate('mm-yy', new Date(year, month, 1)));
        }
    }).focus(function () {
        $(".ui-datepicker-calendar").hide();
    });
</script>

<script>
    var tabel = null;
    // function chooseLocation() {
    //     $("#table-query tbody").html("<tr><td colspan='4' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");
    //     var select = document.getElementById("location");
    //     var selectedText = select.options[select.selectedIndex].text; 
    //     $('#location_name').text(selectedText);
    //     $('#reloadButton').show();
        
    //     // Tambahkan tombol reload jika belum ada
    //     if ($('#reloadButton').length === 0) {
    //         $('#location_name').after('<button id="reloadButton" class="btn btn-sm btn-primary">Reload</button>');
    //     }

    //     // Event listener untuk tombol reload
    //     $('#reloadButton').off('click').on('click', function() {
    //         loadAllowanceDeduction($('#location').val());
    //     });

    //     $('#editConfig').show();
    //     $('#myBR').show();
    //     $('#editConfig').attr('href', '<?= base_url('location_config/detail_location'); ?>' + '/' + $('#location').val());
    //     $('#editConfig').attr('target', 'blank');

    //     // Jika DataTable sudah ada, hapus terlebih dahulu sebelum inisialisasi ulang
    //     if ($.fn.DataTable.isDataTable('#table-query')) {
    //         $('#table-query').DataTable().destroy();
    //         $('#table-query').empty(); // Opsional: Membersihkan isi tabel sebelum diinisialisasi ulang
    //     }

    //     tabel = $('#table-query').DataTable({
    //         "processing": true,
    //         "responsive": true,
    //         "serverSide": true,
    //         "ordering": true,
    //         "order": [[0, 'asc']],
    //         "ajax": {
    //             "url": "<?= base_url('location_config/view_data_query');?>",
    //             "type": "POST",
    //             "data": function(d) { d.location = $('#location').val(); }
    //         },
    //         "drawCallback": function(settings) {
    //             var total = settings.json.recordsTotal;
    //             $('#total_employee').text("Total Employee: " + total);
    //             loadAllowanceDeduction($('#location').val());
    //         },
    //         "deferRender": true,
    //         "aLengthMenu": [[25, 50, 100],[25, 50, 100]],
    //         "columns": [
    //             {"data": 'user_id', "sortable": false, 
    //                 render: function (data, type, row, meta) {
    //                     return meta.row + meta.settings._iDisplayStart + 1;
    //                 }  
    //             },
    //             { "data": "fullname" },
    //             { "data": "nik" },
    //             { "data": "email" },
    //             // { "data": "user_id",
    //             //     "render": function(data, type, row, meta) {
    //             //         var action = "<a href='#' class='btn btn-sm btn-primary detail-btn' data-id='"+row.user_id+"' data-name='"+row.fullname+"' data-nik='"+row.nik+"' data-email='"+row.email+"'>Detail</a>";
    //             //         return action;
    //             //     }
    //             // }
    //         ]
    //     });
    // }
    
    // function loadAllowanceDeduction(location_id) {
    //     // Tampilkan loading saat data sedang diambil
    //     $("#allowance-table tbody").html("<tr><td colspan='2' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");
    //     $("#deduction-table tbody").html("<tr><td colspan='2' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");

    //     $.ajax({
    //         url: "<?= base_url('location_config/get_allowance_deduction'); ?>",
    //         type: "POST",
    //         data: { location: location_id },
    //         dataType: "json",
    //         success: function(response) {
    //             console.log(response);
    //             let allowanceHTML = "";
    //             let deductionHTML = "";
    //             let alldedHead = " <th rospan=2 style='width: 50px;'>No.</th> <th rospan=2 style='width: 70px;'>Name</th><th rospan=2 style='width: 50px;'>NIK</th><th style=width: 100px;>Email</th>";

    //             if (response && response.payroll) {
    //                 if (response.payroll.allowance && response.payroll.allowance.length > 0) {
    //                     response.payroll.allowance.forEach((item, index) => {
    //                         allowanceHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
    //                         alldedHead += `<td>${item}</td>`;
    //                     });
    //                 } else {
    //                     allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
    //                     alldedHead += `<td>-</td>`;
    //                 }

    //                 if (response.payroll.deduction && response.payroll.deduction.length > 0) {
    //                     response.payroll.deduction.forEach((item, index) => {
    //                         deductionHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
    //                         alldedHead += `<td>${item}</td>`;
    //                     });
    //                 } else {
    //                     deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
    //                     alldedHead += `<td>-</td>`;
    //                 }
    //             } else {
    //                 allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
    //                 deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
    //             }
    //             // alldedHead += "</tr>";

    //             $("#allowance-table tbody").html(allowanceHTML);
    //             $("#table-query thead tr").html(alldedHead);
    //             $("#deduction-table tbody").html(deductionHTML);
    //             $("#allowance-deduction-section").show();
    //         },
    //         error: function(xhr, status, error) {
    //             console.error("Error loading allowance & deduction: ", error);
    //             $("#allowance-table tbody").html("<tr><td colspan='2' class='text-center'>Error loading data</td></tr>");
    //             $("#deduction-table tbody").html("<tr><td colspan='2' class='text-center'>Error loading data</td></tr>");
    //         }
    //     });
    // }

    function chooseLocation() {
        $("#table-query tbody").html("<tr><td colspan='4' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");
        var select = document.getElementById("location");
        var selectedText = select.options[select.selectedIndex].text; 
        $('#location_name').text(selectedText);
        $('#reloadButton').show();
        $('#pilih-bulan').show();
        
        // Tambahkan tombol reload jika belum ada
        if ($('#reloadButton').length === 0) {
            $('#location_name').after('<button id="reloadButton" class="btn btn-sm btn-primary">Reload</button>');
        }

        // Event listener untuk tombol reload
        $('#reloadButton').off('click').on('click', function() {
            loadAllowanceDeduction($('#location').val());
        });

        $('#editConfig').show();
        $('#myBR').show();
        $('#editConfig').attr('href', '<?= base_url('location_config/detail_location'); ?>' + '/' + $('#location').val());
        $('#editConfig').attr('target', 'blank');

        // Jika DataTable sudah ada, hapus terlebih dahulu sebelum inisialisasi ulang
        if ($.fn.DataTable.isDataTable('#table-query')) {
            $('#table-query').DataTable().destroy();
            $('#table-query').empty(); // Bersihkan isi tabel sebelum diinisialisasi ulang
        }

        // Load allowance & deduction terlebih dahulu sebelum menampilkan tabel
        loadAllowanceDeduction($('#location').val()).done(function() {
            // Setelah loadAllowanceDeduction selesai, baru inisialisasi DataTable
            initializeDataTable();
        });
    }

    function loadAllowanceDeduction(location_id) {
        // Tampilkan loading saat data sedang diambil
        $("#allowance-table tbody, #deduction-table tbody").html("<tr><td colspan='2' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");
        
        return $.ajax({
            url: "<?= base_url('location_config/get_allowance_deduction'); ?>",
            type: "POST",
            data: { location: location_id },
            dataType: "json",
            success: function(response) {
                console.log(response);
                let allowanceHTML = "";
                let deductionHTML = "";
                let alldedHead = "<tr><th rospan=2 style='width: 50px;'>No.</th> <th rospan=2 style='width: 70px;'>Name</th><th rospan=2 style='width: 50px;'>NIK</th><th style=width: 100px;>Email</th>";

                if (response && response.payroll) {
                    if (response.payroll.allowance && response.payroll.allowance.length > 0) {
                        response.payroll.allowance.forEach((item, index) => {
                            allowanceHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
                            alldedHead += `<th>${item}</th>`;
                        });
                    } else {
                        allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                        alldedHead += `<th>-</th>`;
                    }

                    if (response.payroll.deduction && response.payroll.deduction.length > 0) {
                        response.payroll.deduction.forEach((item, index) => {
                            deductionHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
                            alldedHead += `<th>${item}</th>`;
                        });
                    } else {
                        deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                        alldedHead += `<th>-</th>`;
                    }
                } else {
                    allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                    deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                }
                alldedHead += "</tr>";

                $("#allowance-table tbody").html(allowanceHTML);
                $("#table-query thead").html(alldedHead);
                console.log(alldedHead);
                $("#deduction-table tbody").html(deductionHTML);
                $("#allowance-deduction-section").show();
            },
            error: function(xhr, status, error) {
                console.error("Error loading allowance & deduction: ", error);
                $("#allowance-table tbody, #deduction-table tbody").html("<tr><td colspan='2' class='text-center'>Error loading data</td></tr>");
            }
        });
    }

    function initializeDataTable() {
        $('#table-query').DataTable({
            "processing": true,
            "responsive": true,
            "serverSide": true,
            "ordering": true,
            "order": [[0, 'asc']],
            "ajax": {
                "url": "<?= base_url('location_config/view_data_query');?>",
                "type": "POST",
                "data": function(d) { d.location = $('#location').val(); }
            },
            "drawCallback": function(settings) {
                var total = settings.json.recordsTotal;
                $('#total_employee').text("Total Employee: " + total);
            },
            "deferRender": true,
            "aLengthMenu": [[25, 50, 100],[25, 50, 100]],
            "columns": [
                {"data": 'user_id', "sortable": false, 
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }  
                },
                { "data": "fullname" },
                { "data": "nik" },
                { "data": "email" }
            ]
        });
    }


</script>

</html>
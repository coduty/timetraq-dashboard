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
							<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
								<thead>
									<tr>
                                        <th style="width: 50px;">No.</th>
										<th style="width: 70px;">Name</th>
										<th style="width: 50px;">NIK</th>
                                        <th style="width: 100px;">Email</th>
										<th style="width: 70px;">Action</th>
									</tr>
								</thead>
								<tbody></tbody>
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
<script>
    jQuery(document).ready(function() {
        $('#editConfig').hide();
        $('#myBR').hide();

        // For select 2
        $(".select2").select2();
        $('.selectpicker').selectpicker();
    });
</script>

<script>
    var tabel = null;
    function chooseLocation() {
        
        // Ambil teks dari option yang dipilih
        var select = document.getElementById("location");
        var selectedText = select.options[select.selectedIndex].text; 
        $('#location_name').text(selectedText);
        $('#editConfig').show();
        $('#myBR').show();
        $('#editConfig').attr('href', '<?= base_url('location_config/detail_location'); ?>' + '/' + $('#location').val());
        $('#editConfig').attr('target', 'blank');

        
        // Jika DataTable sudah ada, cukup reload saja, jangan buat ulang
        if ($.fn.DataTable.isDataTable('#table-query')) {
            $('#table-query').DataTable().ajax.reload();
            return;
        }

        tabel = $('#table-query').DataTable({
            "processing": true,
            "responsive":true,
            "serverSide": true,
            "ordering": true, // Set true agar bisa di sorting
            "order": [[ 0, 'asc' ]], // Default sortingnya berdasarkan kolom / field ke 0 (paling pertama)
            "ajax":
            {
                "url": "<?= base_url('location_config/view_data_query');?>",
                "type": "POST",
                "data": function(d) { d.location = $('#location').val();}
            },
            "drawCallback": function(settings) {
                var total = settings.json.recordsTotal; // Ambil total employee dari response
                $('#total_employee').text("Total Employee: " + total);
                loadAllowanceDeduction($('#location').val());
            },
            "deferRender": true,
            "aLengthMenu": [[25, 50, 100],[ 25, 50, 100]], // Combobox Limit
            "columns": [
                {"data": 'user_id',"sortable": false, 
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }  
                },
                { "data": "fullname" },
                { "data": "nik" },
				{ "data": "email" },
				{ "data": "user_id",
                "render": function(data, type, row, meta) {
                    var fname = row.fullname.split(" ")[0]; // Ambil nama depan
                    var action = "<a href='#' class='btn btn-sm btn-primary detail-btn' data-id='"+row.user_id+"' data-name='"+row.fullname+"' data-nik='"+row.nik+"' data-email='"+row.email+"'>Detail</a>";
                    return action;
                }}
            ],
			
        });

        // Event listener untuk tombol "Detail"
        $(document).on("click", ".detail-btn", function() {
            var userId = $(this).data("id");
            var fullname = $(this).data("name");
            var nik = $(this).data("nik");
            var email = $(this).data("email");

            // Set data ke modal
            $("#employeeName").text(fullname);
            $("#employeeNik").text(nik);
            $("#employeeEmail").text(email);
            $("#userId").val(userId); // Simpan user ID di input hidden

            // Tampilkan modal
            $("#employeeDetailModal").modal("show");
        });
    };
    
    function loadAllowanceDeduction(location_id) {
        // Tampilkan loading saat data sedang diambil
        $("#allowance-table tbody").html("<tr><td colspan='2' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");
        $("#deduction-table tbody").html("<tr><td colspan='2' class='text-center'><i class='fa fa-spinner fa-spin'></i> Loading...</td></tr>");

        $.ajax({
            url: "<?= base_url('location_config/get_allowance_deduction'); ?>",
            type: "POST",
            data: { location: location_id },
            dataType: "json",
            success: function(response) {
                console.log(response);
                let allowanceHTML = "";
                let deductionHTML = "";

                if (response && response.payroll) {
                    if (response.payroll.allowance && response.payroll.allowance.length > 0) {
                        response.payroll.allowance.forEach((item, index) => {
                            allowanceHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
                        });
                    } else {
                        allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                    }

                    if (response.payroll.deduction && response.payroll.deduction.length > 0) {
                        response.payroll.deduction.forEach((item, index) => {
                            deductionHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
                        });
                    } else {
                        deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                    }
                } else {
                    allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                    deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                }

                $("#allowance-table tbody").html(allowanceHTML);
                $("#deduction-table tbody").html(deductionHTML);
                $("#allowance-deduction-section").show();
            },
            error: function(xhr, status, error) {
                console.error("Error loading allowance & deduction: ", error);
                $("#allowance-table tbody").html("<tr><td colspan='2' class='text-center'>Error loading data</td></tr>");
                $("#deduction-table tbody").html("<tr><td colspan='2' class='text-center'>Error loading data</td></tr>");
            }
        });
    }

</script>

</html>
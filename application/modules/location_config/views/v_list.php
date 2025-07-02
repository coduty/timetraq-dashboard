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
                            <option disabled selected>Pilih Location</option>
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
                            <div class="d-flex">
                                <div style="display:none;" class="col-md-6 form-group" id="month-section">
                                    <input type="text" class="form-control" id="month-picker" placeholder="Select Month">
                                    <input type="hidden" class="form-control" id="monthYear">
                                    <input type="hidden" class="form-control" id="locationid">
                                </div>
                                <div style="display:none;" class="col-md-6 form-group justify-content-end" id="download-section">
                                    <button id="downloadTemplateButton" class="btn btn-primary" onclick="downloadExcelTemplate()">Download Excel template</button>
                                    <button id="BulkUploadButton" class="btn btn-primary ml-2" onclick="openBulkUpload()">Bulk Upload</button>
                                    <button id="ClosePeriodButton" class="btn btn-red ml-2" onclick="if(confirm('Are you sure you want to close this period?')) closedPeriod()">Closed Period</button>
                                </div>
                            </div>

                            <div style="display:none;" class="mt-3" id="employee-section">
                                <h4 class="card-title" style="font-weight:bold;">List Employee</h4>
                                <h5 class="card-subtitle" id="total_employee"></h5>
                                <table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px;">No.</th>
                                            <th style="width: 70px;">Name</th>
                                            <th style="width: 50px;">NIK</th>
                                            <th style="width: 100px;">Email</th>
                                            <th style="width: 100px;">Payroll</th>
                                            <th style="width: 70px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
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
    <div class="modal fade bs-example-modal-lg" id="employeePayrollModal" tabindex="-1" role="dialog" aria-labelledby="employeePayrollModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeePayrollModalLabel"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td><strong>Date Period:</strong></td>
                                <td>:</td>
                                <td id="datePeriod"></td>
                            </tr>
                            <tr>
                                <td><strong>Base Salary:</strong></td>
                                <td>:</td>
                                <td><input type="text" class="form-control money-format" name="baseSalary" id="baseSalaryInput"></td>
                            </tr>
                        </tbody>
                    </table>
                    <hr style="border: 1px solid black;">
                    <!-- Form untuk Basic Salary dan Bank Info -->
                    <form id="payrollForm">
                        <input type="hidden" name="employee_id" id="userIdPayroll">
                        <h3>Allowance</h3>
                        <div id="allowanceContainer">
                        </div>
                        <hr style="border: 1px solid black;">
                        <h3>Deduction</h3>
                        <div id="deductionContainer">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="savePayslip()" id="saveSalary">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade bs-example-modal-lg" id="uploadBulkExcelModal" tabindex="-1" role="dialog" aria-labelledby="uploadBulkExcelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadBulkExcelModalLabel">Upload Bulk Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadExcelForm" action="<?php echo base_url(); ?>location_config/upload_and_process_excel" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="excel_file">Select Excel file:</label>
                        <input type="file" name="excel_file" id="excel_file" accept=".xlsx" required>
                    </div>
                    <div class="form-group">
                        <button class="btn btn-primary" type="submit">Upload and Process</button>
                    </div>
                </form>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cleave.js/1.6.0/cleave.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    jQuery(document).ready(function() {
        $('#editConfig').hide();
        $('#myBR').hide();
        $('#reloadButton').hide();
        $('#pilih-bulan').hide();

        // For select 2
        $(".select2").select2();
        $('#month-picker').datepicker({
            format: "MM yyyy",
            startView: "months", 
            minViewMode: "months",
            autoclose: true
        }).on('changeDate', function(e) {
            handleMonthChange(e.date);
        });

        function handleMonthChange(selectedDate) {
            const month = selectedDate.getMonth() + 1 < 10 ? `0${selectedDate.getMonth() + 1}` : selectedDate.getMonth() + 1;
            const year = selectedDate.getFullYear();
            $('#monthYear').val(`${year}-${month}`);
            loadEmployeeData();
            $('#employee-section').show();
            $('#download-section').addClass('d-flex');
            $('#downloadTemplateButton').show();
            $('#BulkUploadButton').show();
            $('#ClosePeriodButton').show();
        }

        $('#uploadExcelForm').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            var form = $(this);
            var submitButton = form.find('button[type="submit"]');

            var originalButtonText = submitButton.html();
            submitButton.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...');

            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                data: formData,
                processData: false,
                contentType: false,
                
                success: function(response) {
                    $('#uploadBulkExcelModal').modal('hide');
                    alert('File uploaded and processed successfully!');
                    $('#table-query').DataTable().ajax.reload();
                },

                error: function(jqXHR, textStatus, errorThrown) {
                    var errorMessage = 'An unknown error occurred.';
                    if (jqXHR.responseJSON && jqXHR.responseJSON.error) {
                        errorMessage = jqXHR.responseJSON.error;
                    }
                    alert('Upload failed: ' + errorMessage);
                },

                complete: function() {
                    submitButton.prop('disabled', false).html(originalButtonText);
                    form[0].reset();
                }
            });
        });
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
    let allowance = [];
    let deduction = [];
    function chooseLocation() {
        var select = document.getElementById("location");
        var selectedText = select.options[select.selectedIndex].text;
        $('#location_name').text(selectedText);
        $('#reloadButton').show();
        $('#pilih-bulan').show();
        $('#downloadTemplateButton').hide();
        $('#BulkUploadButton').hide();
        $('#ClosePeriodButton').hide();
        $('#month-picker').val('');
        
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
        $('#month-section').show();
        $('#employee-section').hide();
        loadAllowanceDeduction($('#location').val());
    };

    function loadEmployeeData() {      
        // Jika DataTable sudah ada, cukup reload saja, jangan buat ulang
        if ($.fn.DataTable.isDataTable('#table-query')) {
           $('#table-query').DataTable().clear().destroy();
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
                "data": function(d) {
                    d.location = $('#location').val();
                    d.monthYear = $('#monthYear').val();
                }
            },
            "drawCallback": function(settings) {
                var total = settings.json.recordsTotal; // Ambil total employee dari response
                $('#total_employee').text("Total Employee: " + total);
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
                { "data": "payroll",
                    render: function(data, type, row, meta) {
                        const status = row.detail?.status;
                        const isDone = row.detail?.is_already_input_in_this_period;

                        if (status) {
                        return `<span class='badge badge-red' style='font-size: 14px;'>${status}</span>`;
                        } else {
                        return `<span class='badge badge-${isDone ? 'success' : 'secondary'}' style='font-size: 14px;'>${isDone ? 'Done' : 'Not Generated'}</span>`;
                        }
                    }
                },
				{ "data": "user_id",
                "render": function(data, type, row, meta) {
                    var fname = row.fullname.split(" ")[0]; // Ambil nama depan
                    var action = `
                    <a href='#' class='btn btn-sm btn-primary detail-btn mr-1' data-id='${row.user_id}' data-name='${row.fullname}' data-nik='${row.nik}' data-email='${row.email}'>Detail</a>
                    ${row.detail?.is_already_input_in_this_period ? `<a class="btn btn-sm btn-info text-white" onclick='openPayslipModal(${JSON.stringify(row)})'>Edit Payslip</a><a id="downloadPayslipButton" class='btn btn-sm btn-success text-white' onclick='downloadPayslip(${JSON.stringify(row)})'>Download Payslip</a>` : `<a class='btn btn-sm btn-success text-white' onclick='openPayslipModal(${JSON.stringify(row)})'>Input Payroll</a>`}
                    `;
                    return action;
                }}
            ],
        });
    }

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

    function openPayslipModal(params) {
        // Set data ke modal
        $('#allowanceContainer').html('');
        $('#deductionContainer').html('');
        $('#datePeriod').text($('#monthYear').val());
        $('#employeePayrollModalLabel').text(params.fullname);
        $('#userIdPayroll').val(params.employee_id);
        $('#baseSalaryInput').val(params.detail?.base_salary?.toString().replace('.', ',') || '');
        console.log({params})
        allowance.forEach((allowance, index) => {
            const snakeCase = allowance.trim().replace(/\s/g, '_').toLowerCase();
            $('#allowanceContainer').append(`
                <div class="form-group">
                    <label for="${snakeCase}">${allowance}</label>
                    <input type="text" class="form-control money-format" value="${params.detail?.allowance?.[snakeCase]?.toString().replace('.', ',') || ''}" id="${snakeCase}" name="${snakeCase}" placeholder="Enter ${allowance}">
                </div>
            `);
        });
        deduction.forEach((deduction, index) => {
            const snakeCase = deduction.trim().replace(/\s/g, '_').toLowerCase();
            $('#deductionContainer').append(`
                <div class="form-group">
                    <label for="${snakeCase}">${deduction}</label>
                    <input type="text" class="form-control money-format" value="${params.detail?.deduction?.[snakeCase]?.toString().replace('.', ',') || ''}" id="${snakeCase}" name="${snakeCase}" placeholder="Enter ${deduction}">
                </div>
            `);
        })
        
        // Initialize money formatting for all inputs
        document.querySelectorAll('.money-format').forEach(function(input) {
            new Cleave(input, {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand',
                numeralDecimalMark: ',',
                delimiter: '.'
            });
        });
        $("#employeePayrollModal").modal("show");
    }

    function savePayslip() {
        var formData = {};
        formData['employee_id'] = parseInt($('#userIdPayroll').val());
        formData['date_period'] = $('#monthYear').val();
        const baseSalary = $('#baseSalaryInput').val();
        if (baseSalary) {
            formData['base_salary'] = parseFloat(baseSalary.replaceAll('.', '').replace(',', '.'));
        } else {
            formData['base_salary'] = 0;
        }
        formData['allowance'] = {};
        formData['deduction'] = {};
        allowance.forEach((allowance, index) => {
            const snakeCase = allowance.trim().replace(/\s/g, '_').toLowerCase();
            const value = $('#'+snakeCase).val();
            if (value) {
                // Replace dots (thousand separators), then replace comma with dot for decimal point
                const normalizedValue = value.replaceAll('.', '').replace(',', '.');
                formData['allowance'][snakeCase] = parseFloat(normalizedValue);
            } else {
                formData['allowance'][snakeCase] = value;
            }
        });

        deduction.forEach((deduction, index) => {
            const snakeCase = deduction.trim().replace(/\s/g, '_').toLowerCase();
            const value = $('#'+snakeCase).val();
            if (value) {
                // Replace dots (thousand separators), then replace comma with dot for decimal point
                const normalizedValue = value.replaceAll('.', '').replace(',', '.');
                formData['deduction'][snakeCase] = parseFloat(normalizedValue);
            } else {
                formData['deduction'][snakeCase] = value;
            }
        });
        $.ajax({
            url: "<?= base_url('location_config/save_payslip'); ?>",
            type: "POST",
            data: JSON.stringify(formData),
            dataType: "json",
            contentType: "application/json",
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#table-query').DataTable().ajax.reload();
                    $('#employeePayrollModal').modal('hide');
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert("Maaf terjadi kendala dalam system kami.");
            }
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
                allowance = [];
                deduction = [];
                let allowanceHTML = "";
                let deductionHTML = "";
                // let alldedHead = "<tr><th rospan=2 style='width: 50px;'>No.</th> <th rospan=2 style='width: 70px;'>Name</th><th rospan=2 style='width: 50px;'>NIK</th><th style=width: 100px;>Email</th>";

                if (response && response.payroll) {
                    if (response.payroll.allowance && response.payroll.allowance.length > 0) {
                        allowance = response.payroll.allowance;
                        response.payroll.allowance.forEach((item, index) => {
                            allowanceHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
                            // alldedHead += `<th>${item}</th>`;
                        });
                    } else {
                        allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                        // alldedHead += `<th>-</th>`;
                    }

                    if (response.payroll.deduction && response.payroll.deduction.length > 0) {
                        deduction = response.payroll.deduction;
                        response.payroll.deduction.forEach((item, index) => {
                            deductionHTML += `<tr><td>${index + 1}</td><td>${item}</td></tr>`;
                            // alldedHead += `<th>${item}</th>`;
                        });
                    } else {
                        deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                        // alldedHead += `<th>-</th>`;
                    }
                } else {
                    allowanceHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                    deductionHTML = "<tr><td colspan='2' class='text-center'>No Data Available</td></tr>";
                }
                // alldedHead += "</tr>";

                $("#allowance-table tbody").html(allowanceHTML);
                // $("#table-query thead").html(alldedHead);
                $('#locationid').val(location_id);
                // console.log(alldedHead);
                $("#deduction-table tbody").html(deductionHTML);
                $("#allowance-deduction-section").show();
            },
            error: function(xhr, status, error) {
                console.error("Error loading allowance & deduction: ", error);
                $("#allowance-table tbody, #deduction-table tbody").html("<tr><td colspan='2' class='text-center'>Error loading data</td></tr>");
            }
        });
    }

    function downloadPayslip(params) {
        const period = $('#month-picker').val();

        const body = {
            "employee_id": parseInt(params.employee_id, 10),
            "period": period,
        }

        $.ajax({
            url: "<?= base_url('location_config/generate_pdf_api'); ?>",
            type: "POST",
            data: body, 
            contentType: "application/x-www-form-urlencoded",
            xhrFields: {
                responseType: 'blob'
            },
            success: function(response) {
                const a = document.createElement("a");
                a.href = response; // Ini sudah URL string dari backend
                a.download = `Payslip-${params.fullname}-${period}.pdf`;
                document.body.appendChild(a);
                a.click();
                a.remove();
            },
            error: function(xhr, status, error) {
                console.error("Error downloading payslip: ", error);
            }
        });
    }

    function downloadPayslip_bck(params) {
        const period = $('#month-picker').val();
        const year = period.split('-')[0];
        // Update the keys from snake_case to Capitalize each word
        const allowances = {};
        const deductions = {};
        Object.keys(params?.detail?.allowance).forEach(key => {
            const words = key.split('_');
            const capitalizedWords = words.map(word => word.charAt(0).toUpperCase() + word.slice(1));
            const capitalizedKey = capitalizedWords.join(' ');
            allowances[capitalizedKey] = params?.detail?.allowance[key];
        });
        Object.keys(params?.detail?.deduction).forEach(key => {
            const words = key.split('_');
            const capitalizedWords = words.map(word => word.charAt(0).toUpperCase() + word.slice(1));
            const capitalizedKey = capitalizedWords.join(' ');
            deductions[capitalizedKey] = params?.detail?.deduction[key];
        });
        const body = {
            "employee_id": params.nik,
            "employee_name": params.fullname,
            "position": params.position,
            "unit": params.name,
            "period": period,
            "allowances": allowances,
            "deductions": deductions,
            "bank_name": params.detail?.bank?.name || '',
            "account_name": params.detail?.bank?.account_holder || '',
            "base_salary": params.detail?.base_salary || 0,
        }

        $.ajax({
            url: "<?= base_url('location_config/generate_pdf'); ?>",
            type: "POST",
            data: JSON.stringify(body),
            contentType: "application/json",
            xhrFields: {
                responseType: 'blob'
            },
            success: function(response) {
                const blob = new Blob([response], { type: "application/pdf" });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = `Payslip ${params.fullname}.pdf`;
                a.click();
                window.URL.revokeObjectURL(url);
                document.body.removeChild(a);
            },
            error: function(xhr, status, error) {
                console.error("Error downloading payslip: ", error);
            }
        });
    }

    function downloadExcelTemplate() {
        var formData = {};
        formData['period'] = $('#monthYear').val();
        formData['allowances'] = allowance.map(allowance => allowance.trim());
        formData['deductions'] = deduction.map(deduction => deduction.trim());
        $.ajax({
            url: "<?= base_url('location_config/generate_excel'); ?>",
            type: "POST",
            data: JSON.stringify(formData),
            contentType: "application/json",
            xhrFields: {
                responseType: 'arraybuffer'  // Important for binary data
            },
            success: function(response) {
                // Convert ArrayBuffer to Blob
                var blob = new Blob([response], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });
                
                // Create download link
                var url = window.URL.createObjectURL(blob);
                var a = document.createElement('a');
                document.body.appendChild(a);
                a.style.display = 'none';
                a.href = url;
                a.download = 'Payslip_Template.xlsx';
                a.click();
                
                // Clean up
                setTimeout(function() {
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                }, 100);
            },
            error: function(xhr, status, error) {
                try {
                    // Convert ArrayBuffer to Blob dulu
                    var blob = new Blob([xhr.response], { type: 'application/json' });

                    // Baca isi error JSON pakai FileReader
                    var reader = new FileReader();
                    reader.onload = function () {
                        try {
                            var json = JSON.parse(reader.result);
                            console.error("Server error:", json.error || reader.result);
                        } catch (e) {
                            console.error("Failed to parse JSON:", reader.result);
                        }
                    };
                    reader.readAsText(blob);
                } catch (e) {
                    console.error("Error handling failure response:", e);
                }
            }

        });
    }

    function closedPeriod() {
        var formData = {
            period: $('#month-picker').val(),
            location_id: $('#locationid').val()
        };

        $.ajax({
            url: "<?= base_url('location_config/closed_period'); ?>",
            type: "POST",
            data: formData,
            contentType: "application/x-www-form-urlencoded",
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Periode berhasil ditutup!',
                    confirmButtonColor: '#28a745' // hijau
                }).then(() => {
                // ✅ Panggil function ini setelah user klik tombol OK
                handleMonthChange();
            });
            },
            error: function(xhr, status, error) {
                let errorMessage = 'Terjadi kesalahan saat menutup periode.';
                try {
                    const res = JSON.parse(xhr.responseText);
                    if (res.message) errorMessage = res.message;
                } catch (e) {
                    // JSON parse error, fallback ke message default
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: errorMessage,
                    confirmButtonColor: '#dc3545' // merah
                });
            }
        });
    }


    function openBulkUpload() {
        $('#uploadBulkExcelModal').modal('show');
    }

</script>

</html>
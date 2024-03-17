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
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Client</li>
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
						<a class="btn btn-success" href='<?php echo base_url();?>client/add'>Add Client</a>
						<a href='' data-toggle="modal" data-target="#ImportJadwal" type="button" class="btn btn-info"><i class="fa fa-plus"></i> Import Jadwal</a>
						<div class="modal fade" id="ImportJadwal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel3">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/import_jadwal">                                    
										<div class="modal-header">
											<h4 class="modal-title" id="exampleModalLabel3">Input Jadwal</h4>
											<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
										</div>
										<div class="modal-body">
											<div id="form-group" class="form-group">
												<label for="recipient-name" class="control-label">Input File</label>
												<input type="file" class="form-control" id="jadwal" name="jadwal">
											</div>
											<div id="form-group" class="form-group">
												<label for="recipient-name" class="control-label"><a target="blank" href="https://docs.google.com/spreadsheets/d/1GQfmHUZYrXiphIuVPbJ9UsZk7E2rdD7rnj26VKL6Lhs">Download Sample File</a></label>
											</div>
										</div>
										<div class="modal-footer">
											<button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Process</button>
										</div>
									</form>
								</div>
							</div>
						</div>
						<div class="table-responsive m-t-40">
							<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
								<thead>
									<tr>
										<th style="width: 50px;">No.</th>
										<th style="width: 200px;">Nama Client</th>
										<!--<th style="width: 70px;">Email</th>
										<th style="width: 100px;">Phone Number</th>-->
										<th style="width: 130px;">Jumlah Lokasi</th>
										<th style="width: 50px;">Action</th>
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
	<?php $this->load->view("partial/v_script_bottom"); ?>
</body>
<?php
	if($msg != ""){
		echo "<script type='text/javascript'>alertify.alert('".$msg."');</script>";
	}
?>

<script>
	
	function make_pass(length,id) {
		var result = ''
		var characters       = 'abcdefghijklmnopqrstuvwxyz0123456789';
		var charactersLength = characters.length;
		for ( var i = 0; i < length; i++ ) {
		  result += characters.charAt(Math.floor(Math.random() * charactersLength));
	   }
	   element = 'new_password'+id
	   document.getElementById(element).value= result;
	}
	
	function make_code(length, id, nama) {
		var nama_text = nama.toUpperCase();
		var result = nama_text;
		var characters = '0123456789';
		var charactersLength = characters.length;
		for (var i = 0; i < length; i++) {
			result += characters.charAt(Math.floor(Math.random() * charactersLength));
		}
		element = 'referal_code' + id;
		document.getElementById(element).value = result;
	}
	
	function showDiv(element,id){
		element_code = 'code'+id;
		element_value = 'value'+id;
		element_komisi = 'komisi'+id;
		document.getElementById(element_code).style.display = element.value == 1 ? 'block' : 'none';
		document.getElementById(element_value).style.display = element.value == 1 ? 'block' : 'none';
		document.getElementById(element_komisi).style.display = element.value == 1 ? 'block' : 'none';
	}
	function numberWithCommas(x) {
		return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
	}
</script>

<script>
    var tabel = null;
    $(document).ready(function() {
        tabel = $('#table-query').DataTable({
            "processing": true,
            "responsive":true,
            "serverSide": true,
            "ordering": true, // Set true agar bisa di sorting
            "order": [[ 0, 'asc' ]], // Default sortingnya berdasarkan kolom / field ke 0 (paling pertama)
            "ajax":
            {
                "url": "<?= base_url('client/view_data_query');?>", // URL file untuk proses select datanya
                "type": "POST"
            },
            "deferRender": true,
            "aLengthMenu": [[25, 50, 100],[ 25, 50, 100]], // Combobox Limit
            "columns": [
                {"data": 'id',"sortable": false, 
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }  
                },
                { "data": "name" },
                //{ "data": "email" },
				//{ "data": "phone_number" },
				{ "data": "jumlah_location",
					"render" : 
					function (data, type, row) {
               			if(row.jumlah_location == null){
						   return 0
						}else{
							return row.jumlah_location
						}
					} 
				},
				{ "data": "id",
				"render":
					function(data, type, row, meta) {
						var fname = row.name;
						var fname = fname.split(" ");
						var fname = fname[0];
						var action = "<a title='Detail Client' href='<?=base_url();?>client/detail/"+row.id+"'><i class='fa fa-eye'></i></a>&nbsp;&nbsp;";
						return action;
					}
				},
            ],
			
        });
    });
</script>
</html>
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
                        <h3 class="text-themecolor">Member</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Member</li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="card">
					<div class="card-body">
						<a href='<?php echo base_url();?>member/add'><i class="fa fa-plus"></i></a>&nbsp;&nbsp;<a href='<?php echo base_url();?>member/add'>Add</a>
						<div class="table-responsive m-t-40">
							<table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
								<thead>
									<tr>
										<th style="width: 50px;">No.</th>
										<th style="width: 150px;">Nama Client</th>
										<th style="width: 150px;">Email</th>
										<th style="width: 70px;">Jumlah Lokasi</th>
										<th style="width: 150px;">Action</th>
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
                { "data": "email" },
				{ "data": "jumlah_location" },
				{ "data": "id",
				"render":
				function(data, type, row, meta) {
					var fname = row.name;
					var fname = fname.split(" ");
					var fname = fname[0];
					var action = "<a title='Update Member' href='<?=base_url();?>member/edit/"+row.id+"'><i class='fa fa-edit'></i></a>&nbsp;&nbsp;";
					action += "<a href='#' title='Hapus Member' onClick='confirm_del("+row.id+")'><i class='fa fa-close'></i></a>&nbsp;&nbsp;";
					action += "<div class='modal fade modal-referal"+row.id+"' tabindex='-1' role='dialog' aria-labelledby='myLargeModalLabel' aria-hidden='true' style='display: none;'>";
					action += "	<div class='modal-dialog modal-lg'>";
					action += "							<div class='modal-content'>";
					action += "								<div class='modal-header'>";
					action += "									<h4 class='modal-title' id='myLargeModalLabel'>Detail Member</h4>";
					action += "									<button type='button' class='close' data-dismiss='modal' aria-hidden='true'>×</button>";
					action += "								</div>";
					action += "								<div class='modal-body'>";
					action += "								<form method='POST' enctype='multipart/form-data' action='<?=base_url();?>member/save_referal' >";
					action += "									<div class='form-group col-md-6 m-t-20'>";
					action += "										<label for='exampleInputEmail1'>Ubah Status Referal</label>";
					action += "										<select name='is_referal' class='custom-select form-control col-md-1' id='inlineFormCustomSelect'  onchange='showDiv(this,"+row.id+")'>";
					action += "											<option selected=''>Choose...</option>";
					action += "											<option value='1'>Aktifkan Referal</option>";
					action += "											<option value='0'>Nonaktifkan Referal</option>";
					action += "										</select>";
					action += "									</div>";
					action += "									<div class='form-group col-md-6 m-t-20' id='code"+row.id+"' style='display: none;'>";
					action += "										<label for='exampleInputEmail1'>Generated Referal Code</label>";
					action += "										<div class='input-group'>";
					action += "											<input type='text' class='custom-select form-control' name='referal_code' id='referal_code"+row.id+"' value='"+row.referal_code+"' readonly>";
					action += "											<input type='hidden' name='member_id' value='"+row.id+"'>";
					action += "											<button onClick='make_code(4," + row.id + ",&apos;" + fname + "&apos;)' type='button' class='btn btn-outline-secondary'> <i class='fa fa-check'></i>Generate Referal Code</button>";
					action += "										</div>";
					action += "									</div>";
					action += "									<div class='form-group col-md-6 m-t-20' id='value"+row.id+"' style='display: none;'>";
					action += "										<label for='exampleInputEmail1'>Referal Value</label>";
					action += "										<div class='input-group'>";
					action += "											<input type='number' class='custom-select form-control' name='referal_value' value='"+row.referal_value+"'>";
					action += "											<span class='input-group-addon'>%</span>";
					action += "										</div>";
					action += "									</div>";
					action += "									<div class='form-group col-md-6 m-t-20' id='komisi"+row.id+"' style='display: none;'>";
					action += "										<label for='exampleInputEmail1'>Komisi Value</label>";
					action += "										<div class='input-group'>";
					action += "											<input type='number' class='custom-select form-control' name='komisi_value' value='"+row.komisi_value+"'>";
					action += "											<span class='input-group-addon'>%</span>";
					action += "										</div>";
					action += "									</div>";
					action += "									<input type='hidden' name='id' value='"+row.id+"'>";
					action += "									<hr/>";
					action += "									<button type='submit' name='btnSubmit' id='btnSubmit' value='save' class='btn btn-success'> <i class='fa fa-check'></i>Save</button>";
					action += "								</form>";
					action += "								</div>";
					action += "								<div class='modal-footer'>";
					action += "									<button type='button' class='btn btn-danger waves-effect text-left' data-dismiss='modal'>Close</button>";
					action += "								</div>";
					action += "							</div>";
					action += "						</div>";
					action += "					</div>";
					return action;
                }
				},
            ],
			
        });
    });
</script>
</html>
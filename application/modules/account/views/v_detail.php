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
                        <h3 class="text-themecolor">Account</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>homepage">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>account">Account</a></li>
                            <li class="breadcrumb-item active"><?php echo $account['name']; ?></li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="row">
                    <!-- Column: Info Account -->
                    <div class="col-lg-4 col-xlg-3 col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <center class="m-t-30">
                                    <img src="<?php echo !empty($account['logo']) ? $account['logo'] : base_url('assets/company.png'); ?>" class="img-circle" width="80" />
                                    <h4 class="card-title m-t-10"><?php echo $account['name'] ?? '-'; ?></h4>
                                    <h5 class="card-subtitle"><?php echo $account['domain'] ?? '-'; ?></h5>
                                </center>
                                <small class="text-muted p-t-10 db">PIC Name</small>
                                <h6><?= $account['pic']['name'] ?? '-' ?></h6>
                                <small class="text-muted p-t-10 db">PIC Email</small>
                                <h6><?= $account['pic']['email'] ?? '-' ?></h6>
                                <small class="text-muted p-t-10 db">PIC Phone</small>
                                <h6><?= $account['pic']['phone_number'] ?? '-' ?></h6>
                                <small class="text-muted p-t-10 db">Alias</small>
                                <h6><?= $account['alias_name'] ?? '-' ?></h6>
                                <small class="text-muted p-t-10 db">Expired Date</small>
                                <h6><?= isset($account['expired_date']) ? date('d-m-Y', strtotime($account['expired_date'])) : '-' ?></h6>
                                <small class="text-muted p-t-10 db">Color Identity</small>
                                <h6>
                                    <?php if (!empty($account['color_identity'])): ?>
                                        <span style="display:inline-block;width:20px;height:20px;background:<?= $account['color_identity'] ?>;border-radius:3px;"></span>
                                        <?= $account['color_identity'] ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </h6>
                            </div>
                        </div>
                    </div>
                    <!-- Column: (Kosongkan/isi dengan data lain jika perlu) -->
                    <div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="p-b-10">
                            <a class="btn btn-success" href='<?php echo base_url();?>client/add'>Add Client</a>
                            <a type="button" href="" data-toggle="modal" data-target="#downloadReport" class="btn waves-effect waves-light btn-outline-primary">Download Rekap</a>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive m-t-40">
                                    <table id="table-query" class="table table-bordered table-striped" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px;">No.</th>
                                                <th style="width: 200px;">Nama Client</th>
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
<script>
    var tabel = null;
    $(document).ready(function() {
        var account_id = "<?= $account_id ?>";
        tabel = $('#table-query').DataTable({
            "processing": true,
            "responsive":true,
            "serverSide": true,
            "ordering": true, // Set true agar bisa di sorting
            "order": [[ 0, 'asc' ]], // Default sortingnya berdasarkan kolom / field ke 0 (paling pertama)
            "ajax":
            {
                "url": "<?= base_url('account/view_data_query_client/') ?>" + account_id, 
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
						var action = "<a title='Detail Client' href='<?=base_url();?>account/detail_client/"+row.id+"'><i class='fa fa-eye'></i></a>&nbsp;&nbsp;";
						return action;
					}
				},
            ],
			
        });
    });
</script>
</html>
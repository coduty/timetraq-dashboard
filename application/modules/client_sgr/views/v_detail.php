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
                            <li class="breadcrumb-item active"><?php echo $client_detail['name']; ?></li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="row">
                    <!-- Column -->
                    <div class="col-lg-4 col-xlg-3 col-md-5">
                        <div class="card">
                            <div class="card-body">
                                <center class="m-t-30"> <img src="<?php echo base_url(); ?>assets/company.png" class="img-circle" width="80" />
                                    <h4 class="card-title m-t-10"><?php echo $client_detail['name']; ?></h4>
                                    <h5 class="card-subtitle"><?php echo $client_detail['email']; ?></h5>
                                </center>
								<small class="text-muted p-t-30 db">Phone</small>
                                <h6><?=($client_detail['phone_number']!=null ? $client_detail['phone_number'] : '-') ?><?php echo $client_detail['phone_number']; ?></h6> 
								<small class="text-muted p-t-30 db">Address</small>
                                <h6><?=(!empty($address) ? $address['alamat'] : '-') ?></h6>
                                
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="card">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs profile-tab" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#settings" role="tab">Client Location</a> </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="settings" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 150px;">Location Name</th>
                                                    <th style="width: 70px;">Address</th>
                                                    <th style="width: 70px;">Employee</th>
                                                    <th style="width: 100px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php
                                                if (count($location_list) > 0) {
                                                    foreach ($location_list as $key => $dt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $dt['name'] . "</td>";
                                                        echo "<td>" . ($dt['address'] != null ? $dt['address'] : '-') . "</td>";
                                                        echo "<td>" . ($dt['jumlah_karyawan'] != null ? $dt['jumlah_karyawan'] : '0') . "</td>";
                                                        echo "<td>";
                                                        echo '<form action="' . base_url('client_sgr/detail_location') . '" method="post" style="display:inline;">
                                                            <input type="hidden" name="location_id" value="' . $dt['id'] . '">
                                                            <button type="submit" style="border:none; background:none; padding:0; cursor:pointer;">
                                                                <i class="fa fa-eye"></i>
                                                            </button>
                                                        </form>';
                                                        echo "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='6' align='center'>Tidak ada data</td></tr>";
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

<script>
	function confirm_del(id){

		alertify.confirm("Apakah anda ingin menghapus distributor ini?", function (e) {
			if (e) {
				var url = '<?php echo SITE_URI. "distributor/del/";?>'+id;
				location.href=url;
			}
		});
		return false;
	}
</script>
</html>
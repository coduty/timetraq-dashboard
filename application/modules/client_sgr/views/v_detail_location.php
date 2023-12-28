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
                        <div class="button-group">
                            <a type="button" href="https://docs.google.com/spreadsheets/d/1K3RgRz6qaJO1tUBxRUSy_m1ktVx-iP7-/edit?usp=sharing&ouid=117074155973586406447&rtpof=true&sd=true" target="blank" class="btn waves-effect waves-light btn-outline-primary">Download Report</a>
                            <a type="button" data-toggle="modal" href="#myModal" class="btn waves-effect waves-light btn-outline-primary"><i class="mdi mdi-map-marker"></i>Track Absences Today</a>
                            <!--<a type="button" href="<?php echo base_url()."client/export/".$location_detail['location_id']; ?>" class="btn waves-effect waves-light btn-outline-primary">Donwload Report</a>-->
                            <!--<a type="button" href="<?=base_url(); ?>user/reset_device/<?=$location_detail['location_id']; ?>" class="btn waves-effect waves-light btn-outline-warning" onclick="return confirm('Anda yakin akan reset device user ini?')">Reset Device</a>-->
                        </div>
                        <!-- Modal -->
                        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        <h4 class="modal-title">All Absence Location Today</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div id="divInfo"><iframe src="https://www.google.com/maps/d/u/0/embed?mid=1ej2qRjvLN8Q0mJHQgPWe6khUGtWIWG4&ehbc=2E312F" width="700" height="480"></iframe></div>
                                    </div>
                                    <div class="modal-footer">
                                        <button data-dismiss="modal" class="btn btn-default" type="button">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- modal -->
                        <br>
                    </div>
                    <!-- Column -->
                    <!-- Column -->
                    <div class="col-lg-8 col-xlg-9 col-md-7">
                        <div class="card">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs profile-tab" role="tablist">
                                <li class="nav-item"> <a class="nav-link active" data-toggle="tab" href="#pinpoint" role="tab">Pin Point</a> </li>
                                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#shift" role="tab">Shift</a> </li>
                                <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#employee" role="tab">Employee</a> </li>
                            </ul>
                            <!-- Tab panes -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="pinpoint" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 150px;">Pinpoint Name</th>
                                                    <th style="width: 50px;">Location</th>
                                                    <th style="width: 70px;">Radius</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (count($pinpoint) > 0) {
                                                    foreach ($pinpoint as $ppkey => $ppdt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $ppdt['point_name'] . "</td>";
                                                        echo "<td>" . $ppdt['long']." , ".$ppdt['lat']."<br><iframe src = 'https://maps.google.com/maps?q=".$ppdt['lat'].",".$ppdt['long']."&hl=es;z=14&amp;output=embed'></iframe></td>";
                                                        echo "<td>" . $ppdt['radius'] . "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="shift" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 150px;">Shift Name</th>
                                                    <th style="width: 70px;">Time Start</th>
                                                    <th style="width: 70px;">Time End</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (count($shift) > 0) {
                                                    foreach ($shift as $shkey => $shdt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $shdt['name'] . "</td>";
                                                        echo "<td>" . $shdt['time_start']."</td>";
                                                        echo "<td>" . $shdt['time_end'] . "</td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane" id="employee" role="tabpanel">
                                    <div class="card-body">
                                        <table id="tableData" class="table color-bordered-table muted-bordered-table">
                                            <thead>
                                                <tr>
                                                    <th style="width: 150px;">Nik</th>
                                                    <th style="width: 70px;">Name</th>
                                                    <th style="width: 70px;">Email</th>
                                                    <th style="width: 70px;">Position</th>
                                                    <th style="width: 70px;">Level</th>
                                                    <th style="width: 70px;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (count($employee_list) > 0) {
                                                    foreach ($employee_list as $elkey => $eldt) {
                                                        echo "<tr>";
                                                        echo "<td>" . $eldt['nik'] . "</td>";
                                                        echo "<td>" . $eldt['fullname'] . "</td>";
                                                        echo "<td>" . $eldt['email']."</td>";
                                                        echo "<td>" . $eldt['position'] . "</td>";
                                                        echo "<td>" . $eldt['level'] . "</td>";
                                                        echo "<td><a title='Detail User' target='blank' href='".base_url()."user/detail/".$eldt['user_id']."'><i class='mdi mdi-account-card-details'></i></a></td>";
                                                        echo "</tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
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
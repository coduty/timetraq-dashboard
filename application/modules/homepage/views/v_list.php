<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("partial/v_html_header"); ?>

<body class="fix-header fix-sidebar card-no-border">
    <?php
        $bucket = rtrim(getenv('BUCKET_HOST'), '/') . '/';
        $domain = APP_URL;
        $logo = $bucket . ($domain === 'sgrpatrol.com'? 'assets/logo1.png': 'timetraq/profile/img/logo_timetraq_glow.png');
    ?>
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
                        <h3 class="text-themecolor">Homepage</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item active">Homepage</li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="row">
					<div class="card col-md-12">
						<div class="card-body">
							<div class="text-center m-t-30"> 
								<h1 class="card-title m-t-10">Welcome <?php echo "" .$this->session->userdata('logged_in')['USERNAME']; ?></h1>
								<h2 class="card-title m-t-10">Admin Page</h2>
								<h2 id="ct" class="card-title m-t-10"></h2>
								<img src="<?= $logo ?>" alt="img" width="300">
								<h4 class="card-title m-t-10"></h4>
								<h6 class="card-subtitle"></h6>
							</div>
						</div>
					</div>
				</div>
                                <div class="row">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="card-title">User Aktif</h4>
                                <h2 class="text-primary mb-0"><?php echo isset($user_active_count) ? $user_active_count : 0; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="card-title">Client Aktif</h4>
                                <h2 class="text-success mb-0"><?php echo isset($client_active_count) ? $client_active_count : 0; ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <h4 class="card-title">Total Lokasi</h4>
                                <h2 class="text-info mb-0"><?php echo isset($location_total) ? $location_total : 0; ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			<?php $this->load->view("partial/v_footer"); ?>
        </div>
    </div>
	<?php $this->load->view("partial/v_script_bottom"); ?>
</body>
<?php
	if($msg != ""){
		echo "<script type='text/javascript'>alertify.alert('".$msg."');</script>";
	}
?>

</html>
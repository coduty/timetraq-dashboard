<!doctype html>
<html lang="en" class="h-100">
<?php $this->load->view('attribute/header_html.php'); ?>

<body class="body-scroll d-flex flex-column h-100 menu-overlay" data-page="profile">
	
	<?php $this->load->view('attribute/loader.php'); ?>

    <!-- Begin page content -->
    <main class="flex-shrink-0 main has-footer">
		<?php $this->load->view('attribute/header.php'); ?>

        <!-- page content start -->
        <div class="container-fluid px-0 pt-5">
            <div class="card overflow-hidden">
                <div class="card-body p-0 h-150">
                    <div class="background">
                        <img src="<?=BASE_URL?>/assets/img/image10.jpg" alt="" style="display: none;">
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid top-70 text-center mb-4">
            <div class="avatar avatar-140 rounded-circle mx-auto shadow">
                <div class="background">
                    <img src="<?=BASE_URL?>/assets/img/user3.png" alt="">
                </div>
            </div>
        </div>

        <div class="container mb-4 text-center text-white">
            <h6 class="mb-1"><?=$user['name']?></h6>
            <p class="mb-1"><?=$user['email']?></p>
        </div>

        <!--<div class="main-container">
            <div class="container mb-4">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col">
                                        <h6 class="mb-1">KPI Score :</h6>
                                        <span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-warning material-icons vm">star</span>
										<span class="text-secondary material-icons vm">star</span>
										<span class="text-secondary material-icons vm">star</span>
										<hr>
										<div class="alert alert-warning" role="alert">
											<i class="material-icons small">warning</i> Tingkatkan absensi anda untuk mendapatkan skor lebih tinggi. Skor akan digunakan sebagai penilaian diakhir tahun untuk mendapatkan bonus.
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->

            <div class="container mb-4">
                <div class="card">
                    <div class="card-header border-bottom">
                        <h6 class="mb-0">Data Pribadi</h6>
                    </div>
                    <div class="card-body px-0 pt-0">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col align-self-center pr-0">
                                    	<p class="small text-secondary">Nama Lengkap</p>    
										<h6 class="font-weight-normal mb-1"><?=$user['name']?></h6>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col align-self-center pr-0">
                                    	<p class="small text-secondary">Email</p>    
										<h6 class="font-weight-normal mb-1"><?=$user['email']?></h6>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col align-self-center pr-0">
                                    	<p class="small text-secondary">Nomor Telpon</p>    
										<h6 class="font-weight-normal mb-1">-</h6>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col align-self-center pr-0">
                                    	<p class="small text-secondary">Alamat</p>    
										<h6 class="font-weight-normal mb-1">-</h6>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col align-self-center pr-0">
                                    	<p class="small text-secondary">Penempatan</p>    
										<h6 class="font-weight-normal mb-1">-</h6>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="card">
					<a href="<?=BASE_URL?>/login/logout" class="list-group-item list-group-item-action border-color">
						<div class="row">
							<div class="col-auto">
								<div class="avatar avatar-50 bg-danger-light text-danger rounded">
									<span class="material-icons">power_settings_new</span>
								</div>
							</div>
							<div class="col align-self-center pl-0">
								<h6 class="mb-1">Logout</h6>
								<p class="text-secondary">Logout from the application</p>
							</div>
						</div>
					</a>
                </div>
            </div>
        </div>
    </main>

    <!-- footer-->
    <?php $this->load->view('v_footer.php'); ?>

    <?php $this->load->view('attribute/footer_script.php'); ?>
    
</body>

</html>

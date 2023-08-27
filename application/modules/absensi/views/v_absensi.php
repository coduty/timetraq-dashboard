<!doctype html>
<html lang="en" class="h-100">

<?php $this->load->view('attribute/header_html.php'); ?>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
	
	<?php $this->load->view('attribute/loader.php'); ?>
    
	<!-- Begin page content -->
    <main class="flex-shrink-0 main">
        
	<?php $this->load->view('attribute/header.php'); ?>

        <!-- page content start -->

        <div class="main-container my-5">
            <div class="container">
                <div class="card">
                    <div class="card-header border-0 bg-none">
                        <div class="row">
                            <div class="col align-self-center">
                                <h4 class="mb-4">List Absensi</h4>
                            </div>
						</div>
						<div class="form-group float-label active">
							<div class="row">
								<div class="col">
									<select class="form-control">
										<option>Januari</option>
										<option>Februari</option>
										<option>Maret</option>
										<option>April</option>
										<option>Mei</option>
										<option>Juni</option>
										<option selected>Juli</option>
										<option>Agustus</option>
										<option>September</option>
										<option>Oktober</option>
										<option>November</option>
										<option>Desember</option>
									</select>
								</div>
								<div class="col">
									<select class="form-control">
										<option>2021</option>
										<option>2022</option>
										<option selected>2023</option>
										<option>2024</option>
										<option>2025</option>
										<option>2026</option>
										<option>2027</option>
										<option>2028</option>
										<option>2029</option>
										<option>2030</option>
										<option>2031</option>
										<option>2032</option>
									</select>
								</div>
							</div>
							<label class="form-control-label">Filter </label>
						</div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
							<table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Date</th>
                                        <th scope="col">Shift</th>
                                        <th scope="col">Absen</th>
                                        <th scope="col">Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th scope="row">31 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> 18:30</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">30 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-secondary badge-pill">Day off</span></p></td>
                                        <td>-</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">29 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> -</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">28 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> -<br><b>Out</b> 18:30</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">27 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> -</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">26 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> -<br><b>Out</b> 18:30</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">25 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> -</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">24 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> -<br><b>Out</b> 18:30</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">23 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> -</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">22 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> 18:30</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">21 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> 08:00<br><b>Out</b> -</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                    <tr>
                                        <th scope="row">20 Jul 2023</th>
                                        <td><p class="text-secondary"><span class="badge badge-primary badge-pill">WFO</span></p></td>
                                        <td><b>In</b> -<br><b>Out</b> 18:30</td>
										<td><button type="button" class="btn btn-primary btn-sm rounded">Detail</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- footer-->
    <?php $this->load->view('v_footer.php'); ?>

    <?php $this->load->view('attribute/footer_script.php'); ?>

</body>

</html>

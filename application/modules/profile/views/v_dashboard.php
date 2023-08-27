<!DOCTYPE html>
<html lang="en">

<?php $this->load->view('attribute/header_html.php'); ?>

<body>

    <div class="main-wrapper">

        <?php $this->load->view('attribute/header_menu.php'); ?>

        <!-- Overlay Start -->
        <div class="overlay"></div>
        <!-- Overlay End -->

 <!-- Blog Start -->
        <div class="section section-padding mt-10">
            <div class="container mt-10">
			<?php if($this->session->flashdata('succe')){ ?>
			<div class="alert alert-success alert-dismissible">
			  Terima kasih, Pengajuan anda akan segera kami proses.
			  <a href="#" style="float:right" data-dismiss="alert" aria-label="close">&times;</a>
			</div>
			<?php } ?>
			<?php if($this->session->flashdata('faile')){ ?>
			<div class="alert alert-danger">
			  Maaf ada kesalahan sistem, silahkan ulangi lagi
			  <a href="#" style="float:right" data-dismiss="alert" aria-label="close">&times;</a>
			</div>
			<?php } ?>
                <div class="row flex-row-reverse">
                    <div class="col-lg-12">
                        <!-- Blog Wrapper Start -->
                        <div class="blog-wrapper">
                            <div class="row">
								<div class="col-md-12 mb-10">
									<div class="sidebar-widget widget-information mt-6">
										<a class="btn btn-primary btn-hover-dark" href="<?=BASE_URL?>member">Back</a>
										<div class="single-team mt-0">
										<div class="team-thumb">
											<img src="<?php echo PRIME_URL; ?>images/pengajar/thumb-<?php echo $course_summary["photo_profile"];?>" alt="Author">
										</div>
									</div>
										<div class="info-list">
											<ul>
												<li><strong>Nama</strong> <span><?php echo $course_summary["nama_pengajar"]; ?></span></li>
												<li><strong>Email</strong> <span><?php echo $course_summary["email"]; ?></span></li>
												<li><strong>Jumlah Kelas Terjual</strong> <span><?php echo $course_summary["total_kelas_terjual"]; ?> Kelas</span></li>
												<?php $total_komisi_keseluruhan = $course_summary['komisi']/100*$course_summary['total_transaksi']; ?>
												<li><strong>Total Komisi</strong> <span>Rp. <?= number_format($total_komisi_keseluruhan,0,".",".") ?></span></li>
											</ul>
											<br>
											<br>
											<h4>List Summary</h4>
											<table class="table table-secondary table-responsive-md">
												<thead>
												<tr>
													<th scope="col">Kelas</th>
													<th class="no-display" scope="col">Tanggal Upload</th>
													<th style="text-align: center;" scope="col">Kelas Terjual</th>
													<th style="text-align: center;" scope="col">Total Komisi</th>
												</tr>
												</thead>
												<tbody>
												<?php 
												foreach ($course_dashboard as $course_dashboard_list) { ?>
												<tr>
													<td><?=$course_dashboard_list['nama_kelas']?></td>
													<td class="no-display" align="left"><?php $date=date_create($course_dashboard_list['created_time']); echo date_format($date,"d F Y"); ?></td>
													<td align="center"><?=number_format($course_dashboard_list['total_beli'],0,".",".") ?> Kelas</td>
													<?php $total_komisi = $course_dashboard_list['komisi']/100*$course_dashboard_list['total_komisi']; ?>
													<td align="center">Rp. <?= number_format($total_komisi,0,".",".") ?></td>
												</tr>
												<?php }?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Blog End -->
		
        <?php $this->load->view('attribute/footer.php'); ?>

    </div>

<?php $this->load->view('attribute/footer_script.php'); ?>

</body>
<script>
$('#myModal').on('shown.bs.modal', function () {
  $('#myInput').trigger('focus')
})
</script>
</html>
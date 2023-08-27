<!DOCTYPE html>
<html lang="en">

<?php $this->load->view('attribute/header_html.php'); ?>

<body>

    <div class="main-wrapper">

        <?php $this->load->view('attribute/header_menu.php'); ?>

        <!-- Overlay Start -->
        <div class="overlay"></div>
        <!-- Overlay End -->

        <!-- Courses Start -->
        <div class="section section-padding mt-10">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">

                        <!-- Courses Details Start -->
                        <div class="courses-details">

                            <div class="courses-details-images">
                                <img src="<?php echo PRIME_URL; ?>images/kelas/<?php echo $detail_kelas["gambar"];?>" alt="Courses Details">
								
                                <span class="tags"><?php echo $detail_kelas["nama_category"];?></span>
								<?php if($detail_kelas["video_teaser_url"]!=""){?>
                                <div class="courses-play">
                                    <img src="<?php echo BASE_URL; ?>images/courses/circle-shape.png" alt="Play">
                                    <a class="play video-popup" href="<?php echo $detail_kelas["video_teaser_url"];?>"><i class="flaticon-play"></i></a>
								</div>
								<?php } ?>
                            </div>
	
                            <h2 class="title"><?php echo $detail_kelas["nama_kelas"];?></h2>

                            <div class="courses-details-tab">
                            <div class="details-tab-menu">
                            <div class="courses-details-admin">
                                <div class="admin-author">
                                    <div class="author-thumb">
                                        <img src="<?php echo PRIME_URL; ?>images/pengajar/thumb-<?php echo $detail_kelas["photo_profile"];?>" alt="Author">
                                    </div>
									<div class="author-content">
										<a class="name" href="<?php echo BASE_URL; ?>pengajar/detail/<?php echo $detail_kelas["id_pengajar"]; ?>"><?php echo $detail_kelas["nama_pengajar"];?></a>
										<span class="Enroll"> <?=$jumlah_kelas?> Kelas Terdaftar</span>
									</div>
                                </div>
                                <div class="admin-rating">
                                    <span class="rating-count"><?php echo $detail_kelas["rating"];?></span>
                                    <span class="rating-star">
											<span class="rating-bar" style="width: <?php echo $detail_kelas["rating"];?>%;"></span>
                                    </span>
                                </div>
                            </div>
                            </div>
                            </div>

                            <!-- Courses Details Tab Start -->
                            <div class="courses-details-tab">
                                <!-- Details Tab Content Start -->
                                <div class="details-tab-content">
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="description">

                                            <!-- Tab Description Start -->
                                            <div class="tab-description">
                                                <div class="description-wrapper">
                                                    <h3 class="tab-title">Description:</h3>
                                                    <p><?php echo $detail_kelas["description"];?></p>
                                                </div>
                                            </div>
                                            <!-- Tab Description End -->
                                        </div>
                                    </div>
                                </div>
                                <!-- Details Tab Content End -->

                            </div>
                            <!-- Courses Details Tab End -->

                        </div>
                        <!-- Courses Details End -->

                    </div>
                    <div class="col-lg-4">
                        <!-- Courses Details Sidebar Start -->
                        <div class="sidebar">

                            <!-- Sidebar Widget Information Start -->
                            <div class="sidebar-widget widget-information">
                                <div class="info-price">
                                    <span style="text-decoration:line-through;">Rp. <?php echo number_format($detail_kelas['harga_coret'],0,".","."); ?></span>
									<?php if(!empty($voucher)){ ?>
										<h3 style="text-decoration:line-through;">Rp. <?php echo number_format($detail_kelas['harga'],0,".","."); ?></h3>
										<b>Tambahan Potongan Menjadi</b>
										<h1 style="color:#d53227;">Rp. <?php echo number_format($voucher['total_potongan'],0,".","."); ?></h1>
									<?php } else {?>
										<span class="price">Rp. <?php echo number_format($detail_kelas['harga'],0,".","."); ?></span>
									<?php }?>
                                </div>
                                <div class="info-list">
                                    <ul>
                                        <li><i class="icofont-man-in-glasses"></i> <strong>Pengajar</strong> <span><?php echo $detail_kelas["nama_pengajar"];?></span></li>
										<li><i class="icofont-check"></i> <strong>Kelas Berlaku Seumur Hidup</strong></li>
                                        <li><i class="icofont-check"></i> <strong>Diarahkan Sampai bisa</strong></li>
                                    </ul>
                                </div>
                                <div class="info-btn">
									<form method="POST" enctype="multipart/form-data" action="<?php echo base_url();?>payment" >
                                    <input type="hidden" id="id_kelas" name="id_kelas" class="form-control" value="<?php echo $detail_kelas["id_kelas"];?>">
									<?php $voucher_code = (!empty($voucher) ? $voucher['voucher_code'] : ''); ?>
                                    <input type="hidden" id="voucher_code" name="voucher_code" class="form-control" value="<?php echo $voucher_code;?>">
									<button type="submit" id="addToCartButton" href="<?php echo BASE_URL."payment/".$detail_kelas["id_kelas"];?>" class="btn btn-primary btn-hover-dark">Beli Sekarang</button>
									</form>
                                </div>
                            </div>
                            <!-- Sidebar Widget Information End -->

                            <!-- Sidebar Widget Share Start -->
                            <div class="sidebar-widget">
                                <h4 class="widget-title">Share Course:</h4>

                                <ul class="social" style="float:left;">
                                    <li><a alt="share to whatsapp" target="_blank" href="https://www.facebook.com/share.php?u=<?php echo BASE_URL."course/detail/".$detail_kelas["id_kelas"];?>"><i class="flaticon-facebook"></i></a></li>
                                    <li><a href="https://api.whatsapp.com/send?text=<?=$detail_kelas["nama_kelas"]."/n".BASE_URL."course/detail/".$detail_kelas["id_kelas"];?>"><i class="flaticon-phone-call"></i></a></li>
                                </ul>
                            </div>
                            <!-- Sidebar Widget Share End -->

                        </div>
                        <!-- Courses Details Sidebar End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Courses End -->
		
		<?php //$this->load->view('attribute/download_apps.php'); ?>
        
		<?php $this->load->view('attribute/footer.php'); ?>

    </div>

<?php $this->load->view('attribute/footer_script.php'); ?>

</body>
<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '360854645881760');
fbq('track', 'AddToCart');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=360854645881760&ev=AddToCart&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->

<!-- Meta Pixel Code -->
<script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '303823463530023');
fbq('track', 'AddToCart');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=303823463530023&ev=AddToCart&noscript=1"
/></noscript>
<!-- End Meta Pixel Code -->
</html>
<!-- Footer Start  -->
        <div class="section footer-section">

            <!-- Footer Widget Section Start -->
            <div class="footer-widget-section">

                <img class="shape-1 animation-down" src="<?php echo BASE_URL; ?>images/shape/shape-21.png" alt="Shape">

                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 order-md-1 order-lg-1">

                            <!-- Footer Widget Start -->
                            <div class="footer-widget">
                                <div class="widget-logo">
                                    <a href="#"><img src="<?php echo BASE_URL; ?>images/logo.png" alt="Logo"></a>
                                </div>

                                <div class="widget-address">
                                    <h6>PT Aplikasi Belajar Online</h6>
                                    <p>Perumahan Dukuh Zamrud. Mustika Jaya. Kota Bekasi, Jawa Barat, Indonesia.</p>
                                    <h6>Contact Us<br> WhatsApp: 0852-8356-8707 (Irel)</h6>
                                </div>

                                <ul class="widget-social">
                                    <li><a href="https://www.youtube.com/channel/UC_lmmZLFecRk_fADVzCoegQ" target="blank"><i class="flaticon-play"></i></a></li>
                                    <li><a href="https://www.instagram.com/recook.id/" target="blank"><i class="flaticon-instagram"></i></a></li>
                                </ul>
                            </div>
                            <!-- Footer Widget End -->

                        </div>
                        <div class="col-lg-6 order-md-3 order-lg-2">

                            <!-- Footer Widget Link Start -->
                            <div class="footer-widget-link">

                                <!-- Footer Widget Start -->
                                <div class="footer-widget">
                                    <h4 class="footer-widget-title">Menu</h4>

                                    <ul class="widget-link">
                                        <li><a href="<?php echo BASE_URL; ?>home">Home</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>courses">Kelas</a></li>
                                        <li><a href="<?php echo BASE_URL; ?>pengajar">Pengajar</a></li>
                                        <?php if($this->session->userdata('logged_in')) { ?>
                                            <li><a href="<?php echo BASE_URL; ?>free_courses">Kelas Gratis</a></li>
                                        <?php } ?>
                                    </ul>

                                </div>
                                <!-- Footer Widget End -->
                            </div>
                            <!-- Footer Widget Link End -->

                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Widget Section End -->
        </div>
        <!-- Footer End -->

        <!--Back To Start-->
        <a href="#" class="back-to-top">
            <i class="icofont-simple-up"></i>
        </a>
        <!--Back To End-->
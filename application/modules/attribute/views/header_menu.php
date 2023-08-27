<!-- Header Section Start -->
        <div class="header-section">

            <!-- Header Main Start -->
            <div class="header-main">
                <div class="container">

                    <!-- Header Main Start -->
                    <div class="header-main-wrapper">

                        <!-- Header Logo Start -->
                        <div class="header-logo">
                            <a href="<?php echo BASE_URL; ?>"><img src="<?php echo BASE_URL; ?>images/logo.png" alt="Logo"></a>
                        </div>
                        <!-- Header Logo End -->

                        <!-- Header Menu Start -->
                        <div class="header-menu d-none d-lg-block">
                            <ul class="nav-menu">
                                <li><a href="<?php echo BASE_URL; ?>home">Home</a></li>
                                <li><a href="<?php echo BASE_URL; ?>courses">Kelas</a></li>
                                <li><a href="<?php echo BASE_URL; ?>pengajar">Pengajar</a></li>
								<?php if($this->session->userdata('logged_in')) { ?>
                                <li><a href="<?php echo BASE_URL; ?>free_courses">Kelas Gratis</a></li>
								<?php } ?>
                            </ul>

                        </div>
                        <!-- Header Menu End -->

                        <!-- Header Sing In & Up Start -->
                        <div class="header-sign-in-up d-none d-lg-block">
                            <ul>
							<?php if(!$this->session->userdata('logged_in')) { ?>
                                <li><a class="sign-up" href="<?php echo BASE_URL; ?>login">Daftar/Login</a></li>
							<?php }else{ 
								if ($this->session->userdata('logged_in')['ADMIN']==true){ ?>
								<li><a class="sign-up" href="<?php echo BASE_URL; ?>member">Admin Area</a></li>
								<?php }else{ ?>
								<li><a class="sign-up" href="<?php echo BASE_URL; ?>member">Member Area</a></li>
							<?php } } ?>
                            </ul>
                        </div>
                        <!-- Header Sing In & Up End -->

                        <!-- Header Mobile Toggle Start -->
                        <div class="header-toggle d-lg-none">
                            <a class="menu-toggle" href="javascript:void(0)">
                                <span></span>
                                <span></span>
                                <span></span>
                            </a>
                        </div>
                        <!-- Header Mobile Toggle End -->

                    </div>
                    <!-- Header Main End -->

                </div>
            </div>
            <!-- Header Main End -->

        </div>
        <!-- Header Section End -->

        <!-- Mobile Menu Start -->
        <div class="mobile-menu">

            <!-- Menu Close Start -->
            <a class="menu-close" href="javascript:void(0)">
                <i class="icofont-close-line"></i>
            </a>
            <!-- Menu Close End -->

            <!-- Mobile Sing In & Up Start -->
            <div class="mobile-sign-in-up">
                <ul>
				<?php if(!$this->session->userdata('logged_in')) { ?>
                    <li><a class="sign-in" href="<?php echo BASE_URL; ?>login">Login</a></li>
                    <li><a class="sign-up" href="<?php echo BASE_URL; ?>register">Daftar</a></li>
				<?php }else{ 
					if ($this->session->userdata('logged_in')['ADMIN']==true){ ?>
					<li><a class="sign-in" href="<?php echo BASE_URL; ?>member">Admin Area</a></li>
					<?php }else{ ?>
					<li><a class="sign-in" href="<?php echo BASE_URL; ?>member">Member Area</a></li>
				<?php } } ?>
                </ul>
            </div>
            <!-- Mobile Sing In & Up End -->

            <!-- Mobile Menu Start -->
            <div class="mobile-menu-items">
                <ul class="nav-menu">
                    <li><a href="<?php echo BASE_URL; ?>home">Home</a></li>
					<li><a href="<?php echo BASE_URL; ?>courses">Kelas</a></li>
					<li><a href="<?php echo BASE_URL; ?>pengajar">Pengajar</a></li>
					<?php if($this->session->userdata('logged_in')) { ?>
					<li><a href="<?php echo BASE_URL; ?>free_courses">Kelas Gratis</a></li>
					<?php } ?>
                </ul>
            </div>
            <!-- Mobile Menu End -->
            <div class="mobile-social">
                <ul class="social">
                    <li><a href="https://www.youtube.com/channel/UC_lmmZLFecRk_fADVzCoegQ"><i class="flaticon-play"></i></a></li>
                    <li><a href="https://www.instagram.com/recook.id/"><i class="flaticon-instagram"></i></a></li>
                </ul>
            </div>
            <!-- Mobile Menu End -->

        </div>
        <!-- Mobile Menu End -->
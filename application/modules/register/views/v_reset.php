<!doctype html>
<html lang="en" class="h-100">

<?php $this->load->view('attribute/header_html.php'); ?>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <?php $this->load->view('attribute/loader.php'); ?>

    <!-- Begin page content -->
    <main class="flex-shrink-0 main has-footer">
    <form action="<?=BASE_URL?>/register/submit_reset" method="post">
        <div class="container h-100 text-white">
            <div class="row h-100">
                <div class="col-12 align-self-center mb-4">
                    <div class="row justify-content-center">
                        <div class="mb-5">
                            <img class="mb-2" src="<?=BASE_URL?>/assets/img/logo1.png" height="100px" alt="">
                            <h2 class="font-weight-normal text-center">Reset Password</h2>
                        </div>
                        <div class="col-11 col-sm-7 col-md-6 col-lg-5 col-xl-4">
                            <div class="form-group float-label active">
                                <input type="email" class="form-control text-white" value="<?=$user['email'];?>" disabled>
                                <input type="hidden" value="<?=$user['email'];?>" name="email">
                                <input type="hidden" value="<?=$user['activation_code'];?>" name="code">
                                <label class="form-control-label text-white">Email</label>
                            </div>
                            <hr>
                            <div class="form-group float-label active">
                                <input type="password" class="form-control text-white" value="" required oninvalid="this.setCustomValidity('Password harus diisi')" name="password">
                                <label class="form-control-label text-white">Password</label>
                            </div>
                            <div class="form-group float-label active">
                                <input type="password" class="form-control text-white" value="" required oninvalid="this.setCustomValidity('Ulangi password')" name="cpassword">
                                <label class="form-control-label text-white">Ulangi Password</label>
                            </div>
                            <?php $message = $this->session->flashdata('failed');
                                if (isset($message)) {
                                    echo '<div class="alert alert-danger">' . $message . '</div>';
                                    $this->session->unset_userdata('failed');
                                    $this->session->unset_userdata('email');
                                }
                            ?>
                            <div class="alert alert-warning" role="alert">
                                <i class="material-icons small">warning</i> Password minimal 8 karakter dan terdiri dari huruf dan angka.
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </main>

    <!-- footer-->
    <div class="footer no-bg-shadow py-3">
        <div class="row justify-content-center">
            <div class="col">
                <button class="btn btn-default rounded btn-block">Reset</button>
            </div>
        </div>
    </div>
</form>

    <?php $this->load->view('attribute/footer_script.php'); ?>
</body>

</html>

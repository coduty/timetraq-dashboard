<!doctype html>
<html lang="en" class="h-100">

<?php $this->load->view('attribute/header_html.php'); ?>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
    <?php $this->load->view('attribute/loader.php'); ?>

    <!-- Begin page content -->
    <main class="flex-shrink-0 main has-footer">
    <form action="<?=BASE_URL?>/register/submit" method="post">
        <div class="container h-100 text-white">
            <div class="row h-100">
                <div class="col-12 align-self-center mb-4">
                    <div class="row justify-content-center">
                        <div class="mb-5">
                            <img class="mb-2" src="<?=BASE_URL?>/assets/img/logo1.png" height="100px" alt="">
                            <h2 class="font-weight-normal text-center">Register Page</h2>
                        </div>
                        <div class="col-11 col-sm-7 col-md-6 col-lg-5 col-xl-4">
                            <div class="form-group float-label active">
                                <input type="email" class="form-control text-white" value="<?=$this->session->flashdata('email');?>" required oninvalid="this.setCustomValidity('Email harus diisi')" name="email">
                                <label class="form-control-label text-white">Email</label>
                            </div>
                            <?php $message = $this->session->flashdata('failed');
                                if (isset($message)) {
                                    echo '<div class="alert alert-danger">' . $message . '</div>';
                                    $this->session->unset_userdata('failed');
                                    $this->session->unset_userdata('email');
                                }
                            ?>
                            <div class="alert alert-warning" role="alert">
                                <i class="material-icons small">warning</i> Masukan email anda. Email harus sama dengan yang terdaftar di Talenta.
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
                <button class="btn btn-default rounded btn-block">Register</button>
            </div>
        </div>
    </div>
</form>

    <?php $this->load->view('attribute/footer_script.php'); ?>
    
</body>

</html>

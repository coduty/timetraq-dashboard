<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("partial/v_html_header"); ?>

<body class="fix-header fix-sidebar card-no-border">
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
        </svg>
    </div>
    <div id="main-wrapper">
        <?php $this->load->view("partial/v_header", $user_profile); ?>
        <?php $this->load->view("partial/v_sidebar"); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor">Account</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>account">Account</a></li>
                            <li class="breadcrumb-item active"><?php if (isset($data['account_id'])) {
                                                                    echo "Edit";
                                                                } else {
                                                                    echo "Add";
                                                                } ?></li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card card-outline-info">
                            <div class="card-header">
                                <h4 class="m-b-0 text-white"><?php if (isset($data['account_id'])) {
                                                                    echo "Update";
                                                                } else {
                                                                    echo "Create";
                                                                } ?> Account</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>account/save">
                                    <?php
                                    $err_name = (form_error('name') ? 'has-danger' : '');
                                    $err_pic_email = (form_error('pic_email') ? 'has-danger' : '');
                                    $err_pic_name = (form_error('pic_name') ? 'has-danger' : '');
                                    $err_domain = (form_error('domain') ? 'has-danger' : '');  
                                    $err_alias = (form_error('alias') ? 'has-danger' : '');
                                    $err_color_identity = (form_error('color_identity') ? 'has-danger' : '');
                                    $err_logo = (form_error('logo') ? 'has-danger' : '');
                                    $err_expired = (form_error('expired') ? 'has-danger' : '');
                                    $err_address = (form_error('address') ? 'has-danger' : '');
                                    $err_phone_number = (form_error('phone_number') ? 'has-danger' : '');

                                    ?>
                                    <div name="frmview" class="form-body">
                                        <h4>Account Information</h4>
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_name; ?>">
                                                    <?php $name = (set_value('name') ? set_value('name') : (isset($data['name']) ? $data['name'] : '')); ?>
                                                    <label class="control-label">Account Name</label>
                                                    <input type="text" id="name" name="name" class="form-control" placeholder="Isi dengan nama account" value="<?php echo $name; ?>" <?php if (isset($data['account_id'])) {echo "readonly";} ?>>
                                                    <?php echo form_error('name'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_domain; ?>">
                                                    <?php $domain = (set_value('domain') ? set_value('domain') : (isset($data['domain']) ? $data['domain'] : '')); ?>
                                                    <label class="control-label">Domain</label>
                                                    <input type="domain" id="domain" name="domain" class="form-control" placeholder="Isi dengan domain" value="<?php echo $domain; ?>">
                                                    <?php echo form_error('domain'); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_expired; ?>">
                                                    <?php $expired = (set_value('expired') ? set_value('expired') : (isset($data['expired']) ? $data['expired'] : '')); ?>
                                                    <label class="control-label">Expired Date</label>
                                                    <input type="date" id="expired" name="expired" class="form-control" placeholder="Isi dengan tanggal expired" value="<?php echo $expired; ?>">
                                                    <?php echo form_error('expired'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_alias; ?>">
                                                    <?php $alias = (set_value('alias') ? set_value('alias') : (isset($data['alias']) ? $data['alias'] : '')); ?>
                                                    <label class="control-label">Nama Alias</label>
                                                    <input type="alias" id="alias" name="alias" class="form-control" placeholder="Isi dengan alias" value="<?php echo $alias; ?>">
                                                    <?php echo form_error('alias'); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_color_identity; ?>">
                                                    <?php $color_identity = (set_value('color_identity') ? set_value('color_identity') : (isset($data['color_identity']) ? $data['color_identity'] : '')); ?>
                                                    <label class="control-label">Color Identity</label>
                                                    <input type="color" id="color_identity" name="color_identity" class="form-control" value="<?php echo $color_identity ? $color_identity : '#000000'; ?>">
                                                    <?php echo form_error('color_identity'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_logo; ?>">
                                                    <?php $logo = (set_value('logo') ? set_value('logo') : (isset($data['logo']) ? $data['logo'] : '')); ?>
                                                    <label class="control-label">Logo</label>
                                                    <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                                                    <?php if (!empty($logo)) : ?>
                                                        <div style="margin-top:10px;">
                                                            <img src="<?php echo base_url('uploads/logo/' . $logo); ?>" alt="Logo" style="max-height:60px;">
                                                        </div>
                                                    <?php endif; ?>
                                                    <?php echo form_error('logo'); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <h4>PIC Information</h4>
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_name; ?>">
                                                    <?php $pic_name = (set_value('pic_name') ? set_value('pic_name') : (isset($data['pic_name']) ? $data['pic_name'] : '')); ?>
                                                    <label class="control-label">Account Name</label>
                                                    <input type="text" id="pic_name" name="pic_name" class="form-control" placeholder="Isi dengan Nama PIC" value="<?php echo $pic_name; ?>" <?php if (isset($data['account_id'])) {echo "readonly";} ?>>
                                                    <?php echo form_error('pic_name'); ?>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_pic_email; ?>">
                                                    <?php $pic_email = (set_value('pic_email') ? set_value('pic_email') : (isset($data['pic_email']) ? $data['pic_email'] : '')); ?>
                                                    <label class="control-label">Email</label>
                                                    <input type="pic_email" id="pic_email" name="pic_email" class="form-control" placeholder="Isi dengan Email PIC" value="<?php echo $pic_email; ?>">
                                                    <?php echo form_error('pic_email'); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_phone_number; ?>">
                                                    <?php $phone_number = (set_value('phone_number') ? set_value('phone_number') : (isset($data['phone_number']) ? $data['phone_number'] : '')); ?>
                                                    <label class="control-label">Phone Number</label>
                                                    <input type="phone_number" id="phone_number" name="phone_number" class="form-control" placeholder="Isi dengan Nomor Telpon PIC " value="<?php echo $phone_number; ?>">
                                                    <?php echo form_error('phone_number'); ?>
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
                                        <button type="button" class="btn btn-inverse" onClick="location.href='<?php echo base_url() . "account"; ?>'">Cancel</button>
                                    </div>
                                    <?php
                                    if (isset($data['account_id'])) {
                                    ?>
                                        <input type="hidden" name="account_id" value="<?php echo $data["account_id"]; ?>">
                                    <?php
                                    }
                                    ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Row -->
            </div>
            <footer class="footer"> © <?= date('Y') ?> SGR Patrol Admin </footer>
        </div>
    </div>
    <?php $this->load->view("partial/v_script_bottom"); ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/html5-editor/bootstrap-wysihtml5.css" />
    <!-- wysuhtml5 Plugin JavaScript -->
    <script src="<?php echo base_url(); ?>plugins/html5-editor/wysihtml5-0.3.0.js"></script>
    <script src="<?php echo base_url(); ?>plugins/html5-editor/bootstrap-wysihtml5.js"></script>
    <script>
        $(document).ready(function() {
            $('.textarea_editor').wysihtml5();
        });
    </script>
</body>

</html>
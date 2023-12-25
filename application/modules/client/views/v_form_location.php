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
                        <h3 class="text-themecolor">Client</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url()."client/detail/".$data_client['id']; ?>"><?=$data_client['name']?></a></li>
                            <li class="breadcrumb-item active"><?php if (isset($data['id'])) {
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
                                <h4 class="m-b-0 text-white"><?php if (isset($data['id'])) {
                                                                    echo "Update";
                                                                } else {
                                                                    echo "Create";
                                                                } ?> Location</h4>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>client/save_location">
                                    <?php
                                    $err_name = (form_error('name') ? 'has-danger' : '');
                                    $err_address = (form_error('address') ? 'has-danger' : '');
                                    ?>
                                    <div name="frmview" class="form-body">
                                        <div class="row p-t-20">
                                            <div class="col-md-6">
                                                <div class="form-group <?php echo $err_name; ?>">
                                                    <?php $name = (set_value('name') ? set_value('name') : (isset($data['name']) ? $data['name'] : '')); ?>
                                                    <label class="control-label">Location Name</label>
                                                    <input type="text" id="name" name="name" class="form-control" placeholder="Isi dengan nama lokasi" value="<?php echo $name; ?>" <?php if (isset($data['location_id'])) {echo "readonly";} ?>>
                                                    <?php echo form_error('name'); ?>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group <?php echo $err_address; ?>">
                                                    <?php $address = (set_value('address') ? set_value('address') : (isset($data['address']) ? $data['address'] : '')); ?>
                                                    <label class="control-label">Address</label>
                                                    <textarea class="form-control" id="address" name="address" rows="5" placeholder="Isi alamat lokasi"><?php echo $address; ?></textarea>
                                                    <?php echo form_error('address'); ?>
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <!--/row-->
                                        <hr>
                                        <h3>Pinpoint Lokasi</h3>
                                        <hr>
                                        <h4>Lokasi 1</h4>
                                        <div class="row p-t-20">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">Pinpoint Name</label>
                                                    <input type="text" id="pinpoint_name1" name="pinpoint_name1" class="form-control" placeholder="Isi dengan nama pinpoint" value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label class="control-label">Radius</label>
                                                    <input type="number" id="radius1" name="radius1" class="form-control" placeholder="Isi dengan radius" value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label class="control-label">Code Location</label>
                                                    <input type="text" id="code1" name="code1" class="form-control" placeholder="Isi dengan longitude latitude" value="">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <hr>
                                        <h4>Lokasi 2</h4>
                                        <div class="row p-t-20">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">Pinpoint Name</label>
                                                    <input type="text" id="pinpoint_name2" name="pinpoint_name2" class="form-control" placeholder="Isi dengan nama pinpoint" value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label class="control-label">Radius</label>
                                                    <input type="number" id="radis2" name="radius2" class="form-control" placeholder="Isi dengan radius" value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label class="control-label">Code Location</label>
                                                    <input type="text" id="code2" name="code2" class="form-control" placeholder="Isi dengan longitude latitude" value="">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                        <hr>
                                        <h4>Lokasi 3</h4>
                                        <div class="row p-t-20">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="control-label">Pinpoint Name</label>
                                                    <input type="text" id="pinpoint_name3" name="pinpoint_name3" class="form-control" placeholder="Isi dengan nama pinpoint" value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label class="control-label">Radius</label>
                                                    <input type="number" id="radius3" name="radius3" class="form-control" placeholder="Isi dengan radius" value="">
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="form-group">
                                                    <label class="control-label">Code Location</label>
                                                    <input type="text" id="code3" name="code3" class="form-control" placeholder="Isi dengan longitude latitude" value="">
                                                </div>
                                            </div>
                                            <!--/span-->
                                        </div>
                                    </div>
                                    <div class="form-actions">
                                        <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
                                        <button type="button" class="btn btn-inverse" onClick="location.href='<?php echo base_url().'client/detail/'.$data_client['id']; ?>'">Cancel</button>
                                    </div>
                                    <input type="hidden" name="client_id" value="<?php echo $data_client['id']; ?>">
                                    <?php
                                    if (isset($data['id'])) {
                                    ?>
                                        <input type="hidden" name="location_id" value="<?php echo $data["id"]; ?>">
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
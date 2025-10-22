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
                        <h3 class="text-themecolor">User</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>user">User</a></li>
                            <li class="breadcrumb-item active"><?php if (isset($data['user_id'])) {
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
                                <h4 class="m-b-0 text-white"><?php if (isset($data['user_id'])) {
                                                                    echo "Update";
                                                                } else {
                                                                    echo "Create";
                                                                } ?> User</h4>
                            </div>
                            <div class="card-body">
                                <?php $old = $this->session->flashdata('old_input') ?? []; ?>
                                <form method="POST" enctype="multipart/form-data" action="<?php echo base_url(); ?>user/save_new_emp">
                                    <h3 class="box-title m-t-40">Employee Information</h3>
                                    <hr>

                                    <div class="row">
                                        <!-- Nama -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Nama</label>
                                                <input required type="text" id="name" name="name" class="form-control"
                                                    placeholder="Isi dengan nama lengkap"
                                                    value="<?php echo set_value('name', isset($data['name']) ? $data['name'] : ''); ?>">
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Email</label>
                                                <input required type="email" id="email" name="email" class="form-control"
                                                    placeholder="Isi dengan email"
                                                    value="<?php echo set_value('email', isset($data['email']) ? $data['email'] : ''); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- NIK -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">NIK</label>
                                                <input required type="text" id="nik" name="nik" class="form-control"
                                                    placeholder="Isi dengan NIK"
                                                    value="<?php echo set_value('nik', isset($data['nik']) ? $data['nik'] : ''); ?>">
                                            </div>
                                        </div>

                                        <!-- Status Pernikahan -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Status Pernikahan</label>
                                                <select required id="marital_status" name="marital_status" class="form-control">
                                                    <option value="">Pilih status...</option>
                                                    <option value="single" <?= set_select('marital_status', 'single', (isset($data['marital_status']) && $data['marital_status'] == 'single')); ?>>Single</option>
                                                    <option value="menikah" <?= set_select('marital_status', 'menikah', (isset($data['marital_status']) && $data['marital_status'] == 'menikah')); ?>>Menikah</option>
                                                    <option value="janda/duda" <?= set_select('marital_status', 'janda/duda', (isset($data['marital_status']) && $data['marital_status'] == 'janda/duda')); ?>>Janda/Duda</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Agama -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Agama</label>
                                                <select required id="religion" name="religion" class="form-control">
                                                    <option value="">Pilih agama...</option>
                                                    <option value="Islam" <?= set_select('religion', 'Islam', (isset($data['religion']) && $data['religion'] == 'Islam')); ?>>Islam</option>
                                                    <option value="Katolik" <?= set_select('religion', 'Katolik', (isset($data['religion']) && $data['religion'] == 'Katolik')); ?>>Katolik</option>
                                                    <option value="Protestan" <?= set_select('religion', 'Protestan', (isset($data['religion']) && $data['religion'] == 'Protestan')); ?>>Protestan</option>
                                                    <option value="Hindu" <?= set_select('religion', 'Hindu', (isset($data['religion']) && $data['religion'] == 'Hindu')); ?>>Hindu</option>
                                                    <option value="Budha" <?= set_select('religion', 'Budha', (isset($data['religion']) && $data['religion'] == 'Budha')); ?>>Budha</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Jenis Kelamin -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Jenis Kelamin</label>
                                                <select required id="gender" name="gender" class="form-control">
                                                    <option value="">Pilih jenis kelamin...</option>
                                                    <option value="laki-laki" <?= set_select('gender', 'laki-laki', (isset($data['gender']) && $data['gender'] == 'laki-laki')); ?>>Laki-laki</option>
                                                    <option value="perempuan" <?= set_select('gender', 'perempuan', (isset($data['gender']) && $data['gender'] == 'perempuan')); ?>>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Tanggal Bergabung -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Tanggal Bergabung</label>
                                                <input required type="date" id="join_date" name="join_date" class="form-control"
                                                    value="<?php echo set_value('join_date', isset($data['join_date']) ? $data['join_date'] : ''); ?>">
                                            </div>
                                        </div>

                                        <!-- Tanggal Kontrak -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Tanggal Kontrak</label>
                                                <input required type="date" id="sign_date" name="sign_date" class="form-control"
                                                    value="<?php echo set_value('sign_date', isset($data['sign_date']) ? $data['sign_date'] : ''); ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Status Karyawan -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Status Karyawan</label>
                                                <select required id="employee_status" name="employee_status" class="form-control select2">
                                                    <option value="">Pilih status...</option>
                                                    <option value="probation" <?= set_select('employee_status', 'probation', (isset($data['employee_status']) && $data['employee_status'] == 'probation')); ?>>Probation</option>
                                                    <option value="contract" <?= set_select('employee_status', 'contract', (isset($data['employee_status']) && $data['employee_status'] == 'contract')); ?>>Contract</option>
                                                    <option value="permanent" <?= set_select('employee_status', 'permanent', (isset($data['employee_status']) && $data['employee_status'] == 'permanent')); ?>>Permanent</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Lokasi Penempatan -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Lokasi Penempatan</label>
                                                <select required id="location_id" name="location_id" class="form-control select2">
                                                    <option value="">Pilih lokasi...</option>
                                                    <?php foreach ($location_list as $loc) { ?>
                                                        <option value="<?= $loc['location_id']; ?>" <?= set_select('location_id', $loc['location_id'], (isset($data['location_id']) && $data['location_id'] == $loc['location_id'])); ?>>
                                                            <?= $loc['location_name']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Posisi Pekerjaan -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Posisi Pekerjaan</label>
                                                <select required id="job_position_id" name="job_position_id" class="form-control select2">
                                                    <option value="">Pilih posisi...</option>
                                                    <?php foreach ($job_position_list as $pos) { ?>
                                                        <option value="<?= $pos['id']; ?>" <?= (isset($data['job_position']) && $data['job_position'] == $pos['id']) ? 'selected' : ''; ?>>
                                                            <?= $pos['name']; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- Level Pekerjaan -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label">Level Pekerjaan</label>
                                                <select required id="job_level_id" name="job_level_id" class="form-control select2">
                                                <option value="">Pilih level...</option>
                                                <?php foreach ($job_level_list as $lvl) { ?>
                                                    <option value="<?= $lvl['id']; ?>" <?= (isset($data['job_level']) && $data['job_level'] == $lvl['id']) ? 'selected' : ''; ?>>
                                                    <?= $lvl['name']; ?>
                                                    </option>
                                                <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-actions">
                                        <button type="submit" name="btnSubmit" id="btnSubmit" value="save" class="btn btn-success">
                                            <i class="fa fa-check"></i> Save
                                        </button>
                                        <button type="button" class="btn btn-inverse" onClick="location.href='<?php echo base_url() . "user"; ?>'">Cancel</button>
                                    </div>

                                    <?php if (isset($data['user_id'])) { ?>
                                        <input type="hidden" name="user_id" value="<?php echo $data["user_id"]; ?>">
                                    <?php } ?>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Row -->
            </div>
            <footer class="footer"> © <?= date('Y') ?> Recook Admin </footer>
        </div>
    </div>
    <?php $this->load->view("partial/v_script_bottom"); ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>plugins/html5-editor/bootstrap-wysihtml5.css" />
    <!-- wysuhtml5 Plugin JavaScript -->
    <script src="<?php echo base_url(); ?>plugins/html5-editor/wysihtml5-0.3.0.js"></script>
    <script src="<?php echo base_url(); ?>plugins/html5-editor/bootstrap-wysihtml5.js"></script>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jQuery (wajib sebelum select2) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {

            $('.textarea_editor').wysihtml5();


        });
    </script>
    <script>
        $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Pilih level...",
            allowClear: true,
            width: '100%' // biar tetap rapi full width
        });
        });
    </script>
</body>

</html>
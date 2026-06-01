<!DOCTYPE html>
<html lang="id">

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

                <!-- Breadcrumb -->
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor">Profil Karyawan</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>homepage">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>user">User</a></li>
                            <li class="breadcrumb-item active"><?= $data['name'] ?></li>
                        </ol>
                    </div>
                </div>

                <!-- Flash messages -->
                <?php $msg = $this->session->flashdata('success'); if ($msg): ?>
                    <div class="alert alert-success alert-dismissible">
                        <i class="mdi mdi-check"></i> <?= $msg ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php $this->session->unset_userdata('success'); endif; ?>
                <?php $msg = $this->session->flashdata('failed'); if ($msg): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <i class="mdi mdi-alert"></i> <?= $msg ?>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                <?php $this->session->unset_userdata('failed'); endif; ?>

                <!-- ===================== PROFILE CARD ===================== -->
                <div class="card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-3 col-sm-12 text-center p-20">
                                <img src="<?php echo base_url(); ?>assets/user.png" class="img-circle" width="80" />
                                <h4 class="card-title m-t-10"><?= $data['name'] ?></h4>
                                <h6 class="text-muted"><?= $data['email'] ?></h6>
                                <h6 class="text-muted"><?= $data['employee_id'] ?></h6>
                                <div class="m-t-5">
                                    <?php if (!empty($data['resign_date'])): ?>
                                        <?php if (!empty($data['is_blacklisted'])): ?>
                                            <span class="label label-danger">Blacklist</span>
                                        <?php else: ?>
                                            <span class="label label-warning">Resign</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="label label-success">Aktif</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-9 p-20">
                                <div class="row">
                                    <div class="col-md-4">
                                        <small class="text-muted">Telepon</small>
                                        <p><?= !empty($data['phone_number']['no_hp']) ? $data['phone_number']['no_hp'] : '-' ?></p>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Alamat</small>
                                        <p><?= !empty($data['address']['alamat_ktp']) ? $data['address']['alamat_ktp'] : '-' ?></p>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Tanggal bergabung</small>
                                        <p><?= !empty($data['join_date']) ? date_format(date_create($data['join_date']), 'd F Y') : '-' ?></p>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Device ID</small>
                                        <p><code><?= !empty($data['device_id']) ? $data['device_id'] : '-' ?></code></p>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted">Posisi</small>
                                        <p><?= !empty($data['position']) ? $data['position'] : '-' ?></p>
                                    </div>
                                    <?php if (!empty($data['resign_date'])): ?>
                                    <div class="col-md-4">
                                        <small class="text-muted">Tanggal resign</small>
                                        <p><?= date_format(date_create($data['resign_date']), 'd F Y') ?></p>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (!empty($data['is_blacklisted']) && !empty($data['blacklist_reason'])): ?>
                                    <div class="col-md-12">
                                        <small class="text-muted text-danger"><i class="fa fa-ban"></i> Alasan blacklist</small>
                                        <p class="text-danger"><?= $data['blacklist_reason'] ?></p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===================== RIWAYAT ID KARYAWAN ===================== -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="fa fa-history"></i> Riwayat ID Karyawan
                            <small class="text-muted">(satu email dapat memiliki lebih dari satu ID karyawan)</small>
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ID Karyawan</th>
                                        <th>Posisi</th>
                                        <th>Status</th>
                                        <th>Tanggal Bergabung</th>
                                        <th>Tanggal Resign</th>
                                        <th>Blacklist</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($employee_history)): ?>
                                        <?php foreach ($employee_history as $hist): ?>
                                        <tr class="<?= empty($hist['resign_date']) ? 'table-success' : '' ?>">
                                            <td><code><?= $hist['employee_id'] ?></code></td>
                                            <td><?= $hist['position'] ?></td>
                                            <td>
                                                <?php if (!empty($hist['is_blacklisted'])): ?>
                                                    <span class="label label-danger">Blacklist</span>
                                                <?php elseif (!empty($hist['resign_date'])): ?>
                                                    <span class="label label-warning">Resign</span>
                                                <?php else: ?>
                                                    <span class="label label-success">Aktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= !empty($hist['join_date']) ? date_format(date_create($hist['join_date']), 'd M Y') : '-' ?></td>
                                            <td><?= !empty($hist['resign_date']) ? date_format(date_create($hist['resign_date']), 'd M Y') : '—' ?></td>
                                            <td class="text-danger" style="font-size:12px;">
                                                <?= !empty($hist['blacklist_reason']) ? $hist['blacklist_reason'] : '—' ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center text-muted">Tidak ada riwayat</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ===================== ACTION BUTTONS ===================== -->
                <div class="button-group m-b-20">
                    <?php if ($user_profile['USER_GROUP_ID'] != 2): ?>
                        <a href="<?= base_url(); ?>user/reset/<?= $data['user_id'] . '/' . $data['id'] ?>"
                           class="btn waves-effect waves-light btn-outline-warning"
                           onclick="return confirm('Anda yakin akan reset device user ini?')">
                            <i class="fa fa-mobile"></i> Reset Device
                        </a>
                        <?php if (empty($data['resign_date'])): ?>
                            <button type="button" class="btn waves-effect waves-light btn-outline-danger"
                                    data-toggle="modal" data-target="#modalSetResign">
                                <i class="fa fa-user-times"></i> Set Resign
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url(); ?>user/reactivate/<?= $data['employee_id'] . '/' . $data['id'] ?>"
                               onclick="return confirm('Anda yakin akan mengaktifkan kembali karyawan ini?');"
                               class="btn waves-effect waves-light btn-outline-primary">
                                <i class="fa fa-user-check"></i> Set Aktif
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <button type="button" class="btn waves-effect waves-light btn-outline-primary"
                            data-toggle="modal" data-target="#modalDownloadLaporan">
                        <i class="fa fa-download"></i> Download Laporan
                    </button>
                </div>

                <!-- ===================== TABS ===================== -->
                <div class="card">
                    <ul class="nav nav-tabs profile-tab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#tab-profile" role="tab">Info Personal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-pekerjaan" role="tab">Info Pekerjaan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-kontak" role="tab">Kontak Keluarga</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-payroll" role="tab">Info Payroll</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-dokumen" role="tab">
                                Dokumen
                                <span class="badge badge-primary badge-pill m-l-5" id="doc-count-badge">
                                    <?= !empty($documents) ? count($documents) : 0 ?>
                                </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-absensi" role="tab">Absensi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tab-performa" role="tab">Performance</a>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!-- ===== TAB: INFO PERSONAL ===== -->
                        <div class="tab-pane active" id="tab-profile" role="tabpanel">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data"
                                      action="<?php echo base_url(); ?>user/save"
                                      class="form-horizontal form-material">
                                    <input type="hidden" name="user_id" value="<?= $data['user_id'] ?>">
                                    <input type="hidden" name="emp_id" value="<?= $data['id'] ?>">

                                    <h6 class="card-subtitle m-b-20 text-muted">Data Diri</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nama</label>
                                                <input name="nama" type="text" class="form-control"
                                                       value="<?= !empty($data['name']) ? $data['name'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input name="email" type="text" class="form-control"
                                                       value="<?= !empty($data['email']) ? $data['email'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nomor Handphone</label>
                                                <input name="no_hp" type="text" class="form-control"
                                                       value="<?= !empty($data['phone_number']['no_hp']) ? $data['phone_number']['no_hp'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Telepon Rumah</label>
                                                <input name="home_phone" type="text" class="form-control"
                                                       value="<?= !empty($data['phone_number']['telp_rumah']) ? $data['phone_number']['telp_rumah'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tempat Lahir</label>
                                                <input name="tempat_lahir" type="text" class="form-control"
                                                       value="<?= !empty($data['birthplace']) ? $data['birthplace'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tanggal Lahir</label>
                                                <input name="tanggal_lahir" type="date" class="form-control"
                                                       value="<?= !empty($data['birthdate']) ? date_format(date_create($data['birthdate']), 'Y-m-d') : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Jenis Kelamin</label>
                                                <select name="gender" class="form-control">
                                                    <option value="laki-laki" <?= ($data['gender'] == 'laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                                                    <option value="perempuan" <?= ($data['gender'] == 'perempuan') ? 'selected' : '' ?>>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Status Pernikahan</label>
                                                <select name="marital_status" class="form-control">
                                                    <option value="single"      <?= ($data['marital_status'] == 'single')      ? 'selected' : '' ?>>Single</option>
                                                    <option value="menikah"     <?= ($data['marital_status'] == 'menikah')     ? 'selected' : '' ?>>Menikah</option>
                                                    <option value="janda/duda"  <?= ($data['marital_status'] == 'janda/duda')  ? 'selected' : '' ?>>Janda/Duda</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Golongan Darah</label>
                                                <select name="blood_type" class="form-control">
                                                    <?php foreach (['A','B','O','AB'] as $bt): ?>
                                                        <option value="<?= $bt ?>" <?= ($data['blood_type'] == $bt) ? 'selected' : '' ?>><?= $bt ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Agama</label>
                                                <select name="religion" class="form-control">
                                                    <?php foreach (['Islam','Katolik','Protestan','Hindu','Budha'] as $ag): ?>
                                                        <option value="<?= $ag ?>" <?= ($data['religion'] == $ag) ? 'selected' : '' ?>><?= $ag ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <h6 class="card-subtitle m-b-20 m-t-20 text-muted">Alamat &amp; Dokumen</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Alamat Sesuai KTP</label>
                                                <input name="alamat_ktp" type="text" class="form-control"
                                                       value="<?= !empty($data['address']['alamat_ktp']) ? $data['address']['alamat_ktp'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Alamat Domisili</label>
                                                <input name="alamat_dom" type="text" class="form-control"
                                                       value="<?= !empty($data['address']['alamat_domisili']) ? $data['address']['alamat_domisili'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nomor KTP</label>
                                                <input name="ktp" type="text" class="form-control" disabled
                                                       value="<?= !empty($data['document']['ktp']) ? $data['document']['ktp'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nomor KK</label>
                                                <input name="kk" type="text" class="form-control" disabled
                                                       value="<?= !empty($data['document']['kk']) ? $data['document']['kk'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>NPWP</label>
                                                <input name="npwp" type="text" class="form-control" disabled
                                                       value="<?= !empty($data['document']['npwp']) ? $data['document']['npwp'] : '' ?>">
                                            </div>
                                        </div>
                                    </div>

                                    <?php if ($this->session->userdata('logged_in')['USER_GROUP_ID'] != 2): ?>
                                        <button type="submit"
                                                onclick="return confirm('Anda yakin akan mengupdate data pegawai ini?');"
                                                class="btn btn-success">
                                            <i class="fa fa-check"></i> Update Info Personal
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>

                        <!-- ===== TAB: INFO PEKERJAAN ===== -->
                        <div class="tab-pane" id="tab-pekerjaan" role="tabpanel">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data"
                                      action="<?php echo base_url(); ?>user/save_work"
                                      class="form-horizontal form-material">
                                    <input type="hidden" name="employee_id" value="<?= $data['id'] ?>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>ID Karyawan</label>
                                                <input name="emp_id" type="text" class="form-control"
                                                       value="<?= $data['employee_id'] ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Posisi Pekerjaan</label>
                                                <select name="job_position_id" class="form-control">
                                                    <?php foreach ($posisi as $p): ?>
                                                        <option value="<?= $p['id'] ?>" <?= ($data['position'] == $p['name']) ? 'selected' : '' ?>>
                                                            <?= $p['name'] ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Level Pekerjaan</label>
                                                <select name="job_level_id" class="form-control" disabled>
                                                    <?php foreach ($level as $l): ?>
                                                        <option value="<?= $l['id'] ?>" <?= ($data['level'] == $l['name']) ? 'selected' : '' ?>>
                                                            <?= $l['name'] ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Status Karyawan</label>
                                                <select name="status" class="form-control">
                                                    <option value="probation" <?= ($data['status'] == 'probation') ? 'selected' : '' ?>>Probation</option>
                                                    <option value="contract"  <?= ($data['status'] == 'contract')  ? 'selected' : '' ?>>Contract</option>
                                                    <option value="permanent" <?= ($data['status'] == 'permanent') ? 'selected' : '' ?>>Permanent</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tanggal Bergabung</label>
                                                <input name="join" type="date" class="form-control"
                                                       value="<?= !empty($data['join_date']) ? date_format(date_create($data['join_date']), 'Y-m-d') : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tanggal Selesai Kontrak</label>
                                                <input name="end_date" type="date" class="form-control" disabled
                                                       value="<?= !empty($data['end_date']) ? date_format(date_create($data['end_date']), 'Y-m-d') : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Manager ID</label>
                                                <input name="manager_id" type="text" class="form-control"
                                                       value="<?= !empty($data['manager_id']) ? $data['manager_id'] : '' ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($this->session->userdata('logged_in')['USER_GROUP_ID'] != 2): ?>
                                        <button type="submit"
                                                onclick="return confirm('Anda yakin akan mengupdate data pegawai ini?');"
                                                class="btn btn-success">
                                            <i class="fa fa-check"></i> Update Info Pekerjaan
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>

                        <!-- ===== TAB: KONTAK KELUARGA ===== -->
                        <div class="tab-pane" id="tab-kontak" role="tabpanel">
                            <div class="card-body">
                                <?php if (!empty($data['family_data'])): ?>
                                    <form method="POST" enctype="multipart/form-data"
                                          action="<?php echo base_url(); ?>user/save_family"
                                          class="form-horizontal form-material">
                                        <input type="hidden" name="emp_id" value="<?= $data['id'] ?>">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nama Keluarga</label>
                                                    <input name="family_name" type="text" class="form-control"
                                                           value="<?= !empty($data['family_data']['name']) ? $data['family_data']['name'] : '' ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Hubungan</label>
                                                    <select name="family_relation" class="form-control">
                                                        <?php foreach (['Istri/Suami','Orang Tua','Saudara','Anak','Lainnya'] as $rel): ?>
                                                            <option value="<?= $rel ?>"
                                                                <?= (!empty($data['family_data']['relation']) && $data['family_data']['relation'] == $rel) ? 'selected' : '' ?>>
                                                                <?= $rel ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Nomor Handphone</label>
                                                    <input name="family_phone" type="text" class="form-control"
                                                           value="<?= !empty($data['family_data']['phone']) ? $data['family_data']['phone'] : '' ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="submit"
                                                onclick="return confirm('Anda yakin akan mengupdate data keluarga?');"
                                                class="btn btn-success">
                                            <i class="fa fa-check"></i> Update Info Keluarga
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <p class="text-muted">Data keluarga kosong.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- ===== TAB: PAYROLL ===== -->
                        <div class="tab-pane" id="tab-payroll" role="tabpanel">
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data"
                                      action="<?php echo base_url(); ?>user/save_payroll"
                                      class="form-horizontal form-material">
                                    <input type="hidden" name="emp_id" value="<?= $data['id'] ?>">
                                    <h6 class="card-subtitle m-b-20 text-muted">BPJS &amp; Pajak</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>BPJS Ketenagakerjaan</label>
                                                <input name="bpjs_ketenagakerjaan" type="text" class="form-control"
                                                       value="<?= !empty($data['bpjs']['ketenagakerjaan']) ? $data['bpjs']['ketenagakerjaan'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>BPJS Kesehatan</label>
                                                <input name="bpjs_kesehatan" type="text" class="form-control"
                                                       value="<?= !empty($data['bpjs']['kesehatan']) ? $data['bpjs']['kesehatan'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>NPWP</label>
                                                <input name="npwp" type="text" class="form-control"
                                                       value="<?= !empty($data['document']['npwp']) ? $data['document']['npwp'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Status PTKP</label>
                                                <input name="ptkp_status" type="text" class="form-control"
                                                       value="<?= !empty($data['tax']['ptkp_status']) ? $data['tax']['ptkp_status'] : '' ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <h6 class="card-subtitle m-b-20 m-t-20 text-muted">Rekening Bank</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nama Bank</label>
                                                <input name="bank_name" type="text" class="form-control"
                                                       value="<?= !empty($data['bank']['name']) ? $data['bank']['name'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nomor Rekening</label>
                                                <input name="bank_account" type="text" class="form-control"
                                                       value="<?= !empty($data['bank']['account']) ? $data['bank']['account'] : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nama Pemilik Rekening</label>
                                                <input name="bank_account_holder" type="text" class="form-control"
                                                       value="<?= !empty($data['bank']['account_holder']) ? $data['bank']['account_holder'] : '' ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit"
                                            onclick="return confirm('Anda yakin akan mengupdate data payroll?');"
                                            class="btn btn-success">
                                        <i class="fa fa-check"></i> Update Info Payroll
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- ===== TAB: DOKUMEN ===== -->
                        <div class="tab-pane" id="tab-dokumen" role="tabpanel">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center m-b-20">
                                    <div>
                                        <h5 class="card-title m-b-0">Dokumen Pribadi</h5>
                                        <small class="text-muted">KTP, SIM, NPWP, dan dokumen lainnya</small>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm"
                                            data-toggle="modal" data-target="#modalAddDoc">
                                        <i class="fa fa-plus"></i> Tambah Dokumen
                                    </button>
                                </div>

                                <?php if (!empty($documents)): ?>
                                    <div class="row" id="doc-card-container">
                                        <?php foreach ($documents as $doc): ?>
                                        <div class="col-md-3 col-sm-6 m-b-20 doc-card-wrap" data-id="<?= $doc['id'] ?>">
                                            <div class="card card-body border h-100">
                                                <div class="d-flex justify-content-between align-items-start m-b-10">
                                                    <?php
                                                        $ext = strtolower(pathinfo($doc['file_name'], PATHINFO_EXTENSION));
                                                        $is_pdf = ($ext === 'pdf');
                                                        $is_img = in_array($ext, ['jpg','jpeg','png','gif','webp']);
                                                    ?>
                                                    <div class="doc-icon <?= $is_pdf ? 'bg-danger-light' : ($is_img ? 'bg-info-light' : 'bg-light') ?> rounded p-2">
                                                        <i class="fa fa-<?= $is_pdf ? 'file-pdf-o text-danger' : ($is_img ? 'image text-info' : 'file text-muted') ?> fa-2x"></i>
                                                    </div>
                                                    <span class="label <?= $is_pdf ? 'label-danger' : ($is_img ? 'label-info' : 'label-default') ?>">
                                                        <?= strtoupper($ext) ?>
                                                    </span>
                                                </div>
                                                <h6 class="m-b-5"><?= htmlspecialchars($doc['label']) ?></h6>
                                                <small class="text-muted m-b-10">
                                                    <i class="fa fa-clock-o"></i>
                                                    <?= date('d M Y', strtotime($doc['created_at'])) ?>
                                                    &bull; <?= number_format($doc['file_size'] / 1024, 0) ?> KB
                                                </small>
                                                <div class="btn-group btn-group-sm m-t-auto">
                                                    <a href="<?= base_url() ?>user/document/view/<?= $doc['id'] ?>"
                                                       target="_blank" class="btn btn-outline-secondary btn-sm">
                                                        <i class="fa fa-eye"></i> Lihat
                                                    </a>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                            onclick="openEditLabelModal(<?= $doc['id'] ?>, '<?= htmlspecialchars($doc['label'], ENT_QUOTES) ?>')">
                                                        <i class="fa fa-tag"></i> Label
                                                    </button>
                                                    <a href="<?= base_url() ?>user/document/delete/<?= $doc['id'] ?>"
                                                       class="btn btn-outline-danger btn-sm"
                                                       onclick="return confirm('Hapus dokumen ini?')">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center p-40 text-muted" id="doc-empty-state">
                                        <i class="fa fa-folder-open-o fa-3x m-b-15"></i>
                                        <p>Belum ada dokumen yang diunggah.</p>
                                        <button type="button" class="btn btn-outline-primary btn-sm"
                                                data-toggle="modal" data-target="#modalAddDoc">
                                            <i class="fa fa-plus"></i> Tambah Dokumen Pertama
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- ===== TAB: ABSENSI ===== -->
                        <div class="tab-pane" id="tab-absensi" role="tabpanel">
                            <div class="card-body">
                                <div class="form-group row">
                                    <label class="col-1 col-form-label">Filter:</label>
                                    <div class="col-3">
                                        <input class="form-control" type="month" name="filter_bulan"
                                               value="<?= date('Y-m') ?>" id="filter_bulan">
                                    </div>
                                    <div class="col-3">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="filterData()">
                                            <i class="fa fa-refresh"></i> Refresh Data
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="tableData" class="table table-bordered color-bordered-table">
                                        <thead>
                                            <tr>
                                                <th style="width:40px">No</th>
                                                <th style="width:110px">Tanggal</th>
                                                <th>Lokasi</th>
                                                <th style="width:80px">Shift</th>
                                                <th style="width:80px">Clock In</th>
                                                <th style="width:80px">Clock Out</th>
                                                <th>Notes</th>
                                                <th style="width:80px">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- ===== TAB: PERFORMANCE ===== -->
                        <div class="tab-pane" id="tab-performa" role="tabpanel">
                            <div class="card-body">
                                <div class="form-group row">
                                    <label class="col-1 col-form-label">Filter:</label>
                                    <div class="col-3">
                                        <input class="form-control" type="month" name="filter_bulan_perform"
                                               value="<?= date('Y-m') ?>" id="filter_bulan_perform">
                                    </div>
                                    <div class="col-3">
                                        <button type="button" class="btn btn-outline-primary"
                                                onclick="filterDataPerform()">
                                            <i class="fa fa-refresh"></i> Refresh Data
                                        </button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="tableDatPerformance" class="table table-bordered color-bordered-table">
                                        <thead>
                                            <tr>
                                                <th colspan="5" class="text-center">Detail Penilaian</th>
                                                <th rowspan="2">Summary</th>
                                                <th rowspan="2">Badge</th>
                                                <th colspan="2" class="text-center">Komentar</th>
                                            </tr>
                                            <tr>
                                                <th>Absence Request</th>
                                                <th>Clock In</th>
                                                <th>Clock Out</th>
                                                <th>Not Absence</th>
                                                <th>Personal Leave</th>
                                                <th>User Client</th>
                                                <th>HC</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                                <form id="commentContainer" style="display:none;" method="POST"
                                      action="<?php echo base_url(); ?>user/save_comment_kpi">
                                    <input type="hidden" name="kpi_id" id="kpi_id" value="">
                                    <div class="form-group m-t-20">
                                        <label>Tambah Komentar</label>
                                        <textarea class="form-control" id="content" name="content"
                                                  rows="4" placeholder="Isi komentar..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa fa-check"></i> Submit Komentar
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div><!-- /tab-content -->
                </div><!-- /card -->

            </div><!-- /container-fluid -->

            <!-- ===================== MODAL: SET RESIGN ===================== -->
            <div class="modal fade" id="modalSetResign" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form method="POST" action="<?php echo base_url(); ?>user/resign">
                            <div class="modal-header">
                                <h4 class="modal-title">
                                    <i class="fa fa-user-times text-danger"></i> Set Resign Karyawan
                                </h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="employee_id" value="<?= $data['id'] ?>">

                                <div class="form-group">
                                    <label>Tanggal Resign</label>
                                    <input name="resign_date" type="date" class="form-control"
                                           value="<?= date('Y-m-d') ?>" required>
                                </div>

                                <div class="form-group">
                                    <label>Blacklist karyawan ini?</label>
                                    <div class="d-flex" style="gap:10px">
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="bl_no" name="is_blacklisted" value="0"
                                                   class="custom-control-input" checked
                                                   onchange="toggleBlacklistReason()">
                                            <label class="custom-control-label text-success" for="bl_no">
                                                <i class="fa fa-check-circle"></i> Tidak
                                            </label>
                                        </div>
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input type="radio" id="bl_yes" name="is_blacklisted" value="1"
                                                   class="custom-control-input"
                                                   onchange="toggleBlacklistReason()">
                                            <label class="custom-control-label text-danger" for="bl_yes">
                                                <i class="fa fa-ban"></i> Ya, Blacklist
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div id="blacklist-reason-section" style="display:none;">
                                    <div class="alert alert-danger p-15">
                                        <div class="form-group m-b-0">
                                            <label>
                                                <i class="fa fa-exclamation-triangle"></i>
                                                Alasan Blacklist <span class="text-danger">*</span>
                                            </label>
                                            <textarea name="blacklist_reason" id="blacklist_reason"
                                                      class="form-control" rows="3"
                                                      placeholder="Jelaskan alasan kenapa karyawan ini di-blacklist..."></textarea>
                                        </div>
                                        <small class="text-muted m-t-10 d-block">
                                            <i class="fa fa-info-circle"></i>
                                            Karyawan yang di-blacklist tidak dapat didaftarkan kembali
                                            menggunakan email atau KTP yang sama.
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger"
                                        onclick="return validateResignForm()">
                                    <i class="fa fa-check"></i> Submit Resign
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ===================== MODAL: TAMBAH DOKUMEN ===================== -->
            <div class="modal fade" id="modalAddDoc" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form method="POST" enctype="multipart/form-data"
                              action="<?php echo base_url(); ?>user/document/upload"
                              id="formAddDoc">
                            <input type="hidden" name="employee_id" value="<?= $data['id'] ?>">
                            <div class="modal-header">
                                <h4 class="modal-title">
                                    <i class="fa fa-file-plus text-primary"></i> Tambah Dokumen
                                </h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">

                                <!-- Label chips -->
                                <div class="form-group">
                                    <label>Label Dokumen <span class="text-danger">*</span></label>
                                    <div id="label-chips" class="m-b-10" style="display:flex;flex-wrap:wrap;gap:6px">
                                        <?php
                                        $default_labels = ['KTP','SIM A','SIM C','NPWP','Kartu Keluarga','Ijazah','Sertifikat','Kontrak Kerja','Lainnya'];
                                        foreach ($default_labels as $lbl): ?>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-secondary label-chip-btn"
                                                    onclick="selectDocLabel(this,'<?= $lbl ?>')">
                                                <?= $lbl ?>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                    <input type="text" name="doc_label" id="doc_label"
                                           class="form-control" placeholder="Atau ketik label kustom..."
                                           oninput="clearChipSelection()"
                                           required>
                                </div>

                                <!-- Upload area -->
                                <div class="form-group">
                                    <label>File Dokumen <span class="text-danger">*</span></label>
                                    <div id="upload-drop-zone"
                                         class="border border-dashed rounded p-20 text-center"
                                         style="cursor:pointer;border-style:dashed!important"
                                         onclick="document.getElementById('doc_file').click()"
                                         ondragover="event.preventDefault();this.classList.add('bg-light')"
                                         ondragleave="this.classList.remove('bg-light')"
                                         ondrop="handleDocDrop(event)">
                                        <i class="fa fa-cloud-upload fa-2x text-muted m-b-10"></i>
                                        <p class="m-b-5">Klik untuk pilih file atau seret ke sini</p>
                                        <small class="text-muted">PDF, JPG, PNG, DOCX — maks. 10 MB</small>
                                    </div>
                                    <input type="file" name="doc_file" id="doc_file"
                                           accept=".pdf,.jpg,.jpeg,.png,.docx"
                                           style="display:none"
                                           onchange="showDocFilePreview(this)"
                                           required>
                                    <div id="doc-file-preview" class="alert alert-light m-t-10"
                                         style="display:none">
                                        <i class="fa fa-file m-r-5"></i>
                                        <span id="doc-file-name"></span>
                                        <span id="doc-file-size" class="text-muted m-l-10"></span>
                                        <button type="button" class="close" onclick="clearDocFile()">&times;</button>
                                    </div>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success"
                                        onclick="return validateDocForm()">
                                    <i class="fa fa-upload"></i> Simpan Dokumen
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ===================== MODAL: EDIT LABEL DOKUMEN ===================== -->
            <div class="modal fade" id="modalEditLabel" tabindex="-1" role="dialog">
                <div class="modal-dialog modal-sm" role="document">
                    <div class="modal-content">
                        <form method="POST" action="<?php echo base_url(); ?>user/document/update_label">
                            <div class="modal-header">
                                <h4 class="modal-title">
                                    <i class="fa fa-tag"></i> Edit Label Dokumen
                                </h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="doc_id" id="edit_doc_id">
                                <div class="form-group">
                                    <label>Label Baru <span class="text-danger">*</span></label>
                                    <input type="text" name="doc_label" id="edit_doc_label"
                                           class="form-control" placeholder="Nama label dokumen..." required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-check"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ===================== MODAL: DOWNLOAD LAPORAN ===================== -->
            <div class="modal fade" id="modalDownloadLaporan" tabindex="-1" role="dialog">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form method="POST" enctype="multipart/form-data"
                              action="<?php echo base_url(); ?>user/export">
                            <input type="hidden" name="user_id" value="<?= $data['id'] ?>">
                            <div class="modal-header">
                                <h4 class="modal-title">Download Laporan Shift</h4>
                                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Date Range</label>
                                    <input class="form-control input-daterange-datepicker" type="text"
                                           name="daterange"
                                           value="<?= date('m/d/Y') ?> - <?= date('m/d/Y') ?>">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">
                                    <i class="fa fa-download"></i> Download
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <footer class="footer">© <?= date('Y') ?> SGR Patrol Admin</footer>
        </div><!-- /page-wrapper -->
    </div><!-- /main-wrapper -->

    <?php $this->load->view("partial/v_script_bottom"); ?>

    <!-- Plugins -->
    <script src="<?= base_url(); ?>plugins/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?= base_url(); ?>plugins/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>

    <style>
        #tableDatPerformance th, #tableDatPerformance td {
            border: 1px solid #aaa;
            text-align: center;
            vertical-align: middle;
            padding: 8px;
        }
        #tableDatPerformance { border-collapse: collapse; width: 100%; }
        .doc-icon { display: inline-flex; align-items: center; justify-content: center; width: 48px; height: 48px; }
        .bg-danger-light { background-color: #fde8e8; }
        .bg-info-light   { background-color: #e8f4fd; }
        .label-chip-btn.active { background-color: #007bff; color: #fff; border-color: #007bff; }
        #upload-drop-zone:hover { background-color: #f8f9fa; }
        .m-t-auto { margin-top: auto; }
    </style>

    <script>
    /* ===================== ABSENSI ===================== */
    function filterData() {
        var filter = $("#filter_bulan").val();
        if (!filter) return;
        var parts = filter.split("-");
        var tahun = parts[0], bulan = parts[1];

        $.ajax({
            url: "<?= base_url('user/view_data_query_absence'); ?>",
            type: "POST",
            dataType: "json",
            data: { employee_id: <?= $data['id'] ?>, month: bulan, year: tahun },
            success: function(response) {
                var absenceMap = {};
                if (response.data && response.data.length) {
                    response.data.forEach(function(item) {
                        if (item.absence_date) {
                            absenceMap[item.absence_date.substring(0, 10)] = item;
                        }
                    });
                }
                var allDates = [], totalDays = new Date(tahun, bulan, 0).getDate();
                for (var d = 1; d <= totalDays; d++) {
                    var day = d.toString().padStart(2, '0');
                    var mon = bulan.toString().padStart(2, '0');
                    allDates.push(tahun + '-' + mon + '-' + day);
                }
                var tableData = [];
                var lastLocation = '-';
                allDates.forEach(function(tgl, index) {
                    var row = absenceMap[tgl];
                    if (row && row.location_name) lastLocation = row.location_name;
                    tableData.push({
                        no: index + 1,
                        absence_date: tgl,
                        location_name: row ? row.location_name : lastLocation,
                        shift_name: row ? row.shift_name : 'dayoff',
                        time_in:  row && row.time_in  ? row.time_in.split('T')[1].replace('Z','')  : '-',
                        time_out: row && row.time_out ? row.time_out.split('T')[1].replace('Z','') : '-',
                        notes: row ? row.notes : '-',
                        absence_id: row ? row.absence_id : null
                    });
                });
                $('#tableData').DataTable({
                    processing: true, responsive: true, destroy: true,
                    ordering: true, pageLength: 50,
                    lengthMenu: [[50, 100, -1], [50, 100, "Semua"]],
                    data: tableData,
                    columns: [
                        { data: "no" },
                        { data: "absence_date" },
                        { data: "location_name" },
                        { data: "shift_name" },
                        { data: "time_in" },
                        { data: "time_out" },
                        { data: "notes" },
                        { data: "absence_id", render: function(data) {
                            if (!data) return '-';
                            return '<a class="btn btn-outline-info btn-sm" target="_blank" href="<?= base_url() ?>user/absence_detail/' + data + '">Detail</a>';
                        }}
                    ],
                    createdRow: function(row, data) {
                        if (data.absence_id === null) $(row).addClass('table-danger');
                    }
                });
            }
        });
    }

    /* ===================== PERFORMANCE ===================== */
    function formatPoint(val) {
        return (val == null) ? '-' : parseFloat(val).toFixed(2) + ' Poin';
    }

    function filterDataPerform() {
        var filter = $("#filter_bulan_perform").val();
        $('#tableDatPerformance').DataTable({
            processing: true, responsive: true, serverSide: true,
            ordering: false, info: false, searching: false, paging: false,
            ajax: {
                url: "<?= base_url('user/view_data_query_perform'); ?>",
                type: "POST",
                data: function(d) { d.employee_id = <?= $data['id'] ?>; d.period = filter; }
            },
            columns: [
                { data: null, render: function(d,t,row) { return formatPoint(row.point_recap?.absence_request?.points); } },
                { data: null, render: function(d,t,row) { return formatPoint(row.point_recap?.clock_in?.points); } },
                { data: null, render: function(d,t,row) { return formatPoint(row.point_recap?.clock_out?.points); } },
                { data: null, render: function(d,t,row) { return formatPoint(row.point_recap?.not_absent?.points); } },
                { data: null, render: function(d,t,row) { return formatPoint(row.point_recap?.personal_leave?.points); } },
                { data: null, render: function(d,t,row) { return formatPoint(row.point_recap?.summary?.total_point); } },
                { data: null, render: function(d,t,row) { return row.point_recap?.summary?.badge ?? '-'; } },
                { data: null, render: function(d,t,row) { return (row.comments?.user_client?.comment ?? '').trim() || '-'; } },
                { data: null, render: function(d,t,row) { return (row.comments?.hc?.comment ?? '').trim() || '-'; } }
            ],
            language: { emptyTable: '<td colspan="7" class="text-center">Data tidak ditemukan</td>' },
            bDestroy: true,
            drawCallback: function() {
                var api = this.api();
                var rows = api.rows({ page: 'current' }).data();
                if (rows.length > 0) {
                    var row = rows[0];
                    var c = row.comments ?? {};
                    var group = <?= $user_profile['USER_GROUP_ID'] ?>;
                    var selectedComment = group == 2 ? (c.user_client?.comment ?? '').trim()
                                        : group == 3 ? (c.hc?.comment ?? '').trim() : '';
                    $("#content").val(selectedComment);
                    $("#kpi_id").val(row.id);
                    if (group == 2 || group == 3) $("#commentContainer").show();
                }
            }
        });
    }

    /* ===================== RESIGN MODAL ===================== */
    function toggleBlacklistReason() {
        var isYes = document.querySelector('input[name="is_blacklisted"]:checked').value == '1';
        document.getElementById('blacklist-reason-section').style.display = isYes ? 'block' : 'none';
        document.getElementById('blacklist_reason').required = isYes;
    }

    function validateResignForm() {
        var isYes = document.querySelector('input[name="is_blacklisted"]:checked').value == '1';
        if (isYes && !document.getElementById('blacklist_reason').value.trim()) {
            alert('Alasan blacklist wajib diisi.');
            return false;
        }
        return confirm('Anda yakin akan me-resign karyawan ini?');
    }

    /* ===================== DOKUMEN ===================== */
    function selectDocLabel(el, label) {
        document.querySelectorAll('.label-chip-btn').forEach(function(b) { b.classList.remove('active'); });
        el.classList.add('active');
        document.getElementById('doc_label').value = label;
    }

    function clearChipSelection() {
        document.querySelectorAll('.label-chip-btn').forEach(function(b) { b.classList.remove('active'); });
    }

    function showDocFilePreview(input) {
        if (input.files && input.files[0]) {
            var file = input.files[0];
            var kb = file.size / 1024;
            document.getElementById('doc-file-name').textContent = file.name;
            document.getElementById('doc-file-size').textContent = kb > 1024 ? (kb/1024).toFixed(1)+' MB' : Math.round(kb)+' KB';
            document.getElementById('doc-file-preview').style.display = 'block';
        }
    }

    function clearDocFile() {
        document.getElementById('doc_file').value = '';
        document.getElementById('doc-file-preview').style.display = 'none';
    }

    function handleDocDrop(e) {
        e.preventDefault();
        document.getElementById('upload-drop-zone').classList.remove('bg-light');
        if (e.dataTransfer.files && e.dataTransfer.files[0]) {
            var dt = new DataTransfer();
            dt.items.add(e.dataTransfer.files[0]);
            document.getElementById('doc_file').files = dt.files;
            showDocFilePreview(document.getElementById('doc_file'));
        }
    }

    function validateDocForm() {
        if (!document.getElementById('doc_label').value.trim()) {
            alert('Label dokumen wajib diisi.');
            return false;
        }
        if (!document.getElementById('doc_file').value) {
            alert('Pilih file dokumen.');
            return false;
        }
        return true;
    }

    function openEditLabelModal(docId, currentLabel) {
        document.getElementById('edit_doc_id').value = docId;
        document.getElementById('edit_doc_label').value = currentLabel;
        $('#modalEditLabel').modal('show');
    }

    /* ===================== DATERANGE PICKER ===================== */
    $(document).ready(function() {
        $('.input-daterange-datepicker').daterangepicker({
            buttonClasses: ['btn','btn-sm'],
            applyClass: 'btn-danger',
            cancelClass: 'btn-inverse'
        });

        $(document).on('xhr.dt', function(e, settings, json) {
            if (json && json.session_expired) {
                alert('Sesi anda telah habis, silakan login kembali.');
                window.location.href = "<?= base_url('login'); ?>";
            }
        });
    });
    </script>

</body>
</html>
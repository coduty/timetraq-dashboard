<!DOCTYPE html>
<html lang="en">

<?php $this->load->view("partial/v_html_header"); ?>

<body class="fix-header fix-sidebar card-no-border">
    <div class="preloader">
        <svg class="circular" viewBox="25 25 50 50">
            <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" /> </svg>
    </div>
    <div id="main-wrapper">
		<?php $this->load->view("partial/v_header", $user_profile); ?>
        <?php $this->load->view("partial/v_sidebar"); ?>
        <div class="page-wrapper">
            <div class="container-fluid">
                <div class="row page-titles">
                    <div class="col-md-5 col-8 align-self-center">
                        <h3 class="text-themecolor">Profile</h3>
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>homepage">Home</a></li>
                            <li class="breadcrumb-item"><a href="<?php echo base_url() ?>user">User</a></li>
                            <li class="breadcrumb-item active"><a href="<?php echo base_url().'user/detail/'.$absence['user_id'] ?>"><?=$absence['fullname']?></a></li>
                        </ol>
                    </div>
                </div>
                <!-- Row -->
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 col-sm-6 p-20">
                                <center class="m-t-30"> <img src="<?php echo base_url(); ?>assets/user.png" class="img-circle" width="80" />
                                    <h4 class="card-title m-t-10"><?php echo $absence['fullname']; ?></h4>
                                    <h5 class="card-title"><?php echo $absence['email']; ?></h5>
                                    <h5 class="card-subtitle"><?php echo $absence['nik']; ?></h5>
                                </center>
                            </div>
                            <div class="col-md-8 p-20">
                                <h3>
                                    <?php $date = date_create($absence['absence_date']); echo date_format($date,"d F Y"); ?>
                                    <small class="pull-right">
                                        <a target="_blank" href="<?php echo base_url().'user/report_absence_detail/'.$absence['absence_id']; ?>">
                                            <i class="mdi mdi-cloud-download"></i> Download Report
                                        </a>
                                    </small>
                                </h3>

                                <div class="accordion" id="accordionMain">

                                    <!-- Accordion: Absensi -->
                                    <div class="card">
                                        <div class="card-header" id="headingAbsensi">
                                            <h2 class="mb-0">
                                                <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseAbsensi" aria-expanded="true" aria-controls="collapseAbsensi">
                                                    Absensi
                                                </button>
                                            </h2>
                                        </div>

                                        <div id="collapseAbsensi" class="collapse show" aria-labelledby="headingAbsensi" data-parent="#accordionMain">
                                            <div class="card-body">

                                                <div class="accordion" id="accordionAbsensiDetail">

                                                    <!-- Absen Masuk -->
                                                    <div class="card">
                                                        <div class="card-header" id="headingMasuk">
                                                            <h2 class="mb-0">
                                                                <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#collapseMasuk" aria-expanded="true" aria-controls="collapseMasuk">
                                                                    Absen Masuk
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div id="collapseMasuk" class="collapse show" aria-labelledby="headingMasuk" data-parent="#accordionAbsensiDetail">
                                                            <div class="card-body">
                                                                <h5><?php echo ($absence['time_in']) ? $absence['time_in'] : "Tidak Ada Absen Masuk"; ?></h5>
                                                                <?php if (!empty($absence['time_in'])) { ?>
                                                                    <small class="text-muted">Lokasi Absen Masuk</small>
                                                                    <h5>
                                                                        <?php 
                                                                        if (!empty($pinpoint) && $pinpoint['in']['lat'] != "") {
                                                                            echo $pinpoint['in']['lat'] . " , " . $pinpoint['in']['long'] . "<br><iframe src='https://maps.google.com/maps?q=" . $pinpoint['in']['lat'] . "," . $pinpoint['in']['long'] . "&hl=es;z=14&amp;output=embed'></iframe>";
                                                                        } else {
                                                                            echo "Lokasi Absen Tidak Ditemukan";
                                                                        }
                                                                        ?>
                                                                    </h5>
                                                                    <small class="text-muted">Foto Absen Masuk</small>
                                                                    <h5>
                                                                        <?php 
                                                                        if (!empty($evidence['in'])) {
                                                                            foreach ($evidence['in'] as $dtin) {
                                                                                echo "<img src='" . $dtin . "' width='300px'>";
                                                                            }
                                                                        } else {
                                                                            echo "Foto Absen Tidak Ditemukan";
                                                                        }
                                                                        ?>
                                                                    </h5>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Absen Pulang -->
                                                    <div class="card">
                                                        <div class="card-header" id="headingPulang">
                                                            <h2 class="mb-0">
                                                                <button class="btn btn-sm btn-outline-primary" type="button" data-toggle="collapse" data-target="#collapsePulang" aria-expanded="false" aria-controls="collapsePulang">
                                                                    Absen Pulang
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div id="collapsePulang" class="collapse" aria-labelledby="headingPulang" data-parent="#accordionAbsensiDetail">
                                                            <div class="card-body">
                                                                <h5><?php echo ($absence['time_out']) ? $absence['time_out'] : "Tidak Ada Absen Pulang"; ?></h5>
                                                                <?php if (!empty($absence['time_out'])) { ?>
                                                                    <small class="text-muted">Lokasi Absen Pulang</small>
                                                                    <h5>
                                                                        <?php 
                                                                        if (!empty($pinpoint) && $pinpoint['out']['lat'] != "") {
                                                                            echo $pinpoint['out']['lat'] . " , " . $pinpoint['out']['long'] . "<br><iframe src='https://maps.google.com/maps?q=" . $pinpoint['out']['lat'] . "," . $pinpoint['out']['long'] . "&hl=es;z=14&amp;output=embed'></iframe>";
                                                                        } else {
                                                                            echo "Lokasi Absen Tidak Ditemukan";
                                                                        }
                                                                        ?>
                                                                    </h5>
                                                                    <small class="text-muted">Foto Absen Pulang</small>
                                                                    <h5>
                                                                        <?php 
                                                                        if (!empty($evidence['out'])) {
                                                                            foreach ($evidence['out'] as $dtout) {
                                                                                echo "<img src='" . $dtout . "' width='300px'>";
                                                                            }
                                                                        } else {
                                                                            echo "Foto Absen Tidak Ditemukan";
                                                                        }
                                                                        ?>
                                                                    </h5>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <small class="text-muted">Catatan</small>
                                                <h5><?php echo ($absence['notes']) ? $absence['notes'] : "-"; ?></h5>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Accordion: Checkpoint & Insiden -->
                                    <div class="card">
                                        <div class="card-header" id="headingEvent">
                                            <h2 class="mb-0">
                                                <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseEvent" aria-expanded="false" aria-controls="collapseEvent">
                                                    Checkpoint & Insiden
                                                </button>
                                            </h2>
                                        </div>
                                        <div id="collapseEvent" class="collapse" aria-labelledby="headingEvent" data-parent="#accordionMain">
                                            <div class="card-body">
                                                <?php
                                                if (count($event) > 0) {
                                                    foreach ($event as $dtev) {
                                                        $pinpoint_event = json_decode($dtev["pinpoint"], true);
                                                        ?>
                                                        <div class="card p-10">
                                                            <h3 class="text-themecolor m-b-0 m-t-0"><?= ucwords($dtev['type']) ?></h3>
                                                            <small class="text-muted">Waktu <?= ucwords($dtev['type']) ?></small>
                                                            <h6><?= $dtev['time'] ?></h6>
                                                            <small class="text-muted">Lokasi <?= ucwords($dtev['type']) ?></small>
                                                            <h6>
                                                                <?php 
                                                                if ($pinpoint_event['lat'] == "") {
                                                                    echo "Lokasi Absen Tidak Ditemukan";
                                                                } else {
                                                                    echo $pinpoint_event['lat'] . " , " . $pinpoint_event['long'] . "<br><iframe src='https://maps.google.com/maps?q=" . $pinpoint_event['lat'] . "," . $pinpoint_event['long'] . "&hl=es;z=14&amp;output=embed'></iframe>";
                                                                }
                                                                ?>
                                                            </h6>
                                                            <small class="text-muted">Note</small>
                                                            <h5><?= ($dtev['notes']) ? $dtev['notes'] : "-" ?></h5>
                                                            <small class="text-muted">Bukti Foto</small>
                                                            <h6>
                                                                <?php
                                                                if ($dtev['evidence'] == "") {
                                                                    echo "Bukti Foto Tidak Ditemukan";
                                                                } else {
                                                                    foreach ($dtev['gambar_evidence'] as $dtevev) { ?>
                                                                        <div class="card-columns el-element-overlay">
                                                                            <div class="card">
                                                                                <div class="el-card-item">
                                                                                    <div class="el-card-avatar el-overlay-1">
                                                                                        <?php
                                                                                        if (!empty($dtevev['url'])) {
                                                                                            echo "<a class='image-popup-vertical-fit' href='" . $dtevev['url'] . "'> <img src='" . $dtevev['url'] . "' alt='user' /> </a>";
                                                                                        } else {
                                                                                            echo "Bukti Foto Tidak Ditemukan";
                                                                                        }
                                                                                        ?>
                                                                                    </div>
                                                                                    <div class="el-card-content">
                                                                                        <?php if ($dtevev['time'] !== "") {
                                                                                            echo "<h3 class='box-title'>" . $dtevev['time'] . "</h3>";
                                                                                        } ?>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    <?php }
                                                                } ?>
                                                            </h6>

                                                            <?php
                                                            $comments = json_decode($dtev['comment'], true);
                                                            ?>
                                                            <!-- Daftar Komentar -->
                                                            <div class="mt-2">
                                                                <strong>Komentar:</strong>

                                                                <?php if (!is_array($comments) || isset($comments['-1'])): ?>
                                                                    <div class="text-muted">Belum ada komentar</div>
                                                                <?php else: ?>
                                                                    <?php
                                                                    // Filter out null dan pastikan array tidak kosong
                                                                    $validComments = array_filter($comments, function($c) {
                                                                        return isset($c['comment']) && (!isset($c['deleted_at']) || $c['deleted_at'] === null);
                                                                    });
                                                                    ?>

                                                                    <?php if (empty($validComments)): ?>
                                                                        <div class="text-muted">Belum ada komentar</div>
                                                                    <?php else: ?>
                                                                        <ul class="list-group mt-1 mb-2">
                                                                            <?php foreach ($validComments as $commentId => $comment): ?>
                                                                                <?php if (!isset($comment['deleted_at']) || $comment['deleted_at'] === null): ?>
                                                                                    <li class="list-group-item position-relative">
                                                                                        <div class="d-flex justify-content-between">
                                                                                            <div>
                                                                                                <strong><?= htmlspecialchars($comment['commenter_name'] ?? 'Anonim') ?></strong><br>
                                                                                                <small class="text-muted"><?= isset($comment['created_at']) ? date('d M Y H:i', strtotime($comment['created_at'])) : '' ?></small>
                                                                                            </div>
                                                                                            <button class="btn btn-sm btn-danger" onclick="deleteComment(<?= $commentId ?>)" style="height:30px;" title="Hapus komentar">
                                                                                                <i class="fa fa-trash"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                        <div class="mt-2"><?= nl2br(htmlspecialchars($comment['comment'] ?? '')) ?></div>
                                                                                    </li>
                                                                                <?php endif; ?>
                                                                            <?php endforeach; ?>
                                                                        </ul>
                                                                    <?php endif; ?>
                                                                <?php endif; ?>
                                                            </div>

                                                            <!-- Form Tambah Komentar -->
                                                            <form id="comment-form" class="mt-3">
                                                                <input type="hidden" name="event_id" id="event_id" value="<?= $dtev['event_id'] ?>">
                                                                <div class="input-group">
                                                                    <input type="text" id="comment-input-<?= $dtev['event_id'] ?>" placeholder="Tulis komentar..." class="form-control">
                                                                    <button onclick="submitComment(<?= $dtev['event_id'] ?>)" class="btn btn-primary">Kirim</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                        <br>
                                                        <?php
                                                    }
                                                } else {
                                                    echo '<div class="text-danger">Checkpoint dan Insiden Tidak Ditemukan</div>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Row -->
            </div>
            <footer class="footer"> © <?echo date("Y");?> SGR Patrol Admin </footer>
        </div>
    </div>
	<?php $this->load->view("partial/v_script_bottom"); ?>
</body>

<script>
    function submitComment(eventId) {
        const commentInput = document.getElementById(`comment-input-${eventId}`);
        const commentText = commentInput.value;

        if (!commentText) {
            alert("Komentar tidak boleh kosong!");
            return;
        }

        fetch('<?= base_url('user/save_comment') ?>', {
            method: 'POST',
            headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
            event_id: eventId,
            comment: commentText
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === true) {
            alert("Komentar berhasil dikirim!");
            setTimeout(() => location.reload(), 500); // kasih jeda 500ms
            } else {
            alert("Gagal mengirim komentar.");
            }
        })
        .catch(err => {
            console.error(err);
            alert("Terjadi kesalahan.");
        });
    }
    
    function deleteComment(commentId) {
        if (!confirm('Apakah Anda yakin ingin menghapus komentar ini?')) return;

        $.ajax({
            url: '<?= base_url('user/delete_comment') ?>',
            method: 'POST',
            data: { comment_id: commentId },
            dataType: 'json', // ← ini penting agar response diparse otomatis ke JS object
            success: function(response) {
                if (response.status === true) {
                    alert('Komentar berhasil dihapus.');
                    location.reload();
                } else {
                    alert('Gagal menghapus komentar.');
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menghapus komentar.');
            }
        });
    }

</script>

</html>
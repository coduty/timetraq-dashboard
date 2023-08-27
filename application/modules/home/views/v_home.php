<!doctype html>
<html lang="en" class="h-100">

<?php $this->load->view('attribute/header_html.php'); ?>

<body class="body-scroll d-flex flex-column h-100 menu-overlay" data-page="profile">
    
    <?php $this->load->view('attribute/loader.php'); ?>

    <!-- Begin page content -->
    <main class="flex-shrink-0 main has-footer">

        <?php $this->load->view('attribute/header.php'); ?>

        <!-- page content start -->
        <div class="container-fluid text-center mb-4 mt-4">
            <?php $message = $this->session->flashdata('success');
            if (isset($message)) { ?>
                <div class="alert alert-primary" role="alert">
                    <?=$message?>
                </div>
            <?php $this->session->unset_userdata('success'); } ?>
            <?php $message = $this->session->flashdata('failed');
            if (isset($message)) { ?>
                <div class="alert alert-danger" role="alert">
                    <?=$message?>
                </div>
            <?php $this->session->unset_userdata('failed'); } ?>
            <div class="avatar avatar-140 my-2 rounded-circle mx-auto shadow">
                <div class="background">
                    <img src="<?=BASE_URL?>/assets/img/user3.png" alt="">
                </div>
            </div>
        </div>

        <div class="container mb-3 mt-5 text-center text-white">
            <h4 class="mb-1"><?=$user['name']?></h4>
            <!--<h6 class="mb-1">Security Officer</h6>-->
        </div>

        <div class="main-container">
            <div class="container mb-4">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col text-center">
                                        <h6 class="mb-1"><?=date("d F Y")?></h6><!--<h6>09:00 - 18:00</h6>-->
                                        <h1 class="mb-1"><div id="clock"> </div></h1><hr>
                                        <p class="text-secondary"><span class="text-success"></span></p>
                                        <div class="row mb-4">
                                            <div class="col-6">
                                                <button class="btn btn-outline-primary px-2 btn-block rounded" data-toggle="modal" data-target="#exampleModalCenter1"><span class="material-icons mr-1">alarm</span> Clock In</button>
                                            </div>
                                            <div class="col-6">
                                                <?php if (!empty($last_absensi)){?>
                                                    <button class="btn btn-outline-primary px-2 btn-block rounded" data-toggle="modal" data-target="#exampleModalCenter2"><span class="material-icons mr-1">alarm</span> Clock Out</button>
                                                <?php }else{?>
                                                    <button class="btn btn-outline-secondary px-2 btn-block rounded" data-toggle="modal" disabled data-target="#exampleModalCenter2"><span class="material-icons mr-1">alarm</span> Clock Out</button>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="container mb-4">
            <div class="card">
                    <div class="card-header border-0 bg-none">
                        <div class="row">
                            <div class="col align-self-center">
                                <h6 class="mb-0">Log Absensi</h6>
                            </div>
                            <div class="col-auto align-self-center">
                                <!--<a href="<?=BASE_URL?>/absensi" class="btn btn-default btn-sm rounded">List Absensi</a>-->
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Date</th>
                                        <th scope="col">Shift</th>
                                        <th scope="col">Clock In</th>
                                        <th scope="col">Clock Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
									if (!empty($absensi)) {
										foreach ($absensi as $key => $dt) { ?>
                                        <tr>
                                            <th scope="row"><?php echo date_format(date_create($dt['date']),"d M Y");?></th>
                                            <td><p class="text-secondary text-center"><span class="badge badge-primary badge-pill">-</span></p></td>
                                            <td><?php echo $dt['time_in'];?></td>
                                            <td><?php echo $dt['time_out'];?></td>
                                        </tr>
                                            <?php }
                                    }else{ ?>
                                        <tr>
                                            <th scope="row" colspan="4" class="text-center">Belum ada Absen</th>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="<?=BASE_URL?>/home/submit_absen" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle1">Clock In</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h2 class="mb-1 text-center"><div id="clock2"> </div></h2>
                    <div class="form-group">
                        <label for="exampleFormControlTextarea1">Note (Optional)</label>
                        <input type="hidden" class="form-control text-white" value="clockin" name="absen_type">
                        <input type="hidden" class="form-control text-white" value="<?=$user['employee_schedule_id']?>" name="employee_schedule_id">
                        <input type="hidden" class="form-control text-white" value="<?=date("m-d-Y")?>" name="tanggal">
                        <textarea name="notes" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>
                    <div class="alert alert-warning" role="alert">
                        <i class="material-icons small">warning</i> Titik Lokasi akan tersimpan ketika anda melakukan clock in, pastikan anda sudah berada di lokasi kerja.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Clock In</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="exampleModalCenter2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle2" aria-hidden="true">
        <div class="modal-dialog modal-dialog-sm modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="<?=BASE_URL?>/home/submit_absen" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle2">Clock Out</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h2 class="mb-1 text-center"><div id="clock3"> </div></h2>
                    <div class="form-group">
                        <label for="exampleFormControlTextarea1">Note (Optional)</label>
                        <input type="hidden" class="form-control text-white" value="clockout" name="absen_type">
                        <input type="hidden" class="form-control text-white" value="<?=$user['employee_schedule_id']?>" name="employee_schedule_id">
                        <input type="hidden" class="form-control text-white" value="<?=$last_absensi['date']?>" name="tanggal">
                        <textarea name="notes" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>
                    <div class="alert alert-warning" role="alert">
                        <i class="material-icons small">warning</i> Titik Lokasi akan tersimpan ketika anda melakukan clock out, pastikan anda masih berada di lokasi kerja.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Clock Out</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- footer-->
    <?php $this->load->view('v_footer.php'); ?>
    <?php 
        date_default_timezone_set("Asia/Bangkok");
        $tz_time = date("F j, Y H:i:s"); 
    ?>

    <script>
        var currenttime = '<?php echo $tz_time;?>'; // Timestamp of the timezone you want to use, in this case, it's server time
        var servertime=new Date(currenttime);
        function padlength(l){
            var output=(l.toString().length==1)? "0"+l : l;
            return output;
        }
        function digitalClock(){
            servertime.setSeconds(servertime.getSeconds()+1);
            var timestring=padlength(servertime.getHours())+":"+padlength(servertime.getMinutes())+":"+padlength(servertime.getSeconds());
            var timestring2=padlength(servertime.getHours())+":"+padlength(servertime.getMinutes());
            document.getElementById("clock").innerHTML=timestring;
            document.getElementById("clock2").innerHTML=timestring2;
            document.getElementById("clock3").innerHTML=timestring2;
        }
        window.onload=function(){
            setInterval("digitalClock()", 1000);
        }
    </script>
    <?php $this->load->view('attribute/footer_script.php'); ?>
    
</body>

</html>

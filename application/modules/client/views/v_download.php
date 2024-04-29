<?php
 
 header("Content-type: application/vnd-ms-excel");
 
 header("Content-Disposition: attachment; filename=$title.xls");
 
 header("Pragma: no-cache");
 
 header("Expires: 0");
 
 ?>
<!DOCTYPE html>
<html>
<head>
<style>
.tableData {
  border: 0px;
  border-collapse: collapse;
}
.tableData1, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
</style>
</head>
<body>
 
<table>
     <thead>
          <tr>
               <th class="tableData" colspan="20">Rekap Attendance Report</th>
          </tr>
          <tr>
               <th class="tableData" colspan="20"><?=$client_detail['name']?></th>
          </tr>
          <tr>
               <th class="tableData"></th>
          </tr>
     </thead>
</table>
<table class="tableData1">
     <thead>
          <tr>
               <th rowspan=3>No</th>
               <th rowspan=3>Employee ID</th>
               <th rowspan=3>Name</th>
               <th rowspan=3>Email</th>
               <th rowspan=3>Location Name</th>
               <th rowspan=3>Job Position</th>
               <th rowspan=3>Job Level</th>
          </tr>
          <tr>
               <?php 
                    $bulan = "1";
                    foreach ($period as $date) {
                         if($bulan==$date->format("F")){
                              echo "<th></th>";
                         }else{
                              echo "<th>'".$date->format("F Y")."</th>";
                         }
                         $bulan = $date->format("F");
		          }
               ?>
               <th rowspan=2>Total Present</th>
               <th rowspan=2>Total Dayoff</th>
               <th rowspan=2>Total Absence</th>
               <th rowspan=2>Total BKO</th>
               <th rowspan=2>Total Cuti</th>
               <th rowspan=2>Total Unpaid Leave</th>
               <th rowspan=2>Total Late In</th>
               <th rowspan=2>Total Early Out</th>
               <th rowspan=2>Total Overtime</th>
               <th rowspan=2>Total No Check In</th>
               <th rowspan=2>Total No Check Out</th>
               <th rowspan=2>Total Special Holiday</th>
          </tr>
          <tr>
               <?php 
                    foreach ($period as $date) {
			          echo "<th>".$date->format("d")."</th>";
		          }
               ?>
          </tr>
     </thead>
     <tbody>
          <?php
          if (count($employee_list) > 0) {
               $x=1;
               foreach ($employee_list as $key => $dt) {
                    echo "<tr>";
                    echo "<td>". $x ."</td>";
                    echo "<td>". $dt['nik'] ."</td>";
                    echo "<td>". $dt['fullname'] ."</td>";
                    echo "<td>". $dt['email'] ."</td>";
                    echo "<td>". $location_detail['location_name'] ."</td>";
                    echo "<td>". $dt['position'] ."</td>";
                    echo "<td>". $dt['level'] ."</td>";
                    // $y=1;
                    // foreach ($period as $tgl) {
                    //      echo "<td>";
                    //      foreach ($data_absence as $key => $dtabs) {
                    //           if($dtabs['employee_id']==$dt['employee_id']){      
                    //                if($tgl->format("Y-m-d")==$dtabs['absence_date']){
                    //                     echo $y." + ".$dtabs['employee_id']." + ".$dtabs['absence_date']." + ".$tgl->format('Y-m-d');
                    //                }
                    //           }
                    //      }
                    //      echo "</td>";
                    //      $y=$y+1;
                    // }
                    $y=1;
                    $BKO=0;$LI=0;$EO=0;$OT=0;$NCO=0;$NCI=0;$H=0;$L=0;$A=0;$SPECIAL_HOLIDAY=0;$DO=0;$CT=0;
                    foreach ($period as $tgl) {
                         echo "<td>";
                         $code ="";
                         foreach ($data_absence as $key => $dtabs) {
                              if($dtabs['employee_id']==$dt['employee_id']){                    
                                   if($tgl->format("Y-m-d")==$dtabs['absence_date']){
                                        if($dtabs['shift_name']=="dayoff" || $dtabs['shift_name']=="National Holiday"|| $dtabs['shift_name']=="CT"){
                                             //echo "<pcolor='red'>-</p>";
                                             //echo " bgcolor='red'>";
                                             if($dtabs['shift_name']=="National Holiday"){
                                                  echo "DAYOFF";
                                                  $SPECIAL_HOLIDAY=$SPECIAL_HOLIDAY+1;
                                             }
                                             if($dtabs['shift_name']=="dayoff"){
                                                  echo "DAYOFF";
                                                  $DO=$DO+1;
                                             }
                                             if($dtabs['shift_name']=="CT"){
                                                  echo "CUTI";
                                                  $CT=$CT+1;
                                             }
                                        }else if($dtabs['leave_type']!==null){
                                             echo "L";
                                             $L=$L+1;
                                        }else{
                                             if($dtabs['bko']>0){
                                                  echo "BKO";
                                                  $BKO=$BKO+1;
                                             }
                                             if($dtabs['time_out']!==null || $dtabs['time_in']!==null){
                                                  $code .="H";
                                                  $H=$H+1;
                                                  if($dtabs['time_in']==null){
                                                       $code .="/NCI";
                                                       $NCI=$NCI+1;
                                                  }else if($dtabs['time_in']>$dtabs['time_start']){
                                                       $code .="/LI";
                                                       $LI=$LI+1;
                                                  }
                                                  if($dtabs['time_out']==null){
                                                       $code .="/NCO";
                                                       $NCO=$NCO+1;
                                                  }else if($dtabs['time_out']<$dtabs['time_end']){
                                                       $code .="/EO";
                                                       $EO=$EO+1;
                                                  }
                                                  if($dtabs['is_overtime']==1){
                                                       $code .="/OT";
                                                       $OT=$OT+1;
                                                  }
                                                  echo $code;
                                             }else{
                                                  echo "A";
                                                  $A=$A+1;
                                             }
                                        }
                                   }
                              }
                         }
                         echo "</td>";
                         $y=$y+1;
                    }
                    echo "<td>". $H ."</td>";
                    echo "<td>". $DO ."</td>";
                    echo "<td>". $A ."</td>";
                    echo "<td>". $BKO ."</td>";
                    echo "<td>". $CT ."</td>";
                    echo "<td>0</td>";
                    echo "<td>". $LI ."</td>";
                    echo "<td>". $EO ."</td>";
                    echo "<td>". $OT ."</td>";
                    echo "<td>". $NCI ."</td>";
                    echo "<td>". $NCO ."</td>";
                    echo "<td>". $SPECIAL_HOLIDAY ."</td>";
                    echo "</tr>";
                    $x=$x+1;
               }
          } else {
               echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
          }
          ?>
     </tbody>
</table>

</body>
</html>
<?php
 
 header("Content-type: application/vnd-ms-excel");
 
 header("Content-Disposition: attachment; filename=$title.xls");
 
 header("Pragma: no-cache");
 
 header("Expires: 0");
 
 ?>
 
<table id="tableData" class="table color-bordered-table muted-bordered-table">
     <thead>
          <tr>
               <th>Attendance Report</th>
          </tr>
          <tr>
               <th><?=$client_detail['name']?></th>
          </tr>
          <tr>
               <th></th>
          </tr>
          <tr>
               <th rowspan=3>No</th>
               <th rowspan=3>Employee ID</th>
               <th rowspan=3>Name</th>
               <th rowspan=3>Email</th>
               <th rowspan=3>Location Name</th>
               <th rowspan=3>Job Position</th>
               <th rowspan=3>Job Level</th>
               <th>Date</th>
          </tr>
          <tr>
               <?php 
                    $bulan = "1";
                    foreach ($period as $date) {
                         if($bulan==$date->format("F")){
                              echo "<th></th>";
                         }else{
                              echo "<th>".$date->format("F")."</th>";
                         }
                         $bulan = $date->format("F");
		          }
               ?>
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
          if (count($data_absence) > 0) {
               $x=0;
               foreach ($data_absence as $key => $dt) {
                    echo "<tr>";
                    echo "<td>". $x+1 ."</td>";
                    echo "<td>". $dt['employee_id'] ."</td>";
                    echo "<td>". $dt['fullname'] ."</td>";
                    echo "<td>". $dt['email'] ."</td>";
                    echo "<td>". $dt['location_name'] ."</td>";
                    echo "<td>". $dt['position'] ."</td>";
                    echo "<td>". $dt['level'] ."</td>";
                    foreach ($period as $date) {
                         if($dt['absence_date']==$date->format("Y-m-d")){
                              echo "<td>".$dt['time_in']."</td>";
                         }else{
                              echo "<th></th>";
                         }
		          }
                    echo "</tr>";
               }
          } else {
               echo "<tr><td colspan='3' align='center'>Tidak ada data</td></tr>";
          }
          ?>
     </tbody>
</table>
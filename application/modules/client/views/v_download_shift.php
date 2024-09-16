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
               <th class="tableData" colspan="20">Import Shift</th>
          </tr>
          <tr>
               <th class="tableData" colspan="20"><?=$location_detail['location_name']?></th>
          </tr>
          <tr>
               <th class="tableData"></th>
          </tr>
     </thead>
</table>
<table class="tableData1">
     <thead>
          <tr>
               <th>Employee ID</th>
               <th>Employee Name</th>
               <?php 
                    foreach ($period as $date) {
                         echo "<th>".date_format($date,"Y-m-d")."</th>";
		          }
               ?>
          </tr>
     </thead>
     <tbody>
          <?php
          if (count($employee_list) > 0) {
               foreach ($employee_list as $key => $dt) {
                    echo "<tr>";
                    echo "<td>". $dt['nik'] ."</td>";
                    echo "<td>". $dt['fullname'] ."</td>";
                    echo "</tr>";
               }
          } else {
               echo "<tr><td colspan='5' align='center'>Tidak ada data</td></tr>";
          }
          ?>
     </tbody>
</table>

</body>
</html>
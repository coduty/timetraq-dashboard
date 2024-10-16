<?php
 
 header("Content-type: application/vnd-ms-excel");
 
 header("Content-Disposition: attachment; filename=Import_Employee_Template.xls");
 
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
<table class="tableData1">
     <thead>
          <tr>
               <th>Employee ID*</th>
               <th>Employee Name*</th>
               <th>Barcode</th>
               <th>Organization*</th>
               <th>Location ID</th>
               <th>Job Level*</th>
               <th>Job Position*</th>
               <th>Position Level ID</th>
               <th>Join Date*</th>
               <th>Resign Date</th>
               <th>Status*</th>
               <th>End Date</th>
               <th>Sign Date*</th>
               <th>Email*</th>
               <th>Birthdate</th>
               <th>Birthplace</th>
               <th>Citizen ID Address*</th>
               <th>Residential Address</th>
               <th>NPWP</th>
               <th>PTKP Status</th>
               <th>Employee Tax Status</th>
               <th>Tax Config</th>
               <th>Bank Name</th>
               <th>Bank Account</th>
               <th>Bank Account Holder</th>
               <th>BPJS Ketenagakerjaan</th> 
               <th>BPJS Kesehatan</th>
               <th>Citizen ID*</th>
               <th>No HP*</th>
               <th>Telp Rumah</th>
               <th>Branch Name</th>
               <th>Religion*</th>
               <th>Gender*</th>
               <th>Marital Status*</th>
               <th>Nationality Code</th>
               <th>Currency</th>
               <th>Length Of Service</th>
               <th>Payment Schedule</th>
               <th>Approval Line</th>
               <th>Manager</th>
               <th>Grade</th>
               <th>Class</th>
               <th>Profile Picture</th> 
               <th>Group FFI</th>
          </tr>
     </thead>
     <tbody>
     </tbody>
</table>

</body>
</html>
<?php
ob_flush();
error_reporting(0);
header("Content-type: text/csv");
header("Content-Disposition: attachment; filename=$title.csv");
// clean output buffer
ob_start();
echo ",,";
foreach ($period as $date) {
    echo ",";
}
echo "\n";
echo trim("Import Shift," . $location_detail["location_name"]). ",";
foreach ($period as $date) {
    echo ",";
}
echo "\n";
echo ",,";
foreach ($period as $date) {
    echo ",";
}
echo "\n";
echo "Employee ID, Employee Name, ";
foreach ($period as $date) {
    echo date_format($date, "Y-m-d") . ",";
}
echo "\n";
if (count($employee_list) > 0) {
    foreach ($employee_list as $key => $dt) {
        echo $dt["nik"] . "," . $dt["fullname"];
        echo ",";
        foreach ($period as $date) {
            echo ",";
        }
        echo "\n";
    }
}
// flush buffer
ob_flush();
exit();


<?php
    include 'db.php';
    header("Content-type:text/csv");
    header("Content-disposition:attachment; filename = EV.csv");
    $output = fopen("php://output","w");
    fputcsv($output,array("station_name","station_location","city","connector_type","charging_power","station_status","technician_name","technician_email","Last_inspection_date"));
    $result = $conn -> query("select*from charging_stations");
    while($row = $result -> fetch_assoc()){
        fputcsv($output,$row);
    }
?>
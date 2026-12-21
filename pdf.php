<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
}
require 'vendor/autoload.php';
$result = $conn->query('select * from charging_stations');
$pdf = new TCPDF();
$pdf->addPage();
$pdf->setFont('times','I','12');
$html = '<table border="1" cell-padding="4">
            <tr>
               <td>Station name</td>
                <td>Station location</td>
                <td>City</td>
                <td>Connector type</td>
                <td>Charging power (KW)</td>
                <td>Station status</td>
                <td>Technician name</td>
                <td>Technician email</td>
                <td>Last Inspection date</td>
                <td>id</td>
            </tr>';
while($row = $result->fetch_assoc()){
    $html.= '<tr>
                <td>'.$row['station_name'].'</td>
                <td>'.$row['station_location'].'</td>
                <td>'.$row['city'].'</td>
                <td>'.$row['connector_type'].'</td>
                <td>'.$row['charging_power'].'</td>
                <td>'.$row['station_status'].'</td>
                <td>'.$row['technician_name'].'</td>
                <td>'.$row['technician_email'].'</td>
                <td>'.$row['Last_inspection_date'].'</td>
                <td>'.$row['id'].'</td>
            </tr>';
}
$html.='</table>';
$pdf->writeHtml($html,true,false,true,false,'');
$pdf->output('details.pdf','D');
?>
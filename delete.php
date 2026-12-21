<?php
include "db.php";
if(isset($_GET["id"])){
    $station_name=$_GET["id"];
    $sql=$conn->prepare("delete from charging_stations where id=?");
    $sql->bind_param("i",$id);
    if($sql->execute()){
        header("Location:dashboard.php");
    }
}
?>
<?php
    $conn = new mysqli("localhost", "root", "", "EV");
    if(!$conn){
        echo "Database not connected";
    }
    session_start();
?>
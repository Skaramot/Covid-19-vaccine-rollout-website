<?php
$conname="localhost";
$user="root";
$pass="";
$dbname="test";
$con = new mysqli($conname,$user,$pass,$dbname);
//checking connection
if ($con->connect_errno){
    echo "Failed to connect to MySQL: " . $con->connect_error;
}           
?>
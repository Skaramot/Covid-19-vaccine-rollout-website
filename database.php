<?php

/*$con = new PDO("mysql:host=localhost;dbname=fixes", 'root', '');*/
$servername = "localhost";
$username = "root";
$password = "";

$con = new PDO("mysql:host=$servername;dbname=test", $username, $password);

?>
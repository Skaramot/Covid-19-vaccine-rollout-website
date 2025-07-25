<?php
require('connection.php');
$id=$_REQUEST['id'];
$query = "INSERT INTO `eligible` SELECT * FROM `new_record` WHERE id=$id"; 
$result = mysqli_query($con,$query) or die ( mysqli_error());
$query_nm = "DELETE FROM `new_record` WHERE id=$id"; 
$results = mysqli_query($con,$query_nm) or die ( mysqli_error());
header("Location: view.php"); 
?>
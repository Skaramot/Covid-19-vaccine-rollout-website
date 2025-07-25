<?php
    session_start();
    if(!isset($_SESSION["username"]))
    {
        header("Location: log_in.php");
        exit();
    }

    
?>
 
<!DOCTYPE html>
<html>
<head>
    <title>COVID-19 VACCINATION REGISTRATION</title>
</head>

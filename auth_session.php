<?php
    session_start();
    if(!isset($_SESSION["username"]))
    {
        header("Location: log_in.php");
        exit();
    }

    
?>


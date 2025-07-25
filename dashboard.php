<?php
require('db.php');
//include auth_session.php file on all user panel pages
include("auth_session.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard - Client area</title>
    <link rel="stylesheet" href="./css/LRstyle.css" />
</head>
<body>
    <div class="form">
        <p>Hey, <?php echo $_SESSION['username']; ?>!</p>
        <p>You are now on the user dashboard page.</p>
        <p><a href="log_out.php">Logout</a></p>
        <p>
		 We would like to ask you a few questions for further assessment. Please click on the link below to be diverted to the user information page:<br> <a href="user_info.php">FURTHER ASSESSMENT</a>
	  </p>


    </div>
</body>
</html>
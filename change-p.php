<?php 
require_once("auth_session.php");
include("db.php");

if (isset($_SESSION['username'])) {
if (isset($_POST['op']) && isset($_POST['np'])
    && isset($_POST['c_np'])) {

	function validate($data){
       $data = trim($data);
	   $data = stripslashes($data);
	   $data = htmlspecialchars($data);
	   return $data;
	}

	$op = validate($_POST['op']);
	$np = validate($_POST['np']);
	$c_np = validate($_POST['c_np']);
    
    if(empty($op)){
      header("Location: change-password.php?error=Old Password is required");
	  exit();
    }else if(empty($np)){
      header("Location: change-password.php?error=New Password is required");
	  exit();
    }else if($np !== $c_np){
      header("Location: change-password.php?error=The confirmation password  does not match");
	  exit();
    }else {
    	// hashing the password
    	$op = md5($op);
    	$np = md5($np);
        $username = $_SESSION['username'];

        $sql = "SELECT password
                FROM user_system WHERE 
                username='$username' AND password='$op'";
        $result = mysqli_query($con, $sql);
        if(mysqli_num_rows($result)){
        	
        	$sql_2 = "UPDATE user_system
        	          SET password='$np'
        	          WHERE username='$username'";
        	mysqli_query($con, $sql_2);
        	header("Location: password.php?success=Your password has been changed successfully");
	        exit();

        }else {
        	header("Location: password.php?error=Incorrect password");
	        exit();
        }

    }

    
}else{
	header("Location: log_in.php");
	exit();
}

}else{
     header("Location: index.php");
     exit();
}
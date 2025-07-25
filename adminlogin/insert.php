<?php
require('connection.php');
include("auth.php");
$status = "";
$count=0;
if(isset($_POST['new']) && $_POST['new']==1){
    $trn_date = date("Y-m-d H:i:s");
    $name =$_REQUEST['firstname'];
    $age = $_REQUEST['age'];
	if($age>=18){
	     $eligible='Y';
		 $count++;
	}
	else{
		$eligible='N';
	

	}
	$submittedby = $_SESSION["username"];
    $ins_query="insert into user_system
    (`date`,`firstname`,`age`,`submittedby`)values
    ('$trn_date','$name','$age','$eligible','$submittedby')";
    mysqli_query($con,$ins_query)
    or die(mysql_error());
    $status = "New Record Inserted Successfully.
    </br></br><a href='view.php'>View Inserted Record</a>";
	
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Insert New Record</title>
<link rel="stylesheet" href="css/style.css" />
</head>
<body>
<div class="form">
<p><a href="dashboard.php">Dashboard</a> 
| <a href="view.php">View Records</a> 
| <a href="logout.php">Logout</a></p>
<div>
<h1>Insert New Record</h1>
<form name="form" method="post" action=""> 
<input type="hidden" name="new" value="1" />
<p><input type="text" name="name" placeholder="Enter Name" required /></p>
<p><input type="text" name="age" placeholder="Enter Age" required /></p>
<p><input name="submit" type="submit" value="Submit" /></p>
</form>
<p><?php echo $status; ?></p>
</div>
</div>
</body>
</html>
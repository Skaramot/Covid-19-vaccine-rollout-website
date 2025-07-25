<?php
require_once('db.php');
require_once("auth_session.php");
include("sidebar.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change</title>
    <link rel="stylesheet" href="adminlogin/css/tstyle.css" />
</head>
<body>
    <div id="content2" class="view">
        <div class="content-left">
            <h1>Personal Details</h1>
			<p>
				<?php
					$username =  $_SESSION["username"];
					$sql = "SELECT * FROM user_system WHERE username='$username' ";
					$result = mysqli_query($con, $sql);
					if(mysqli_num_rows($result))
					{
						while($row =  mysqli_fetch_array($result))
						{
							echo"******************************************************************<br>";
							echo "First Name: ".$row['firstname']."<br>";
							echo "Surname: ".$row['surname']."<br>";
							echo "Username: ".$row['username']."<br>";
							echo "Age: ".$row['age']."<br>";
							echo "Email: ".$row['email']."<br>";
							echo "Phone Number: +267 ".$row['c_number']."<br>";	
							echo "Address: ".$row['address']."<br>";
							echo "Gender: ".$row['gender']."<br>";
                            echo"******************************************************************<br>";
						}
					}	
				?>
				<div><a href="update.php" class="btn btn-default"><strong>Update Info<strong></a></div>
			</p>

		</div>
    </div>
    
</body>
</html>
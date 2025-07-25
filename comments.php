<?php
  require('db.php');
  //include auth_session.php file on all user panel pages
  include("auth_session.php");
  include("sidebar.php");

  if(isset($_SESSION['id'])!="") 
  {
    header("Location: new.php");
  }

    if (isset($_POST['signup']))
    {
      
      $username = $_SESSION['username'];
      $message = mysqli_real_escape_string($con, $_POST['message']); 
      $date_time = date("Y-m-d H:i:s");
 
    
            if(mysqli_query($con, "UPDATE user_system SET comments = '$message' WHERE user_system.username = '$username'"))
            {
                //header("location: userdash.php");
                exit();
            } 
            else {
               echo "Error: " . $sql . "" . mysqli_error($con);
            }
        }
        
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Add Comment</title>
    <link rel="stylesheet" href="adminlogin/css/tstyle.css" />
</head>
<body>
    <div class="container">
        <div class="row1">
            <div class="col-lg-8 col-offset-2">
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

                <div class="form-group">
                <p>Hey, <?php echo $_SESSION['username']; ?>!</p>
                <p>Please leave a Comment</p>
                </div>
                <div class="form-group">
                    </div> 						 
					<div class="form-group">
                        <textarea name="message" rows="10" cols="50" minlength="10" maxlength="500" placeholder="Enter your comment here"></textarea>                 
                    </div>
                    <div class="form-group">
                    <ul>
                    <li>
                    <input type="submit" class="btn btn-primary" name="signup" value="submit"><br>
                    </li>
                    </ul>       
                    </div>  					 
                </form>
            </div>
        </div>    
    </div>
</body>
</html>

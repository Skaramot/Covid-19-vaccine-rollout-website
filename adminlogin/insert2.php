<?php
 require_once("auth.php");
 require_once("connection.php");
 include("sidebaradmin.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Add new record.</title>
	<link rel="stylesheet" href="./css/tstyle.css" />
    <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">

  
	<?php
?>
</head>
<body>
    
    <div class="addcontent"><?php
    require('connection.php');
    // When form submitted, insert values into the database.
    if (isset($_POST['username'])) 
    {
        $firstname = mysqli_real_escape_string($con, $_POST['firstname']);
        $surname = mysqli_real_escape_string($con, $_POST['surname']);
        $username = mysqli_real_escape_string($con, $_POST['username']);
        $age =  mysqli_real_escape_string($con, $_POST['age']);
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $c_number = mysqli_real_escape_string($con, $_POST['c_number']);
        $address = mysqli_real_escape_string($con, $_POST['address']);
        $gender = mysqli_real_escape_string($con,$_POST['gender']);
        $password = mysqli_real_escape_string($con,$_POST['password']);
        $date_time = date("Y-m-d H:i:s");

        $query    = "INSERT into `admin_system` (firstname, surname, username, password, age, email, c_number, address, gender, date_time)
                     VALUES ('$firstname', '$surname', '$username', '" . md5($password) . "', '$age', '$email', '$c_number', '$address', '$gender', '$date_time')";
        $result   = mysqli_query($con, $query);

        if ($result) 
        {

            echo "<div class='form'>
                  <h3>You are registered successfully.</h3><br/>
                  <p class='link'>back to <a href='manager.php'>Home</a></p>
                  </div>";
        } 
        else
        {
            echo "<div class='form'>
                  <h3>Required fields are missing.</h3><br/>
                  <p class='link'>Click here to <a href='insert2.php'>register</a> again.</p>
                  </div>";
        }
    }
    else 
    {
?>
    <form class="form" action="" method="post">
        <h1 class="login-title">Registration</h1>
        <input type="text" class="login-input" name="firstname" placeholder="Firstname" required />
        <input type="text" class="login-input" name="surname" placeholder="Surname" required />
        <input type="text" class="login-input" name="username" placeholder="Username" required />
        <input type="text" class="login-input" name="age" placeholder="Age" required />
        <input type="text" class="login-input" name="email" placeholder="Email Address">
        <input type="text" class="login-input" name="c_number" placeholder="Contact Number" required />
        <input type="text" class="login-input" name="address" placeholder="Physical Address" required />
        <p><b>Gender:</b><input type="radio" name="gender" value="M" />Male
               <input type="radio" name="gender" value="F" />Female 
               <input type="radio" name="gender" value="O" />Other</p>
               <ul>
                   <li> <input type="password" class="login-input" name="password" placeholder="Password" required /></li>
                   <li><input type="submit" name="submit" value="Register" class="login-button"></li>
               </ul>
</form>

</div>
    </div>
    <?php } ?>
    </div>
</body>
</html>
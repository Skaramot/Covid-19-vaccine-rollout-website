<?php
  require_once("db.php");
  require_once("auth_session.php");
  include("../sidebar.php");
  $username =  $_SESSION["username"];
  $results = mysqli_query($con, "SELECT * FROM user_system where username = '$username'");
  $users = mysqli_fetch_all($results, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <link rel="stylesheet" href="../adminlogin/css/tstyle.css"/>
  <title>Image Preview and Upload</title>
  <style>
      img {
        width: 150px;
        height: 150px;
        border-radius: 100px;
        margin-right: 10px;
        object-fit: cover;
      }
      p.username {
        font-weight: bold;
      }
      em {
        color: blueviolet;
        font-style: normal;
      }

      li{
        list-style-type: none;
      }
      .link{
        color: #120e53;
        text-decoration: none;
        text-transform: uppercase;
        font-size: 15px;
}
      }
    </style>
</head>
<body>
  <div class="container">
    <div class="row">
      <div class="col-4 offset-md-4" style="margin-top: 30px;">
        <br>
        <br>
          <thead>
           <br> <th>Image</th><br>
          </thead>
          <tbody>
            <?php foreach ($users as $user): ?>
              <tr>
                <td> <img src="<?php echo 'images/' . $user['c_picture'] ?>" width="250" height="250" alt=""> </td>
                <li><p class="link"><a href="form.php">update</a></p></li>
						<?php
						$username =  $_SESSION["username"];
						echo"<br>******************************************************************<br>";
						echo "First Name: ".$user['firstname']."<br>";
						echo "Surname: ".$user['surname']."<br>";
						echo "Username: ".$user['username']."<br>";
						echo "Age: ".$user['age']."<br>";
						echo "Email: ".$user['email']."<br>";
						echo "Phone Number: +267 ".$user['c_number']."<br>";	
						echo "Address: ".$user['address']."<br>";
						echo "Gender: ".$user['gender']."<br>";
						 
				?>
              </tr>
            <?php endforeach; ?>
          </tbody>
      </div>
    </div>
  </div>
</body>
</html>
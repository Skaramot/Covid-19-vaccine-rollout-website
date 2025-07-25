<?php
require('connection.php');
require("auth.php");
include("sidebaradmin.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin|Dashboard</title>
    <link rel="stylesheet" href="css/tstyle.css" />
    <link rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css">
</head>
<body>

    <section class="boxes">
        <div class="box1">
            <h3>Number registered users  </h3>
            <?php 
                $query="Select * from user_system ORDER BY id asc;";
                $result = mysqli_query($con,$query);

                $row = mysqli_num_rows($result);

                echo '<h1> '.$row.'</h1>';
            ?>
           
        </div>
        <div class="box">
            <h3>Number of eligible users</h3>
             <?php 
                $query="Select * from eligible ORDER BY date_time desc;";
                $result = mysqli_query($con,$query);

                $row = mysqli_num_rows($result);

                echo '<h1> '.$row.'</h1>';
            ?>
        </div>
    </section>
   


    <div class="view">
        <div class="table">
            <p>
                <table>
                    <thead>
                        <tr>
                        <th><strong>ID</strong></th>
                        <th><strong>NAME</strong></th>
                        <th><strong>SURNAME</strong></th>
                        <th><strong>USERNAME</strong></th>
                        <th><strong>AGE</strong></th>
                        <th><strong>EMAIL</strong></th>
                        <th><strong>PHONE</strong></th>
                        <th><strong>GENDER</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sel_query="Select * from eligible ORDER BY date_time desc;";
                            $result = mysqli_query($con,$sel_query);
                            while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr><td><?php echo $row["id"]; ?></td>
                            <td><?php echo $row["firstname"]; ?></td>
                            <td><?php echo $row["surname"]; ?></td>
                            <td><?php echo $row["username"]; ?></td>
                            <td><?php echo $row["age"]; ?></td>
                            <td><?php echo $row["email"]; ?></td>
                            <td><?php echo $row["c_number"]; ?></td>
                            <td><?php echo $row["gender"]; ?></td>
                            </td>
                            </td>
                            </tr>
                            <?php } ?>
                    </tbody>
                </table>
            </p>
        </div>
    </div>
</body>
</html>
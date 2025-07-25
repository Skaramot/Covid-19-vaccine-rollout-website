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
    <title>Document</title>
    <link rel="stylesheet" href="css/tstyle.css" />
</head>
<body>
    
<div class="view">
        <div class="table">
            <h2>User Comments</h2>
            <p>
                <table>
                    <thead>
                        <tr>
                        <th><strong>NAME</strong></th>
                        <th><strong>USERNAME</strong></th>
                        <th><strong>COMMENT</strong></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sel_query="Select * from user_system;";
                            $result = mysqli_query($con,$sel_query);
                            while($row = mysqli_fetch_assoc($result)) { ?>
                            <td><?php echo $row["firstname"]; ?></td>
                            <td><?php echo $row["username"]; ?></td>
                            <td><?php echo $row["comments"]; ?></td>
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
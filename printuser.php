<!DOCTYPE html>
<body>
    <p>
        <H1>Personal details</H1>
        <?php
        include('db.php');
        session_start();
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
            }
        }	
        ?>
    </p>
    <p>
    <div><a href="update.php" class="btn btn-default"><strong>update<strong></a></div>
    <a href="userdash.php" class="btn btn-default"><strong>Return to dashboard<strong></a>
    </p>
</body>
</html>

<?php
    session_start();
    include("user.php");
    $success="";
?>
<?php
if (isset($_POST['change']))
{
    if($_POST['searchby']=="password"){
        //redirect to update password
    }
    if (isset($_POST['searchby']))
    {
        $searchby=$_POST['searchby'];
        if (isset($_POST['value']))
        {
            //call method from class
            $value=$_POST['value']; 
            $user=unserialize($_SESSION['user']);
            $success=$user->update($searchby,$value);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="adminlogin/css/tstyle.css" />
</head>

<form method="post">
    <body>
    <?php echo $success ?>
    <div class="container">
        <div class="row">
        <div class="form-group">
                <label>column you would like to update:</label><br>
                <select type="searchby" name=" searchby" class="form-control" value="" required="">
                <option value="firstname">Firstname</option>
                <option value="surname">Surname</option>
                <option value="address">Address</option>
                <option value="c_number">Contact Number</option>
                <option value="email">Email</option>
                <option value="zone">zone</option>
                </select>
        </div>
        <div class="form-group">
            <p>what would you like to change the value to:
            <input type="text" name="value" class="form-control" value="" maxlength="50" required="">
            </p>
        </div> 
        <div><input type="submit" class="btn btn-primary" name="change" value="Change"><br></div>
        <a href="userdash.php" class="btn btn-default"><strong>Return to dashboard<strong></a>
        </div>
    </div>
    </body>
</form>
</html>

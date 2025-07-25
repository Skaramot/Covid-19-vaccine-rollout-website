<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Login</title>
    <link rel="stylesheet" href="./css/LRstyle.css"/>
</head>
<body>
<?php
    require('user.php');
    session_start();
    
    // When form submitted, check and create user session.
    if (isset($_POST['username'])) 
    {
       
        $username = stripslashes($_POST['username']);
        $password = stripslashes($_POST['password']);

        $login=new User(0,"","",$username,0,"","","","",$password,"","","",null);
        $login=$login->login($login->getUsername(),$login->getPassword());
    } 
    else 
    {
?>
<div id="login">
<form class="form" method="post" name="login">
        <h1 class="login-title">Login</h1>
        <input type="text" class="login-input" name="username" placeholder="Username" autofocus="true"/>
        <input type="password" class="login-input" name="password" placeholder="Password"/>
        <ul>
        <input type="submit" value="Login" name="submit" class="login-button"/>
        <p class="link"><a href="reg_new.php">New Registration</a></p>
        <p class="link"><a href="adminlogin/login.php">Admin Page</a></p>
        </ul>
       
  </form>
</div>
    
<?php
    }
?>
</body>
</html>
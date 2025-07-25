<?php
  require_once "user.php";
  if(isset($_SESSION['id'])!="") 
  {
   header("Location: dashboard.php");
  }
    if (isset($_POST['signup']))
    {
      $id=$_POST['id'];
      $firstname = $_POST['firstname'];
      $surname = $_POST['surname'];
      $username = $_POST['username'];
      $age =  $_POST['age'];
      $email = $_POST['email'];
      $c_number = $_POST['c_number'];
      $address = $_POST['address'];
      $gender = $_POST['gender'];
      $password = $_POST['password'];
      $contracted = $_POST['contracted'];
      $c_illness = $_POST['c_illness'];
      $zone = $_POST['zone'];
      $date_time = date("Y-m-d H:i:s");
      $age = (int)$age;
        

        if (!preg_match("/^[a-zA-Z ]+$/",$firstname)) 
        {
            $firstname_error = "Name must contain only alphabets and space";
        }
        if (!preg_match("/^[a-zA-Z ]+$/",$surname)) 
        {
            $surname_error = "Name must contain only alphabets and space";
        }
        if ($age < 16 || $age > 100)
        {
            $age_error= "You must be between 16 and 100 years old";
        }
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)) 
        {
            $email_error = "Please Enter Valid Email ID";
        }
        if(strlen($address) <= 20) 
        {
            $address_error = " minimum of 20 characters";
        }       
        if(strlen($c_number) <= 15) 
        {
            $c_number_error = "Phone number must be maximum of 15 characters";
        }
       
        $user=new User($id,$firstname,$surname,$username,$age,$email,$c_number,$address,$gender,$password,$contracted,$c_illness,$zone,$date_time);
        
        if($age>55 || $contracted == "Yes" || $c_illness == "Yes")
        {
            $user->inserteligible();
        }
        $user->insert();
    }
?>
<!DOCTYPE html>
<html >
<head>
    <meta charset="UTF-8">
    <title>REGISTRATION</title>
    <link rel="stylesheet" href="./css/LRstyle.css"/>
</head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-offset-2">
                    <div class="page-header">
                        <h2>REGISTER</h2>
                    </div>
                    <p>Please fill all fields in the form</p>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        
                        <div class="form-group">
                            <input type="text" name="id" class="form-control" value="" maxlength="11" placeholder="ID" required="">
                        </div>
                        <div class="form-group">
                            <input type="firstname" name="firstname" class="form-control" value="" maxlength="50" placeholder="Firstname" required="">
                            <span class="text-danger"><?php if (isset($name_error)) echo $firstname_error; ?></span>
                        </div>

                        <div class="form-group">
                            <input type="surname" name="surname" class="form-control" value="" maxlength="50" placeholder="Lastname" required="">
                            <span class="text-danger"><?php if (isset($name_error)) echo $surname_error; ?></span>
                        </div>

                        <div class="form-group">
                            <input type="text" name="username" class="form-control" value="" maxlength="50" placeholder="Username" required="">
                        </div>

                        <div class="form-group">
                            <input type="age" name="age" class="form-control" value="" placeholder="Age" required="">
                            <span class="text-danger"><?php if (isset($age_error)) echo $age_error; ?></span>
                        </div> 

                        <div class="form-group ">
                            <input type="email" name="email" class="form-control" value="" maxlength="50" placeholder="E-mail">
                            <span class="text-danger"><?php if (isset($email_error)) echo $email_error; ?></span>
                        </div>

                        <div class="form-group">
                            <input type="text" name="c_number" class="form-control" value="" maxlength="15" placeholder="Contact Number" required="">
                            <span class="text-danger"><?php if (isset($c_number_error)) echo $c_number_error; ?></span>
                        </div>

                        <div class="form-group">
                            <input type="text" name="address" class="form-control" value="" maxlength="50" placeholder="Physical Address" required="">
                            <span class="text-danger"><?php if (isset($address_error)) echo $address; ?></span>
                        </div>

                        <div class="form-group">
                            <p><b>Gender:</b>
                                <input type="radio" name="gender" class="form-control" value="M" />Male
                                <input type="radio" name="gender" class="form-control" value="F" />Female 
                                <input type="radio" name="gender" class="form-control" value="O" />Other
                            </p>
                        </div> 

                        <div class="form-group">
                            <label>Have you contracted COVID-19 before?</label><br>
                            <select type="choice" name="contracted" class="form-control" value="" required="">
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                            <span class="text-danger"><?php if (isset($contracted_error)) echo $contracted_error; ?></span>
                        </div>

                        <div class="form-group">
                            <label>Do you currently have an illness?</label><br>
                            <select type="choice" name=" c_illness" class="form-control" value="" >
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Select the Covid-19 Zone you are currently at:</label><br>
                            <select type="choice" name=" zone" class="form-control" value="" required="">
                                <option value="zone1">zone 1</option>
                                <option value="zone2">zone 2</option>
                                <option value="zone3">zone 3</option>
                                <option value="zone4">zone 4</option>
                                <option value="zone5">zone 5</option>
                                <option value="zone6">zone 6</option>
                                <option value="zone7">zone 7</option>
                                <option value="zone8">zone 8</option>
                                <option value="zones9">zone 9</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control" name="password" placeholder="Password" required /> 
                        </div>  
                        <div class="form-group">
                            <ul>
                                <li> <input type="submit" class="btn btn-primary" name="signup" value="submit"><br></li>
                                <li><p class="link"><a href="log_in.php">Click to Login</a></p></li>
                            </ul>
                        </div>

                    </form>

                </div>
            </div>    
        </div>
    </body>
</html>
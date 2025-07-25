<?php
session_start();
include("user.php");
require ("family.php");
include("sidebar.php");
if(isset($_SESSION['username'])=="") {
    header("Location: dashboard.php");
}

if (isset($_POST['signup']))
{   
    $id= $_POST['id'];
    $fullname = $_POST['fullname'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $age = $_POST['age'];
    $contracted = $_POST['contracted'];
    $c_illness = $_POST['c_illness'];
    $gender = $_POST['vaccinated'];
    $date_time = date("Y-m-d H:i:s");
    $zone = $_POST['zone'];
    $email = $_POST['email']; 

    if (!preg_match("/^[a-zA-Z ]+$/",$fullname)) 
    {
        $name_error = "Name must contain only alphabets and space";
    }
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)) 
    {
        $email_error = "Please Enter Valid Email ID";
    }
    if(strlen($address) < 20) 
    {
        $address_error = " minimum of 19 characters";
    }       
    if(strlen($mobile) < 15) 
    {
        $mobile_error = "Mobile number must be minimum of 14 characters";
    }
    
    
    $person= new Family($id,$fullname,$age,$email,$mobile,$address,$gender,$contracted,$c_illness,$zone,$date_time);
    $person->insert();
}    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FAMILY REGISTRATION</title>
    <link rel="stylesheet" href="./css/tstyle.css" />
<style>
</style>
</head>
<body>
<div class="container">
        <div class="row">
            <div class="col-lg-8 col-offset-2">
                <div class="page-header">
                    <h2>FAMILY REGISTRATION </h2>
                </div>
                <p>Please fill all fields in the form</p>
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                    <div class="form-group">
                        <input type="text" name="name" class="form-control" value="" maxlength="50" placeholder="Name" required="">
                        <span class="text-danger"><?php if (isset($name_error)) echo $name_error; ?></span>
                    </div>
                    <div class="form-group ">
                        <input type="email" name="email" class="form-control" value="" maxlength="30" placeholder="Email" required="">
                        <span class="text-danger"><?php if (isset($email_error)) echo $email_error; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="text" name="mobile" class="form-control" value="" maxlength="15" placeholder="Phone Number" required="">
                        <span class="text-danger"><?php if (isset($mobile_error)) echo $mobile_error; ?></span>
                    </div>
                    <div class="form-group">
                        <input type="text" name="address" class="form-control" value="" maxlength="20" placeholder="Physical Address" required="">
                        <span class="text-danger"><?php if (isset($address_error)) echo $address_error; ?></span>
                    </div>  
                       <div class="form-group">
                       <input type="text" name="age" class="form-control" value="" maxlength="8" placeholder="age" required="">
                    </div> 
					  <div class="form-group">
					  <label>Has your family member contracted COVID-19 before?</label><br>
                      <select type="choice" name="contracted" class="form-control" value="" required="">
                     <option value="Yes">Yes</option>
                      <option value="No">No</option>
                       </select>
					<span class="text-danger"><?php if (isset($contracted_error)) echo $contracted_error; ?></span>
					     </div> 
                    <br>			
                    <div class="form-group">
					  <label>Does your family member currently have an illness?</label><br>
                      <select type="choice" name=" c_illness" class="form-control" value="" >
                     <option value="Yes">Yes</option>
                      <option value="No">No</option>
                       </select>
                    </div>	 
					 <div class="form-group">
					  <label>Select the Covid-19 Zone your family member is currently at:</label><br>
                      <select type="choice" name=" zone" class="form-control" value="" required="">
                     <option value="zone 1">zone 1</option>
                      <option value="zone 2">zone 2</option>
					  <option value="zone 3">zone 3</option>
                     <option value="zone 4">zone 4</option>
                     <option value="zone 5">zone 5</option>
                      <option value="zone 6">zone 6</option>
                       <option value="zone 7">zone 7</option>
					 <option value="zone 8">zone 8</option>
						 <option value="zone 9">zone 9</option>
                       </select>
                       <ul>
                           <li> <input type="submit" class="form-group" name="signup" value="submit"><br></li>
                       </ul>		 
                </form>
            </div>
        </div>    
    </div>
</body>
</html>

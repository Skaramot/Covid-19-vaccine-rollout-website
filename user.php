<?php
class User{
    protected $id;
    protected $firstname;
    protected $surname;
    protected $username;
    protected $age;
    protected $email;
    protected $c_number;
    protected $address;
    protected $gender;
    protected $password;
    protected $date_time;
    protected $contracted;
    protected $c_illness;
    protected $zone;
    protected $profile;
    
    //constructor
    function __construct($id,$firstname,$surname,$username,$age,$email,$c_number,$address,$gender,$password,$contracted,$c_illness,$zone,$date_time)
    {
        $this->id=$id;
        $this->firstname=$firstname;
        $this->surname=$surname;
        $this->username=$username;
        $this->age=$age;
        $this->email=$email;
        $this->c_number=$c_number;
        $this->address=$address;
        $this->gender=$gender;
        $this->date_time=$date_time;
        $this->password=$password;
        $this->contracted=$contracted;
        $this->c_illness=$c_illness;
        $this->zone=$zone;
        $this->profile="";
    }
    //setters
    function setId($id){$this->id=$id;}
    function setFirstname($firstname){$this->firstname=$firstname;}
    function setSurname($surname){$this->surname=$surname;}
    function setUsername($username){$this->username=$username;}
    function setAge($age){$this->age=$age;}
    function setEmail($email){$this->email=$email;}
    function setC_number($c_number){$this->c_number=$c_number;}
    function setAddress($address){$this->address=$address;}
    function setGender($gender){$this->gender=$gender;}
    function setDate_time($date_time){$this->date_time=$date_time;}
    function setPassword($password){$this->password=$password;}
    function setContracted($contracted){$this->contracted=$contracted;}
    function setC_illness($c_illness){$this->c_illness=$c_illness;}
    function setZone($zone){$this->zone=$zone;}
    function setProfile($profile){$this->profile=$profile;}
    //getters
    function getId(){return $this->id;}
    function getFirstname(){return $this->firstname;}
    function getSurname(){return $this->surname;}
    function getUsername(){return $this->username;}
    function getAge(){return $this->age;}
    function getEmail(){return $this->email;}
    function getC_number(){return $this->c_number;}
    function getAddress(){return $this->address;}
    function getGender(){return $this->gender;}
    function getDate_time(){return $this->date_time;}
    function getPassword(){return $this->password;}
    function getContracted(){return $this->contracted;}
    function getC_illness(){return $this->c_illness;}
    function getZone(){return $this->zone;}
    function getProfile(){return $this->profile;}

    function insert(){
        //adding to database
        include("db.php");
        $conn=$con;
        $mysql="INSERT INTO user_system (id,firstname, surname, username, password, age, email, c_number, address, gender, contracted, c_illness, zone, date_time) 
        VALUES ('" .$this->id. "', '" . $this->firstname . "', '" . $this->surname. "', '" . $this->username . "', '" . md5($this->password) . "', '" . $this->age . "', '" . $this->email . "', '" . $this->c_number . "',
         '" . $this->address . "', '" . $this->gender . "', '" . $this->contracted . "', '" . $this->c_illness . "', '" . $this->zone . "', '" . $this->date_time . "')";
        
        if($result=$conn->query($mysql))
        {
         
         header("location: log_in.php");
         
        } 
        else 
        {
           echo "<div class='form'>
           <h3>Required fields are missing.</h3><br/>
           <p class='link'>Click here to <a href='register.php'>register</a> again.</p>
           </div>";
 
        }
        $conn->close();
    }
    function inserteligible(){
        //adding to database
        include("db.php");
        $conn=$con;
        $mysql="INSERT INTO eligible (id,firstname, surname, username, password, age, email, c_number, address, gender, contracted, c_illness, zone, date_time) 
        VALUES ('" .$this->id. "', '" . $this->firstname . "', '" . $this->surname. "', '" . $this->username . "', '" . md5($this->password) . "', '" . $this->age . "', '" . $this->email . "', '" . $this->c_number . "',
         '" . $this->address . "', '" . $this->gender . "', '" . $this->contracted . "', '" . $this->c_illness . "', '" . $this->zone . "', '" . $this->date_time . "')";
        
        if($result=$conn->query($mysql))
        {
         
         //
         
        } 
        else 
        {
           echo "<div class='form'>
           <h3>Required fields are missing.</h3><br/>
           <p class='link'>Click here to <a href='register.php'>register</a> again.</p>
           </div>";
 
        }
        $conn->close();
    }
    function login($username,$password)
    {
        include("db.php");
        $conn=$con;
        $mysql = "SELECT * FROM `user_system` WHERE username='$username' AND password='" . md5($password) . "'";
        $result = $conn->query($mysql) or die(mysqli_error($conn));
        $rows = mysqli_num_rows($result);

        if ($rows == 1)
        {
            $_SESSION['username'] = $username;
            $result=mysqli_fetch_array($result);
            $id=$result['id'];
            $firstname = $result['firstname'];
            $surname = $result['surname'];
            $username = $result['username'];
            $age =  $result['age'];
            $email = $result['email'];
            $c_number = $result['c_number'];
            $address = $result['address'];
            $gender = $result['gender'];
            $password = $result['password'];
            $contracted = $result['contracted'];
            $c_illness = $result['c_illness'];
            $zone = $result['zone'];
            $date_time = date("Y-m-d H:i:s");
            //$profile=$result['profile'];
            $user=new User($id,$firstname,$surname,$username,$age,$email,$c_number,$address,$gender,$password,$contracted,$c_illness,$zone,$date_time);
            $_SESSION['user']=serialize($user);
            header("location: userdash.php");
        } 
        else 
        {
            echo "<div class='form'>
                  <h3>Incorrect Username/password.</h3><br/>
                  <p class='link'>Click here to <a href='log_in.php'>Login</a> again.</p>
                  </div>";
        }
    }
    function logout(){
        session_start();
        // Destroy session
        if(session_destroy()) 
        {
            $_SESSION['user']="";
            // Redirecting To Home Page
            header("Location: index.php");
        }
    }
    function update($by,$value)
    {
        include("db.php");
        $user=unserialize($_SESSION['user']);
        $username=$user->getUsername();
        $conn=$con;
        $mysql = "UPDATE `user_system` SET $by='$value' WHERE username='$username'";
        $result = $conn->query($mysql) or die(mysqli_error($con));
    
        $mysql = "SELECT * FROM `user_system` WHERE username='$username'";
        $result = $conn->query($mysql) or die(mysqli_error($con));
        $result=mysqli_fetch_array($result);
        $id=$result['id'];
        $firstname = $result['firstname'];
        $surname = $result['surname'];
        $username = $result['username'];
        $age =  $result['age'];
        $email = $result['email'];
        $c_number = $result['c_number'];
        $address = $result['address'];
        $gender = $result['gender'];
        $password = $result['password'];
        $contracted = $result['contracted'];
        $c_illness = $result['c_illness'];
        $zone = $result['zone'];
        $date_time = date("Y-m-d H:i:s");
        $success="";
        //$profile=$result['profile'];
        $user=new User($id,$firstname,$surname,$username,$age,$email,$c_number,$address,$gender,$password,$contracted,$c_illness,$zone,$date_time);
        $_SESSION['user']=serialize($user);
        // Redirect to user dashboard page
        if ($result){
            $success="<div class='row'><h2><STRONG>successfully changed $by to $value</STRONG></h2></div>";
            
        }
        return $success;
    }
}
function change_profile_image($username,$file_temp,$file_ext){
    include("db.php");
    $file_path='images/user/'.substr(md5(time()),0,10).'.'.$file_ext;
    move_uploaded_file($file_temp, $file_path);
    $mysql="UPDATE 'user_system' SET 'profile'= '".$file_path."' WHERE 'username'=".$username;
    $result = $con->query($mysql) or die(mysqli_error($con));
    return $file_path;
}
?>
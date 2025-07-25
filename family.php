<?php
class Family{
    protected $username;
    protected $id;
    protected $fullname;
    protected $age;
    protected $email;
    protected $c_number;
    protected $address;
    protected $gender;
    protected $date_time;
    protected $contracted;
    protected $c_illness;
    protected $zone;

    //constructor
    function __construct($id,$fullname,$age,$email,$c_number,$address,$gender,$contracted,$c_illness,$zone,$date_time)
    {
        $this->username=$_SESSION['user']->getUsername();
        $this->id=$id;
        $this->fullname=$fullname;
        $this->age=$age;
        $this->gender=$gender;
        $this->email=$email;
        $this->c_number=$c_number;
        $this->address=$address;
        
        $this->date_time=$date_time;
        $this->contracted=$contracted;
        $this->c_illness=$c_illness;
        $this->zone=$zone;
    }
    function insert(){
        include("db.php");
        $conn=$con;
        $mysql="INSERT INTO family_registration (username, id, fullname, age, gender, mobile, email, address, c_illness, contracted, zone, date_time) 
        VALUES ('" .$this->username . "', '" .$this->id. "', '" . $this->fullname . "', '" . $this->age . "', '" .$this->gender . "', '" . $this->c_number . "',
        '" . $this->email . "', '" . $this->address . "', '" .  $this->c_illness . "', '" . $this->contracted . "', '" . $this->zone . "', '" . $this->date_time . "')";
        
        if($conn->query($mysql))
        {
         
         header("location: userdash.php");
         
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
     //setters
     function setId($id){$this->id=$id;}
     function setFullname($fullname){$this->fullname=$fullname;}
     function setUsername($username){$this->username=$username;}
     function setAge($age){$this->age=$age;}
     function setEmail($email){$this->email=$email;}
     function setC_number($c_number){$this->c_number=$c_number;}
     function setAddress($address){$this->address=$address;}
     function setGender($gender){$this->gender=$gender;}
     function setDate_time($date_time){$this->date_time=$date_time;}
     function setContracted($contracted){$this->contracted=$contracted;}
     function setC_illness($c_illness){$this->c_illness=$c_illness;}
     function setZone($zone){$this->zone=$zone;}
     //getters
     function getId(){return $this->id;}
     function getFullname(){return $this->fullname;}
     function getUsername(){return $this->username;}
     function getAge(){return $this->age;}
     function getEmail(){return $this->email;}
     function getC_number(){return $this->c_number;}
     function getAddress(){return $this->address;}
     function getGender(){return $this->gender;}
     function getDate_time(){return $this->date_time;}
     function getContracted(){return $this->contracted;}
     function getC_illness(){return $this->c_illness;}
     function getZone(){return $this->zone;}
}
?>
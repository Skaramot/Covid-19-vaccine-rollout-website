<?php
include("user.php");
function eligible($user){
    if($age>55 || $contracted == "Yes" || $c_illness == "Yes")
    {
        $user->inserteligible();
    }
}
?>
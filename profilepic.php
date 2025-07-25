<?php
include("user.php");
if(isset($_FILES['profile'])){
    if (empty($_FILES['profile']['name'])===true){
        echo "please choose a file";
    }
    else{
        $allowed=array('jpeg','jpg','png');
        $file_name=$_FILES['profile']['name'];
        $file_ext=strtolower(end(explode('.',$file_name)));
        $file_temp=$_FILES['profile']['tmp_name'];

        if(in_array($file_ext,$allowed)){
            $profile=change_profile_image($username,$file_temp,$file_ext);
        }
        else{
            echo "allowed file extensions";
            echo implode(', ',$allowed);
        }
    }
}
if (empty($profile)===false){
    echo '<img src="',$profile,'"alt="',$username,'\'s Profile image">';
}
?>
<!DOCTYPE html>
<html>
    <h1>update profile pic</h1>
    <body>
        <form action="" method="post" enctype="multipart/form-data">
            <div>
            <input type="file" name="profile" required="">
            <input type="submit" class="btn btn-primary" name="signup" value="submit">
            </div>
        </form>
    </body>
</html>
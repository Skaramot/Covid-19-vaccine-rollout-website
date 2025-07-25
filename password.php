<?php
require_once('db.php');
require_once("auth_session.php");
include("sidebar.php");
    
if (isset($_SESSION['username'])) {

    ?>
   <!DOCTYPE html>
   <html>
   <head>
       <title>Change Password</title>
       <link rel="stylesheet" type="text/css" href="adminlogin/css/tstyle.css">
   </head>
   <body>
       <div class="container">
           <div class="row1">
               <div class="col-lg-8 col-offset-2">
                   <form action="change-p.php" method="post">
                <h2>Change Password</h2>
                <?php if (isset($_GET['error'])) { ?>
                    <p class="error"><?php echo $_GET['error']; ?></p>
                <?php } ?>
    
                <?php if (isset($_GET['success'])) { ?>
                <p class="success"><?php echo $_GET['success']; ?></p>
                <?php } ?>
                <div class="form-group">
                    <input type="password" 
                    name="op" 
                    placeholder="Old Password">
                    <br>
                </div>

                <div class="form-group">
                    <input type="password" 
                    name="np" 
                    placeholder="New Password">
                    <br>
                </div>

                <div class="form-group">     
                    <input type="password" 
                    name="c_np" 
                    placeholder="Confirm New Password">
                    <br>
                </div>
                <div class="form-group">
                    <button type="submit">CHANGE</button>
                    <a href="userdash.php" class="ca">HOME</a>
                </div>
                
    
                
    
    
                
            </form>
               </div>
           </div>
       </div>
       
   </body>
   </html>
   
   <?php 
   }else{
        header("Location: index.php");
        exit();
   }
    ?>
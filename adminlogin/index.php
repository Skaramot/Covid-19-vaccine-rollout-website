<?php
//include auth.php file on all secure pages
include("auth.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Page </title>
<link rel="stylesheet" href="css/tstyle.css" />
</head>
<body>
  <header>
  <div class="container">
<p>Welcome Admin <?php echo $_SESSION['username']; ?></p>
<p>This is admin home page.</p>
  </header>

<?php
?>
</div>
</body>
</html>
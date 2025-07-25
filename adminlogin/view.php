<?php
require('connection.php');
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Records</title>
<link rel="stylesheet" href="css/tstyle.css" />
</head>
<body>
<div class="view">


<div class="table">
<p>

<table>
<thead>
<tr>

<th><strong>DATE-TIME</strong></th>
<th><strong>FIRST_NAME</strong></th>
<th><strong>SURNAME</strong></th>
<th><strong>USERNAME</strong></th>
<th><strong>AGE</strong></th>
<th><strong>EMAIL</strong></th>
<th><strong>C_NUMBER</strong></th>
<th><strong>ADDRESS</strong></th>
<th><strong>GENDER</strong></th>
<th><strong>approve</strong></th>
<th><strong>disapprove</strong></th>
</tr>
</thead>
<tbody>
<?php
$sel_query="Select * from user_system ORDER BY date_time desc;";
$result = mysqli_query($con,$sel_query);
while($row = mysqli_fetch_assoc($result)) { ?>
<tr><td align="center"><?php echo $row["date_time"]; ?></td>
<td><?php echo $row["firstname"]; ?></td>
<td><?php echo $row["surname"]; ?></td>
<td><?php echo $row["username"]; ?></td>
<td><?php echo $row["age"]; ?></td>
<td><?php echo $row["email"]; ?></td>
<td><?php echo $row["c_number"]; ?></td>
<td><?php echo $row["address"]; ?></td>
<td><?php echo $row["gender"]; ?></td>
<td align="left">
<a href="approve.php?id=<?php echo $row["id"]; ?>">Yes</a><td align="right"><a href="disapprove.php?id=<?php echo $row["id"]; ?>">No</a>
</td>
</td>
</tr>
<?php } ?>
</tbody>
</table>
</p>
</div>

<ul>
    <li><a href="vieweligible.php">view eligible records</a> </li>
<li><a href="viewnoteligible.php">view not eligible records</a></li>
</ul>
</div>
</body>
</html>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<body class="index"  >	
<div id="user-menu-wrapper">
<div id="user-menu" class="content">
<ul id="header-menu">
</div>
<div align="center"><font color="#CC0099"><strong><h1>online university</h1></strong></font></div>
</div>
<li class="first"><a id="header-signin" href="adminhome.html">HOME</a></li>
</ul></div>
</div>
<div id="header-wrapper">
<div id="header" class="content">
<div class="logo">
<a href="/"><img id="header-logo" alt="My Store" src="../images/logo.png" /></a>
<p><div align="center"><font color="#000000" size="+1"><strong> STUDENT DETAILS </strong></font></div></p>
<?php
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$result = mysqli_query($con,"SELECT * FROM student");
echo "<table border='1' bgcolor='#DA6EED' width='100%'>
<tr>
<th>REG ID</th>
<th>NAME</th>
<th>FATHER NAME</th>
<th>FATHER OCCUPATION</th>
<th>GENDER</th>
<th>EMAIL</th>
<th>DEGREE</th>
<th>DEPARTMENT</th>
<th>ADDRESS</th>
</tr>";

while($row = mysqli_fetch_array($result)) {
  echo "<tr>";
  echo "<td>" . $row['reg'] . "</td>";
  echo "<td>" . $row['name'] . "</td>";
  echo "<td>" . $row['fname'] . "</td>";
  echo "<td>" . $row['focc'] . "</td>";
  //echo "<td>" . $row['dob'] . "</td>";
  echo "<td>" . $row['gender'] . "</td>";
  echo "<td>" . $row['email'] . "</td>";
  echo "<td>" . $row['degree'] . "</td>";
  echo "<td>" . $row['department'] . "</td>";
  echo "<td>" . $row['address'] . "</td>";
  echo "</tr>";
}

echo "</table>";
mysqli_close($con);
echo "<p><a href='view_attendance.php'>View Attendance Details</a><p/>";
echo "<p><a href='view_stdans.php'>View Student Answer sheet</a><p/>";
?>
</body>
</html>
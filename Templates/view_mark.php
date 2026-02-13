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
<li class="first"><a id="header-signin" href="Adminhome.html">HOME</a></li>
</ul></div>
</div>
<div id="header-wrapper">
<div id="header" class="content">
<div class="logo">
<a href="/"><img id="header-logo" alt="My Store" src="../images/logo.png" /></a>
<p><div align="center"><font color="#000000" size="+1"><strong> MARK DETAILS </strong></font></div></p>
<?php
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$result = mysqli_query($con,"SELECT * FROM mark");
echo "<table border='1' bgcolor='#B7EEF3' width='100%'>
<tr>
<th>SEM NO</th>
<th>REG ID</th>
<th>STUDENT NAME</th>
<th>SUBJECT 1</th>
<th>SUBJECT 2</th>
<th>SUBJECT 3</th>
<th>SUBJECT 4</th>
<th>SUBJECT 5</th>
<th>STATUS</th>
</tr>";

while($row = mysqli_fetch_array($result)) {
  echo "<tr>";
  echo "<td>" . $row['sem'] . "</td>";
  echo "<td>" . $row['reg'] . "</td>";
  echo "<td>" . $row['name'] . "</td>";
  echo "<td>" . $row['sub1'] . "</td>";
  echo "<td>" . $row['sub2'] . "</td>";
  echo "<td>" . $row['sub3'] . "</td>";
  echo "<td>" . $row['sub4'] . "</td>";
  echo "<td>" . $row['sub5'] . "</td>";
  echo "<td>" . $row['status'] . "</td>";
  echo "</tr>";
}

echo "</table>";
mysqli_close($con);
?>
</body>
</html>
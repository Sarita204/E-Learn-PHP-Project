<?php
session_start();
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}
echo "<table border='1' bgcolor='#CC66FF' width='100%'>
<tr>
<th>SEM NO</th>
<th>REG NO</th>
<th>NAME</th>
<th>SUBJECT 1</th>
<th>SUBJECT 2</th>
<th>SUBJECT 3</th>
<th>SUBJECT 4</th>
<th>SUBJECT 5</th>
<th>STATUS</th>
</tr>";
$uname=$_POST['uname']; 
$uname = mysqli_real_escape_string($con,$uname);
$sql ="SELECT *FROM mark WHERE name='$uname'";
$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result) == 1){
$_SESSION['uname'];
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
  echo "<br>";
}
}
echo "</table>";
mysqli_close($con);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<body>
</body>
</html>
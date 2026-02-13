<?php

session_start();

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
</head>
<?php
//if(isset($_POST['submit'])!="")
//{
	//$_SESSION['stdname'] =$name;
	//$_SESSION['mobileno'] =$cno;

	$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  
}


// escape variables for security
$reg = mysqli_real_escape_string($con, $_POST['reg']);
$name = mysqli_real_escape_string($con, $_POST['name']);
$pass = mysqli_real_escape_string($con, $_POST['pass']);
$fname = mysqli_real_escape_string($con, $_POST['fname']);
$focc = mysqli_real_escape_string($con, $_POST['focc']);
//$dob = mysqli_real_escape_string($con, $_POST['dob']);
$gender = mysqli_real_escape_string($con, $_POST['gender']);
$email= mysqli_real_escape_string($con, $_POST['email']);
$degree = mysqli_real_escape_string($con, $_POST['degree']);
$department = mysqli_real_escape_string($con, $_POST['department']);
$address = mysqli_real_escape_string($con, $_POST['address']);



$sql="INSERT INTO student (reg, name, pass, fname, focc, gender, email, degree, department, address)
VALUES ('$reg', '$name', '$pass', '$fname', '$focc', '$gender','$email', '$degree', '$department', '$address')";
if (!mysqli_query($con,$sql)) {
  die('Error: ' . mysqli_error($con));
}
$_SESSION['name']=$name;
//}
echo "successfully Registered!!!";
//echo "<script type='text/javascript'>alert('{$wel}'); window.location.href='insert_pic.php'; ///script>";	
echo "<p><a href='insert_pic.php'>upload Ur Image!!!</a><p/>";
//print $sql;

mysqli_close($con);

?>

<body>
</body>
</html>
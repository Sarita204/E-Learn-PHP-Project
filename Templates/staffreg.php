<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
</head>
<?php
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

// escape variables for security
$id = mysqli_real_escape_string($con, $_POST['id']);
$sname = mysqli_real_escape_string($con, $_POST['sname']);
$pass = mysqli_real_escape_string($con, $_POST['pass']);
$qual = mysqli_real_escape_string($con, $_POST['qual']);
$department = mysqli_real_escape_string($con, $_POST['department']);
$gender = mysqli_real_escape_string($con, $_POST['gender']);
//$dob = mysqli_real_escape_string($con, $_POST['dob']);
$contact = mysqli_real_escape_string($con, $_POST['contact']);
$email= mysqli_real_escape_string($con, $_POST['email']);
$address = mysqli_real_escape_string($con, $_POST['address']);


$sql="INSERT INTO saff (id, sname, pass, qual, department, gender,contact, email,  address)
VALUES ('$id', '$sname', '$pass', '$qual', '$department', '$gender', '$contact','$email', '$address')";
if (!mysqli_query($con,$sql)) {
  die('Error: ' . mysqli_error($con));
}
echo "successfully Registered!!!";
echo "<p><a href='stafflogin.html'>Click here to login!!!</a><p/>";
mysqli_close($con);
?>

<body>
</body>
</html>
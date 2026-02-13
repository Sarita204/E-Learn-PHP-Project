<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>E-Learning</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<?php
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

// escape variables for security
$date = mysqli_real_escape_string($con, $_POST['date']);
$reg = mysqli_real_escape_string($con, $_POST['reg']);
$name = mysqli_real_escape_string($con, $_POST['name']);
$atten = mysqli_real_escape_string($con, $_POST['atten']);



$sql="INSERT INTO attendance (date,reg, name, atten)
VALUES ('$date','$reg', '$name', '$atten')";
if (!mysqli_query($con,$sql)) {
  die('Error: ' . mysqli_error($con));
}
echo "successfully Registered!!!";
echo "<p><a href='studentAttendance.html'>back page!!!</a><p/>";
mysqli_close($con);
?>

<body>
</body>
</html>
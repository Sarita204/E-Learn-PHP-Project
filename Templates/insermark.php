<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<?php
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

// escape variables for security
$sem = mysqli_real_escape_string($con, $_POST['sem']);
$reg = mysqli_real_escape_string($con, $_POST['reg']);
$name = mysqli_real_escape_string($con, $_POST['name']);
$sub1 = mysqli_real_escape_string($con, $_POST['sub1']);
$sub2 = mysqli_real_escape_string($con, $_POST['sub2']);
$sub3 = mysqli_real_escape_string($con, $_POST['sub3']);
$sub4 = mysqli_real_escape_string($con, $_POST['sub4']);
$sub5 = mysqli_real_escape_string($con, $_POST['sub5']);
$status = mysqli_real_escape_string($con, $_POST['status']);

$sql="INSERT INTO mark (sem, reg, name, sub1, sub2, sub3, sub4, sub5, status)
VALUES ('$sem', '$reg', '$name', '$sub1', '$sub2', '$sub3', '$sub4', '$sub5', '$status')";
if (!mysqli_query($con,$sql)) {
  die('Error: ' . mysqli_error($con));
}
echo "successfully inserted!!!";
echo "<p><a href='enter_mark.html'>go back</a><p/>";
mysqli_close($con);
?>

<body>
</body>
</html>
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
$roll = mysqli_real_escape_string($con, $_POST['roll']);
$name = mysqli_real_escape_string($con, $_POST['name']);
$qnoa = mysqli_real_escape_string($con, $_POST['qnoa']);
$qnob = mysqli_real_escape_string($con, $_POST['qnob']);
$qnoc = mysqli_real_escape_string($con, $_POST['qnoc']);
$qnod = mysqli_real_escape_string($con, $_POST['qnod']);

$sql="INSERT INTO answer (roll, name, qnoa, qnob, qnoc, qnod)
VALUES ('$roll', '$name', '$qnoa','$qnob','$qnoc','$qnod')";
if (!mysqli_query($con,$sql)) {
  die('Error: ' . mysqli_error($con));
}
echo "Your answer is submitted!!!";
echo "<p><a href='stdhome.php'>Click here to go home page!!!</a><p/>";
mysqli_close($con);
?>
<body>
</body>
</html>
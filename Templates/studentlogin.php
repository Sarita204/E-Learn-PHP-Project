<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<?php
ob_start();
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$uname=$_POST['uname']; 
$password=$_POST['password']; 

$uname = stripslashes($uname);
$password = stripslashes($password);
$uname = mysqli_real_escape_string($con,$uname);
$password = mysqli_real_escape_string($con,$password);
$sql="SELECT * FROM saff WHERE name='$uname' and pass='$password'";
$result=mysqli_query($con,$sql);

// Mysql_num_row is counting table row
if (mysqli_num_rows($result) == 1){
// If result matched $myusername and $mypassword, table row must be 1 row

// Register $myusername, $mypassword and redirect to file "login_success.php"
$_SESSION['uname']=$uname;
$_SESSION['password'];
echo "<p><a href='slogin_success.php'>check authentication!!!</a><p/>";
}
else {
echo "Wrong Username or Password";
}
ob_end_flush();
?>
<body>
</body>
</html>
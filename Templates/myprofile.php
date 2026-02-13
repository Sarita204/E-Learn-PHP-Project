<?php
session_start();
ob_start();
$stdname=$_SESSION['uname']
//$mno=$_SESSION['sess_mno']

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link id="main-css" href="../css/main.css" rel="stylesheet" />
<title>online university</title>
</head>
<script language="javascript">

function check()
{

 if(document.form1.reg.value=="")
  {
    alert("Plese Enter Register ID");
	document.form1.reg.focus();
	return false;
  }
 
 
  if(document.form1.name.value=="")
  {
    alert("Plese Enter Name");
	document.form1.name.focus();
	return false;
  }
  
  if(document.form1.pass.value=="")
  {
    alert("Plese Enter password");
	document.form1.pass.focus();
	return false;
  }
  if(document.form1.fname.value=="")
  {
    alert("Plese Enter dpt");
	document.form1.fname.focus();
	return false;
  }
    if(document.form1.gender_0.value=="")
  {
    alert("Select Gender");
	document.form1.gender_0.focus();
	return false;
  }
  
   if(document.form1.email.value=="")
  {
    alert("Plese Enter email");
	document.form1.email.focus();
	return false;
  }
  
   if(document.form1.degree.value=="")
  {
    alert("Plese Enter your degree");
	document.form1.degree.focus();
	return false;
  }

   
  return true;
  }
  
  
</script>
<body class="Register" >	
<div id="user-menu-wrapper">
<div id="user-menu" class="content">
<ul id="header-menu">
<li class="first"><a id="header-signin" href="login.html">Sign In</a></li>
</ul></div>
</div>
<div id="header-wrapper">
<div id="header" class="content">
<div class="logo">
<a href="/"><img id="header-logo" alt="My Store" src="../images/logo.png" /></a>
</div>
<div align="center"><font color="#CC0099"><strong><h1>online university</h1></strong></font></div>
</div>
<p align="center"><font color="#CC0066" size="+1"><strong>STUDENT PROFILE DETAILS</strong></font></p>
</div>
<div align="center"></div>
<?php
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$result = mysqli_query($con,"SELECT * FROM student where name='$stdname'");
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
  echo '<img src="' . $row['pic'] . '"/>';
  echo "</tr>";
}

echo "</table>";
mysqli_close($con);
//echo "<p><a href='view_attendance.php'>View Attendance Details</a><p/>";
//echo "<p><a href='view_stdans.php'>View Student Answer sheet</a><p/>";
?>


<?php
ob_end_flush();

?>
</div>

</body>
</html>

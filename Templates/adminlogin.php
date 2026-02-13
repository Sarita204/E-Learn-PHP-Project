<?php

	// Check if username and password are correct
	if ($_POST["uname"] == "admin" && $_POST["password"] == "admin") {
	 
	// If correct, we set the session to YES
	  session_start();
	  ob_start();
	  $_SESSION["Login"] = "YES";
	  echo "<h1>SUCCESSFULLY LOGIN </h1>";
	  header('Location: adminhome.html?success');
	 
	}
	else {
	 
	// If not correct, we set the session to NO
	  session_start();
	  $_SESSION["Login"] = "NO";
	  echo "<h1>AUTHANTIFICATION FAILED..!!! </h1>";
	  echo "<p><a href='adminlogin.html'>back to login</a></p>";
	 
	}
	ob_end_flush();

	?>

	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>E-Learning</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<body>
</body>
</html>
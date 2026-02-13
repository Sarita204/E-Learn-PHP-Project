
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link id="main-css" href="../css/main.css" rel="stylesheet" />
<title>online university</title>
</head>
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
<p align="center"><font color="#CC0066" size="+2"><strong>SENDING MESSAGE TO STUDENT</strong></font></p>
</div>
<br />
<br />
<br />
<?php
extract($_POST);
include("database.php");
//$conn=mysql_connect("localhost","root","") or die(mysql_error());
//$sdb=mysql_select_db("demo",$conn) or die(mysql_error());
if(isset($_POST['submit'])!="")
{
	$sname=$_SESSION['uname'];
	
$insert=mysql_query("insert into message(student,message)values('$reg','$message')") or die(mysql_error());;
if($insert)
{
	$wel = "Ur Message Sent Successfully";
	echo "<script type='text/javascript'>alert('{$wel}'); window.location.href='staffhome.html'; </script>";	

}//post

}
	
?>
 
    <form action="msg.php" method="post">
      <table align="center">
      <tr>
        <td width="135"><label>Student Name:</label></td>
        <td  width="300"><?php mysql_connect("localhost", "root", "") or die("Connection Failed");
		   mysql_select_db("onlineuniv")or die("Connection Failed");
		    $query = "SELECT name FROM student"; $result = mysql_query($query); 
			?><select name="reg">
                             <option value="Select">Select</option>

                <?php while ($line = mysql_fetch_array($result, MYSQL_ASSOC))
			  { ?>
                <option value="<?php echo $line['name'];?>"> <?php echo $line['name'];?></option>
                <?php } ?>
              </select></td>
        </tr>
      <tr>
        <td><label>Message:</label></td>
        <td><textarea name="message" id="address" cols="25" rows="5"></textarea></td>
      </tr>
     
     </table>
    
     
      
      <div align="center">
      <p>
        <input type="submit" name="submit" value="Submit"> 
        &nbsp;
  <input type="reset" name="reset" value="Reset"> &nbsp;
   </form>


</body>
</html>
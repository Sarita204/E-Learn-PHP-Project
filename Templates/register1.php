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
<p align="center"><font color="#CC0066" size="+1"><strong>STUDENT REGISTRATION FORM</strong></font></p>
</div>
<div align="center"></div>
<form id="form1" name="form1" method="post" action="register.php" onSubmit="return check();">
  <div align="center">
  <table width="968" border="0"  bgcolor="#CCCCFF">
    <tr>
    <td width="135"><p align="right"><font color="#CC0066" size="+1"><strong> STUDENT </strong></font></p></td>
    <td><p><font color="#CC0066" size="+1"><strong>REGISTRATION </strong></font></p></td>
    </tr>
    <tr>
        <td width="135"><label>Register id:</label></td>
        <td width="239"><input name="reg" type="text" id="reg" maxlength="100" /></td>
       <td width="580" rowspan="9"><img src="../images/Student.jpg" width="565" height="333" alt="staff" align="center"/></td>
      </tr>
      <tr>
        <td width="135"><label>Student Name:</label></td>
        <td width="239"><input name="name" type="text" id="name" maxlength="100" /></td>
      </tr>
      <tr>
        <td width="135"><label>Password:</label></td>
        <td width="239"><input name="pass" type="password" id="pass" maxlength="100" /></td>
      </tr
      
      ><tr>
        <td><label>Father Name:
          
        </label></td>
        <td><input type="text" name="fname" id="fname" /></td>
      </tr>
      <tr>
        <td><label>Father's Occupation:
        </label></td>
        <td><input type="text" name="focc" id="focc" /></td>
      </tr>
    <!--  <tr>
        <td><label>Date of Birth:</label></td>
        <td><input typr="text" name="dob" id="dob" /></td>
        
    </tr>-->
      <tr>
        <td>Gender:</td>
        <td><p>
          <label>
            <input type="radio" name="gender" value="Female" id="gender_0" />
            Female</label>
          <br />
          <label>
            <input type="radio" name="gender" value="Male" id="gender_1" />
            Male</label>
          <br />
        </p></td>
      </tr>
      <tr>
        <td><label>Email ID:</label></td>
        <td><input type="text" name="email" id="email" /></td>
      </tr>
      <tr>
        <td><label>Degree</label></td>
        <td><input type="text" name="degree" id="degree" /></td>
      </tr>
      <tr>
        <td>Department:</td>
        <td><p>
          <label>
            <input type="checkbox" name="department" value="IT" id="department_0" />
            IT</label>
          <br />
          <label>
            <input type="checkbox" name="department" value="ECE" id="department_1" />
            ECE</label>
          <br />
          <label>
            <input type="checkbox" name="department" value="EEE" id="department_2" />
            EEE</label>
          <br />
          <label>
            <input type="checkbox" name="department" value="CSE" id="department_3" />
            CSE</label>
          <br />
          <label>
            <input type="checkbox" name="department" value="OTHERS" id="department_4" />
            OTHERS</label>
          <br />
        </p></td>
      </tr>
      
      <tr>
        <td><label>Address:</label></td>
        <td><textarea name="address" id="address" cols="25" rows="5"></textarea></td>
      </tr>
      <tr>
      <td width="135"><br/>
      
      <div align="center">
      <p>
        <input type="submit" name="submit" value="Submit"> 
        &nbsp;
  <input type="reset" name="reset" value="Reset"> &nbsp;
  
      </p>
  </div>
      </td>
      <td>
      <br/><input type="button" name="cancel" value="Cancel" onclick="history.back()";></td>
      </tr>
      
    </table>
    
</form>
</div>

</body>
</html>

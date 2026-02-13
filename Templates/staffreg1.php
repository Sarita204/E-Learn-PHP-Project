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

 if(document.form2.id.value=="")
  {
    alert("Plese Enter Register ID");
	document.form2.id.focus();
	return false;
  }
 
 
  if(document.form2.sname.value=="")
  {
    alert("Plese Enter Name");
	document.form2.sname.focus();
	return false;
  }
  
  if(document.form2.pass.value=="")
  {
    alert("Plese Enter password");
	document.form2.pass.focus();
	return false;
  }
  if(document.form2.qual.value=="")
  {
    alert("Plese Enter Qualification");
	document.form2.qual.focus();
	return false;
  }
    if(document.form2.gender_0.value=="")
  {
    alert("Select Gender");
	document.form2.gender_0.focus();
	return false;
  }
  
   if(document.form2.email.value=="")
  {
    alert("Plese Enter email");
	document.form2.email.focus();
	return false;
  }
  
   if(document.form2.contact.value=="")
  {
    alert("Plese Enter your Contact No");
	document.form2.contact.focus();
	return false;
  }

   
  return true;
  }
  
  
</script>
<body class="Register" >	
<div id="user-menu-wrapper">
<div id="user-menu" class="content">
<ul id="header-menu">
<li class="first"><a id="header-signin" href="stafflogin.html">Sign In</a></li>
</ul></div>
</div>
<div id="header-wrapper">
<div id="header" class="content">
<div class="logo">
<a href="/"><img id="header-logo" alt="My Store" src="../images/logo.png" /></a>
</div>
<div align="center"><font color="#CC0099"><strong><h1>online university</h1></strong></font></div>
</div>
<p align="center"><font color="#CC0066" size="+1"><strong>STAFF REGISTRATION FORM</strong></font></p>
</div>
<div align="center"></div>
<form id="form2" name="form2" method="post" action="staffreg.php" onSubmit="return check();">
  <div align="center">
  <table width="968" border="0"  bgcolor="#CCCCFF">
    <tr>
    <td width="135"><p align="right"><font color="#CC0066" size="+1"><strong> STAFF </strong></font></p></td>
    <td><p><font color="#CC0066" size="+1"><strong>REGISTRATION </strong></font></p></td>
    </tr>
    <tr>
        <td width="135"><label>Staff ID:</label></td>
        <td width="239"><input name="id" type="text" id="id" maxlength="100" /></td>
       <td width="580" rowspan="9"><img src="../images/Staff.jpg" width="565" height="333" alt="staff" align="center"/></td>
      </tr>
      <tr>
        <td width="135"><label>Staff Name:</label></td>
        <td width="239"><input name="sname" type="text" id="sname" maxlength="100" /></td>
      </tr>
      <tr>
        <td width="135"><label>Password:</label></td>
        <td width="239"><input name="pass" type="password" id="pass" maxlength="100" /></td>
      </tr>
       <tr>
        <td>Qualification</td>
        <td><input type="text" name="qual" id="qual" /></td>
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
        <td>Contact No:</td>
        <td><input type="text" name="contact" id="contact" /></td>
      </tr>
            <tr>
        <td><label>Email ID:</label></td>
        <td><input type="text" name="email" id="email" /></td>
      </tr>
     
      
      <tr>
        <td><label>Address:</label></td>
        <td><textarea name="address" id="address" cols="25" rows="5"></textarea></td>
      </tr>
      <tr>
      <td width="135"><br/>
      
      <div align="right">
      <p>
        <input type="submit" name="submit" value="Submit"> 
        &nbsp;
   &nbsp;
  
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

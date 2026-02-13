<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
</head>
<body class="index"  >	
<div id="user-menu-wrapper">
<div id="user-menu" class="content">
<ul id="header-menu">
<li class="first"><a id="header-signin" href="staffhome.html">HOME</a></li>
</ul></div>
</div>
<div id="header-wrapper">
<div id="header" class="content">
<div class="logo">
<a href="/"><img id="header-logo" alt="My Store" src="../images/logo.png" /></a>
</div>
<div align="center"><font color="#CC0099"><strong><h1>online university</h1></strong></font></div>
</div>
<div align="center" ><font color="#CC0066" size="+1">UPLOAD COURSE MATERIAL</font></div>
<div align="left"><font color="#990000">Upload Your File Here...</font></div>
<form action="addfile.php" method="post" enctype="multipart/form-data" name="fileupload" id="fileupload">
  <p><div align="center">
    <label>File Name
      <input type="file" name="uploaded_file" id="uploaded_file" />
    </label>
  </p> 
  <p><input type="submit" name="submit" value="Submit"> &nbsp;
  <input type="button" name="cancel" value="Cancel" onclick="history.back()";></p></div>
</form>
    <p>
        <a href="list_files.php">See all Course Materials</a>
    </p>

</body>
</html>

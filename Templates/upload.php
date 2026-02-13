<?php
session_start();
ob_start();
$name=$_SESSION['name'];
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

     <form name="form1" method="post" action="">

<body>
<?php
$target_Folder = "upload/";

$target_Path = $target_Folder.basename( $_FILES['uploadimage']['name'] );

$savepath = $target_Path.basename( $_FILES['uploadimage']['name'] );

    $file_name = $_FILES['uploadimage']['name'];

    if(file_exists('upload/'.$file_name))
{
    echo "That File Already Exisit";
	?>
   <a href="insert_pic.php">Select another image</a>
    <?php
    }
    else
    {

        // Database 
    $con=mysqli_connect("localhost","root","","onlineuniv"); //Change it if required

//Check Connection
        if(mysqli_connect_errno())
        {
            echo "Failed to connect to database" .     mysqli_connect_errno();
        }

        //$sql = "update student set pic='$target_Folder$file_name',image_name='$file_name' where name='$uname'";
		 $sql = "update student set pic='$target_Folder$file_name',image_name='$file_name' where name='$name'";
		

        if (!mysqli_query($con,$sql))
        {
            die('Error: ' . mysqli_error($con));
        }
        echo "Record added successfully";
        echo '<br />';
        mysqli_close($con);

        // Move the file into UPLOAD folder

        move_uploaded_file( $_FILES['uploadimage']['tmp_name'],     $target_Path );

        echo "File Uploaded <br />";
        echo 'File Successfully Uploaded to:&nbsp;' . $target_Path;
        echo '<br />';  
        echo 'File Name:&nbsp;' . $_FILES['uploadimage']['name'];
        echo'<br />';
        echo 'File Type:&nbsp;' . $_FILES['uploadimage']['type'];
        echo'<br />';
        echo 'File Size:&nbsp;' . $_FILES['uploadimage']['size'];

   
?>
 <a href="login.html">Login Here</a>

<br />

<?php 
 }
ob_end_flush();
?>
</body>
</html>
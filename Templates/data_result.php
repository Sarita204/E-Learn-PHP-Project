<?php
//header('Content-Type: application/json');
require_once 'classes/Database.php';

$database = new Database;
$database->query("SELECT DISTINCT reg from mark");
$r = $database->resultSet();
foreach ($r as $distinct)
{
	
	
	
	
	
	
//$distinctNode[] = [$distinct['nodeid'] => $distinct['nodeid']];
 $database->query("SELECT reg,count(case when status ='pass'  then 1 end) as y FROM mark where reg='".$distinct['reg']."' and status ='pass'");
$result = $database->resultSet();
foreach ($result as $res)
{
   $point[] = ['x'=>$res['reg'], 'y' => $res['y'], 'node' => $distinct['reg']];

   //echo [{"x":"2","y":"10"},{"x":"5","y":"20"}];

    
//echo json_encode($point);

    
}

}
echo json_encode($point);

//".$distinct['nodeid']."

//echo json_encode($point);
//echo json_encode($distinctNode);

/*$con = mysqli_connect("localhost", "root", "", "follow");
if (mysqli_connect_errno($con)) {
    echo "Failed to connect to DataBase: " . mysqli_connect_error();
} else {
    
    
    $data_points = array();
    $result = mysqli_query($con, "SELECT * FROM followers"); 
    while ($row = mysqli_fetch_array($result)) {
        $point = array("x" => $row['x'], "y" => $row['y']);
        array_push($data_points, $point);
    }
    echo json_encode($data_points);
}
mysqli_close($con);
?>*/
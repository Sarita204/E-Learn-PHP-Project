<?php
header('Content-Type: application/json');

$conn = mysqli_connect("localhost","root","","onlineuniv");

$sqlQuery = "SELECT id,name,sub1 as marks FROM mark order by reg";

$result = mysqli_query($conn,$sqlQuery);

$data = array();
foreach ($result as $row) {
	$data[] = $row;
}

mysqli_close($conn);

echo json_encode($data);
?>
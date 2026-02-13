<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
  <script type="text/javascript">
            window.onload = function () {
                var dataLength = 0;
                var data = [];
                var updateInterval = 500;
                updateChart();
            
                var chart = new CanvasJS.Chart("chart", {
                    title: {
                        text: "Chart View"
                    },
                    axisX: {
                        title: "X",
                    },
                    axisY: {
                        title: "Y",
                    },
					 
                    data: [{type: "pie", dataPoints: data}],
                });
               
                var chart = new CanvasJS.Chart("chart1", {
                    title: {
                        text: "Result Fail View"
                    },
                    axisX: {
                        title: "X",
                    },
                    axisY: {
                        title: "Y",
                    },
                    data: [{type: "pie",
					
					toolTipContent: "{x}<br/> <strong>{y}</strong> FAIL", 
					name: "Result Pass",
					dataPoints: data}],
                });
				
				
               
            function updateChart() {
                    $.getJSON("data_result_fail.php", function (result) {
                        if (dataLength !== result.length) {
                            for (var i = dataLength; i < result.length; i++) {
                                data.push({
                                    x: parseInt(result[i].x),
                                    y: parseInt(result[i].y)
                                });
                            }
                            dataLength = result.length;
                            chart.render();
                        }
                    });
                }
            
        
                setInterval(function () {
                    updateChart()
                }, updateInterval);
            }
        </script>
        <script type="text/javascript" src="assets/script/canvasjs.min.js"></script>
        <script type="text/javascript" src="assets/script/jquery-2.2.3.min.js"></script>
</head>
<body class="index">	
<div id="user-menu-wrapper">
<div id="user-menu" class="content">
</div>
</div>
<div id="header-wrapper">
<div id="header" class="content">
<div class="logo">
<a href="/"><img id="header-logo" alt="My Store" src="../images/logo.png" /></a>
<H1>CHART DASHBOARD</H1>
</div>
</div>
</div>
<!-- main menu -->
<div id="top-wrapper">
<div id="top" class="content">
<div id="top-search">
<ul id="top-menu">

<li align="left"><a href="chartview.php" rel="" target="">Home</a></li>
</ul>
</div>

</div>
</div>
<div id="content-wrapper"><!-- TemplateBeginEditable name="main" -->

<div id="content" class="content">
<!-- fma -->
<div id="fma-wrapper">
<br>
<div id="chart1" style="width: 500px;height: 300px;align:center;">
        </div>
<br>

<div align="center"><font color="#CC0099" size="+1"><strong>RESULT-FAIL DETAILS</strong></font></div>
<?php 
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$result = mysqli_query($con,"SELECT * FROM mark where status='fail'");
echo "<table border='1' bgcolor='#CC66FF' width='100%'>
<tr>
<th>ID</th>
<th>REG NO</th>
<th>STUDENT NAME</th>
<th>TOTAL</th>
<th>AVERAGE</th>

<th>RESULT</th>
</tr>";

while($row = mysqli_fetch_array($result)) {
  echo "<tr>";
  echo "<td>" . $row['id'] . "</td>";
  echo "<td>" . $row['reg'] . "</td>";
  echo "<td>" . $row['name'] . "</td>";
  echo "<td>" . ($row['sub1']+$row['sub2']+$row['sub3']+$row['sub4']+$row['sub5']) . "</td>";
   echo "<td>" . ($row['sub1']+$row['sub2']+$row['sub3']+$row['sub4']+$row['sub5'])/5 . "</td>";

	   echo "<td>" . $row['status'] . "</td>";
    echo "</tr>";
}

echo "</table>";
mysqli_close($con);
?>

</div>
</div>
</body>
</html>

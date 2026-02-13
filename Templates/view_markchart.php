<!DOCTYPE html>
<html>
<head>
<title>Creating Dynamic Data Graph using PHP and Chart.js</title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>online university</title>
<link href="modular/css/main.css" rel="stylesheet" type="text/css" />
<style type="text/css">


#chart-container {
    width: 90%;
    height: auto;
}
</style>
<script type="text/javascript" src="js/jquery.min.js"></script>
<script type="text/javascript" src="js/Chart.min.js"></script>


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
<br><br>
 <div id="chart-container">
        <canvas id="graphCanvas"></canvas>
    </div>
<br><br>

<div align="center"><font color="#CC0099" size="+1"><strong>MARK DETAILS</strong></font></div>
<?php 
$con=mysqli_connect("localhost","root","","onlineuniv");
// Check connection
if (mysqli_connect_errno()) {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
}

$result = mysqli_query($con,"SELECT * FROM mark");
echo "<table border='1' bgcolor='#CC66FF' width='100%'>
<tr>
<th>ID</th>
<th>REG NO</th>
<th>STUDENT NAME</th>
<th>SUBJECT 1</th>
<th>SUBJECT 2</th>
<th>SUBJECT 3</th>
<th>SUBJECT 4</th>
<th>SUBJECT 5</th>
<th>RESULT</th>
</tr>";

while($row = mysqli_fetch_array($result)) {
  echo "<tr>";
  echo "<td>" . $row['id'] . "</td>";
  echo "<td>" . $row['reg'] . "</td>";
  echo "<td>" . $row['name'] . "</td>";
  echo "<td>" . $row['sub1'] . "</td>";
   echo "<td>" . $row['sub2'] . "</td>";
    echo "<td>" . $row['sub3'] . "</td>";
	 echo "<td>" . $row['sub4'] . "</td>";
	  echo "<td>" . $row['sub5'] . "</td>";
	   echo "<td>" . $row['status'] . "</td>";
    echo "</tr>";
}

echo "</table>";
mysqli_close($con);
?>

</div>

</div>
<br><br><br><br><br><br><br><br><br><br>
 <script>
        $(document).ready(function () {
            showGraph();
        });


        function showGraph()
        {
            {
                $.post("data_mark.php",
                function (data)
                {
                    console.log(data);
                     var name = [];
                    var marks = [];

                    for (var i in data) {
                        name.push(data[i].name);
                        marks.push(data[i].marks);
                    }

                    var chartdata = {
                        labels: name,
                        datasets: [
                            {
                                label: 'Student Average',
                                backgroundColor: '#49e2ff',
                                borderColor: '#46d5f1',
                                hoverBackgroundColor: '#CCCCCC',
                                hoverBorderColor: '#666666',
                                data: marks
                            }
                        ]
                    };

                    var graphTarget = $("#graphCanvas");

                    var barGraph = new Chart(graphTarget, {
                        type: 'bar',
                        data: chartdata
                    });
                });
            }
        }
        </script>
</body>
</html>

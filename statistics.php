<?php
include('db.php');
include("auth_session.php");
?>
<!DOCTYPE html>
<html>
	<head>
	<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics</title>
	<div id="chartContainer" style="height: 370px; width: 100%;"></div>
	<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    <meta charset="UTF-8">
	</head>
	<body>
		<div class="form">
			<a href="userdash.php">HOME</a>
		    <div id="content3" class="content">
				<div class="content-left">
					<h1>Covid-19 Vaccine Statistics</h1>
					<p>
						<?php
							//echo "Display Statistics<br>";

							$TotalCases = 30727;
							$TransferredOut = 2353;
							$LocalCases = 28374;
							$LocalDeceased = 332;
							$LocalActive = 3158;
							$LocalRecoveries = 24884;
							$LocalTests = 648017;
							$BorderTests = 167345;
							$TotalTests = 815362;


							echo "Total Cases Recorded: $TotalCases <br>";
							echo "Transferred Out: $TransferredOut <br>";
							echo "Local Cases: $LocalCases <br>";
							echo "Local Deceased: $LocalDeceased <br>";
							echo "Local Active: $LocalActive <br>";
							echo "Local Recoveries: $LocalRecoveries <br>";
							echo "Local Tests: $LocalTests <br>";
							echo "Boarder Tests: $BorderTests <br>";
							echo "Total Tests: $TotalTests <b>";

 
							$dataPoints = array( 
							array("label"=>"Total Cases", "y"=>30727),
							array("label"=>"Trans ferredOut", "y"=>2353),
							array("label"=>"Local Cases", "y"=>28374),
							array("label"=>"Local Deceased", "y"=>332),
							array("label"=>"Local Active", "y"=>3158),
							array("label"=>"Local Recoveries", "y"=>24884),
							array("label"=>"Local Tests", "y"=>648017),
							array("label"=>"Border Tests", "y"=>167345),
							array("label"=>"Total Tests", "y"=>815362)
						)
						?>			
					<script>
					window.onload = function() {
					
					var chart = new CanvasJS.Chart("chartContainer", {
						animationEnabled: true,
						title: {
							text: "Botswana Covid-19 Statistics"
						},
						subtitles: [{
							text: "May 2021"
						}],
						data: [{
							type: "pie",
							yValueFormatString: "#,##0.00\"%\"",
							indexLabel: "{label} ({y})",
							dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
						}]
					});
					chart.render();
					
					}
					</script>
				    </p>
				</div>
			</div>
	 	</div>
    </body>
</html>
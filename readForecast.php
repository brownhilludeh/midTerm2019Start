<?php
/*
 * This file reads the forecast data file and displays the forecast for the next 5 days.
 * Author: Donnie
 * Updated: Brownhill Udeh
 * Date: 2025-10-23
 * Updated at: 2025-10-23
 * Description: CIS2288 Midterm Project for weather forecast page
 */
?>

<!doctype html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<link href="css/bootstrap.css" rel="stylesheet">
	<title>Forecast</title>
	<style>
		.container-fluid {
			/* This class is used as is from bootstrap. No changes required. */
		}

		/* This class creates the blue boxes of the correct width for each day. */
		.bg-primary {
			width: 500px;
			height: auto;
			min-height: 150px;
			padding: 10px;
			margin-bottom: 2px;
		}

		/* This sets the paragraphs away from the left margin */
		.bg-primary p {
			padding-left: 90px;
		}

		/* This floats the image to the left and sets the size. */
		.forecastImage {
			margin-right: 10px;
			width: 80px;
			float: left;
		}

		h5 {
			background-color: yellow;
			width: 500px;
			padding: 10px;
		}
	</style>
</head>

<body>
	<?php
	// Array for months
	$monthArray = array("January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December");

	//Temperature codes for display
	$degreeCodeCelsius = "&#8451;";
	$degreeCodeFahrenheit = "	&#8457;";

	//Variables for the forecast
	$pathToFIle = "forecastData/forecast.txt";

	date_default_timezone_set("America/Halifax");
	$date = date("m/d/Y");

	$forecastHighSum = 0;
	$forecastLowSum = 0;
	$forecastHighAvg = 0;
	$forecastLowAvg = 0;

	?>
	<div class="container-fluid">
		<?php
		//cheching if file oath not  be found or  file is empty
		if (!file_exists($pathToFIle) || filesize($pathToFIle) == 0) {
			echo "<h2>Forecast is unavailable. Our web team has been notified.</h2>";
			//showing current date
			echo "<h5>Current as of " . $date . "</h5>";
		} else {
			//read in the forecast data file
			$forecastFile = file($pathToFIle);

			//<!-- COunt the number of line in the file -->
			$forecastFileCount = count($forecastFile);

			echo "<h3>" . $forecastFileCount . " Day Forecast for Charlottetown, PEI </h3>";

			//loop through the data file and display the forecast
			foreach ($forecastFile as $key => $forecast) {

				//I explode this forecast file to read it 
				$forecastDetails = explode(";", $forecast);

				//calculate the average high and low Sum
				$forecastHighSum += $forecastDetails[4];
				$forecastLowSum += $forecastDetails[5];

				//display the forecast
				echo "<div class='bg-primary'>
					<h4>" . $forecastDetails[0] . ", " . $monthArray[$forecastDetails[2] - 1] . " " . $forecastDetails[1] . ", " . $forecastDetails[3] . "</h4>
					<img src='images/" . $forecastDetails[6] . ".jpg' class='forecastImage'>
					<p> " . $forecastDetails[7] . "</p>
					<p>High: " . $forecastDetails[4] . $degreeCodeCelsius . " Low: " . $forecastDetails[5] . $degreeCodeCelsius . "</p></div>"
				;
			}

			// die dump
			// echo $forecastHigh . "<br>";
			// echo $forecastLow . "<br>";
		
			//Calculating the average high and low for the next 5 days
			$forecastHighAvg = round($forecastHighSum / $forecastFileCount, 2) . $degreeCodeCelsius;
			$forecastLowAvg = round($forecastLowSum / $forecastFileCount, 2) . $degreeCodeCelsius;
			echo "<h5>Weekly Temperature Averages: High: $forecastHighAvg Low: $forecastLowAvg </h5>";

			//showing current date
			echo "Current as of $date";

		}

		?>
	</div>

</body>

</html>
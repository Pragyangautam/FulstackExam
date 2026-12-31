<?php
require  "connect.php"; 
 
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<h1>Festivals</h1>
	<form method="POST">
  <label for="festivals_name">festival Name:</label><br>
  <input type="text" id="festivals_name" name="festivals_name"><br>
  <label for="days">days:</label><br>
  <input type="number" id="days" name="days"><br>
  <label for="city_id">city_id:</label><br>
  <input type="number" id="city_id" name="city_id">
  <button >Sumbit</button>

</form>
<div Class="displaying data"></div>
</body>
</html>



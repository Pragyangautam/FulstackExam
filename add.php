<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty(trim($_POST["festivals_name"]))) {
    $festivals_nameErr = "Name is required";
  } else {
    $festivals_name = trim($_POST["festivals_name"]);
  }
 if (empty(trim($_POST["days"]))) {
    $daysErr = "days is required";
  } else {
    $days = trim($_POST["days"]);
  }
  
  if (empty(trim($_POST["days"]))) {
    $city_idErr = "city_id is required";
  } else {
    $city_id = trim($_POST["city_id"]);
  }?>
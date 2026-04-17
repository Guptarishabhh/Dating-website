<?php
date_default_timezone_set('Asia/Kolkata');
$msg = "";
session_start();
$hostname="localhost";
$dbusername="root";
$dbpassword="";
$dbname="truelove";

// Create connection
$conn = mysqli_connect($hostname, $dbusername, $dbpassword, $dbname);

// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}
?>
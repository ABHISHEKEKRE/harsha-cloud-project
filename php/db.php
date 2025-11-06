<?php
// $host = "http://database-harsha.ckviqgoygsi3.us-east-1.rds.amazonaws.com";
$host = "http://database-harsha.ckviqgoygsi3.us-east-1.rds.amazonaws.com";
$port = 3306;
// $user = "admin";
$user = "admin";
// $pass = "harsha1704"; 
$pass = "harsha1704"; 
$db = "srms"; 

$conn = new mysqli($host, $user, $pass, $db,$port);
echo "connection successfull";
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
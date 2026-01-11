<?php // dbconninc.php
// connect to mysql
$servername = "your-rds-endpoint.amazonaws.com";
$username = "your_db_username";
$password = "your_db_password";
$dbname = "your_db_name";

$conn = new mysqli($servername, $username, $password, $dbname);

// check connection
if($conn->connect_error) die("connection failed: " . $conn->connect_error);
echo " <h2> Quiz Game </h2> ";
?>
<?php
// db_connect.php

$host = 'localhost';
$dbname = 'museum_ticketing';
$username = 'root'; 
$password = 'MyNewPass123!';     

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "personal-proffile";

// Create Connection
$conn = new mysqli($servername, $username, $password, $dbname);

// check connection
if ($conn->connect_error) {
    die("connection failed: " . $conn->connect_error);
}
// echo "connered successfilly";
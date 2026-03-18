<?php
$host = "localhost";
$user = "root";
$pass = ""; // default in XAMPP
$db   = "auth_demo";

$conn = new mysqli('localhost', 'root', '', 'user_system', 3307);


// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>
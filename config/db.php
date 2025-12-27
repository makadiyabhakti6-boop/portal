<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "whatsapp"; // replace with your actual database name

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
$host = "localhost";
$user = "root"; // Change if needed
$pass = "";     // Change if you set a password
$db   = "biometric_attendance";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
<?php
session_start(); // start session

$host = "localhost";
$user = "root";
$pass = "";
$db = "course_system";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

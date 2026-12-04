<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "user_auth";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed.");
}
?>
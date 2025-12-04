<?php
$host = "localhost";
$port = "3306";
$username = "root";
$password = "";
$database = "community_db";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

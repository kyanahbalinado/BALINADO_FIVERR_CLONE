<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "fiver_clone";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
?>

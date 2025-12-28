<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "school_saas";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

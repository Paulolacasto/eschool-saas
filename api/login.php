<?php
session_start();
require_once "../includes/config.php";

$email = $_POST['email'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

    $user = $result->fetch_assoc();

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    header("Location: ../admin/dashboard.php");
    exit;

} else {
    $_SESSION['error'] = "Invalid email or password!";
    header("Location: ../login.php");
    exit;
}

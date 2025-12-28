<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Login - SchoolMo</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>

<div class="container">

    <div class="card">

        <div class="logo">
            <img src="assets/images/logo.png" alt="SchoolMo">
        </div>

        <h2>Staff Login</h2>
        <p class="subtitle">Access the SchoolMo Portal</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form action="api/login.php" method="POST">

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <div class="password-wrapper">
                <input type="password" name="password" id="password" required>
                <span class="toggle" onclick="togglePass()">👁</span>
            </div>

            <button type="submit" class="login-btn">Login</button>
        </form>

        <button class="switch-btn">Switch to Parent Login</button>

    </div>
</div>

<script>
function togglePass(){
    let p = document.getElementById("password");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>

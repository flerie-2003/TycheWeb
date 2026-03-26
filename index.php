<?php
session_start();

// Optional success message after registration
$success = "";
if (isset($_GET['registered']) && $_GET['registered'] == "success") {
    $success = "Registration successful! Please login.";
}

// Optional login error message
$error = "";
if (isset($_GET['error'])) {
    $error = "Invalid email or password!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Job Portal</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="container">

    <div class="left-panel">
        <h1>Welcome to Job Portal</h1>
        <p>Find jobs or hire employees easily.</p>
    </div>

    <div class="right-panel">

        <!-- LOGIN -->
        <div id="loginForm">
            <div style="text-align: center; margin-bottom: -40px;">
                <img src="assets/images/tychelogo.png" alt="Tyche Logo" class="logo" style="width: 320px; height: auto;">
            </div>

            <?php if ($success): ?>
                <p style="color: green; text-align:center;"><?php echo $success; ?></p>
            <?php endif; ?>

            <?php if ($error): ?>
                <p style="color: red; text-align:center;"><?php echo $error; ?></p>
            <?php endif; ?>

            <form action="login.php" method="POST" style="display: flex; flex-direction: column; gap: 10px;">
                <input type="email" name="email" placeholder="Email" required style="padding: 12px; font-size: 16px;">
                <input type="password" name="password" placeholder="Password" required style="padding: 12px; font-size: 16px;">
                <div class="forgot-text">
                    <a href="forgot_password.php">Forgot Password?</a>
                </div>
                <button type="submit" style="padding: 12px; font-size: 16px;">Login</button>
            </form>

            <p class="switch-text">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>
        </div>

    </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>
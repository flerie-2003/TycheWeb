<?php
session_start();
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $message = "Please enter your email.";
    } else {

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = "Email verified! (Next step: create reset password page)";
        } else {
            $message = "Email not found in our records.";
        }

        $stmt->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password - Tyche</title>
    <link rel="stylesheet" href="forgot_password.css">
</head>
<body>

<div class="container">

    <div class="logo">
        <img src="assets/images/tychelogo.png" alt="Tyche Logo">
    </div>

    <?php if (!empty($message)): ?>
        <p style="text-align:center; color: blue;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="forgot_password.php" method="POST">
        <h2>Forgot Password</h2>

        <input type="email" name="email" placeholder="Enter your registered email" required>

        <button type="submit">Verify Email</button>

        <p class="switch-text">
            <a href="index.php">Back to Login</a>
        </p>
    </form>

</div>

</body>
</html>
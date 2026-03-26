<?php
include 'db.php';

if (isset($_GET['email'])) {
    $email = $_GET['email'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password - Tyche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="logo">
        <img src="images/tyche_logo.png" alt="Tyche Logo">
    </div>

    <form method="POST">
        <h2>Reset Password</h2>

        <input type="password" name="new_password" placeholder="New Password" required>

        <button type="submit" name="reset">Reset Password</button>

        <p class="switch-text">
            <a href="index.html">Back to Login</a>
        </p>
    </form>

</div>

</body>
</html>

<?php
if (isset($_POST['reset'])) {

    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $sql = "UPDATE users SET password='$new_password' WHERE email='$email'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Password updated successfully!'); window.location='index.html';</script>";
    } else {
        echo "Error updating password.";
    }

    $conn->close();
}
?>
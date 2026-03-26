<?php
include 'db.php';

$email = $_POST['email'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    header("Location: reset_password.php?email=" . $email);
} else {
    echo "Email not found.";
}

$conn->close();
?>
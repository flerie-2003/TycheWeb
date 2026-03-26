<?php
session_start();
require_once 'db.php';

$error = "";

// If form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = trim($_POST['role'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($role) || empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {

        // Check if email exists
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();

        if ($checkEmail->num_rows > 0) {
            $error = "Email already registered!";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (role, first_name, last_name, email, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $role, $first_name, $last_name, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: index.php?registered=success");
                exit();
            } else {
                $error = "Registration failed!";
            }

            $stmt->close();
        }

        $checkEmail->close();
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Tyche</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>

<div class="container">

    <div class="logo">
        <img src="assets/images/tychelogo.png" alt="Tyche Logo">
    </div>

    <?php if (!empty($error)): ?>
        <p style="color:red; text-align:center;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="register.php" method="POST">
        <h2>Create Account</h2>

        <select name="role" required>
            <option value="">Select Account Type</option>
            <option value="applicant">Applicant</option>
            <option value="employer">Employer</option>
        </select>

        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">Register</button>

        <p class="switch-text">
            Already have an account? 
            <a href="index.php">Login</a>
        </p>
    </form>

</div>

</body>
</html>
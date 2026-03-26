<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: index.php?error=1");
        exit();
    }

    // ✅ PDO query
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {

        if (password_verify($password, $user['password'])) {

            // ✅ Save session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];

            // ✅ FIXED redirect path
            if ($user['role'] == 'applicant') {
                header("Location: /Tycheweb/applicant_dashboard.php");
            } else {
                header("Location: /Tycheweb/employer_dashboard.php");
            }
            exit();

        } else {
            header("Location: index.php?error=1");
            exit();
        }

    } else {
        header("Location: index.php?error=1");
        exit();
    }
}
?>
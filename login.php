<?php
session_start();
require 'db.php';

try {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['passwd'])) {

        $_SESSION['is_logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['login_time'] = date("Y-m-d H:i:s");

        error_log(
            "LOGIN_SUCCESS | Username: $username" . PHP_EOL,
            3,
            __DIR__ . "/system.log"
        );

        header("Location: welcome.php");
        exit;

    } else {

        error_log(
            "LOGIN_FAILED | Username: $username" . PHP_EOL,
            3,
            __DIR__ . "/system.log"
        );

        $_SESSION['message'] = "❌ Invalid username or password";
        header("Location: login-form.php");
        exit;
    }

} catch (PDOException $e) {

    error_log(
        "LOGIN_ERROR | " . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . "/system.log"
    );

    echo "⚠️ Login service temporarily unavailable.";
}
?>

<?php
session_start();
require 'db.php';

try {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users (fullname, email, username, passwd)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$fullname, $email, $username, $hashedPassword]);

    error_log(
        "REGISTRATION_SUCCESS | Username: $username | Email: $email" . PHP_EOL,
        3,
        __DIR__ . "/system.log"
    );

    header("Location: login-form.php");
    exit;

} catch (PDOException $e) {

    error_log(
        "REGISTRATION_ERROR | " . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . "/system.log"
    );

    echo "⚠️ Registration failed. Please try again later.";
}
?>

<?php
session_start();

error_log(
    "LOGOUT_SUCCESS | Username: " . ($_SESSION['username'] ?? 'unknown') . PHP_EOL,
    3,
    __DIR__ . "/system.log"
);

session_unset();
session_destroy();

header("Location: login-form.php");
exit;
?>

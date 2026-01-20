<?php
$host = "localhost";
$dbname = "user_system";
$user = "root";
$pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {

    error_log(
        "DATABASE_CONNECTION_ERROR | " . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . "/system.log"
    );

    echo "<h3> Service temporarily unavailable.</h3>";
    echo "<p>Please try again later.</p>";
    exit;
}
?>

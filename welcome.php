<?php
session_start();
require 'db.php';

if (!isset($_SESSION['is_logged_in'])) {
    header("Location: login-form.php");
    exit;
}

try {
    $stmt = $pdo->query("SELECT username, email, fullname, created_at FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {

    error_log(
        "FETCH_USERS_ERROR | " . $e->getMessage() . PHP_EOL,
        3,
        __DIR__ . "/system.log"
    );

    $users = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>

<h2> Login Successful</h2>

<p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
<p><strong>Full Name:</strong> <?php echo htmlspecialchars($_SESSION['fullname']); ?></p>
<p><strong>Login Time:</strong> <?php echo $_SESSION['login_time']; ?></p>

<h3>Registered Users</h3>
<table border="1" cellpadding="5">
<tr>
    <th>Username</th>
    <th>Email</th>
    <th>Full Name</th>
    <th>Created At</th>
</tr>
<?php foreach ($users as $u): ?>
<tr>
    <td><?php echo htmlspecialchars($u['username']); ?></td>
    <td><?php echo htmlspecialchars($u['email']); ?></td>
    <td><?php echo htmlspecialchars($u['fullname']); ?></td>
    <td><?php echo $u['created_at']; ?></td>
</tr>
<?php endforeach; ?>
</table>

<form action="logout.php" method="POST">
    <button type="submit">Logout</button>
</form>

</body>
</html>

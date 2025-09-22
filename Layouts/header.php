<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My PHP Site</title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; }
        .navbar { background: #222; padding: 15px; color:#fff; }
        .navbar a { color:#fff; margin:0 10px; text-decoration:none; }
        .container { padding:20px; }
        footer { background:#333; color:#fff; text-align:center; padding:10px; margin-top:20px; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="/Class2.0/index.php">Home</a>
        <?php if (isset($_SESSION['role'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="/Class2.0/dashboards/admin_dashboard.php">Admin Dashboard</a>
            <?php elseif ($_SESSION['role'] === 'blogger'): ?>
                <a href="/Class2.0/dashboards/blogger_dashboard.php">Blogger Dashboard</a>
            <?php else: ?>
                <a href="/Class2.0/dashboards/user_dashboard.php">User Dashboard</a>
            <?php endif; ?>
            <a href="/Class2.0/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="/Class2.0/auth/register.php">Register</a>
            <a href="/Class2.0/auth/login.php">Login</a>
        <?php endif; ?>
    </div>
<?php

if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include __DIR__ . "/../layouts/header.php";
?>
<div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (Admin)</p>

    <h3>Manage Users</h3>
    <a href="manage_users.php">View / Manage Users</a>

    <h3>Manage Posts</h3>
    <a href="manage_posts.php">View / Manage Posts</a>
</div>
<?php include __DIR__ . "/../layouts/footer.php"; ?>
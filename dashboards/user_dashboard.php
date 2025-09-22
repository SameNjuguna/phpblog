<?php
require_once __DIR__ . "/../config/db.php";

if ($_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}

include __DIR__ . "/../layouts/header.php";
?>
<div class="container">
    <h2>User Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (User)</p>

    <h3>Available Blog Posts</h3>
    <a href="/class2.0/index.php">Browse All Posts</a>
</div>
<?php include __DIR__ . "/../layouts/footer.php"; ?>
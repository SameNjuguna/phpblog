<?php

if ($_SESSION['role'] !== 'blogger') {
    header("Location: index.php");
    exit();
}

include __DIR__ . "/../layouts/header.php";
?>
<div class="container">
    <h2>Blogger Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> (Blogger)</p>

    <h3>Your Posts</h3>
    <a href="/Class2.0/posts/create.php">Create New Post</a> | 
    <a href="/Class2.0/posts/myposts.php">View My Posts</a>
</div>
<?php include __DIR__ . "/../layouts/footer.php"; ?>
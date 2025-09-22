<?php
include "layouts/header.php";
include "config/db.php";
?>

<div class="container">
    <h1>Welcome to My PHP Blog</h1>
    <p>Share and explore blogs from different people.</p>

    <?php if (isset($_SESSION['user_id'])): ?>
        <p>Hello, <strong><?php echo htmlspecialchars($_SESSION['name'] ?? ''); ?></strong>!</p>

        <?php if ($_SESSION['role'] === 'blogger' || $_SESSION['role'] === 'admin'): ?>
            <a href="posts/create.php">✍️ Create a New Post</a> | 
        <?php endif; ?>
        <a href="auth/logout.php">🚪 Logout</a>
        <hr>
    <?php else: ?>
        <a href="auth/register.php">Register</a> | 
        <a href="auth/login.php">Login</a>
        <hr>
    <?php endif; ?>


    <!-- 🌍 All Posts -->
    <h2>🌍 Latest Blog Posts</h2>
    <?php
    $allPosts = $mysqli->query("SELECT posts.*, users.name, users.role 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC");

    if ($allPosts->num_rows > 0) {
        while ($row = $allPosts->fetch_assoc()) {
            echo "<div style='border:1px solid #ccc; padding:15px; margin:15px 0; border-radius:8px; background:#fafafa;'>";
            echo "<h3 style='margin:0 0 10px 0;'>" . htmlspecialchars($row['title']) . "</h3>";
            echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
            echo "<small>By <strong>" . htmlspecialchars($row['name']) . "</strong> (" . htmlspecialchars($row['role']) . ")";
            echo " on " . date("M d, Y H:i", strtotime($row['created_at'])) . "</small>";
            echo "</div>";
        }
    } else {
        echo "<p>No posts available yet. Be the first to post!</p>";
    }
    ?>
</div>

<?php include "layouts/footer.php"; ?>
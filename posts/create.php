<?php
require_once __DIR__ . "/../config/db.php";
session_start();

// Restrict access
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'blogger' && $_SESSION['role'] !== 'admin')) {
    die("Access denied. Only bloggers and admins can create posts.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $mysqli->real_escape_string($_POST['title']);
    $content = $mysqli->real_escape_string($_POST['content']);

    $stmt = $mysqli->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $_SESSION['user_id'], $title, $content);
    $stmt->execute();

    header("Location: ../index.php");
    exit();
}
?>

<?php include "../layouts/header.php"; ?>
<div class="container">
    <h2>Create a Post</h2>
    <form method="POST">
        <input type="text" name="title" placeholder="Post Title" required><br><br>
        <textarea name="content" placeholder="Post Content" required></textarea><br><br>
        <button type="submit">Post</button>
    </form>
</div>
<?php include "../layouts/footer.php"; ?>
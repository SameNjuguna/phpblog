<?php
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $mysqli->real_escape_string($_POST['name']);
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = ($_POST['role'] === 'blogger') ? 'blogger' : 'user';

    $stmt = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        header("Location: login.php?registered=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<?php include "../layouts/header.php"; ?>
<div class="container">
    <h2>Register</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required><br><br>
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <label>Register as:</label>
        <select name="role" required>
            <option value="user">User</option>
            <option value="blogger">Blogger</option>
        </select><br><br>
        <button type="submit">Register</button>
    </form>
</div>
<?php include "../layouts/footer.php"; ?>
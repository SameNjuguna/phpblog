<?php

session_start();
require_once __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $mysqli->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = $mysqli->query($sql);

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];


            if ($user['role'] === 'admin') {
                header("Location: ../dashboards/admin_dashboard.php");
            } elseif ($user['role'] === 'blogger') {
                header("Location: ../dashboards/blogger_dashboard.php");
            } else {
                header("Location: ../dashboards/user_dashboard.php");
            }
            exit();
        }
    }

    echo "Invalid email or password.";
}
?>

<?php include "../layouts/header.php"; ?>
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</div>
<?php include "../layouts/footer.php"; ?>
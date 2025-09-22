<?php
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "blogdb";

$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_error) {
    die("MySQL Connection failed: " . $mysqli->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<?php
session_start();
require_once __DIR__ . "/../config/db.php";

$_SESSION = [];
if (session_status() !== PHP_SESSION_NONE) {
    session_unset();
    session_destroy();
}

header("Location: ../index.php");
exit();
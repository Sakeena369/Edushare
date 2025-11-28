<?php
// config.php - Database connection and auth helpers

$host = "localhost";
$dbname = "edushare";
$username = "root";
$password = "";

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function currentUserRole() {
    return $_SESSION['role'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

function requireRole($roles = []) {
    if (!isLoggedIn() || !in_array($_SESSION['role'], $roles)) {
        header("HTTP/1.1 403 Forbidden");
        echo "Access denied.";
        exit;
    }
}
?>

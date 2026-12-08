<?php
session_start();
try {
    $pdo = new PDO('mysql:host=localhost;dbname=task_tracker;charset=utf8mb4',
        'tracker_user', 'ChangeMe123!', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false]);
} catch (PDOException $ex) {
    exit('Database connection failed.');
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function require_login() {
    if (empty($_SESSION['sid'])) { header('Location: login.php'); exit; }
    return (int)$_SESSION['sid'];
}
function csrf_field() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function check_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Invalid request.');
    }
}
function top($title) {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8">',
         '<meta name="viewport" content="width=device-width, initial-scale=1">',
         '<title>', e($title), ' - Campus Task Tracker</title>',
         '<script src="theme.js"></script><link rel="stylesheet" href="style.css"></head><body><header><h1>Campus Task Tracker</h1>';
    if (!empty($_SESSION['sid'])) {
        echo '<nav><a href="dashboard.php">Dashboard</a><a href="courses.php">Courses</a>',
             '<a href="assignment.php">Add Assignment</a><a href="profile.php">Profile</a><a href="logout.php">Logout (',
             e($_SESSION['user']), ')</a></nav>';
    }
    echo '</header><main>';
}
function bottom() { echo '</main></body></html>'; }

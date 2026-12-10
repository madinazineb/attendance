<?php
// Exercise 5 - Restrict access to professors only

// 1. Start the session
session_start();

// 2. Check whether the user is authenticated
if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// 3 & 4. Check the role
if ($_SESSION['role'] !== 'prof') {
    // Authenticated but not a professor: send them to their own page
    if ($_SESSION['role'] === 'student') {
        header("Location: student.php");
    } elseif ($_SESSION['role'] === 'admin') {
        header("Location: admin.php");
    } else {
        header("Location: login.php");
    }
    exit;
}

// Authenticated professor: access granted
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Session Management</title>
</head>
<body>
    <h2>Session Management</h2>
    <p>Welcome, Professor <?= htmlspecialchars($_SESSION['username']) ?>.</p>
</body>
</html>

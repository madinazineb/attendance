<?php
// Implemented by: Zoubir Sirine A4
// 1. Start the session
session_start();

// 2. Check whether the user is authenticated
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["username"]) ||
    !isset($_SESSION["role"])
) {
    // User is not logged in
    header("Location: ../Exercise_4/login.php");
    exit();
}

// 3. Check whether the user has the professor role
if ($_SESSION["role"] !== "prof") {

    // 4. Redirect the user according to their role
    if ($_SESSION["role"] === "student") {
        header("Location: ../Exercise_4/student.php");
        exit();

    } elseif ($_SESSION["role"] === "admin") {
        header("Location: ../Exercise_4/admin.php");
        exit();

    } else {
        // Unknown role: deny access
        header("Location: ../Exercise_4/login.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Professor Session Page</title>
</head>
<body>

    <h2>Professor Session Management</h2>

    <p>
        Welcome, Professor
        <?php echo htmlspecialchars($_SESSION["username"]); ?>!
    </p>

    <p>You are authorized to access this page.</p>

</body>
</html>
<?php
// Exercise 4 - Authentication
mysqli_report(MYSQLI_REPORT_OFF);

// 1. Connect to the attendance database
$conn = mysqli_connect("localhost", "root", "", "attendance");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Extract the username and password
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    die("Error: please fill in both fields. <a href='login.php'>Back</a>");
}

// 3. Search for the user
$stmt = mysqli_prepare($conn,
    "SELECT user_id, username, password, role FROM user_account WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
mysqli_close($conn);

// 4. Verify the password against the stored hash
if ($user && password_verify($password, $user['password'])) {
    // 5. Correct credentials
    session_start();
    session_regenerate_id(true);           // prevents session fixation

    $_SESSION['user_id']  = $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];

    switch ($user['role']) {
        case 'student': header("Location: student.php");   break;
        case 'prof':    header("Location: professor.php"); break;
        case 'admin':   header("Location: admin.php");     break;
    }
    exit;
}

// 6. Incorrect credentials (same message for both cases, so attackers can't guess usernames)
echo "Error: invalid username or password. <a href='login.php'>Try again</a>";
?>

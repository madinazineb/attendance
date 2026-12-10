<?php
// Exercise 2 - User registration
mysqli_report(MYSQLI_REPORT_OFF);

// 1. Connect to the DBMS
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Select the database
if (!mysqli_select_db($conn, "attendance")) {
    die("Cannot select database: " . mysqli_error($conn));
}

// 3. Extract form data
// (email is also read because the email column is NOT NULL in user_account)
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
$role     = $_POST['role'] ?? '';

// 4. Validate the submitted data
if ($username === '' || $email === '' || $password === '' || $confirm === '' || $role === '') {
    die("Error: all fields are required.");
}
if ($password !== $confirm) {
    die("Error: passwords do not match.");
}
if (!in_array($role, ['student', 'prof', 'admin'], true)) {
    die("Error: invalid role.");
}

// 5. Check username availability (prepared statement against SQL injection)
$stmt = mysqli_prepare($conn, "SELECT user_id FROM user_account WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    die("Error: the username '" . htmlspecialchars($username) . "' is already taken.");
}
mysqli_stmt_close($stmt);

// 6. Insert the new user with a hashed password
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn,
    "INSERT INTO user_account (username, password, email, role) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $username, $hash, $email, $role);

// 7. Display the result
if (mysqli_stmt_execute($stmt)) {
    echo "Account created successfully. <a href='login.php'>Log in</a>";
} else {
    echo "Error creating account: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

<?php
// Exercise 3 - Check email availability (AJAX backend)
header('Content-Type: application/json');
mysqli_report(MYSQLI_REPORT_OFF);

// 2. Receive the email sent by the AJAX request (GET or POST)
$email = trim($_REQUEST['email'] ?? '');
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'invalid', 'message' => 'Invalid email address']);
    exit;
}

// 3. Connect to the attendance database
$conn = mysqli_connect("localhost", "root", "", "attendance");
if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// 4. Check whether the email already exists
$stmt = mysqli_prepare($conn, "SELECT user_id FROM user_account WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt) > 0;

// 5. Return the response
if ($exists) {
    echo json_encode(['status' => 'taken', 'message' => 'This email is already used']);
} else {
    echo json_encode(['status' => 'available', 'message' => 'This email is available']);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

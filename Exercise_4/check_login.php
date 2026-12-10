
<?php
// Implemented by: Kherraz Chaima Hayet A4

// Connect to the attendance database
require_once "../db.php";

// Check that the form was submitted using POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Extract username and password
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Search for the user in the database
    $stmt = $conn->prepare(
        "SELECT user_id, username, password, role
         FROM user_account
         WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    // Check whether the user exists
    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        // Verify the submitted password
        if (password_verify($password, $user["password"])) {

            // Start a PHP session
            session_start();

            // Regenerate the session ID
            session_regenerate_id(true);

            // Store user information in session variables
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // Redirect according to the user's role
            if ($user["role"] == "student") {
                header("Location: student.php");
                exit();

            } elseif ($user["role"] == "prof") {
                header("Location: professor.php");
                exit();

            } elseif ($user["role"] == "admin") {
                header("Location: admin.php");
                exit();
            }

        } else {
            // Incorrect password
            header("Location: login.php?error=1");
            exit();
        }

    } else {
        // Username does not exist
        header("Location: login.php?error=1");
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    // Reject requests that are not POST
    header("Location: login.php");
    exit();
}

?>

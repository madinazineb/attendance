
<?php
// Implemented by: Naili Nor Elislem A3

header("Content-Type: application/json");

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $keyword = trim($_POST["keyword"] ?? "");

    $search = "%" . $keyword . "%";

    $stmt = $conn->prepare(
        "SELECT user_id, username, email
         FROM user_account
         WHERE role = 'student'
         AND username LIKE ?"
    );

    if (!$stmt) {
        echo json_encode([]);
        exit;
    }

    $stmt->bind_param("s", $search);

    $stmt->execute();

    $result = $stmt->get_result();

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode($students);

    $stmt->close();

}

$conn->close();

?>

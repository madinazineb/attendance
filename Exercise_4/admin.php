<!-- Implemented by: Kherraz Chaima Hayet A4 -->
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Administrator Page</title>
</head>
<body>

    <h2>Welcome, Administrator!</h2>

    <p>You are logged in as:
        <?php echo htmlspecialchars($_SESSION["username"] ?? ""); ?>
    </p>

</body>
</html>

<!-- Implemented by: Mozaachi Madina Zineb A4 -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Login</title>
</head>
<body>

    <h2>Login</h2>

    <?php
    if (isset($_GET["error"])) {
        echo "<p style='color:red;'>Invalid username or password!</p>";
    }
    ?>

    <form action="check_login.php" method="POST">

        <label>Username:</label>
        <input type="text" name="username" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>

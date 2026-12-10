<!-- Implemented by: 
 Kherraz Chaima Hayet A4
 Zoubir Sirine A4
 Mozaachi Madina Zineb A4
 Dahmane Sidahmed A4
 Naili Nor Elislem A3
 -->
<?php
 
// 1. Connect to MySQL server 
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected to MySQL successfully!<br>";

// 2. Create the attendance database 
$sql = "CREATE DATABASE IF NOT EXISTS attendance";

if ($conn->query($sql) === TRUE) {
    echo "Database created successfully!<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// 3. Select the attendance database 
$conn->select_db("attendance");

// 4. Create the user_account table 
$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(191) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "User account table created successfully!<br>";
} else {
    die("Error creating table: " . $conn->error);
}

// 5. Close connection  
$conn->close();

echo "<br>Database initialization completed successfully!";
?>

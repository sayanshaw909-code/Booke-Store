<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Test database connection
include 'admin-panel/admin-panel/db.php';

if (!$conn) {
    die("❌ Database connection failed: " . mysqli_connect_error());
}

echo "✅ Database connection successful!<br>";
echo "Host info: " . mysqli_get_host_info($conn) . "<br>";

// Test if we can create the users table
$check_table = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
if (!$check_table) {
    die("❌ Error checking table: " . mysqli_error($conn));
}

if (mysqli_num_rows($check_table) == 0) {
    echo "⚠️ Users table does not exist. Creating it now...<br>";
    $create_table = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if (!mysqli_query($conn, $create_table)) {
        die("❌ Error creating table: " . mysqli_error($conn));
    }
    echo "✅ Users table created successfully!<br>";
} else {
    echo "✅ Users table already exists!<br>";
}

// Count users in the table
$count_query = "SELECT COUNT(*) as count FROM users";
$result = mysqli_query($conn, $count_query);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    echo "📊 Total users in database: " . $row['count'] . "<br>";
}

// Test session
session_start();
echo "✅ Session started successfully!<br>";

echo "<br><strong>✅ All tests passed! Your authentication system is ready.</strong>";
?>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'admin-panel/admin-panel/db.php';

// If accessed via GET, redirect to the HTML form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if connection exists
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Check if users table exists, if not create it
    $check_table = mysqli_query($conn, "SHOW TABLES LIKE 'users'");
    if (!$check_table) {
        die("Error checking table: " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($check_table) == 0) {
        $create_table = "CREATE TABLE users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fullname VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        if (!mysqli_query($conn, $create_table)) {
            die("Error creating table: " . mysqli_error($conn));
        }
    }
    
    // Check user credentials
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verify password (assuming password is hashed with password_hash)
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['fullname'] = $row['fullname'];
            $_SESSION['email'] = $row['email'];
            
            header("Location: index.html");
            exit();
        } else {
            // For backward compatibility with plain text passwords (not recommended)
            if ($password === $row['password']) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['fullname'] = $row['fullname'];
                $_SESSION['email'] = $row['email'];
                
                // Update password to hashed version
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET password = '$hashed_password' WHERE id = " . $row['id'];
                mysqli_query($conn, $update_query);
                
                header("Location: index.html");
                exit();
            } else {
                $error = "Invalid password";
            }
        }
    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Book Store</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .message-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            color: white;
            max-width: 400px;
        }
        .error {
            color: #ff6b6b;
            margin-bottom: 20px;
        }
        .success {
            color: #51cf66;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-primary {
            background: #03e9f4;
            color: #141e30;
            border: none;
        }
        .btn-secondary {
            background: transparent;
            color: #03e9f4;
            border: 2px solid #03e9f4;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
            <a href="login.html" class="btn btn-primary">Try Again</a>
            <a href="register.html" class="btn btn-secondary">Register</a>
        <?php else: ?>
            <p class="success">Login successful! Redirecting...</p>
            <script>
                setTimeout(function() {
                    window.location.href = 'index.html';
                }, 1000);
            </script>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'admin-panel/admin-panel/db.php';

// If accessed via GET, redirect to the HTML form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: register.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if connection exists
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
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
    
    // Check if username already exists
    $check_username = "SELECT * FROM users WHERE username = '$username'";
    $result_username = mysqli_query($conn, $check_username);
    
    if (mysqli_num_rows($result_username) > 0) {
        $error = "Username already exists";
    } else {
        // Check if email already exists
        $check_email = "SELECT * FROM users WHERE email = '$email'";
        $result_email = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($result_email) > 0) {
            $error = "Email already registered";
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $insert_query = "INSERT INTO users (fullname, email, username, password) 
                           VALUES ('$fullname', '$email', '$username', '$hashed_password')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success = "Registration successful! You can now login.";
                // Auto-login after registration
                $_SESSION['user_id'] = mysqli_insert_id($conn);
                $_SESSION['username'] = $username;
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                
                header("Location: index.html");
                exit();
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Book Store</title>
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
            background: #00ff88;
            color: #141e30;
            border: none;
        }
        .btn-secondary {
            background: transparent;
            color: #00ff88;
            border: 2px solid #00ff88;
        }
    </style>
</head>
<body>
    <div class="message-box">
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
            <a href="register.html" class="btn btn-primary">Try Again</a>
            <a href="login.html" class="btn btn-secondary">Login</a>
        <?php else: ?>
            <p class="success">Registration successful! Redirecting...</p>
            <script>
                setTimeout(function() {
                    window.location.href = 'index.html';
                }, 1000);
            </script>
        <?php endif; ?>
    </div>
</body>
</html>

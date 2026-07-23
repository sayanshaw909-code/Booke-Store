<?php

// Database configuration for Vercel/Production
$db_host = getenv('DB_HOST') ? getenv('DB_HOST') : "localhost";
$db_user = getenv('DB_USER') ? getenv('DB_USER') : "root";
$db_pass = getenv('DB_PASSWORD') ? getenv('DB_PASSWORD') : "";
$db_name = getenv('DB_NAME') ? getenv('DB_NAME') : "admin-panel";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>
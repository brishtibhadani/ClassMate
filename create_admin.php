<?php
require_once "config/database.php";

$username = "Admin";
$email = "admin@gmail.com";
$password = password_hash("Admin123", PASSWORD_DEFAULT);
$role_id = 1;

$stmt = mysqli_prepare($conn, 
"INSERT INTO users (role_id, username, email, password_hash, is_active)
VALUES (?, ?, ?, ?, 1)");

mysqli_stmt_bind_param($stmt, "isss", 
$role_id, $username, $email, $password);

if(mysqli_stmt_execute($stmt)) {
    echo "Admin account created successfully!";
} else {
    echo mysqli_error($conn);
}
?>
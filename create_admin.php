<?php
include 'config.php';

$email = 'admin@gmail.com';
$password = password_hash('admin123', PASSWORD_DEFAULT);

mysqli_query($conn,
    "UPDATE users 
     SET password='$password', role='admin' 
     WHERE email='$email'"
);

echo "Admin password reset successfully";

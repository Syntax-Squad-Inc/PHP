<?php
$host = 'localhost';
$db   = 'app_db';
$user = 'app_user';
$pass = 'your_password_here';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "secure_auth";

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (! $conn->set_charset('utf8mb4')) {
    error_log('Failed to set charset utf8mb4: ' . $conn->error);
}

$createDbSql = "CREATE DATABASE IF NOT EXISTS `" . $conn->real_escape_string($db) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (! $conn->query($createDbSql)) {
    die("Failed to create database '$db': " . $conn->error);
}

if (! $conn->select_db($db)) {
    die("Failed to select database '$db': " . $conn->error);
}

$createUsersTable = "CREATE TABLE IF NOT EXISTS `users` ("
    . "`id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,"
    . "`username` VARCHAR(50) NOT NULL UNIQUE,"
    . "`email` VARCHAR(100) NOT NULL UNIQUE,"
    . "`password` VARCHAR(255) NOT NULL,"
    . "`created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP"
    . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (! $conn->query($createUsersTable)) {
    die("Failed to create users table: " . $conn->error);
}

?>

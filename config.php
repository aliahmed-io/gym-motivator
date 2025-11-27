<?php
// config.php - global configuration and database connection for Personal Gym Motivator

// Start the session so authentication state is available on every page
session_start();

// Database connection settings for local XAMPP MySQL
$host = 'localhost';
$db   = 'gym_motivator';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Data Source Name and PDO options
// Note: MySQL is running on port 3307 instead of the default 3306
$dsn = "mysql:host=$host;port=3307;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

// Create a shared PDO connection that the rest of the app can use
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

<?php 
/**
 * Database Connection
 * Schema Version: 2.0 (Multi-Quiz Support)
 * Last Updated: November 2024
 */

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_quiz_db";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Optional: Set charset to UTF-8 for better character support
    $conn->exec("SET NAMES utf8mb4");
    
} catch (PDOException $e) {
    // Don't expose detailed error in production
    die("Connection failed. Please contact administrator.");
    // For development, uncomment below:
    // die("Connection failed: " . $e->getMessage());
}
?>
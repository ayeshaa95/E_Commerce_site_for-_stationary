<?php
// Database connection file
$host = "localhost";
$db   = "inventory_db";   // database name (must match sql/project.sql)
$user = "root";           // your MySQL username
$pass = "";               // your MySQL password

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>

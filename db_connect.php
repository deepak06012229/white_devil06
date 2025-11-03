<?php
$host = "localhost"; // Usually localhost for XAMPP/WAMP
$dbname = "vehicle_rental"; // Database name (you’ll create this)
$username = "root"; // Default for local setup
$password = ""; // Leave blank unless you set one

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Failed: " . $e->getMessage());
}
?>

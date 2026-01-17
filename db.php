<?php
$host = 'localhost';
$dbname = 'banking_complaint_db';
$username = 'root';  // Default for XAMPP
$password = '';      // Default for XAMPP (empty password)

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

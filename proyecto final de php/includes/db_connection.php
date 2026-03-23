<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "fox_den_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If database doesn't exist, we might want to handle it or just fail
    // For now, simple error reporting
    die("Connection failed: " . $e->getMessage());
}
?>

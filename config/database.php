<?php
// config/database.php

$host = 'localhost';
$dbname = 'sahtek';
$username = 'root'; // Default username for XAMPP
$password = '';     // Default password for XAMPP is empty

try {
    // Create a new PDO instance
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set the PDO error mode to exception to help catch bugs early
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // Stop the page from loading and show a clear error message if it fails
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
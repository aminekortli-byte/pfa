<?php
$host = '127.0.0.1'; // Bypasses the Windows localhost IPv6 issue
$port = '3307';      // Your specific XAMPP port
$db_name = 'sahtek';
$username = 'root';  // Default XAMPP username
$password = '';      // Default XAMPP password is blank

try {
    // The DSN now includes the port number
    $dsn = "mysql:host=" . $host . ";port=" . $port . ";dbname=" . $db_name . ";charset=utf8mb4";
    
    // Create the PDO connection
    $db = new PDO($dsn, $username, $password);
    
    // Set PDO to throw exceptions on error (Crucial for debugging!)
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {
    // If it fails, print the error and stop the page
    die("Connection failed: " . $e->getMessage());
}
?>
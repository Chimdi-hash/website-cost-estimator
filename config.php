<?php
$host = 'localhost';
$dbname = 'sitescope_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // For development, we might want to create the database if it doesn't exist
    try {
        $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
        $pdo->exec("USE `$dbname`");
        
        // Execute the SQL file to create tables
        $sql = file_get_contents(__DIR__ . '/database.sql');
        $pdo->exec($sql);
        
    } catch (PDOException $e2) {
        die("Connection failed: " . $e2->getMessage());
    }
}
?>
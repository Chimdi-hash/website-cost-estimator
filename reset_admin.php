<?php
require_once 'config.php';

$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hash, $username]);
    
    if ($stmt->rowCount() > 0) {
        echo "Password for '$username' updated successfully to '$password'.";
    } else {
        // If user doesn't exist, create it
        $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->execute([$username, $hash]);
        echo "User '$username' created with password '$password'.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
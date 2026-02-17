<?php
require_once 'config.php';

try {
    // Add email column
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(100) UNIQUE AFTER username");
    echo "Added email column.\n";

    // Add reset_token column
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(64) AFTER password");
    echo "Added reset_token column.\n";

    // Add reset_token_expires_at column
    $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token_expires_at DATETIME AFTER reset_token");
    echo "Added reset_token_expires_at column.\n";

    echo "Database schema updated successfully.";

} catch (PDOException $e) {
    echo "Error updating database: " . $e->getMessage();
}
?>

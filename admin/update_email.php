<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

    if ($email) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
            $stmt->execute([$email, $_SESSION['admin_id']]);
            // Redirect back with success (could use session flash message, but keeping it simple)
            header('Location: dashboard.php');
            exit;
        } catch (PDOException $e) {
            // Handle duplicate email error or other DB errors
            echo "Error updating email: " . $e->getMessage();
        }
    } else {
        echo "Invalid email address.";
    }
} else {
    header('Location: dashboard.php');
    exit;
}
?>

<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Get user email
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$email = $stmt->fetchColumn();

if (!$email) {
    die("No email address set for this user.");
}

// Generate Token
$token = bin2hex(random_bytes(32));
$expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

// Save to DB
$stmt = $pdo->prepare("UPDATE users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?");
$stmt->execute([$token, $expiry, $_SESSION['admin_id']]);

// Send Email
$resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password_final.php?token=" . $token;

$subject = "Password Reset Request - SiteScope Admin";
$message = "Hello,\n\nYou requested a password reset from the admin dashboard.\n\nClick the link below to reset your password:\n$resetLink\n\nThis link expires in 1 hour.\n\nIf you did not request this, please ignore this email.";
$headers = "From: no-reply@sitescope.com";

if (mail($email, $subject, $message, $headers)) {
    echo "<script>alert('Password reset link sent to $email'); window.location.href='dashboard.php';</script>";
} else {
    echo "Failed to send email. Please check your server's mail configuration.";
}
?>

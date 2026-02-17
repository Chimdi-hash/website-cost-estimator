<?php
session_start();
require_once '../config.php';

$token = $_GET['token'] ?? '';
$error = '';
$message = '';

if (!$token) {
    die("Invalid token.");
}

// Verify token
$stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expires_at > NOW()");
$stmt->execute([$token]);
$user_id = $stmt->fetchColumn();

if (!$user_id) {
    die("Invalid or expired token.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($new_password && $confirm_password) {
        if ($new_password !== $confirm_password) {
            $error = 'Passwords do not match';
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Update password and clear token
            $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?");
            if ($stmt->execute([$hashed_password, $user_id])) {
                $message = 'Password updated successfully. You can now login.';
                // Optional: Redirect to login
                // header('Location: login.php');
            } else {
                $error = 'Error updating password';
            }
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Reset Password - SiteScope Admin</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Noto+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ecae",
                        "secondary": "#ef4444",
                        "background-light": "#f6f8f7",
                        "background-dark": "#10221d",
                        "glass-surface": "rgba(255, 255, 255, 0.03)",
                        "glass-border": "rgba(255, 255, 255, 0.05)",
                    },
                    fontFamily: {
                        "display": ["Space Grotesk", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    boxShadow: {
                        'glow': '0 0 20px -5px rgba(19, 236, 174, 0.3)',
                    }
                },
            },
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(16, 34, 29, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white antialiased selection:bg-primary selection:text-background-dark">
<div class="relative flex min-h-screen w-full flex-col overflow-hidden justify-center items-center p-4">
    <!-- Background -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[20%] -left-[10%] w-[600px] h-[600px] rounded-full bg-primary/5 blur-[120px] mix-blend-screen opacity-40"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150"></div>
    </div>

    <div class="relative z-10 w-full max-w-md flex flex-col gap-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <a href="login.php" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
                Back to Login
            </a>
        </div>

        <!-- Main Card -->
        <div class="glass-panel rounded-2xl p-8 shadow-2xl relative overflow-hidden group">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary to-transparent opacity-50"></div>
            
            <div class="mb-8 text-center">
                <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-glow border border-primary/20">
                    <span class="material-symbols-outlined text-primary text-3xl">lock_reset</span>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">Reset Password</h1>
                <p class="text-gray-400 text-sm">Enter your new password below.</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-xl flex items-start gap-3">
                    <span class="material-symbols-outlined text-red-400 shrink-0">error</span>
                    <p class="text-red-400 text-sm"><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php endif; ?>

            <?php if ($message): ?>
                <div class="mb-6 p-4 bg-green-500/10 border border-green-500/20 rounded-xl flex items-start gap-3">
                    <span class="material-symbols-outlined text-green-400 shrink-0">check_circle</span>
                    <p class="text-green-400 text-sm"><?php echo htmlspecialchars($message); ?></p>
                </div>
                <div class="mt-6">
                    <a href="login.php" class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-primary/90 text-background-dark font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-[1.02] shadow-lg shadow-primary/25">
                        Go to Login
                    </a>
                </div>
            <?php else: ?>
                <form method="POST" class="space-y-5">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-300 ml-1">New Password</label>
                        <div class="relative group/input">
                            <input type="password" name="new_password" required 
                                   class="w-full bg-background-dark/50 border border-glass-border rounded-xl px-4 py-3 pl-11 text-white placeholder-gray-500 focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all outline-none group-hover/input:border-white/10"
                                   placeholder="••••••••">
                            <span class="material-symbols-outlined absolute left-3 top-3.5 text-gray-500 group-focus-within/input:text-primary transition-colors">lock</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-300 ml-1">Confirm Password</label>
                        <div class="relative group/input">
                            <input type="password" name="confirm_password" required 
                                   class="w-full bg-background-dark/50 border border-glass-border rounded-xl px-4 py-3 pl-11 text-white placeholder-gray-500 focus:ring-2 focus:ring-primary/50 focus:border-primary/50 transition-all outline-none group-hover/input:border-white/10"
                                   placeholder="••••••••">
                            <span class="material-symbols-outlined absolute left-3 top-3.5 text-gray-500 group-focus-within/input:text-primary transition-colors">lock_clock</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full flex items-center justify-center gap-2 bg-primary hover:bg-primary/90 text-background-dark font-bold py-3 px-4 rounded-xl transition-all duration-300 transform hover:scale-[1.02] shadow-lg shadow-primary/25 mt-8">
                        <span>Reset Password</span>
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>

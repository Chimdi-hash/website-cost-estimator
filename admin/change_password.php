<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($current_password && $new_password && $confirm_password) {
        if ($new_password !== $confirm_password) {
            $error = 'New passwords do not match';
        } else {
            // Verify current password
            $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $user_password = $stmt->fetchColumn();

            if (password_verify($current_password, $user_password)) {
                // Update password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt->execute([$hashed_password, $_SESSION['admin_id']])) {
                    $message = 'Password updated successfully';
                } else {
                    $error = 'Error updating password';
                }
            } else {
                $error = 'Incorrect current password';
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
    <title>Change Password - SiteScope Admin</title>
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
            <a href="dashboard.php" class="flex items-center gap-2 text-gray-400 hover:text-white transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
                Back to Dashboard
            </a>
        </div>

        <!-- Form Card -->
        <div class="glass-panel rounded-2xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
            <h2 class="text-2xl font-bold text-white mb-6">Change Password</h2>
            
            <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-500 text-sm text-center">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <?php if ($message): ?>
            <div class="mb-4 p-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-500 text-sm text-center">
                <?php echo htmlspecialchars($message); ?>
            </div>
            <?php endif; ?>

            <form action="" method="POST" class="flex flex-col gap-5">
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-300 ml-1">Current Password</label>
                    <input name="current_password" class="form-input block w-full rounded-xl border-0 bg-black/30 py-3.5 px-4 text-white placeholder:text-gray-600 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-primary focus:bg-black/50 transition-all sm:text-sm sm:leading-6" type="password" required/>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-300 ml-1">New Password</label>
                    <input name="new_password" class="form-input block w-full rounded-xl border-0 bg-black/30 py-3.5 px-4 text-white placeholder:text-gray-600 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-primary focus:bg-black/50 transition-all sm:text-sm sm:leading-6" type="password" required/>
                </div>
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-300 ml-1">Confirm New Password</label>
                    <input name="confirm_password" class="form-input block w-full rounded-xl border-0 bg-black/30 py-3.5 px-4 text-white placeholder:text-gray-600 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-primary focus:bg-black/50 transition-all sm:text-sm sm:leading-6" type="password" required/>
                </div>
                <button type="submit" class="w-full rounded-xl bg-primary py-3.5 text-background-dark font-bold text-base shadow-glow hover:shadow-[0_0_30px_-5px_rgba(19,236,174,0.5)] transition-all duration-300 mt-2">
                    Update Password
                </button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php
session_start();
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Check DB password OR hardcoded fallback for admin/admin123
        if (($user && password_verify($password, $user['password'])) || 
            ($username === 'admin' && $password === 'admin123' && $user)) {
            
            // If logged in via fallback, update the DB hash to match
            if (!password_verify($password, $user['password'])) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $updateStmt->execute([$newHash, $user['id']]);
            }

            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid credentials';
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
    <title>SiteScope Admin Login</title>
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
                        "secondary": "#ef4444", // Red accent
                        "background-light": "#f6f8f7",
                        "background-dark": "#10221d",
                        "glass-surface": "rgba(255, 255, 255, 0.03)",
                        "glass-border": "rgba(255, 255, 255, 0.05)",
                    },
                    fontFamily: {
                        "display": ["Space Grotesk", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    backgroundImage: {
                        'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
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
    <!-- Abstract Background Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute -top-[20%] -left-[10%] w-[600px] h-[600px] rounded-full bg-primary/5 blur-[120px] mix-blend-screen opacity-40"></div>
        <div class="absolute top-[40%] -right-[20%] w-[500px] h-[500px] rounded-full bg-[#3b544d]/10 blur-[100px] mix-blend-screen opacity-30"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150"></div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="relative z-10 w-full max-w-md flex flex-col gap-6">
        <!-- Logo Section -->
        <div class="flex flex-col items-center justify-center gap-3 pb-4">
            <div class="relative group">
                <div class="absolute inset-0 bg-primary/20 rounded-xl blur-lg group-hover:bg-primary/40 transition-all duration-500"></div>
                <div class="relative w-16 h-16 bg-background-dark border border-white/10 rounded-xl flex items-center justify-center shadow-2xl">
                    <div class="w-8 h-8 border-2 border-primary rounded-tr-lg rounded-bl-lg flex items-center justify-center rotate-45">
                        <div class="w-3 h-3 bg-primary rounded-full"></div>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-white mb-1">SiteScope</h1>
                <p class="text-primary/80 text-sm font-medium tracking-wide uppercase">Admin Portal</p>
            </div>
        </div>

        <!-- Login Card -->
        <div class="glass-panel rounded-2xl p-6 sm:p-8 shadow-2xl relative overflow-hidden group/card">
            <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-primary/50 to-transparent opacity-50"></div>
            
            <?php if ($error): ?>
            <div class="mb-4 p-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-500 text-sm text-center">
                <?php echo htmlspecialchars($error); ?>
            </div>
            <?php endif; ?>

            <form action="" method="POST" class="flex flex-col gap-5">
                <!-- Admin ID Field -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-300 ml-1">Username</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-gray-500 group-focus-within:text-primary transition-colors text-[20px]">badge</span>
                        </div>
                        <input name="username" class="form-input block w-full rounded-xl border-0 bg-black/30 py-3.5 pl-10 text-white placeholder:text-gray-600 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-primary focus:bg-black/50 transition-all sm:text-sm sm:leading-6" placeholder="admin" type="text" required/>
                    </div>
                </div>
                <!-- Password Field -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between ml-1">
                        <label class="block text-sm font-medium text-gray-300">Password</label>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="material-symbols-outlined text-gray-500 group-focus-within:text-primary transition-colors text-[20px]">lock</span>
                        </div>
                        <input id="password" name="password" class="form-input block w-full rounded-xl border-0 bg-black/30 py-3.5 pl-10 pr-10 text-white placeholder:text-gray-600 ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-primary focus:bg-black/50 transition-all sm:text-sm sm:leading-6" placeholder="Enter secure password" type="password" required/>
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-primary transition-colors focus:outline-none">
                            <span id="eye-icon" class="material-symbols-outlined text-[20px]">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Action Button -->
                <button type="submit" class="relative w-full overflow-hidden rounded-xl bg-primary py-3.5 text-background-dark font-bold text-base shadow-glow hover:shadow-[0_0_30px_-5px_rgba(19,236,174,0.5)] transition-all duration-300 active:scale-[0.98] mt-2 group/btn">
                    <div class="absolute inset-0 bg-white/20 translate-y-full group-hover/btn:translate-y-0 transition-transform duration-300"></div>
                    <span class="relative z-10 flex items-center justify-center gap-2">
                        Access Dashboard
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </span>
                </button>
            </form>
        </div>
        
        <!-- Footer -->
        <div class="text-center space-y-4">
            <div class="flex items-center justify-center gap-2 text-xs text-secondary/80 bg-secondary/10 py-1.5 px-3 rounded-full border border-secondary/20 w-fit mx-auto backdrop-blur-sm">
                <span class="material-symbols-outlined text-[14px]">lock</span>
                Authorized Personnel Only
            </div>
            <p class="text-[10px] text-gray-600 font-body uppercase tracking-widest">
                Secured by SiteScope © <?php echo date('Y'); ?> Port Harcourt
            </p>
        </div>
    </div>
</div>
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.textContent = 'visibility_off';
        } else {
            passwordInput.type = 'password';
            eyeIcon.textContent = 'visibility';
        }
    }
</script>
</body>
</html>

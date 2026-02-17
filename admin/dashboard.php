<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch stats
$stmt = $pdo->query("SELECT COUNT(*) FROM estimations");
$total_estimates = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT AVG(estimated_cost) FROM estimations");
$avg_cost = $stmt->fetchColumn();

// Fetch recent estimations
$stmt = $pdo->query("SELECT * FROM estimations ORDER BY created_at DESC LIMIT 5");
$recent_estimations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
$recent_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch admin email
$admin_email = '';
try {
    $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin_email = $stmt->fetchColumn();
} catch (PDOException $e) {
    // Auto-fix: Add missing columns if they don't exist
    if (strpos($e->getMessage(), 'Column not found') !== false) {
        try {
            $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(100) UNIQUE AFTER username");
            $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token VARCHAR(64) AFTER password");
            $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS reset_token_expires_at DATETIME AFTER reset_token");
            
            // Retry fetch
            $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['admin_id']]);
            $admin_email = $stmt->fetchColumn();
        } catch (Exception $ex) {
            // Suppress error to allow dashboard to load
            $admin_email = '';
        }
    }
}
?>
<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SiteScope Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Noto+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#13ecae", // Emerald Green
              "accent": "#ef4444", // Red
              "background-light": "#f6f8f7",
              "background-dark": "#0f0f11", // Deep Charcoal
              "glass-surface": "rgba(255, 255, 255, 0.05)",
              "glass-border": "rgba(255, 255, 255, 0.1)",
            },
            fontFamily: {
              "display": ["Space Grotesk", "sans-serif"],
              "body": ["Noto Sans", "sans-serif"]
            },
            borderRadius: {"DEFAULT": "0.5rem", "lg": "1rem", "xl": "1.5rem", "2xl": "2rem", "full": "9999px"},
            backdropBlur: {
              xs: '2px',
            }
          },
        },
      }
    </script>
    <style>
        body {
            font-family: 'Space Grotesk', sans-serif;
        }
        .glass-card {
            background: rgba(20, 25, 23, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
        .neon-glow {
            box-shadow: 0 0 10px rgba(19, 236, 174, 0.2);
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white antialiased min-h-screen pb-24 relative overflow-x-hidden">
    <!-- Ambient Background Effects -->
    <div class="fixed top-0 left-0 w-full h-full overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[40%] bg-primary/10 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-[10%] right-[-5%] w-[40%] h-[30%] bg-blue-500/5 rounded-full blur-[100px]"></div>
    </div>

    <!-- Header -->
    <header class="sticky top-0 z-50 glass-card border-b-0 border-b-glass-border">
        <div class="flex items-center justify-between px-4 py-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-primary/20 flex items-center justify-center neon-glow">
                    <span class="material-symbols-outlined text-primary text-2xl">radar</span>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight leading-none text-white">SiteScope</h1>
                    <p class="text-[10px] text-gray-400 font-mono tracking-widest uppercase">Admin Panel • PHC</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="change_password.php" class="text-gray-400 hover:text-white transition-colors" title="Change Password">
                    <span class="material-symbols-outlined">lock_reset</span>
                </a>
                <a href="logout.php" class="text-gray-400 hover:text-white transition-colors" title="Logout">
                    <span class="material-symbols-outlined">logout</span>
                </a>
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-gray-700 to-gray-600 p-[1px]">
                    <div class="w-full h-full rounded-full bg-gray-800 flex items-center justify-center text-white font-bold">A</div>
                </div>
            </div>
        </div>
    </header>

    <!-- Content Wrapper -->
    <main class="relative z-10 px-4 pt-6 space-y-8">
        <!-- Welcome & Date -->
        <div>
            <p class="text-gray-400 text-sm font-medium"><?php echo date('l, M jS'); ?></p>
            <h2 class="text-2xl font-bold text-white mt-1">Good Evening, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h2>
        </div>

        <!-- KPI Stats (Horizontal Scroll) -->
        <div class="flex overflow-x-auto gap-4 pb-2 scrollbar-hide -mx-4 px-4 snap-x">
            <!-- Card 1 -->
            <div class="glass-card min-w-[240px] p-5 rounded-2xl snap-center relative overflow-hidden group">
                <div class="absolute right-0 top-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="material-symbols-outlined text-6xl text-primary">analytics</span>
                </div>
                <div class="flex flex-col gap-1">
                    <p class="text-gray-400 text-sm font-medium">Total Estimates</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-white"><?php echo number_format($total_estimates); ?></h3>
                    </div>
                </div>
            </div>
            <!-- Card 2 -->
            <div class="glass-card min-w-[240px] p-5 rounded-2xl snap-center relative overflow-hidden">
                <div class="absolute right-0 top-0 p-4 opacity-10">
                    <span class="material-symbols-outlined text-6xl text-white">attach_money</span>
                </div>
                <div class="flex flex-col gap-1">
                    <p class="text-gray-400 text-sm font-medium">Avg. Cost</p>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-3xl font-bold text-white">₦<?php echo number_format($avg_cost); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Settings -->
        <div class="glass-card p-6 rounded-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary">manage_accounts</span>
                    Profile Settings
                </h3>
            </div>
            
            <form action="update_email.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-1">Admin Email Address</label>
                    <div class="flex gap-2">
                        <input type="email" name="email" value="<?php echo htmlspecialchars($admin_email ?? ''); ?>" 
                               class="flex-1 bg-background-dark/50 border border-glass-border rounded-lg px-4 py-2 text-white focus:ring-2 focus:ring-primary focus:border-transparent outline-none"
                               placeholder="Enter admin email">
                        <button type="submit" class="bg-primary/10 hover:bg-primary/20 text-primary px-4 py-2 rounded-lg transition-colors font-medium text-sm">
                            Update
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Used for password recovery.</p>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-glass-border">
                <h4 class="text-sm font-medium text-gray-300 mb-3">Security Actions</h4>
                <div class="flex flex-wrap gap-3">
                    <form action="send_reset_link.php" method="POST" onsubmit="return confirm('Send password reset link to <?php echo htmlspecialchars($admin_email ?? 'your email'); ?>?');">
                        <button type="submit" class="flex items-center gap-2 bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 px-4 py-2 rounded-lg transition-colors text-sm font-medium" <?php echo empty($admin_email) ? 'disabled title="Please set an email first"' : ''; ?>>
                            <span class="material-symbols-outlined text-[18px]">mail</span>
                            Send Password Reset Link
                        </button>
                    </form>
                    <a href="change_password.php" class="flex items-center gap-2 bg-white/5 hover:bg-white/10 text-gray-300 px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                        <span class="material-symbols-outlined text-[18px]">key</span>
                        Change Password
                    </a>
                </div>
            </div>
        </div>

        <!-- Live Estimate Feed -->
        <section>
            <div class="flex items-center justify-between mb-3 px-1">
                <h3 class="text-white text-sm font-bold uppercase tracking-wider">Latest Submissions</h3>
            </div>
            <div class="flex flex-col gap-3">
                <?php if (empty($recent_estimations)): ?>
                    <p class="text-gray-400 text-sm px-4">No estimations yet.</p>
                <?php else: ?>
                    <?php foreach ($recent_estimations as $est): ?>
                    <div class="glass-card p-4 rounded-xl border-l-2 border-l-primary flex items-center justify-between group cursor-pointer hover:bg-white/5 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center border border-white/10">
                                <span class="text-xs font-bold text-white">EST</span>
                            </div>
                            <div>
                                <h4 class="text-white font-medium text-sm"><?php echo htmlspecialchars($est['project_type']); ?></h4>
                                <p class="text-gray-400 text-xs"><?php echo date('M j, H:i', strtotime($est['created_at'])); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-white font-bold font-mono">₦<?php echo number_format($est['estimated_cost']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- Recent Messages -->
        <section>
            <div class="flex items-center justify-between mb-3 px-1">
                <h3 class="text-white text-sm font-bold uppercase tracking-wider">Recent Messages</h3>
            </div>
            <div class="flex flex-col gap-3">
                <?php if (empty($recent_messages)): ?>
                    <p class="text-gray-400 text-sm px-4">No messages yet.</p>
                <?php else: ?>
                    <?php foreach ($recent_messages as $msg): ?>
                    <div class="glass-card p-4 rounded-xl border-l-2 border-l-accent flex items-center justify-between group cursor-pointer hover:bg-white/5 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center border border-white/10">
                                <span class="text-xs font-bold text-white">MSG</span>
                            </div>
                            <div>
                                <h4 class="text-white font-medium text-sm"><?php echo htmlspecialchars($msg['name']); ?></h4>
                                <p class="text-gray-400 text-xs truncate max-w-[150px]"><?php echo htmlspecialchars($msg['message']); ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-400 text-xs"><?php echo date('M j', strtotime($msg['created_at'])); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>
</html>

<!DOCTYPE html>
<html class="dark" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SiteScope</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&amp;family=Noto+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Theme Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#13ecae", // Emerald Green
                        "primary-dark": "#0fb887",
                        "accent": "#ff4d4d", // Red accent
                        "background-light": "#f6f8f7",
                        "background-dark": "#10221d", // Deep charcoal/green base
                        "surface-dark": "#1c2e29",
                    },
                    fontFamily: {
                        "display": ["Space Grotesk", "sans-serif"],
                        "body": ["Noto Sans", "sans-serif"],
                    },
                    borderRadius: {
                        "DEFAULT": "0.5rem",
                        "lg": "1rem",
                        "xl": "1.5rem",
                        "2xl": "2rem",
                        "full": "9999px"
                    },
                    boxShadow: {
                        "glass": "0 8px 32px 0 rgba(0, 0, 0, 0.37)",
                        "glow": "0 0 20px -5px rgba(19, 236, 174, 0.4)",
                        "neumorph": "inset 2px 2px 5px rgba(0,0,0,0.2), inset -2px -2px 5px rgba(255,255,255,0.05)",
                    }
                },
            },
        }
    </script>
    <style>
        /* Custom scrollbar for horizontal scrolling */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        /* Glassmorphism utility for reuse */
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        /* Gradient Background */
        .main-bg {
            background: radial-gradient(circle at 50% 0%, #1a3a32 0%, #10221d 60%, #0d1211 100%);
            min-height: 100vh;
        }
        
        body {
            min-height: 100vh;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-white antialiased selection:bg-primary selection:text-background-dark">
<div class="relative flex min-h-screen w-full flex-col main-bg overflow-x-hidden pb-24">
<!-- Top App Bar -->
<header class="sticky top-0 z-50 flex items-center justify-between p-5 glass-panel border-b-0">
    <div class="flex items-center gap-3">
        <a href="index.php" class="flex items-center gap-3">
            <div class="flex items-center justify-center size-10 rounded-xl bg-gradient-to-br from-primary/20 to-primary/5 border border-primary/20 text-primary shadow-glow">
                <span class="material-symbols-outlined text-[24px]">terminal</span>
            </div>
            <h1 class="text-xl font-bold tracking-tight text-white">SiteScope</h1>
        </a>
    </div>
    
    <!-- Desktop Navigation -->
    <nav class="hidden md:flex items-center gap-6">
        <a href="index.php" class="text-sm font-medium text-white hover:text-primary transition-colors">Home</a>
        <a href="estimator.php" class="text-sm font-medium text-white hover:text-primary transition-colors">Estimator</a>
        <a href="faq.php" class="text-sm font-medium text-white hover:text-primary transition-colors">FAQ</a>
        <a href="contact.php" class="text-sm font-medium text-white hover:text-primary transition-colors">Contact</a>
    </nav>

    <!-- Mobile Menu Button -->
    <button class="md:hidden flex items-center justify-center size-10 rounded-full overflow-hidden border border-white/10 bg-white/5 text-white" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
        <span class="material-symbols-outlined">menu</span>
    </button>
</header>

<!-- Mobile Menu -->
<div id="mobile-menu" class="hidden md:hidden fixed inset-0 z-40 bg-background-dark/95 backdrop-blur-xl pt-24 px-6">
    <div class="flex flex-col gap-6">
        <a href="index.php" class="text-xl font-medium text-white hover:text-primary transition-colors">Home</a>
        <a href="estimator.php" class="text-xl font-medium text-white hover:text-primary transition-colors">Estimator</a>
        <a href="faq.php" class="text-xl font-medium text-white hover:text-primary transition-colors">FAQ</a>
        <a href="contact.php" class="text-xl font-medium text-white hover:text-primary transition-colors">Contact</a>
        <button class="mt-4 text-sm text-gray-400" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Close Menu</button>
    </div>
</div>

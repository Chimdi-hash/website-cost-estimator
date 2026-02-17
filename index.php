<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="@container w-full px-5 py-8">
    <div class="flex flex-col gap-6">
        <!-- Hero Content -->
        <div class="flex flex-col gap-4">
            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-primary/30 bg-primary/10 px-3 py-1 backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="animate-none inline-flex h-full w-full rounded-full bg-primary opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-primary"></span>
                </span>
                <span class="text-xs font-medium text-primary tracking-wide uppercase">Port Harcourt, NG</span>
            </div>
            <h1 class="text-4xl font-bold leading-[1.1] tracking-tight text-white sm:text-5xl">
                Precision Web <br/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-emerald-600">Costing.</span>
            </h1>
            <p class="text-base font-light text-slate-400 leading-relaxed max-w-md">
                Get an accurate, AI-driven quote for your next digital project. Professional estimates in seconds.
            </p>
        </div>
        <!-- 3D Visual Representation -->
        <div class="relative w-full aspect-[16/9] rounded-2xl overflow-hidden shadow-2xl shadow-primary/10 border border-white/5 group">
            <div class="absolute inset-0 bg-gradient-to-t from-background-dark/80 to-transparent z-10"></div>
            <div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" data-alt="Abstract futuristic 3D glass shapes with neon green lighting representing data structures" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCrB6oklu4oOVA4d4zANJioxN5NJWsE1zXNGvhLrb3ApfCn1hGsT6lG_J4XcNZiXSds-_qJ1IpJsdDeaZHoXs5f8xlHCt6-sTFW5peYvv7GPBT00GfbbntViCmBfs3SDSlF3kya0pd54SIJX2h96uFg644GCzWe1VhAnXES1LSVZum3MdXRwV03td97Y3W5CkHkmT2SJj9H1vjkVd_fyIpB_RLxINceeTYzi1dcDri1m5xwYOIVy0VmmkbYIvBeALGqWHZBWuDrsbU');">
            </div>
            <!-- Floating Glass CTA Card overlay -->
            <div class="absolute bottom-4 left-4 right-4 z-20">
                <div class="glass-panel p-4 rounded-xl flex flex-col gap-3 shadow-glass">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-300 font-medium">Estimate Ready</span>
                        <span class="text-xs text-primary bg-primary/10 px-2 py-0.5 rounded border border-primary/20">Instant</span>
                    </div>
                    <a href="estimator.php" class="w-full h-12 bg-primary hover:bg-primary-dark text-background-dark font-bold rounded-lg shadow-glow transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">calculate</span>
                        Start New Estimate
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Select / Segmented Control -->
<section class="px-5 py-2">
    <h3 class="text-white text-sm font-semibold mb-3 px-1">Project Type</h3>
    <div class="flex p-1 rounded-xl bg-[#1c2e29] border border-white/5 shadow-inner gap-1">
        <a href="estimator.php?type=ecommerce" class="flex-1 flex items-center justify-center py-2.5 rounded-lg text-slate-400 font-medium text-xs transition-all hover:bg-white/5 hover:text-white focus:bg-white/10 focus:text-white">
            E-commerce
        </a>
        <a href="estimator.php?type=corporate" class="flex-1 flex items-center justify-center py-2.5 rounded-lg text-slate-400 font-medium text-xs transition-all hover:bg-white/5 hover:text-white focus:bg-white/10 focus:text-white">
            Corporate
        </a>
        <a href="estimator.php?type=blog" class="flex-1 flex items-center justify-center py-2.5 rounded-lg text-slate-400 font-medium text-xs transition-all hover:bg-white/5 hover:text-white focus:bg-white/10 focus:text-white">
            Blog
        </a>
    </div>
</section>

<!-- Recent Estimates -->
<section class="mt-6 flex flex-col gap-4">
    <div class="flex items-center justify-between px-5">
        <h3 class="text-white text-lg font-bold">Recent Estimates</h3>
        <a href="estimator.php" class="text-primary text-sm font-medium hover:text-white transition-colors">View All</a>
    </div>
    <!-- Horizontal Scroll Container -->
    <div class="flex overflow-x-auto gap-4 px-5 pb-4 no-scrollbar snap-x">
        <!-- Card 1 -->
        <a href="estimator.php?type=ecommerce" class="glass-panel min-w-[260px] p-4 rounded-2xl flex flex-col gap-3 snap-center hover:bg-white/5 transition-colors cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="size-10 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center border border-blue-500/20">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <span class="text-xs text-slate-400 font-mono">2h ago</span>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg">Fashion Store</h4>
                <p class="text-slate-400 text-xs">Full Stack • Shopify</p>
            </div>
            <div class="mt-2 pt-3 border-t border-white/5 flex justify-between items-end">
                <div class="flex flex-col">
                    <span class="text-[10px] text-slate-500 uppercase tracking-wider">Est. Cost</span>
                    <span class="text-primary font-bold">₦450,000</span>
                </div>
                <span class="material-symbols-outlined text-slate-500 group-hover:text-white transition-colors text-sm">arrow_forward</span>
            </div>
        </a>
        <!-- Card 2 -->
        <a href="estimator.php?type=corporate" class="glass-panel min-w-[260px] p-4 rounded-2xl flex flex-col gap-3 snap-center hover:bg-white/5 transition-colors cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="size-10 rounded-full bg-purple-500/20 text-purple-400 flex items-center justify-center border border-purple-500/20">
                    <span class="material-symbols-outlined">business</span>
                </div>
                <span class="text-xs text-slate-400 font-mono">1d ago</span>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg">Tech Agency</h4>
                <p class="text-slate-400 text-xs">Landing Page • React</p>
            </div>
            <div class="mt-2 pt-3 border-t border-white/5 flex justify-between items-end">
                <div class="flex flex-col">
                    <span class="text-[10px] text-slate-500 uppercase tracking-wider">Est. Cost</span>
                    <span class="text-primary font-bold">₦280,000</span>
                </div>
                <span class="material-symbols-outlined text-slate-500 group-hover:text-white transition-colors text-sm">arrow_forward</span>
            </div>
        </a>
        <!-- Card 3 -->
        <a href="estimator.php?type=blog" class="glass-panel min-w-[260px] p-4 rounded-2xl flex flex-col gap-3 snap-center hover:bg-white/5 transition-colors cursor-pointer group">
            <div class="flex justify-between items-start">
                <div class="size-10 rounded-full bg-orange-500/20 text-orange-400 flex items-center justify-center border border-orange-500/20">
                    <span class="material-symbols-outlined">rss_feed</span>
                </div>
                <span class="text-xs text-slate-400 font-mono">3d ago</span>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg">Lifestyle Blog</h4>
                <p class="text-slate-400 text-xs">CMS • WordPress</p>
            </div>
            <div class="mt-2 pt-3 border-t border-white/5 flex justify-between items-end">
                <div class="flex flex-col">
                    <span class="text-[10px] text-slate-500 uppercase tracking-wider">Est. Cost</span>
                    <span class="text-primary font-bold">₦150,000</span>
                </div>
                <span class="material-symbols-outlined text-slate-500 group-hover:text-white transition-colors text-sm">arrow_forward</span>
            </div>
        </a>
    </div>
</section>

<!-- Features Grid -->
<section class="px-5 py-8">
    <h3 class="text-white text-lg font-bold mb-4">Why SiteScope?</h3>
    <div class="grid grid-cols-2 gap-3">
        <div class="glass-panel p-4 rounded-xl flex flex-col items-center text-center gap-2 hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-primary text-3xl mb-1">bolt</span>
            <h4 class="text-white font-bold text-sm">Instant Quote</h4>
            <p class="text-slate-400 text-xs leading-tight">Real-time cost estimation engine</p>
        </div>
        <div class="glass-panel p-4 rounded-xl flex flex-col items-center text-center gap-2 hover:bg-white/5 transition-all">
            <span class="material-symbols-outlined text-primary text-3xl mb-1">picture_as_pdf</span>
            <h4 class="text-white font-bold text-sm">PDF Export</h4>
            <p class="text-slate-400 text-xs leading-tight">Professional invoices ready to send</p>
        </div>
        <div class="glass-panel p-4 rounded-xl flex flex-col items-center text-center gap-2 col-span-2 flex-row text-left hover:bg-white/5 transition-all">
            <div class="size-10 shrink-0 bg-green-900/40 rounded-full flex items-center justify-center text-green-400 border border-green-500/20">
                <span class="font-bold text-xs">NGN</span>
            </div>
            <div class="flex flex-col">
                <h4 class="text-white font-bold text-sm">Built for Nigeria</h4>
                <p class="text-slate-400 text-xs leading-tight">Localized pricing standards for PH developers</p>
            </div>
        </div>
    </div>
</section>

<!-- Bottom Navigation -->
<nav class="fixed bottom-6 left-1/2 -translate-x-1/2 w-[90%] max-w-md bg-[#10221d]/80 backdrop-blur-xl border border-white/10 rounded-2xl shadow-glass z-50 p-2 md:hidden">
    <ul class="flex justify-around items-center">
        <li>
            <a class="flex flex-col items-center gap-1 p-2 rounded-xl text-primary bg-primary/10" href="index.php">
                <span class="material-symbols-outlined text-[24px]">home</span>
            </a>
        </li>
        <li>
            <a class="flex flex-col items-center gap-1 p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all" href="estimator.php">
                <span class="material-symbols-outlined text-[24px]">calculate</span>
            </a>
        </li>
        <li>
            <div class="relative">
                <a class="flex items-center justify-center size-12 -mt-8 bg-gradient-to-tr from-primary to-green-400 rounded-full shadow-glow text-background-dark border-4 border-[#10221d]" href="estimator.php">
                    <span class="material-symbols-outlined text-[28px]">add</span>
                </a>
            </div>
        </li>
        <li>
            <a class="flex flex-col items-center gap-1 p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all" href="faq.php">
                <span class="material-symbols-outlined text-[24px]">help</span>
            </a>
        </li>
        <li>
            <a class="flex flex-col items-center gap-1 p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all" href="contact.php">
                <span class="material-symbols-outlined text-[24px]">mail</span>
            </a>
        </li>
    </ul>
</nav>

<?php include 'includes/footer.php'; ?>

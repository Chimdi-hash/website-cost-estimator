<?php include 'includes/header.php'; ?>

<main class="relative z-10 flex-1 flex flex-col px-5 pb-8">
    <!-- Hero Section -->
    <div class="pt-4 pb-2">
        <h1 class="text-slate-900 dark:text-white tracking-tight text-[32px] font-bold leading-[1.1] mb-2">
            Frequently Asked <span class="text-primary">Questions</span>
        </h1>
        <p class="text-slate-500 dark:text-gray-400 text-base font-normal leading-relaxed">
            Everything you need to know about SiteScope estimation and processes.
        </p>
    </div>

    <!-- Search Bar -->
    <div class="py-4">
        <div class="relative group">
            <div class="absolute inset-0 bg-primary/20 blur-xl rounded-xl opacity-0 group-focus-within:opacity-50 transition-opacity duration-500"></div>
            <label class="relative flex items-center w-full h-14 rounded-2xl glass-panel border border-slate-200 dark:border-white/10 overflow-hidden group-focus-within:border-primary/50 transition-all">
                <div class="flex items-center justify-center pl-4 pr-3">
                    <span class="material-symbols-outlined text-slate-400 dark:text-gray-400 group-focus-within:text-primary transition-colors" style="font-size: 24px;">search</span>
                </div>
                <input class="w-full bg-transparent border-none text-slate-900 dark:text-white placeholder:text-slate-400 dark:placeholder:text-gray-500 focus:ring-0 text-base h-full" placeholder="How can we help?" type="text"/>
            </label>
        </div>
    </div>

    <!-- Categories (Chips) -->
    <div class="flex gap-3 pb-6 overflow-x-auto no-scrollbar mask-gradient-right">
        <button class="flex h-9 shrink-0 items-center justify-center rounded-full bg-primary text-background-dark font-bold px-5 text-sm shadow-neon transition-transform active:scale-95">
            General
        </button>
        <button class="flex h-9 shrink-0 items-center justify-center rounded-full bg-slate-200 dark:bg-white/10 text-slate-700 dark:text-white font-medium px-5 text-sm border border-transparent hover:border-white/20 transition-all active:scale-95">
            Pricing
        </button>
        <button class="flex h-9 shrink-0 items-center justify-center rounded-full bg-slate-200 dark:bg-white/10 text-slate-700 dark:text-white font-medium px-5 text-sm border border-transparent hover:border-white/20 transition-all active:scale-95">
            Process
        </button>
        <button class="flex h-9 shrink-0 items-center justify-center rounded-full bg-slate-200 dark:bg-white/10 text-slate-700 dark:text-white font-medium px-5 text-sm border border-transparent hover:border-white/20 transition-all active:scale-95">
            Timeline
        </button>
    </div>

    <!-- FAQ List -->
    <div class="flex flex-col pb-24 gap-4">
        <!-- Item 1 -->
        <div class="group relative faq-item">
            <div class="relative glass-panel bg-surface-dark dark:bg-surface-dark rounded-2xl overflow-hidden border-l-4 border-l-primary shadow-lg">
                <button class="flex w-full items-center justify-between p-5 text-left" onclick="toggleFaq(this)">
                    <span class="text-base font-bold text-white pr-4">What factors influence the final price of my website?</span>
                    <div class="flex items-center justify-center size-6 rounded-full bg-primary/10 text-primary icon-container">
                        <span class="material-symbols-outlined transform transition-transform duration-300" style="font-size: 20px;">expand_less</span>
                    </div>
                </button>
                <div class="px-5 pb-5 pt-0 faq-content">
                    <p class="text-gray-300 text-sm leading-relaxed border-t border-white/10 pt-3">
                        The complexity of features (e.g., <span class="text-primary font-medium">CMS integration</span>, e-commerce), total number of pages, and specific design requirements all play a role.
                    </p>
                    <div class="mt-3 flex items-start gap-2 p-3 rounded-lg bg-accent/10 border border-accent/20">
                        <span class="material-symbols-outlined text-accent shrink-0" style="font-size: 18px;">info</span>
                        <p class="text-xs text-accent/90">Note: Custom animations and 3D assets can significantly increase development time.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Item 2 -->
        <div class="group relative faq-item">
            <div class="relative glass-panel bg-surface-dark dark:bg-surface-dark rounded-2xl overflow-hidden border-l-4 border-transparent hover:border-l-primary/50 transition-all shadow-lg">
                <button class="flex w-full items-center justify-between p-5 text-left" onclick="toggleFaq(this)">
                    <span class="text-base font-medium text-slate-800 dark:text-gray-200 pr-4">How accurate is the SiteScope estimate?</span>
                    <div class="flex items-center justify-center size-6 rounded-full bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-gray-400 icon-container">
                        <span class="material-symbols-outlined transform transition-transform duration-300" style="font-size: 20px;">add</span>
                    </div>
                </button>
                <div class="px-5 pb-5 pt-0 faq-content hidden">
                    <p class="text-gray-300 text-sm leading-relaxed border-t border-white/10 pt-3">
                        Our estimates are based on current market rates in Port Harcourt and industry standards. However, the final cost may vary based on specific requirements discussed during the consultation.
                    </p>
                </div>
            </div>
        </div>

        <!-- Item 3 -->
        <div class="group relative faq-item">
            <div class="relative glass-panel bg-surface-dark dark:bg-surface-dark rounded-2xl overflow-hidden border-l-4 border-transparent hover:border-l-primary/50 transition-all shadow-lg">
                <button class="flex w-full items-center justify-between p-5 text-left" onclick="toggleFaq(this)">
                    <span class="text-base font-medium text-slate-800 dark:text-gray-200 pr-4">Do you offer services in Port Harcourt?</span>
                    <div class="flex items-center justify-center size-6 rounded-full bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-gray-400 icon-container">
                        <span class="material-symbols-outlined transform transition-transform duration-300" style="font-size: 20px;">add</span>
                    </div>
                </button>
                <div class="px-5 pb-5 pt-0 faq-content hidden">
                    <p class="text-gray-300 text-sm leading-relaxed border-t border-white/10 pt-3">
                        Yes, we are based in Port Harcourt and specialize in serving local businesses as well as international clients.
                    </p>
                </div>
            </div>
        </div>

        <!-- Item 4 -->
        <div class="group relative faq-item">
            <div class="relative glass-panel bg-surface-dark dark:bg-surface-dark rounded-2xl overflow-hidden border-l-4 border-transparent hover:border-l-primary/50 transition-all shadow-lg">
                <button class="flex w-full items-center justify-between p-5 text-left" onclick="toggleFaq(this)">
                    <span class="text-base font-medium text-slate-800 dark:text-gray-200 pr-4">Can I export my estimate as a PDF?</span>
                    <div class="flex items-center justify-center size-6 rounded-full bg-slate-100 dark:bg-white/5 text-slate-400 dark:text-gray-400 icon-container">
                        <span class="material-symbols-outlined transform transition-transform duration-300" style="font-size: 20px;">add</span>
                    </div>
                </button>
                <div class="px-5 pb-5 pt-0 faq-content hidden">
                    <p class="text-gray-300 text-sm leading-relaxed border-t border-white/10 pt-3">
                        Yes, once you complete the estimation process, you will have the option to download a professional PDF invoice/quote.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Bottom CTA -->
    <div class="fixed bottom-0 left-0 right-0 p-5 bg-gradient-to-t from-background-dark via-background-dark/95 to-transparent z-40 flex justify-center max-w-md mx-auto pointer-events-none">
        <a href="contact.php" class="pointer-events-auto flex items-center justify-center gap-2 w-full h-14 bg-primary hover:bg-primary-dark text-background-dark text-lg font-bold rounded-2xl shadow-neon transition-all active:scale-95">
            <span class="material-symbols-outlined">support_agent</span>
            Contact Support
        </a>
    </div>
</main>

<script>
    function toggleFaq(button) {
        const content = button.nextElementSibling;
        const icon = button.querySelector('.material-symbols-outlined');
        const iconContainer = button.querySelector('.icon-container');
        
        if (content.classList.contains('hidden')) {
            // Open
            content.classList.remove('hidden');
            icon.innerText = 'expand_less';
            icon.classList.add('rotate-180');
            iconContainer.classList.remove('bg-slate-100', 'dark:bg-white/5', 'text-slate-400', 'dark:text-gray-400');
            iconContainer.classList.add('bg-primary/10', 'text-primary');
            button.parentElement.classList.remove('border-transparent');
            button.parentElement.classList.add('border-l-primary');
        } else {
            // Close
            content.classList.add('hidden');
            icon.innerText = 'add';
            icon.classList.remove('rotate-180');
            iconContainer.classList.add('bg-slate-100', 'dark:bg-white/5', 'text-slate-400', 'dark:text-gray-400');
            iconContainer.classList.remove('bg-primary/10', 'text-primary');
            button.parentElement.classList.add('border-transparent');
            button.parentElement.classList.remove('border-l-primary');
        }
    }
</script>

<?php include 'includes/footer.php'; ?>

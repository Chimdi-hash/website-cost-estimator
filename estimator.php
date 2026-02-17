<?php include 'includes/header.php'; ?>

<!-- Main Scrollable Content -->
<main class="relative z-10 flex-1 flex flex-col px-6 pb-32 pt-4 gap-8">
    <!-- Progress Stepper -->
    <div class="flex items-center justify-between w-full px-2 sticky top-20 z-10 bg-background-dark/90 backdrop-blur py-2">
        <!-- Step 1 Nav -->
        <button type="button" id="nav-step-type" onclick="scrollToSection('step-type')" class="flex flex-col items-center gap-1 group">
            <div id="circle-step-type" class="size-8 rounded-full bg-primary flex items-center justify-center text-black font-bold text-sm shadow-neon transition-transform group-hover:scale-110">1</div>
            <span id="label-step-type" class="text-[10px] text-primary font-medium">Type</span>
        </button>
        <div class="h-[2px] flex-1 bg-white/10 mx-2 relative overflow-hidden">
            <div class="absolute inset-0 bg-primary/50 w-full"></div>
        </div>
        <!-- Step 2 Nav -->
        <button type="button" id="nav-step-scale" onclick="scrollToSection('step-scale')" class="flex flex-col items-center gap-1 group">
            <div id="circle-step-scale" class="size-8 rounded-full bg-surface-dark border border-white/20 flex items-center justify-center text-gray-400 font-bold text-sm transition-transform group-hover:scale-110 group-hover:border-primary/50 group-hover:text-primary">2</div>
            <span id="label-step-scale" class="text-[10px] text-gray-500 font-medium group-hover:text-primary">Scale</span>
        </button>
        <div class="h-[2px] flex-1 bg-white/10 mx-2"></div>
        <!-- Step 3 Nav -->
        <button type="button" id="nav-step-features" onclick="scrollToSection('step-features')" class="flex flex-col items-center gap-1 group">
            <div id="circle-step-features" class="size-8 rounded-full bg-surface-dark border border-white/20 flex items-center justify-center text-gray-400 font-bold text-sm transition-transform group-hover:scale-110 group-hover:border-primary/50 group-hover:text-primary">3</div>
            <span id="label-step-features" class="text-[10px] text-gray-500 font-medium group-hover:text-primary">Features</span>
        </button>
        <div class="h-[2px] flex-1 bg-white/10 mx-2"></div>
        <!-- Step 4 Nav -->
        <button type="button" id="nav-step-design" onclick="scrollToSection('step-design')" class="flex flex-col items-center gap-1 group">
            <div id="circle-step-design" class="size-8 rounded-full bg-surface-dark border border-white/20 flex items-center justify-center text-gray-400 font-bold text-sm transition-transform group-hover:scale-110 group-hover:border-primary/50 group-hover:text-primary">4</div>
            <span id="label-step-design" class="text-[10px] text-gray-500 font-medium group-hover:text-primary">Finish</span>
        </button>
    </div>

    <form id="estimator-form" class="flex flex-col gap-8">
        <!-- Step 1: Website Type -->
        <section id="step-type" class="flex flex-col gap-4 animate-in fade-in slide-in-from-bottom-4 duration-700 scroll-mt-32">
            <div class="flex items-baseline justify-between">
                <h2 class="text-2xl font-bold text-white">Website Type</h2>
                <span class="text-xs text-gray-400">Select one</span>
            </div>
            <input type="hidden" name="project_type" id="project_type" value="corporate">
            <div class="grid grid-cols-2 gap-4">
                <!-- Option 1: Corporate -->
                <button type="button" onclick="selectType('corporate')" class="type-btn group relative flex flex-col justify-end h-40 rounded-2xl p-4 overflow-hidden border-2 border-primary bg-surface-dark shadow-neon transition-all" data-value="corporate">
                    <div class="absolute inset-0 bg-cover bg-center opacity-60 mix-blend-overlay group-hover:scale-110 transition-transform duration-500" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuARv0iJ0Wa9kmOim25c3T1Z1-Ua0Wn-NTQjdDohFvQoJiuuhjtlLyWqss3LVrH2pEN37evqv4DfFtABS5fWMC1T1QKEgvKQD2Sezz20CnByKhXitjdi0DLk_fbXwjRoSYTXyoa0G2tX5z_9RtFaBzBkbyHPu1jIywQTBjLm9zs9NFymnYb0t1-k9l9Vnb_CwDFh3RZz6iLY24aBkDOHQOqD2jttDSuqfCKSbFKXgD7k8QDaO-TGCrXtGNJhGLchM5oho3gfBTnfmPg');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                    <div class="absolute top-3 right-3 size-6 rounded-full bg-primary flex items-center justify-center check-icon">
                        <span class="material-symbols-outlined text-black text-sm font-bold">check</span>
                    </div>
                    <div class="relative z-10 text-left">
                        <span class="material-symbols-outlined text-primary mb-1 icon-color">domain</span>
                        <h3 class="text-white font-bold leading-tight text-color">Corporate</h3>
                        <p class="text-[10px] text-gray-300 mt-1">Business &amp; Info</p>
                    </div>
                </button>
                <!-- Option 2: E-commerce -->
                <button type="button" onclick="selectType('ecommerce')" class="type-btn group relative flex flex-col justify-end h-40 rounded-2xl p-4 overflow-hidden border border-white/10 bg-glass hover:bg-white/5 transition-all" data-value="ecommerce">
                    <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-overlay group-hover:scale-110 transition-transform duration-500" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBAzeIHpPN916j9PRIgTrMpImkkQcELv1hImOocfA2uiJ_VFj9nO3SQai-k7SdynhaIt3tZYwWo1WQe231F-aVbBdAM8BaHvej9xVN6bGlKXol5QrU2ZXb6gRvghVywOvHg-1zt4L1nTI6gpi4atnEI2-AUAMd0oiF51jFYHFFDbgt8t9rz2SIHWJmh5b_jCSbK_nI7tBmJMyoxXBv58F7C7F_eBKBxEnz1XtNPVWRShF4mXSnllbFcX6ua1o6Hs-nbQMPQO4KZRJo');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                    <div class="absolute top-3 right-3 size-6 rounded-full bg-primary flex items-center justify-center check-icon hidden">
                        <span class="material-symbols-outlined text-black text-sm font-bold">check</span>
                    </div>
                    <div class="relative z-10 text-left">
                        <span class="material-symbols-outlined text-gray-400 mb-1 icon-color">shopping_bag</span>
                        <h3 class="text-gray-200 font-bold leading-tight text-color">E-commerce</h3>
                        <p class="text-[10px] text-gray-500 mt-1">Online Store</p>
                    </div>
                </button>
                <!-- Option 3: Blog -->
                <button type="button" onclick="selectType('blog')" class="type-btn group relative flex flex-col justify-end h-40 rounded-2xl p-4 overflow-hidden border border-white/10 bg-glass hover:bg-white/5 transition-all" data-value="blog">
                    <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-overlay group-hover:scale-110 transition-transform duration-500" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCZYwc0cx1HhCQLmf3al8QRqG16_-waQ6M3qKaXc1XqALQ5E9y54lME2R_nXTQgI4EfX-DbKcn4XVJxxRVm8s6Bww-QxqLQjXAlYKqpzie3GBPor-y6pCzTlo01scPRv6u5bYqWaGX_pt2-d3V2oBO6MIjhW_U9z242WpcZPlhG6MMF7Kretinyb5rfAyHBrqqBOCoBwiPUeEKFKBkzHMADPCJ2EbhjgYkPOK9blD1aEAmeWwEOWB38OvlGSm1TEKlfoQ9eyimTCLc');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                    <div class="absolute top-3 right-3 size-6 rounded-full bg-primary flex items-center justify-center check-icon hidden">
                        <span class="material-symbols-outlined text-black text-sm font-bold">check</span>
                    </div>
                    <div class="relative z-10 text-left">
                        <span class="material-symbols-outlined text-gray-400 mb-1 icon-color">rss_feed</span>
                        <h3 class="text-gray-200 font-bold leading-tight text-color">Blog</h3>
                        <p class="text-[10px] text-gray-500 mt-1">News & Articles</p>
                    </div>
                </button>
                <!-- Option 4: Landing Page -->
                <button type="button" onclick="selectType('landing')" class="type-btn group relative flex flex-col justify-end h-40 rounded-2xl p-4 overflow-hidden border border-white/10 bg-glass hover:bg-white/5 transition-all" data-value="landing">
                    <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-overlay group-hover:scale-110 transition-transform duration-500" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCXmx1H6ERr7qPP1lloCpWYRb8IW69XGPfapuRsM6f4i1nJ4xqeFG_bC20T5oT5tS7DSAxJBfUGmefTtb_78cWFOlGrHfO1c2JLcuvipCLc3mtbpJBto1snwl8BbbwB5t4v96ILGGFt6WdJAN_6t4okm53AZLxCqy6CC3zKCXzn3p3eYeEAdkKKJymkW4sP-2JcuUdiZPa44DAjKQ2QpOTASGnh3ReuflwWfffbnD5_lp7cDEvn0yPYHCxf2HUTDv0pLkrm2h92hqg');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/50 to-transparent"></div>
                    <div class="absolute top-3 right-3 size-6 rounded-full bg-primary flex items-center justify-center check-icon hidden">
                        <span class="material-symbols-outlined text-black text-sm font-bold">check</span>
                    </div>
                    <div class="relative z-10 text-left">
                        <span class="material-symbols-outlined text-gray-400 mb-1 icon-color">rocket_launch</span>
                        <h3 class="text-gray-200 font-bold leading-tight text-color">Landing Page</h3>
                        <p class="text-[10px] text-gray-500 mt-1">High Conversion</p>
                    </div>
                </button>
            </div>
        </section>

        <!-- Step 2: Scale -->
        <section id="step-scale" class="flex flex-col gap-4 animate-in fade-in slide-in-from-bottom-8 duration-700 delay-100 scroll-mt-32">
            <div class="flex items-baseline justify-between">
                <h2 class="text-xl font-bold text-white">Project Scale</h2>
                <span id="page-count-display" class="text-primary font-mono text-xl">10 Pages</span>
            </div>
            <div class="p-6 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-sm">
                <div class="relative w-full h-12 flex items-center">
                    <input name="pages" id="pages" class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer" max="50" min="1" type="range" value="10" oninput="updatePages(this.value)"/>
                </div>
                <div class="flex justify-between text-xs text-gray-500 font-mono mt-2">
                    <span>1</span>
                    <span>10</span>
                    <span>25</span>
                    <span>50+</span>
                </div>
            </div>
        </section>

        <!-- Step 3: Features -->
        <section id="step-features" class="flex flex-col gap-4 animate-in fade-in slide-in-from-bottom-12 duration-700 delay-200 scroll-mt-32">
            <div class="flex items-baseline justify-between">
                <h2 class="text-xl font-bold text-white">Core Features</h2>
                <span class="text-xs text-gray-400">Multi-select</span>
            </div>
            <div class="flex flex-wrap gap-3">
                <!-- Feature: CMS -->
                <label class="cursor-pointer relative group">
                    <input name="features[]" value="cms" type="checkbox" class="peer sr-only" onchange="calculateCost()"/>
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 peer-checked:bg-primary/20 peer-checked:border-primary peer-checked:text-primary transition-all">
                        <span class="material-symbols-outlined text-[20px]">edit_document</span>
                        <span class="text-sm font-medium">CMS Integration</span>
                    </div>
                </label>
                <!-- Feature: SEO -->
                <label class="cursor-pointer relative group">
                    <input name="features[]" value="seo" type="checkbox" class="peer sr-only" onchange="calculateCost()"/>
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 peer-checked:bg-primary/20 peer-checked:border-primary peer-checked:text-primary transition-all">
                        <span class="material-symbols-outlined text-[20px]">search</span>
                        <span class="text-sm font-medium">SEO Basic</span>
                    </div>
                </label>
                <!-- Feature: Analytics -->
                <label class="cursor-pointer relative group">
                    <input name="features[]" value="analytics" type="checkbox" class="peer sr-only" onchange="calculateCost()"/>
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 peer-checked:bg-primary/20 peer-checked:border-primary peer-checked:text-primary transition-all">
                        <span class="material-symbols-outlined text-[20px]">analytics</span>
                        <span class="text-sm font-medium">Analytics</span>
                    </div>
                </label>
                <!-- Feature: Chatbot -->
                <label class="cursor-pointer relative group">
                    <input name="features[]" value="chatbot" type="checkbox" class="peer sr-only" onchange="calculateCost()"/>
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 peer-checked:bg-primary/20 peer-checked:border-primary peer-checked:text-primary transition-all">
                        <span class="material-symbols-outlined text-[20px]">smart_toy</span>
                        <span class="text-sm font-medium">AI Chatbot</span>
                    </div>
                </label>
                <!-- Feature: Payment -->
                <label class="cursor-pointer relative group">
                    <input name="features[]" value="payment" type="checkbox" class="peer sr-only" onchange="calculateCost()"/>
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 peer-checked:bg-primary/20 peer-checked:border-primary peer-checked:text-primary transition-all">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                        <span class="text-sm font-medium">Payment Gateway</span>
                    </div>
                </label>
                <!-- Feature: Multilingual -->
                <label class="cursor-pointer relative group">
                    <input name="features[]" value="multilingual" type="checkbox" class="peer sr-only" onchange="calculateCost()"/>
                    <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-300 peer-checked:bg-primary/20 peer-checked:border-primary peer-checked:text-primary transition-all">
                        <span class="material-symbols-outlined text-[20px]">translate</span>
                        <span class="text-sm font-medium">Multilingual</span>
                    </div>
                </label>
            </div>
        </section>

        <!-- Step 4: Design Level -->
        <section id="step-design" class="flex flex-col gap-4 animate-in fade-in slide-in-from-bottom-16 duration-700 delay-300 scroll-mt-32">
            <div class="flex items-baseline justify-between">
                <h2 class="text-xl font-bold text-white">Design Fidelity</h2>
            </div>
            <input type="hidden" name="design_level" id="design_level" value="standard">
            <div class="grid grid-cols-2 gap-3 p-1 bg-black/20 rounded-2xl border border-white/5">
                <!-- Minimal -->
                <button type="button" onclick="selectDesign('minimal')" class="design-btn relative flex flex-col items-center justify-center py-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" data-value="minimal">
                    <span class="text-base font-bold">Minimal</span>
                    <span class="text-[10px] opacity-60">Basic & Fast</span>
                    <div class="active-indicator absolute top-2 right-2 size-2 bg-primary rounded-full shadow-neon hidden"></div>
                </button>
                <!-- Standard -->
                <button type="button" onclick="selectDesign('standard')" class="design-btn relative flex flex-col items-center justify-center py-4 rounded-xl bg-white/10 text-white shadow-lg border border-white/5" data-value="standard">
                    <span class="text-base font-bold text-primary">Standard</span>
                    <span class="text-[10px] opacity-80">Clean Templates</span>
                    <div class="active-indicator absolute top-2 right-2 size-2 bg-primary rounded-full shadow-neon"></div>
                </button>
                <!-- Premium -->
                <button type="button" onclick="selectDesign('premium')" class="design-btn relative flex flex-col items-center justify-center py-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" data-value="premium">
                    <span class="text-base font-bold">Premium</span>
                    <span class="text-[10px] opacity-60">Custom Neumorphic</span>
                    <div class="active-indicator absolute top-2 right-2 size-2 bg-primary rounded-full shadow-neon hidden"></div>
                </button>
                <!-- Luxury -->
                <button type="button" onclick="selectDesign('luxury')" class="design-btn relative flex flex-col items-center justify-center py-4 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all" data-value="luxury">
                    <span class="text-base font-bold">Luxury</span>
                    <span class="text-[10px] opacity-60">High-End Animations</span>
                    <div class="active-indicator absolute top-2 right-2 size-2 bg-primary rounded-full shadow-neon hidden"></div>
                </button>
            </div>
        </section>
    </form>
</main>

<!-- Sticky Footer Cost Estimator -->
<div class="fixed bottom-0 w-full max-w-md z-50 left-1/2 -translate-x-1/2">
    <!-- Glass Morphism Panel -->
    <div class="relative m-4 mb-6 p-5 rounded-2xl bg-[#162b25]/80 backdrop-blur-xl border border-white/10 shadow-2xl overflow-hidden group">
        <!-- Background Gradient pulse -->
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-primary/20 rounded-full blur-[50px] group-hover:bg-primary/30 transition-all duration-700"></div>
        <div class="relative z-10 flex flex-col gap-4">
            <!-- Price Display -->
            <div class="flex justify-between items-end">
                <div class="flex flex-col">
                    <span class="text-xs text-gray-400 uppercase tracking-wider mb-1">Estimated Cost</span>
                    <div class="flex items-baseline gap-1">
                        <span id="total-cost" class="text-3xl font-bold text-white tracking-tighter">₦0</span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="block text-[10px] text-gray-400">Timeline</span>
                    <span class="text-sm font-bold text-white">2-4 Weeks</span>
                </div>
            </div>
            <!-- Action Button -->
            <button onclick="saveEstimate()" class="w-full py-3 bg-primary hover:bg-primary-dark text-background-dark font-bold rounded-xl shadow-glow transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">send</span>
                Save Estimate
            </button>
        </div>
    </div>
</div>

<script>
    const prices = {
        type: {
            corporate: 150000,
            ecommerce: 250000,
            blog: 100000,
            landing: 80000
        },
        page: 5000,
        features: {
            cms: 50000,
            seo: 30000,
            analytics: 20000,
            chatbot: 80000,
            payment: 60000,
            multilingual: 100000
        },
        design: {
            minimal: 0.8,
            standard: 1.0,
            premium: 1.5,
            luxury: 2.0
        }
    };

    function scrollToSection(id) {
        const element = document.getElementById(id);
        if (element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    function selectType(type) {
        document.getElementById('project_type').value = type;
        
        document.querySelectorAll('.type-btn').forEach(btn => {
            const isSelected = btn.dataset.value === type;
            if (isSelected) {
                btn.classList.add('border-2', 'border-primary', 'bg-surface-dark', 'shadow-neon');
                btn.classList.remove('border-white/10', 'bg-glass');
                btn.querySelector('.check-icon').classList.remove('hidden');
                btn.querySelector('.icon-color').classList.add('text-primary');
                btn.querySelector('.icon-color').classList.remove('text-gray-400');
                btn.querySelector('.text-color').classList.add('text-white');
                btn.querySelector('.text-color').classList.remove('text-gray-200');
            } else {
                btn.classList.remove('border-2', 'border-primary', 'bg-surface-dark', 'shadow-neon');
                btn.classList.add('border-white/10', 'bg-glass');
                btn.querySelector('.check-icon').classList.add('hidden');
                btn.querySelector('.icon-color').classList.remove('text-primary');
                btn.querySelector('.icon-color').classList.add('text-gray-400');
                btn.querySelector('.text-color').classList.remove('text-white');
                btn.querySelector('.text-color').classList.add('text-gray-200');
            }
        });
        calculateCost();
    }

    function updatePages(val) {
        document.getElementById('page-count-display').innerText = val + ' Pages';
        calculateCost();
    }

    function selectDesign(level) {
        document.getElementById('design_level').value = level;
        
        document.querySelectorAll('.design-btn').forEach(btn => {
            const isSelected = btn.dataset.value === level;
            if (isSelected) {
                btn.classList.add('bg-white/10', 'text-white', 'shadow-lg', 'border-white/5');
                btn.classList.remove('text-gray-400');
                btn.querySelector('.active-indicator').classList.remove('hidden');
                btn.querySelector('span.font-bold').classList.add('text-primary');
            } else {
                btn.classList.remove('bg-white/10', 'text-white', 'shadow-lg', 'border-white/5');
                btn.classList.add('text-gray-400');
                btn.querySelector('.active-indicator').classList.add('hidden');
                btn.querySelector('span.font-bold').classList.remove('text-primary');
            }
        });
        calculateCost();
    }

    function calculateCost() {
        const type = document.getElementById('project_type').value;
        const pages = parseInt(document.getElementById('pages').value);
        const design = document.getElementById('design_level').value;
        
        let cost = prices.type[type];
        cost += pages * prices.page;
        
        document.querySelectorAll('input[name="features[]"]:checked').forEach(checkbox => {
            cost += prices.features[checkbox.value];
        });
        
        cost *= prices.design[design];
        
        document.getElementById('total-cost').innerText = '₦' + cost.toLocaleString();
    }

    function saveEstimate() {
        const type = document.getElementById('project_type').value;
        const pages = parseInt(document.getElementById('pages').value);
        const design = document.getElementById('design_level').value;
        
        let cost = prices.type[type];
        cost += pages * prices.page;
        
        const features = [];
        document.querySelectorAll('input[name="features[]"]:checked').forEach(checkbox => {
            cost += prices.features[checkbox.value];
            features.push(checkbox.value);
        });
        
        cost *= prices.design[design];

        const data = {
            project_type: type,
            pages: pages,
            features: features,
            design_level: design,
            estimated_cost: cost
        };

        fetch('api/estimate.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Estimate saved successfully!');
            } else {
                alert('Error saving estimate: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while saving the estimate.');
        });
    }

    // Initialize
    const urlParams = new URLSearchParams(window.location.search);
    const typeParam = urlParams.get('type');
    if (typeParam && prices.type[typeParam]) {
        selectType(typeParam);
    } else {
        calculateCost();
    }

    // Scroll Spy
    document.addEventListener('DOMContentLoaded', () => {
        const sections = ['step-type', 'step-scale', 'step-features', 'step-design'];
        const navItems = {
            'step-type': { btn: 'nav-step-type', circle: 'circle-step-type', label: 'label-step-type' },
            'step-scale': { btn: 'nav-step-scale', circle: 'circle-step-scale', label: 'label-step-scale' },
            'step-features': { btn: 'nav-step-features', circle: 'circle-step-features', label: 'label-step-features' },
            'step-design': { btn: 'nav-step-design', circle: 'circle-step-design', label: 'label-step-design' }
        };

        const observerOptions = {
            root: null,
            rootMargin: '-20% 0px -50% 0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateStepper(entry.target.id);
                }
            });
        }, observerOptions);

        sections.forEach(id => {
            const el = document.getElementById(id);
            if (el) observer.observe(el);
        });

        function updateStepper(activeId) {
            Object.keys(navItems).forEach(key => {
                const item = navItems[key];
                const circle = document.getElementById(item.circle);
                const label = document.getElementById(item.label);
                
                if (key === activeId) {
                    // Active State
                    circle.className = "size-8 rounded-full bg-primary flex items-center justify-center text-black font-bold text-sm shadow-neon transition-transform scale-110";
                    label.className = "text-[10px] text-primary font-medium";
                } else {
                    // Inactive State
                    circle.className = "size-8 rounded-full bg-surface-dark border border-white/20 flex items-center justify-center text-gray-400 font-bold text-sm transition-transform group-hover:scale-110 group-hover:border-primary/50 group-hover:text-primary";
                    label.className = "text-[10px] text-gray-500 font-medium group-hover:text-primary";
                }
            });
        }
    });
</script>

<?php include 'includes/footer.php'; ?>

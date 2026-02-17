<?php
include 'config.php';

$message_sent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $project_type = $_POST['project_type'] ?? '';
    $message = $_POST['message'] ?? '';

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
        // Append project type to message for simplicity or add a column
        $full_message = "Project Type: $project_type\n\n" . $message;
        $stmt->execute([$name, $email, $full_message]);
        $message_sent = true;
    }
}

include 'includes/header.php';
?>

<main class="relative z-10 flex-1 flex flex-col px-5 pb-8">
    <!-- Headline Section -->
    <div class="mt-4 mb-6">
        <h2 class="text-slate-900 dark:text-white tracking-tight text-[32px] font-bold leading-[1.1] mb-3">Let's Build <br/><span class="text-primary">Together.</span></h2>
        <p class="text-slate-500 dark:text-gray-400 text-base font-normal leading-relaxed">Have a project in mind? Let's scope it out and build the future.</p>
    </div>

    <?php if ($message_sent): ?>
    <div class="mb-6 p-4 rounded-xl bg-green-500/10 border border-green-500/20 text-green-500 flex items-center gap-3">
        <span class="material-symbols-outlined">check_circle</span>
        <p>Message sent successfully! We'll get back to you soon.</p>
    </div>
    <?php endif; ?>

    <!-- Contact Cards -->
    <div class="space-y-4 mb-8">
        <!-- Email Card -->
        <div class="glass-panel rounded-xl p-4 flex items-center justify-between gap-3 group hover:border-primary/30 transition-colors">
            <div class="flex items-center gap-4 overflow-hidden">
                <div class="flex items-center justify-center rounded-lg bg-primary/10 shrink-0 size-12 text-primary">
                    <span class="material-symbols-outlined">mail</span>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-0.5">Email Us</span>
                    <p class="text-slate-900 dark:text-white text-sm font-medium truncate">unaezechimdi@gmail.com</p>
                </div>
            </div>
            <button class="shrink-0 text-gray-400 hover:text-primary transition-colors p-2 rounded-full hover:bg-primary/5">
                <span class="material-symbols-outlined" style="font-size: 20px;">content_copy</span>
            </button>
        </div>
        <!-- WhatsApp Card -->
        <div class="glass-panel rounded-xl p-4 flex items-center justify-between gap-3 group hover:border-primary/30 transition-colors">
            <div class="flex items-center gap-4 overflow-hidden">
                <div class="flex items-center justify-center rounded-lg bg-green-500/10 shrink-0 size-12 text-green-500">
                    <!-- Using standard chat icon as whatsapp proxy since whatsapp isn't in material symbols standard set -->
                    <span class="material-symbols-outlined">chat</span>
                </div>
                <div class="flex flex-col overflow-hidden">
                    <span class="text-xs text-gray-500 font-medium uppercase tracking-wider mb-0.5">WhatsApp</span>
                    <p class="text-slate-900 dark:text-white text-sm font-medium truncate">+234 9029975014</p>
                </div>
            </div>
            <button class="shrink-0 bg-primary/10 hover:bg-primary/20 text-primary text-xs font-bold py-2 px-4 rounded-lg transition-colors uppercase tracking-wide">
                Chat
            </button>
        </div>
    </div>

    <!-- Inquiry Form -->
    <div class="glass-panel rounded-2xl p-6 relative overflow-hidden">
        <!-- Decorative gradient line -->
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary to-transparent opacity-50"></div>
        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-6 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-xl">edit_note</span>
            Send a Message
        </h3>
        <form class="flex flex-col gap-5" method="POST" action="">
            <!-- Name Input -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider ml-1" for="name">Your Name</label>
                <input class="glass-input w-full rounded-lg px-4 py-3 text-slate-900 dark:text-white placeholder-gray-600 text-sm focus:ring-0" id="name" name="name" placeholder="John Doe" type="text" required/>
            </div>
            <!-- Email Input -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider ml-1" for="email">Your Email</label>
                <input class="glass-input w-full rounded-lg px-4 py-3 text-slate-900 dark:text-white placeholder-gray-600 text-sm focus:ring-0" id="email" name="email" placeholder="john@example.com" type="email" required/>
            </div>
            <!-- Project Type Dropdown -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider ml-1" for="project">Project Type</label>
                <div class="relative">
                    <select class="glass-input w-full rounded-lg px-4 py-3 text-slate-900 dark:text-white bg-transparent appearance-none text-sm focus:ring-0" id="project" name="project_type">
                        <option class="bg-background-dark text-gray-300" value="Web Application">Web Application</option>
                        <option class="bg-background-dark text-gray-300" value="Mobile App">Mobile App</option>
                        <option class="bg-background-dark text-gray-300" value="E-commerce Site">E-commerce Site</option>
                        <option class="bg-background-dark text-gray-300" value="Cost Estimation Tool">Cost Estimation Tool</option>
                    </select>
                    <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                        <span class="material-symbols-outlined text-lg">expand_more</span>
                    </div>
                </div>
            </div>
            <!-- Message Textarea -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider ml-1" for="message">Message</label>
                <textarea class="glass-input w-full rounded-lg px-4 py-3 text-slate-900 dark:text-white placeholder-gray-600 text-sm resize-none focus:ring-0" id="message" name="message" placeholder="Tell us about your project goals..." rows="4" required></textarea>
            </div>
            <!-- Submit Button -->
            <button class="mt-2 w-full bg-primary hover:bg-primary-dark text-background-dark font-bold text-base py-3.5 rounded-xl shadow-neon transition-all duration-300 flex items-center justify-center gap-2 group transform active:scale-[0.98]" type="submit">
                <span>Send Message</span>
                <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
            </button>
        </form>
    </div>

    <!-- Footer Location -->
    <div class="mt-8 flex flex-col items-center justify-center gap-2 text-center opacity-60">
        <div class="flex items-center justify-center size-10 rounded-full bg-primary/10 text-primary mb-1">
            <span class="material-symbols-outlined">location_on</span>
        </div>
        <p class="text-xs text-gray-400 font-medium">Based in Port Harcourt, NG</p>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

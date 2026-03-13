<?php
// nav.php
$currentPage = basename($_SERVER['PHP_SELF']); // get current page filename
?>
<style>
body {
    scroll-behavior: smooth;
    padding-top: 80px; /* adjust if navbar height changes */
}
</style>

<nav class="fixed w-full top-4 z-50 border-b border-gray-300 dark:border-gray-600 rounded-4xl backdrop-blur-md bg-white/20 dark:bg-black/30 text-black dark:text-white flex justify-between items-center px-6 py-4 shadow-lg">

    <!-- Logo -->
    <h1 class="text-xl font-extrabold drop-shadow-md">KhantX Store</h1>

    <!-- Desktop Menu -->
    <div class="space-x-6 hidden md:flex items-center">
        <a href="index.php" class="hover:text-gray-500 transition duration-300 <?php echo $currentPage=='index.php'?'font-bold text-blue-500':''; ?>">Home</a>
        <a href="./Pages/viewAllAccounts.php" class="hover:text-gray-500 transition duration-300 <?php echo $currentPage=='games.php'?'font-bold text-blue-500':''; ?>">Games</a>
        <a href="promotions.php" class="hover:text-gray-500 transition duration-300 <?php echo $currentPage=='promotions.php'?'font-bold text-blue-500':''; ?>">Promotions</a>
        <a href="contact.php" class="hover:text-gray-500 transition duration-300 <?php echo $currentPage=='contact.php'?'font-bold text-blue-500':''; ?>">Contact</a>
        <a href="./Admin/Login.php" class="px-3 py-1 rounded bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition <?php echo $currentPage=='admin.php'?'font-bold text-blue-500':''; ?>">Admin Page</a>

        <!-- Dark Mode Toggle -->
        <button id="darkModeToggle" class="p-2 rounded bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition">
            <svg id="sunIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
            </svg>
            <svg id="moonIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 hidden">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
            </svg>
        </button>
    </div>

    <!-- Mobile Menu Button -->
    <div class="flex items-center md:hidden gap-3">
        <button id="darkModeToggleMobile" class="p-2 rounded bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition">
            <svg id="sunIconMobile" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
            </svg>
            <svg id="moonIconMobile" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 hidden">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
            </svg>
        </button>
        <button id="mobileMenuBtn" class="text-2xl">☰</button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="absolute top-20 left-0 w-full bg-white/20 dark:bg-black/30 backdrop-blur-md flex flex-col items-center gap-4 py-4 md:hidden shadow-lg rounded-2xl border border-gray-300 dark:border-gray-600 hidden">
        <a href="index.php" class="<?php echo $currentPage=='index.php'?'font-bold text-blue-500':''; ?>">Home</a>
        <a href="../Pages/viewAllAccounts.php" class="<?php echo $currentPage=='games.php'?'font-bold text-blue-500':''; ?>">Games</a>
        <a href="promotions.php" class="<?php echo $currentPage=='promotions.php'?'font-bold text-blue-500':''; ?>">Promotions</a>
        <a href="contact.php" class="<?php echo $currentPage=='contact.php'?'font-bold text-blue-500':''; ?>">Contact</a>
        <a href="../Admin/Login.php" class="<?php echo $currentPage=='admin.php'?'font-bold text-blue-500':''; ?>">Admin Login</a>
    </div>
</nav>

<script>
    const html = document.documentElement;

    // Dark mode toggle
    const darkToggleBtns = [document.getElementById('darkModeToggle'), document.getElementById('darkModeToggleMobile')];
    const icons = [
        { sun: document.getElementById('sunIcon'), moon: document.getElementById('moonIcon') },
        { sun: document.getElementById('sunIconMobile'), moon: document.getElementById('moonIconMobile') }
    ];

    // Load dark mode preference
    if(localStorage.getItem('darkMode') === 'true') {
        html.classList.add('dark');
        icons.forEach(i => { i.sun.classList.add('hidden'); i.moon.classList.remove('hidden'); });
    }

    darkToggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            localStorage.setItem('darkMode', isDark);
            icons.forEach(i => {
                if(isDark) { i.sun.classList.add('hidden'); i.moon.classList.remove('hidden'); }
                else { i.sun.classList.remove('hidden'); i.moon.classList.add('hidden'); }
            });
        });
    });

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));

    // Close mobile menu when a link is clicked
    document.querySelectorAll('#mobileMenu a').forEach(link => {
        link.addEventListener('click', () => mobileMenu.classList.add('hidden'));
    });
</script>
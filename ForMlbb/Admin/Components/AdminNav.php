<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="fixed top-0 left-0 w-full z-50 bg-white/20 dark:bg-black/30 backdrop-blur-md border-b border-gray-300 dark:border-gray-700">
  <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">

    <!-- Logo -->
    <div class="text-xl font-bold">
      MLBB Admin
    </div>

    <!-- Desktop Menu -->
    <div class="hidden md:flex items-center space-x-6">

      <a href="AdminPanel.php" class="hover:text-blue-500 transition">Home</a>
      <a href="./Pages/AddAccounts.php" class="hover:text-blue-500 transition">Add New Accounts</a>
      <a href="Settings.php" class="hover:text-blue-500 transition">Settings</a>

      <!-- Dark Mode Toggle (Desktop) -->
      <button id="darkModeToggle" class="p-2 rounded bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition flex items-center">
        <!-- Sun Icon -->
        <svg class="sunIcon w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
        </svg>
        <!-- Moon Icon -->
        <svg class="moonIcon w-6 h-6 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
        </svg>
      </button>
    </div>

    <!-- Mobile Hamburger -->
    <button id="menuBtn" class="md:hidden text-2xl">☰</button>
  </div>

  <!-- Mobile Menu -->
  <div id="mobileMenu" class="hidden md:hidden flex flex-col px-6 pb-4 space-y-3">

    <a href="AdminPanel.php" class="hover:text-blue-500">Home</a>
    <a href="./Pages/AddAccounts.php" class="hover:text-blue-500">Add New Accounts</a>
    <a href="Settings.php" class="hover:text-blue-500">Settings</a>

    <!-- Dark Mode Toggle (Mobile) -->
    <button id="mobileThemeToggle" class="flex items-center space-x-2 p-2 rounded bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition">
      <svg class="sunIcon w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
      </svg>
      <svg class="moonIcon w-6 h-6 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
      </svg>
      <span>Dark Mode</span>
    </button>

  </div>
</nav>

<script>
// Mobile Menu Toggle
const menuBtn = document.getElementById("menuBtn");
const mobileMenu = document.getElementById("mobileMenu");
menuBtn.addEventListener("click", () => {
  mobileMenu.classList.toggle("hidden");
});

// Dark Mode
const toggleBtns = document.querySelectorAll("#darkModeToggle, #mobileThemeToggle");
const sunIcons = document.querySelectorAll(".sunIcon");
const moonIcons = document.querySelectorAll(".moonIcon");
const html = document.documentElement;

// Load saved theme
if(localStorage.getItem("theme") === "dark"){
  html.classList.add("dark");
  sunIcons.forEach(icon => icon.classList.add("hidden"));
  moonIcons.forEach(icon => icon.classList.remove("hidden"));
}else{
  sunIcons.forEach(icon => icon.classList.remove("hidden"));
  moonIcons.forEach(icon => icon.classList.add("hidden"));
}

// Toggle Theme
function toggleTheme(){
  html.classList.toggle("dark");
  if(html.classList.contains("dark")){
    localStorage.setItem("theme","dark");
    sunIcons.forEach(icon => icon.classList.add("hidden"));
    moonIcons.forEach(icon => icon.classList.remove("hidden"));
  }else{
    localStorage.setItem("theme","light");
    sunIcons.forEach(icon => icon.classList.remove("hidden"));
    moonIcons.forEach(icon => icon.classList.add("hidden"));
  }
}

toggleBtns.forEach(btn => btn.addEventListener("click", toggleTheme));
</script>
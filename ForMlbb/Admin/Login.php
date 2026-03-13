<?php
session_start();
include '../DBConnection/DBConnector.php';

$db = new DBConnector();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $admin = $db->runQuery(
            "SELECT * FROM admins WHERE username = :username LIMIT 1",
            ['username' => $username]
        );

        if ($admin && password_verify($password, $admin[0]['password'])) {
            $_SESSION['admin_id'] = $admin[0]['id'];
            $_SESSION['admin_username'] = $admin[0]['username'];
            $success = "Login successful! Redirecting...";

            // Redirect after short delay to show success
            header("Refresh:2; url=AdminPanel.php");
        } else {
            $error = 'Invalid username or password';
        }
    } else {
        $error = 'Please fill in all fields';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - MLBB Seller</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { darkMode: 'class' }</script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-black dark:text-white transition-colors duration-300 flex items-center justify-center h-screen">

<div class="w-full max-w-md p-8 bg-white/20 dark:bg-black/30 backdrop-blur-md rounded-3xl border border-gray-300 dark:border-gray-600 shadow-lg">
    <h2 class="text-3xl font-bold mb-6 text-center">Admin Login</h2>

    <!-- Error Message -->
    <?php if ($error): ?>
        <div class="bg-red-200 dark:bg-red-800 text-red-800 dark:text-red-200 p-3 mb-4 rounded"><?= $error ?></div>
    <?php endif; ?>

    <!-- Success Message -->
    <?php if ($success): ?>
        <div class="bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200 p-3 mb-4 rounded"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
        <div>
            <label for="username" class="block mb-1 font-semibold">Username</label>
            <input type="text" name="username" id="username" class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-black dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>
        <div class="relative">
            <label for="password" class="block mb-1 font-semibold">Password</label>
            <input type="password" name="password" id="password" class="w-full p-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-black dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            <button type="button" id="togglePassword" class="absolute right-3 top-12 -translate-y-1/2 text-gray-500 dark:text-gray-400 focus:outline-none">
                <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7Z"/>
                </svg>
                <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 hidden">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M9.88 9.88a3 3 0 0 1 4.24 4.24"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-1.27 0-2.505-.262-3.618-.732"/>
                </svg>
            </button>
        </div>
        <button type="submit" class="w-full py-3 rounded-lg bg-blue-500 hover:bg-blue-600 text-white font-semibold transition">Login</button>
    </form>

    <p class="mt-4 text-center text-sm text-gray-600 dark:text-gray-400">
        Back to <a href="../index.php" class="text-blue-500 hover:underline">Home</a>
    </p>
</div>

<script>
const password = document.getElementById('password');
const toggle = document.getElementById('togglePassword');
const eyeOpen = document.getElementById('eyeOpen');
const eyeClosed = document.getElementById('eyeClosed');

toggle.addEventListener('click', () => {
    if(password.type === 'password'){
        password.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        password.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
});
</script>

</body>
</html>
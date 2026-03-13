<?php
include_once './DBConnection/DBConnector.php';
include './Components/nav.php';

$db = new DBConnector();
$accounts = $db->runQuery("SELECT * FROM accounts ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MLBB Seller</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script>
tailwind.config = { darkMode: 'class' };
</script>
<style>
body { scroll-behavior: smooth; padding-top: 100px; }
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

/* Particle background */
#particles-js {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    z-index: -1;
}

/* Hero overlay adapts to light/dark mode */
.hero-overlay {
    background-color: rgba(255,255,255,0.2); /* light mode */
}
.dark .hero-overlay {
    background-color: rgba(0,0,0,0.4); /* dark mode */
}

/* Card hover effect */
.card-hover {
    transition: transform 0.3s, box-shadow 0.3s;
}
.card-hover:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}
</style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-black dark:text-white transition-colors duration-300">

<!-- Particle Background -->
<div id="particles-js"></div>

<!-- Hero Section -->
<section class="relative flex flex-col justify-center items-center text-center h-screen px-6 z-10">
    <div class="hero-overlay backdrop-blur-md rounded-3xl p-10 shadow-xl border border-gray-300 dark:border-gray-600">
        <h1 class="text-4xl md:text-6xl font-extrabold mb-4">Welcome to KhantX Store</h1>
        <p class="text-lg md:text-xl mb-6">Find your favorite MLBB items and promotions</p>
        <div class="flex gap-4 justify-center">
            <a href="#featured" class="px-6 py-3 rounded-lg bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition">Explore Now</a>
        </div>
    </div>
</section>

<!-- Featured Games Section -->
<section id="featured" class="py-16 px-6 md:px-20 z-10 relative">
    <h2 class="text-3xl font-bold mb-8 text-center">Featured Games & Promotion</h2>

    <div class="flex space-x-6 overflow-x-auto scrollbar-hide py-4">
        <?php if($accounts): ?>
            <?php foreach($accounts as $acc):
                $images = $db->runQuery("SELECT id FROM account_images WHERE account_id = :id LIMIT 1", ['id'=>$acc['id']]);
                $firstImageId = $images ? $images[0]['id'] : null;
            ?>
            <a href="pageDetails.php?id=<?= $acc['id'] ?>" class="min-w-[250px] flex-shrink-0 card-hover backdrop-blur-md bg-white/30 dark:bg-black/40 rounded-2xl p-4 shadow-lg border border-gray-300 dark:border-gray-600">
                <?php if($firstImageId): ?>
                    <img src="showImage.php?id=<?= $firstImageId ?>" alt="<?= htmlspecialchars($acc['title']) ?>" class="rounded-xl mb-4 object-cover w-full h-36">
                <?php else: ?>
                    <div class="w-full h-36 bg-gray-300 dark:bg-gray-700 flex items-center justify-center rounded-xl">
                        No Image
                    </div>
                <?php endif; ?>
                <h3 class="font-bold text-xl mb-2"><?= htmlspecialchars($acc['title'] ?? 'Waiting data') ?></h3>
                <p class="text-sm mb-2"><?= htmlspecialchars($acc['description'] ?? 'Waiting data') ?></p>
                <p class="font-semibold mb-2"><?= isset($acc['price']) ? '$'.$acc['price'] : 'Waiting data' ?></p>
                <span class="text-xs text-gray-500"><?= htmlspecialchars($acc['type'] ?? 'Waiting data') ?> | 
                    <?php if($acc['status'] === 'available'): ?>
                        <span class="text-green-500 font-semibold"><?= $acc['status'] ?></span>
                    <?php else: ?>
                        <span class="text-red-500 font-semibold"><?= $acc['status'] ?></span>
                    <?php endif; ?>
                </span>
            </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center w-full">No accounts available.</p>
        <?php endif; ?>
    </div>

    <div class="text-center mt-6">
        <a href="allAccounts.php" class="px-6 py-3 rounded-lg bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50 transition">View All Accounts</a>
    </div>
</section>

<!-- Footer -->
<footer class="text-center py-8 border-t border-gray-300 dark:border-gray-600">
    &copy; <?= date("Y") ?> MLBB Seller. All rights reserved.
</footer>

<script>
/* Initialize particles.js */
particlesJS("particles-js", {
    "particles": {
        "number": { "value": 80 },
        "color": { "value": "#ffffff" },
        "shape": { "type": "circle" },
        "opacity": { "value": 0.5 },
        "size": { "value": 3 },
        "line_linked": { "enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.4, "width": 1 },
        "move": { "enable": true, "speed": 2, "direction": "none", "out_mode": "bounce" }
    },
    "interactivity": {
        "detect_on": "canvas",
        "events": { "onhover": { "enable": true, "mode": "repulse" }, "onclick": { "enable": true, "mode": "push" } },
        "modes": { "repulse": { "distance": 100 } }
    },
    "retina_detect": true
});
</script>
</body>
</html>
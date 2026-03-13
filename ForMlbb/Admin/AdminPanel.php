<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: Login.php");
    exit;
}

include '../DBConnection/DBConnector.php';
include './Components/AdminNav.php';

$db = new DBConnector();
$accounts = $db->runQuery("SELECT * FROM accounts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - MLBB Seller</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-black dark:text-white transition-colors duration-300 pt-24">

<div class="max-w-7xl mx-auto px-6 py-6">

    <h1 class="text-3xl font-bold mb-6 text-center">All Accounts</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <?php if($accounts): ?>
            <?php foreach($accounts as $acc): 
                // Get first image for this account
                $images = $db->runQuery("SELECT id FROM account_images WHERE account_id = :id LIMIT 1", ['id'=>$acc['id']]);
                $firstImageId = $images ? $images[0]['id'] : null;
            ?>
                <div class="bg-white/20 dark:bg-black/30 backdrop-blur-md rounded-2xl p-4 shadow-lg border border-gray-300 dark:border-gray-600 flex flex-col">

                    <!-- Image -->
                    <div class="mb-3">
                        <?php if($firstImageId): ?>
                            <img src="showImage.php?id=<?= $firstImageId ?>" alt="Account Image" class="w-full h-40 object-cover rounded-xl">
                        <?php else: ?>
                            <div class="w-full h-40 bg-gray-300 dark:bg-gray-700 flex items-center justify-center rounded-xl">
                                No Image
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Details with Labels -->
                    <div class="space-y-1 text-sm">
                        <div><span class="font-semibold">Title:</span> <?= htmlspecialchars($acc['title'] ?? 'N/A') ?></div>
                        <div><span class="font-semibold">Description:</span> <?= htmlspecialchars($acc['description'] ?? 'No description') ?></div>
                        <div><span class="font-semibold">Price:</span> <?= isset($acc['price']) ? '$'.$acc['price'] : 'N/A' ?></div>
                        <div><span class="font-semibold">Type:</span> <?= htmlspecialchars($acc['type'] ?? 'N/A') ?></div>
                        <!-- Status Badge -->
                        <div>
                            <?php if($acc['status'] === 'available'): ?>
                                <span class="px-2 py-1 text-xs font-semibold bg-green-500 text-white rounded-full">Available</span>
                            <?php else: ?>
                                <span class="px-2 py-1 text-xs font-semibold bg-red-500 text-white rounded-full">Sold Out</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Edit/Delete buttons -->
                    <div class="mt-3 flex gap-2">
                        <a href="EditAccount.php?id=<?= $acc['id'] ?>" class="flex-1 py-2 text-center rounded-lg bg-blue-500 hover:bg-blue-600 text-white text-sm transition">Edit</a>
                        <a href="DeleteAccount.php?id=<?= $acc['id'] ?>" onclick="return confirm('Are you sure?');" class="flex-1 py-2 text-center rounded-lg bg-red-500 hover:bg-red-600 text-white text-sm transition">Delete</a>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center py-10 text-gray-500">No accounts found.</p>
        <?php endif; ?>
    </div>

</div>

<script>
/* Load Dark Mode from Local Storage */
const html = document.documentElement;
if(localStorage.getItem("theme") === "dark"){
    html.classList.add("dark");
}
</script>

</body>
</html>
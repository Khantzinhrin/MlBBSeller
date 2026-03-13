<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: Login.php");
    exit;
}

include '../../DBConnection/DBConnector.php';
include '../Components/AdminNav.php';

$db = new DBConnector();
$error = '';
$success = '';

// Handle account creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['uploadAccount'])) {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? 0;
    $type = $_POST['type'] ?? '';
    $status = $_POST['status'] ?? 'Available';
    $files = $_FILES['images'] ?? null;

    if ($title && $files) {
        // Insert account info
        $db->runQuery(
            "INSERT INTO accounts (title, description, price, type, status) 
             VALUES (:title, :desc, :price, :type, :status)",
            [
                'title' => $title,
                'desc' => $description,
                'price' => $price,
                'type' => $type,
                'status' => $status
            ]
        );

        $accountId = $db->lastInsertId();
        $uploaded = 0;

        // Save images as BLOB
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === 0) {
                $imgTmp = $files['tmp_name'][$i];
                $imageData = file_get_contents($imgTmp);
                $mimeType = $files['type'][$i];

                $db->runQuery(
                    "INSERT INTO account_images (account_id, image_data, mime_type) 
                     VALUES (:account_id, :data, :mime)",
                    [
                        'account_id' => $accountId,
                        'data' => $imageData,
                        'mime' => $mimeType
                    ]
                );
                $uploaded++;
            }
        }
        $success = "Account added with $uploaded image(s)!";
    } else {
        $error = "Please enter a title and select at least one image.";
    }
}

// Fetch accounts
$accounts = $db->runQuery("SELECT * FROM accounts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Accounts - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-black dark:text-white pt-20">

<div class="max-w-6xl mx-auto px-4 space-y-6">

    <?php if($error): ?>
        <div class="bg-red-200 dark:bg-red-800 text-red-800 dark:text-red-200 p-3 rounded"><?= $error ?></div>
    <?php elseif($success): ?>
        <div class="bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200 p-3 rounded"><?= $success ?></div>
    <?php endif; ?>

    <!-- Add Account Form -->
    <div class="bg-white/20 dark:bg-black/30 backdrop-blur-md p-6 rounded-2xl border border-gray-300 dark:border-gray-600 shadow-lg">
        <h2 class="text-2xl font-bold mb-4">Add New Account</h2>
        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <?php 
                $fields = ['Title'=>'title','Description'=>'description','Price'=>'price','Type'=>'type'];
                foreach($fields as $label=>$name): ?>
                <div>
                    <label class="block mb-1 font-semibold"><?= $label ?></label>
                    <input type="<?= $name=='price'?'number':'text' ?>" name="<?= $name ?>" class="w-full border p-2 rounded bg-white/20 dark:bg-black/40">
                </div>
                <?php endforeach; ?>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Status</label>
                <select name="status" class="w-full border p-2 rounded bg-white/20 dark:bg-black/40">
                    <option value="Available">Available</option>
                    <option value="Sold Out">Sold Out</option>
                </select>
            </div>

            <!-- Image Uploads -->
            <div id="imageInputs" class="flex flex-wrap gap-4 mb-4">
                <div class="relative w-32 h-32">
                    <input type="file" name="images[]" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 image-input" required>
                    <div class="border rounded-lg w-full h-full flex items-center justify-center text-gray-400">+</div>
                    <img src="" class="preview hidden absolute inset-0 w-full h-full object-cover rounded-lg">
                    <button type="button" class="remove-btn hidden absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center">X</button>
                </div>
            </div>

            <button type="button" id="addMore" class="px-4 py-2 rounded bg-blue-400 hover:bg-blue-500 text-white font-semibold">+ Add More Images</button>
            <button type="submit" name="uploadAccount" class="px-6 py-3 rounded-lg bg-green-500 hover:bg-green-600 text-white font-semibold transition">Upload</button>
        </form>
    </div>

    <!-- Display Accounts & First Image -->
    <h2 class="text-2xl font-bold mb-4">All Accounts</h2>
    <?php foreach($accounts as $acc): 
        $images = $db->runQuery("SELECT id FROM account_images WHERE account_id = :id LIMIT 1", ['id'=>$acc['id']]);
        $firstImageId = $images ? $images[0]['id'] : null;
    ?>
    <div class="bg-white/20 dark:bg-black/30 backdrop-blur-md p-4 rounded-2xl border border-gray-300 dark:border-gray-600 shadow-lg mb-6">
        <img src="<?= $firstImageId ? "../../showImage.php?id=$firstImageId" : 'https://via.placeholder.com/250x140' ?>" 
             alt="<?= htmlspecialchars($acc['title']) ?>" 
             class="rounded-xl mb-4 object-cover w-full h-36">
        <h3 class="font-bold text-lg mb-2"><?= htmlspecialchars($acc['title']) ?></h3>
        <p class="text-sm mb-2"><?= htmlspecialchars($acc['description']) ?></p>
        <p class="font-semibold mb-2">$<?= $acc['price'] ?> | <?= htmlspecialchars($acc['type']) ?> | Status: <?= htmlspecialchars($acc['status']) ?></p>
    </div>
    <?php endforeach; ?>

</div>

<script>
// Add more image inputs dynamically
document.getElementById('addMore').addEventListener('click', () => {
    const container = document.getElementById('imageInputs');
    const div = document.createElement('div');
    div.className = 'relative w-32 h-32';
    div.innerHTML = `
        <input type="file" name="images[]" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 image-input" required>
        <div class="border rounded-lg w-full h-full flex items-center justify-center text-gray-400">+</div>
        <img src="" class="preview hidden absolute inset-0 w-full h-full object-cover rounded-lg">
        <button type="button" class="remove-btn hidden absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 text-xs flex items-center justify-center">X</button>
    `;
    container.appendChild(div);
    addPreview(div.querySelector('.image-input'), div.querySelector('.preview'), div.querySelector('.remove-btn'));
});

function addPreview(input, img, removeBtn) {
    input.addEventListener('change', () => {
        if(input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.classList.remove('hidden');
            removeBtn.classList.remove('hidden');
        }
    });
    removeBtn.addEventListener('click', () => {
        input.value = '';
        img.classList.add('hidden');
        removeBtn.classList.add('hidden');
    });
}

// Initialize previews
document.querySelectorAll('.image-input').forEach(input => {
    const img = input.nextElementSibling.nextElementSibling;
    const removeBtn = input.nextElementSibling.nextElementSibling.nextElementSibling;
    addPreview(input, img, removeBtn);
});
</script>

</body>
</html>
<?php
include '../DBConnection/DBConnector.php';
include '../Components/nav.php';

$db = new DBConnector();

/* Filters */
$type = $_GET['type'] ?? '';
$sort = $_GET['sort'] ?? '';

/* Pagination */
$perPage = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $perPage;

/* Base query */
$query = "SELECT * FROM accounts WHERE 1=1";
$params = [];

/* Filter by type */
if($type != ''){
    $query .= " AND type = :type";
    $params['type'] = $type;
}

/* Show Available first */
$query .= " ORDER BY status='Available' DESC";

/* Sort by price */
if($sort == "low"){
    $query .= ", price ASC";
}elseif($sort == "high"){
    $query .= ", price DESC";
}

/* Total count for pagination */
$totalAccounts = $db->runQuery(str_replace('*', 'COUNT(*) AS total', $query), $params);
$totalAccounts = $totalAccounts[0]['total'] ?? 0;

/* Limit for current page */
$query .= " LIMIT $start, $perPage"; // inject integers safely
$accounts = $db->runQuery($query, $params);

/* Total pages */
$totalPages = ceil($totalAccounts / $perPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Accounts - MLBB Seller</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = { darkMode:'class' }
</script>
<style>
body{
  padding-top:100px;
  scroll-behavior: smooth;
}

/* Gaming animated background */
#bg-animation {
  position: fixed;
  top:0; left:0;
  width: 100%;
  height: 100%;
  z-index:-1;
  overflow:hidden;
}

.circle {
  position: absolute;
  border-radius:50%;
  background:rgba(255,255,255,0.1);
  animation: float 15s linear infinite;
}

@keyframes float {
  0% { transform: translateY(0) translateX(0) rotate(0deg); opacity:0.5;}
  100% { transform: translateY(-120vh) translateX(50vw) rotate(360deg); opacity:0;}
}

/* Card hover */
.card-hover {
    transition: transform 0.3s, box-shadow 0.3s;
}
.card-hover:hover {
    transform: translateY(-5px) scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}
</style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-black dark:text-white">

<!-- Gaming Animation Background -->
<div id="bg-animation"></div>
<script>
// Generate random circles for animation
for(let i=0;i<30;i++){
    let circle = document.createElement('div');
    circle.className='circle';
    let size = Math.random()*40+20;
    circle.style.width = size+'px';
    circle.style.height = size+'px';
    circle.style.left = Math.random()*100+'%';
    circle.style.top = Math.random()*100+'%';
    circle.style.animationDuration = (10+Math.random()*10)+'s';
    circle.style.background = 'rgba(255,255,255,'+ (0.05+Math.random()*0.1) +')';
    document.getElementById('bg-animation').appendChild(circle);
}
</script>

<div class="max-w-7xl mx-auto px-6 py-10 relative z-10">

<h1 class="text-4xl font-bold text-center mb-10">All MLBB Accounts</h1>

<!-- Filters -->
<form method="GET" class="flex flex-wrap gap-3 mb-10 justify-start">

<select 
name="type" 
class="px-3 py-2 text-sm rounded-md border 
bg-white text-black 
dark:bg-gray-800 dark:text-white dark:border-gray-600">

<option value="">All Accounts</option>
<option value="Skin Collector" <?= $type=='Skin Collector'?'selected':'' ?>>Skin Collector</option>
<option value="Epic" <?= $type=='Epic'?'selected':'' ?>>Epic Rank</option>
<option value="Legend" <?= $type=='Legend'?'selected':'' ?>>Legend Rank</option>
<option value="Mythic" <?= $type=='Mythic'?'selected':'' ?>>Mythic Rank</option>

</select>

<select 
name="sort" 
class="px-3 py-2 text-sm rounded-md border 
bg-white text-black 
dark:bg-gray-800 dark:text-white dark:border-gray-600">

<option value="">Sort Price</option>
<option value="low" <?= $sort=='low'?'selected':'' ?>>Price Low → High</option>
<option value="high" <?= $sort=='high'?'selected':'' ?>>Price High → Low</option>

</select>

<button
type="submit"
class="px-4 py-2 text-sm bg-blue-500 text-white rounded-md hover:bg-blue-600 transition">
Filter
</button>

</form>

<!-- Account Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
<?php if($accounts): ?>
<?php foreach($accounts as $acc): ?>
<?php
$img = $db->runQuery(
"SELECT id FROM account_images WHERE account_id=:id LIMIT 1",
['id'=>$acc['id']]
);
?>
<a
href="../pageDetails.php?id=<?= $acc['id'] ?>"
class="bg-white/20 dark:bg-black/40 backdrop-blur-md rounded-xl p-4 shadow-lg border border-gray-300 dark:border-gray-600 card-hover">

<?php if($img): ?>
<img
src="../showImage.php?id=<?= $img[0]['id'] ?>"
class="w-full h-40 object-cover rounded-lg mb-3">
<?php else: ?>
<div class="w-full h-40 bg-gray-300 dark:bg-gray-700 flex items-center justify-center rounded-lg mb-3">
No Image
</div>
<?php endif; ?>

<h3 class="font-bold text-lg mb-1"><?= htmlspecialchars($acc['title']) ?></h3>
<p class="font-semibold mb-1">$<?= $acc['price'] ?></p>
<p class="text-sm mb-1">Type: <?= htmlspecialchars($acc['type']) ?></p>
<?php if(strtolower($acc['status'])=="available"): ?>
<span class="text-green-500 font-semibold">Available</span>
<?php else: ?>
<span class="text-red-500 font-semibold">Sold Out</span>
<?php endif; ?>

</a>
<?php endforeach; ?>
<?php else: ?>
<p class="text-center col-span-full">No accounts found.</p>
<?php endif; ?>
</div>

<!-- Pagination -->
<div class="flex justify-center mt-10 gap-2">
<?php if($totalPages > 1): ?>
    <?php for($i=1;$i<=$totalPages;$i++): ?>
        <a href="?<?php 
            $params = $_GET; 
            $params['page'] = $i; 
            echo http_build_query($params);
        ?>" 
        class="px-3 py-1 rounded-md border 
        <?= $i==$page?'bg-blue-500 text-white':'bg-white text-black dark:bg-gray-800 dark:text-white' ?>
        hover:bg-blue-600 transition"><?= $i ?></a>
    <?php endfor; ?>
<?php endif; ?>
</div>

</div>
</body>
</html>
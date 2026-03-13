<?php
include './DBConnection/DBConnector.php';
include './Components/nav.php';

$db = new DBConnector();

$accountId = $_GET['id'] ?? null;

if(!$accountId){
    die("Account ID required");
}

$account = $db->runQuery(
    "SELECT * FROM accounts WHERE id = :id",
    ['id'=>$accountId]
);

if(!$account){
    die("Account not found");
}

$account = $account[0];

$images = $db->runQuery(
    "SELECT id FROM account_images WHERE account_id = :id",
    ['id'=>$accountId]
);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($account['title']) ?></title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

<script>
tailwind.config = { darkMode:'class' }
</script>

<style>

body{
padding-top:100px;
}

/* particles background */
#particles-js{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
z-index:-1;
}

/* image hover */
.thumb{
cursor:pointer;
transition:0.3s;
}

.thumb:hover{
transform:scale(1.1);
}

/* lightbox */
#lightbox{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.9);
display:none;
align-items:center;
justify-content:center;
z-index:999;
}

#lightbox img{
max-width:90%;
max-height:90%;
border-radius:12px;
}

</style>

</head>

<body class="bg-gray-100 dark:bg-gray-900 text-black dark:text-white">

<div id="particles-js"></div>

<!-- LIGHTBOX -->
<div id="lightbox" onclick="closeLightbox()">
<img id="lightbox-img">
</div>

<div class="max-w-6xl mx-auto px-6 py-10">

<h1 class="text-4xl font-bold text-center mb-10">
<?= htmlspecialchars($account['title']) ?>
</h1>


<!-- MAIN IMAGE -->
<div class="flex flex-col items-center">

<?php if($images): ?>

<img
id="mainImage"
src="showImage.php?id=<?= $images[0]['id'] ?>"
class="w-full max-w-3xl h-[420px] object-cover rounded-xl shadow-xl mb-6 cursor-pointer"
onclick="openLightbox(this.src)"
>

<!-- THUMBNAILS -->
<div class="flex flex-wrap gap-4 justify-center">

<?php foreach($images as $img): ?>

<img
src="showImage.php?id=<?= $img['id'] ?>"
class="thumb w-24 h-24 object-cover rounded-lg"
onclick="changeImage(this.src)"
>

<?php endforeach; ?>

</div>

<?php else: ?>

<div class="w-full h-64 bg-gray-300 flex items-center justify-center rounded-xl">
No Images
</div>

<?php endif; ?>

</div>


<!-- ACCOUNT DETAILS -->
<div class="mt-12 bg-white/30 dark:bg-black/40 backdrop-blur-md p-8 rounded-2xl border border-gray-300 dark:border-gray-600">

<div class="grid md:grid-cols-2 gap-8">

<div>

<p class="text-2xl font-bold mb-3">
Price: <?= $account['price'] ?> MMK
</p>

<p class="mb-3">
Type: <?= htmlspecialchars($account['type']) ?>
</p>

<p class="mb-3">

Status:

<?php if($account['status']=='available'): ?>

<span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm">
Available
</span>

<?php else: ?>

<span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm">
Sold Out
</span>

<?php endif; ?>

</p>

</div>


<div>

<h3 class="font-semibold mb-2 text-lg">
Description
</h3>

<p class="text-gray-700 dark:text-gray-300 leading-relaxed">
<?= htmlspecialchars($account['description']) ?>
</p>

</div>

</div>

</div>


<!-- BUY SECTION -->
<div class="text-center mt-10 flex justify-center gap-6">

<?php
$telegramUser = "KhantX_Official";

$message = urlencode(
"Hello, I want to buy this MLBB account:\n\n".
"Title: ".$account['title']."\n".
"Price: $".$account['price']."\n".
"Status: ".$account['status']
);
?>

<?php if($account['status'] == "available"): ?>

<a 
href="https://t.me/<?= $telegramUser ?>?text=<?= $message ?>"
target="_blank"
class="px-8 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg font-semibold transition">
Buy Now
</a>

<?php else: ?>

<button 
class="px-8 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed">
Sold Out
</button>

<?php endif; ?>

</div>


<div class="text-center mt-10">

<a href="index.php"
class="px-6 py-3 rounded-lg bg-white/20 dark:bg-gray-700/30 hover:bg-white/30 dark:hover:bg-gray-700/50">
Back
</a>

</div>

</div>


<script>

/* image switch */

function changeImage(src){
document.getElementById("mainImage").src = src;
}

/* lightbox */

function openLightbox(src){
document.getElementById("lightbox-img").src = src;
document.getElementById("lightbox").style.display="flex";
}

function closeLightbox(){
document.getElementById("lightbox").style.display="none";
}

/* particles */

particlesJS("particles-js",{
particles:{
number:{value:70},
color:{value:"#ffffff"},
shape:{type:"circle"},
opacity:{value:0.5},
size:{value:3},
line_linked:{enable:true,distance:150,color:"#ffffff",opacity:0.4,width:1},
move:{enable:true,speed:2}
},
interactivity:{
events:{
onhover:{enable:true,mode:"repulse"},
onclick:{enable:true,mode:"push"}
}
},
retina_detect:true
});

</script>

</body>
</html>
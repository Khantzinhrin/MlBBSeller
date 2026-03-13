<?php
include '../DBConnection/DBConnector.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    exit('No image ID provided.');
}

$id = intval($_GET['id']);
$db = new DBConnector();
$img = $db->runQuery("SELECT image_data, mime_type FROM account_images WHERE id = :id LIMIT 1", ['id'=>$id]);

if (!$img) {
    http_response_code(404);
    exit('Image not found.');
}

header('Content-Type: '.$img[0]['mime_type']);
echo $img[0]['image_data'];
exit;
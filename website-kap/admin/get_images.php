 <?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
    echo json_encode([]);
    exit;
}

$upload_dir = '../uploads/';
$images = [];

if (is_dir($upload_dir)) {
    $files = scandir($upload_dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $images[] = 'uploads/' . $file;
        }
    }
}

echo json_encode(array_reverse($images)); // Tampilkan yang terbaru lebih dulu
?>
<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Cek ID media dan album
if (!isset($_GET['media_id']) || !isset($_GET['album_id'])) {
    header('Location: admin_galeri.php');
    exit();
}

$media_id = $_GET['media_id'];
$album_id = $_GET['album_id'];

$pdo = get_pdo_connection();

// 1. Ambil path file dari database sebelum dihapus
$stmt = $pdo->prepare("SELECT file_url FROM gallery_media WHERE id = ?");
$stmt->execute([$media_id]);
$media = $stmt->fetch();

if ($media) {
    // 2. Hapus file fisik dari server
    if (file_exists($media['file_url'])) {
        unlink($media['file_url']);
    }

    // 3. Hapus record dari database
    $stmt_delete = $pdo->prepare("DELETE FROM gallery_media WHERE id = ?");
    $stmt_delete->execute([$media_id]);
}

// 4. Kembali ke halaman detail album
header('Location: admin_galeri_detail.php?id=' . $album_id);
exit();
?>

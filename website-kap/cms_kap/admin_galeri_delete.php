<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Cek ID album
if (!isset($_GET['id'])) {
    header('Location: admin_galeri.php');
    exit();
}
$album_id = $_GET['id'];

$pdo = get_pdo_connection();

// 1. Ambil semua media di dalam album
$stmt_media = $pdo->prepare("SELECT id, file_url FROM gallery_media WHERE album_id = ?");
$stmt_media->execute([$album_id]);
$media_items = $stmt_media->fetchAll();

// 2. Hapus semua file fisik media
foreach ($media_items as $item) {
    if (file_exists($item['file_url'])) {
        unlink($item['file_url']);
    }
}

// 3. Hapus semua record media dari database
$stmt_delete_media = $pdo->prepare("DELETE FROM gallery_media WHERE album_id = ?");
$stmt_delete_media->execute([$album_id]);

// 4. Hapus album itu sendiri dari database
$stmt_delete_album = $pdo->prepare("DELETE FROM gallery_albums WHERE id = ?");
$stmt_delete_album->execute([$album_id]);

// 5. Kembali ke halaman daftar galeri
header('Location: admin_galeri.php');
exit();
?>

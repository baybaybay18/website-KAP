<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Cek ID
if (!isset($_GET['id'])) {
    header('Location: admin_tim.php');
    exit();
}
$id = $_GET['id'];

$pdo = get_pdo_connection();

// 1. Ambil data tim, terutama path foto, sebelum dihapus
$stmt = $pdo->prepare("SELECT photo_url FROM teams WHERE id = ?");
$stmt->execute([$id]);
$team_member = $stmt->fetch();

if ($team_member) {
    // 2. Hapus file foto fisik dari server jika ada
    $photo_url = $team_member['photo_url'];
    if (!empty($photo_url) && file_exists($photo_url)) {
        unlink($photo_url);
    }

    // 3. Hapus record dari database
    $stmt_delete = $pdo->prepare("DELETE FROM teams WHERE id = ?");
    $stmt_delete->execute([$id]);
}

// 4. Kembali ke halaman daftar tim
header('Location: admin_tim.php');
exit();
?>

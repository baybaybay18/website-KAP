<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Cek ID
if (!isset($_GET['id'])) {
    header('Location: admin_portofolio.php');
    exit();
}
$id = $_GET['id'];

$pdo = get_pdo_connection();

// 1. Ambil data portofolio, terutama path gambar, sebelum dihapus
$stmt = $pdo->prepare("SELECT image_url FROM portfolios WHERE id = ?");
$stmt->execute([$id]);
$portfolio_item = $stmt->fetch();

if ($portfolio_item) {
    // 2. Hapus file gambar fisik dari server jika ada
    $image_url = $portfolio_item['image_url'];
    if (!empty($image_url) && file_exists($image_url)) {
        unlink($image_url);
    }

    // 3. Hapus record dari database
    $stmt_delete = $pdo->prepare("DELETE FROM portfolios WHERE id = ?");
    $stmt_delete->execute([$id]);
}

// 4. Kembali ke halaman daftar portofolio
header('Location: admin_portofolio.php');
exit();
?>

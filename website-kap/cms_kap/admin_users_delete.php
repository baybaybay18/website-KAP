<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Keamanan: Fitur ini hanya untuk Master Admin
if ($_SESSION['role'] !== 'master_admin') {
    die('Akses Ditolak.');
}

// Cek ID yang akan dihapus
if (!isset($_GET['id'])) {
    header('Location: admin_users.php');
    exit();
}
$id_to_delete = $_GET['id'];

// Keamanan Tambahan: Master admin tidak bisa menghapus akunnya sendiri
if ($id_to_delete == $_SESSION['user_id']) {
    // Kembali ke halaman daftar jika mencoba menghapus diri sendiri
    header('Location: admin_users.php');
    exit();
}

$pdo = get_pdo_connection();

// Hapus user dari database
$stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
$stmt->execute([$id_to_delete]);

// Kembali ke halaman daftar admin
header('Location: admin_users.php');
exit();
?>

<?php
// 1. Panggil pemeriksa keamanan dan koneksi database
require_once 'auth-guard.php';
require_once 'database.php';

// 2. Cek apakah ID ada di URL dan tidak kosong
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $agenda_id = $_GET['id'];

    try {
        $pdo = get_pdo_connection();
        // 3. Siapkan query DELETE yang aman
        $stmt = $pdo->prepare("DELETE FROM agenda WHERE id = ?");
        // 4. Jalankan query dengan ID yang diberikan
        $stmt->execute([$agenda_id]);
    } catch (PDOException $e) {
        // Jika terjadi error, proses dihentikan. Sebaiknya error ini dicatat di log.
        die("Error: Gagal menghapus data. " . $e->getMessage());
    }
}

// 5. Setelah selesai (atau jika ID tidak ada), arahkan kembali ke halaman daftar
header('Location: admin_agenda.php');
exit();
?>

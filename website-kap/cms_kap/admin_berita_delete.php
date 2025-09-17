<?php
// 1. Panggil pemeriksa keamanan dan koneksi database
require_once 'auth-guard.php';
require_once 'database.php';

// 2. Cek apakah ID ada di URL dan tidak kosong
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $berita_id = $_GET['id'];

    try {
        $pdo = get_pdo_connection();
        // 3. Siapkan query DELETE yang aman untuk tabel 'berita'
        $stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
        // 4. Jalankan query dengan ID yang diberikan
        $stmt->execute([$berita_id]);
    } catch (PDOException $e) {
        // Jika terjadi error, proses dihentikan
        die("Error: Gagal menghapus data berita. " . $e->getMessage());
    }
}

// 5. Setelah selesai, arahkan kembali ke halaman daftar berita
header('Location: admin_berita.php');
exit();
?>

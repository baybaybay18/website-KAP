<?php
/**
 * File Pemeriksa Keamanan (Auth Guard)
 * Diletakkan di bagian paling atas setiap halaman admin yang terproteksi.
 * Tugasnya adalah memeriksa apakah pengguna sudah login. Jika belum, akan
 * dilempar kembali ke halaman login.
 */
require_once 'config.php';

// Cek apakah 'user_id' ada di dalam session
if (!isset($_SESSION['user_id'])) {
    // Jika tidak ada, berarti belum login. Arahkan ke halaman login.
    header('Location: admin_login.php');
    exit(); // Hentikan eksekusi skrip
}
?>

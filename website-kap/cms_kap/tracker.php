<?php
// tracker.php
// File ini akan disertakan di setiap halaman frontend

// Jangan jalankan tracker jika yang mengakses adalah admin yang sedang login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (isset($_SESSION['user_id'])) {
    return; // Hentikan skrip jika admin sedang login
}

require_once 'database.php';

try {
    $pdo = get_pdo_connection();

    // Ambil data pengunjung
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    $page_url = $_SERVER['REQUEST_URI'];

    // Cek apakah pengunjung yang sama sudah dicatat dalam 1 jam terakhir
    $stmt_check = $pdo->prepare("SELECT id FROM visits WHERE ip_address = ? AND page_url = ? AND visit_date > (NOW() - INTERVAL 1 HOUR)");
    $stmt_check->execute([$ip_address, $page_url]);
    
    if ($stmt_check->rowCount() == 0) {
        // Jika belum ada, catat kunjungan baru
        $sql = "INSERT INTO visits (ip_address, user_agent, page_url) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$ip_address, $user_agent, $page_url]);
    }

} catch (PDOException $e) {
    // Abaikan error jika terjadi (misal: koneksi db gagal) agar tidak merusak tampilan website
    // error_log("Tracker Error: " . $e->getMessage());
}
?>

<?php
// public_bootstrap.php
// File ini akan menjadi otak untuk semua halaman frontend

// Mulai session untuk tracker
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Sertakan file-file inti
require_once 'database.php';
require_once 'tracker.php'; // Jalankan skrip pelacak di setiap halaman

$pdo = get_pdo_connection();

// Ambil semua settings dari database untuk digunakan di frontend
$stmt = $pdo->query("SELECT * FROM settings");
$settings_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$settings = [
    'site_title' => $settings_raw['site_title'] ?? 'KAP DR. KARSAM CPA',
    'meta_title' => $settings_raw['meta_title'] ?? 'Selamat Datang',
    'meta_description' => $settings_raw['meta_description'] ?? 'Website resmi KAP DR. KARSAM CPA.',
    'meta_keywords' => $settings_raw['meta_keywords'] ?? 'kantor akuntan publik, cpa, audit',
    'primary_color' => $settings_raw['primary_color'] ?? '#0d6efd',
    'logo_url' => $settings_raw['logo_url'] ?? 'https://placehold.co/200x60/EFEFEF/AAAAAA?text=Logo',
    'footer_copyright' => $settings_raw['footer_copyright'] ?? '© ' . date('Y') . ' KAP DR. KARSAM CPA. All Rights Reserved.',
];

// Fungsi helper untuk mempersingkat teks (jika diperlukan)
function truncate_text($text, $length) {
    if (strlen($text) > $length) {
        $text = substr($text, 0, $length) . '...';
    }
    return $text;
}
?>

<?php
// Mengambil konfigurasi dasar. __DIR__ . '/../' artinya "naik satu level folder".
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul halaman akan dinamis, jika tidak di-set, akan default ke 'Dashboard' -->
    <title><?php echo $page_title ?? 'Dashboard'; ?> - <?php echo APP_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Memuat file CSS utama kita -->
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
    <div class="admin-layout">

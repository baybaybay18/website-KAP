<?php
// Ambil variabel $settings dari global scope
global $settings;
global $page_title; // Ambil judul halaman spesifik
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title . ' - ' . $settings['site_title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($settings['meta_description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($settings['meta_keywords']); ?>">
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="public/style.css">

    <!-- Dynamic Styles from CMS -->
    <style>
        :root {
            --primary-color: <?php echo htmlspecialchars($settings['primary_color']); ?>;
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="logo">
                <a href="index.php">
                    <img src="admin/<?php echo htmlspecialchars($settings['logo_url']); ?>" alt="<?php echo htmlspecialchars($settings['site_title']); ?> Logo">
                </a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Layanan</a></li>
                    <li><a href="#">Berita</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>

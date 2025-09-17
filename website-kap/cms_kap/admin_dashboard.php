<?php
// 1. Panggil pemeriksa keamanan. Ini harus ada di baris paling atas.
require_once 'auth-guard.php';

// 2. Set judul halaman untuk ditampilkan di header
$page_title = "Dashboard";

// 3. Sertakan file template header dan sidebar
include 'templates/header.php';
include 'templates/sidebar.php';
?>

<main class="main-content">
    <header class="top-header">
        <button id="sidebar-toggle" title="Toggle Sidebar">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="user-menu">
            <!-- Menampilkan username dari session -->
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>

    <div class="page-content-wrapper">
        <div class="page-header">
            <h1>Selamat Datang!</h1>
            <p class="text-muted">Ini adalah ringkasan aktivitas website Anda.</p>
        </div>
        <!-- Konten dashboard dari blueprint HTML kita sebelumnya -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Berita</h3>
                <p class="stat-number">150</p>
            </div>
            <div class="stat-card">
                <h3>Total Agenda</h3>
                <p class="stat-number">24</p>
            </div>
            <div class="stat-card">
                <h3>Anggota Tim</h3>
                <p class="stat-number">12</p>
            </div>
             <div class="stat-card">
                <h3>Item Portofolio</h3>
                <p class="stat-number">45</p>
            </div>
        </div>
    </div>

<?php
// 4. Sertakan file template footer
include 'templates/footer.php';
?>

    <?php
require_once 'auth-guard.php';
require_once 'database.php';

$pdo = get_pdo_connection();

// Ambil semua data tim dari database
$stmt = $pdo->query("SELECT * FROM teams ORDER BY id ASC");
$teams = $stmt->fetchAll();

// Fungsi kecil untuk menghasilkan SVG ikon sosial media
function get_social_icon($url) {
    if (strpos($url, 'linkedin.com') !== false) {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>';
    }
    if (strpos($url, 'instagram.com') !== false) {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>';
    }
    // Default icon untuk link lain
    return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.72"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.72-1.72"></path></svg>';
}


$page_title = 'Manajemen Tim Profesional';
include 'templates/header.php';
include 'templates/sidebar.php';
?>

<main class="main-content">
    <header class="top-header">
        <button id="sidebar-toggle" title="Toggle Sidebar">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="user-menu">
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>

    <div class="page-content-wrapper">
        <div class="page-header">
            <h1>Manajemen Tim Profesional</h1>
            <a href="admin_tim_form.php" class="btn btn-primary">Tambah Anggota Baru</a>
        </div>

        <div class="info-box">
            <p>Di halaman ini, Anda dapat mengelola semua anggota tim yang akan ditampilkan di website. Anda bisa menambah, mengubah, atau menghapus data anggota tim.</p>
        </div>
        
        <div class="grid-container team-grid">
            <?php if (empty($teams)): ?>
                <p>Belum ada anggota tim yang ditambahkan.</p>
            <?php else: ?>
                <?php foreach ($teams as $team): ?>
                    <div class="card-team">
                        <div class="team-photo">
                            <img src="<?php echo !empty($team['photo_url']) ? htmlspecialchars($team['photo_url']) : 'https://placehold.co/150x150/EFEFEF/AAAAAA?text=Foto'; ?>" alt="Foto <?php echo htmlspecialchars($team['name']); ?>">
                        </div>
                        <div class="team-info">
                            <h3><?php echo htmlspecialchars($team['name']); ?></h3>
                            <p><?php echo htmlspecialchars($team['position']); ?></p>
                            <div class="team-socials">
                                <?php
                                $socials = json_decode($team['social_links'], true);
                                if (is_array($socials)) {
                                    foreach ($socials as $link) {
                                        echo '<a href="' . htmlspecialchars($link) . '" target="_blank">' . get_social_icon($link) . '</a>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <div class="card-actions">
                            <a href="admin_tim_form.php?id=<?php echo $team['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                            </a>
                            <a href="admin_tim_delete.php?id=<?php echo $team['id']; ?>" class="btn-icon btn-danger btn-delete" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

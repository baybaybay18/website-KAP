<?php
// 1. Panggil file esensial
require_once 'auth-guard.php';
require_once 'database.php';

// 2. Set judul halaman
$page_title = "Manajemen Galeri";

// 3. Ambil semua data album dari database
try {
    $pdo = get_pdo_connection();
    // Query untuk mengambil semua album dan juga menghitung jumlah media di setiap album
    $sql = "SELECT ga.*, COUNT(gm.id) AS media_count
            FROM gallery_albums ga
            LEFT JOIN gallery_media gm ON ga.id = gm.album_id
            GROUP BY ga.id
            ORDER BY ga.created_at DESC";
    $stmt = $pdo->query($sql);
    $albums = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: Tidak bisa mengambil data album. " . $e->getMessage());
}

// 4. Sertakan file template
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
            <h1>Manajemen Galeri</h1>
            <a href="admin_galeri_form.php" class="btn btn-primary">Buat Album Baru</a>
        </div>

        <div class="info-box">
            <p>Di halaman ini, Anda dapat mengelola semua album galeri. Setiap album adalah sebuah koleksi foto atau video. Klik "Buat Album Baru" untuk memulai.</p>
        </div>

        <div class="grid-container">
            <?php if (empty($albums)): ?>
                <p>Belum ada album yang dibuat.</p>
            <?php else: ?>
                <?php foreach ($albums as $album): ?>
                    <div class="card-album">
                        <a href="admin_galeri_detail.php?id=<?php echo $album['id']; ?>" class="album-thumbnail-link">
                             <img src="<?php echo htmlspecialchars($album['cover_image_url'] ?? 'https://placehold.co/600x400/EEE/31343C?text=No+Cover'); ?>" alt="Cover Album" class="album-thumbnail">
                        </a>
                        <div class="album-info">
                            <h3 class="album-title"><?php echo htmlspecialchars($album['title']); ?></h3>
                            <p class="album-meta"><?php echo $album['media_count']; ?> Media</p>
                            <div class="album-actions">
                                <a href="admin_galeri_detail.php?id=<?php echo $album['id']; ?>" class="btn btn-sm btn-secondary">Lihat</a>
                                <a href="admin_galeri_form.php?id=<?php echo $album['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                <a href="admin_galeri_delete.php?id=<?php echo $album['id']; ?>" class="btn btn-sm btn-danger btn-delete">Hapus</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

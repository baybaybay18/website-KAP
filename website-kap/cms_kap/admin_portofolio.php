<?php
require_once 'auth-guard.php';
require_once 'database.php';

$pdo = get_pdo_connection();

// Ambil semua data portofolio dari database
$stmt = $pdo->query("SELECT * FROM portfolios ORDER BY project_date DESC");
$portfolios = $stmt->fetchAll();

$page_title = 'Manajemen Portofolio';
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
            <h1>Manajemen Portofolio</h1>
            <a href="admin_portofolio_form.php" class="btn btn-primary">Tambah Portofolio</a>
        </div>

        <div class="info-box">
            <p>Di halaman ini, Anda dapat mengelola semua item portofolio proyek yang telah dikerjakan. Anda bisa menambah, mengubah, atau menghapus data portofolio.</p>
        </div>
        
        <div class="grid-container portfolio-grid">
            <?php if (empty($portfolios)): ?>
                <p>Belum ada item portofolio yang ditambahkan.</p>
            <?php else: ?>
                <?php foreach ($portfolios as $item): ?>
                    <div class="card-portfolio">
                        <div class="portfolio-image">
                            <img src="<?php echo !empty($item['image_url']) ? htmlspecialchars($item['image_url']) : 'https://placehold.co/400x300/EFEFEF/AAAAAA?text=Gambar'; ?>" alt="Gambar <?php echo htmlspecialchars($item['title']); ?>">
                        </div>
                        <div class="portfolio-info">
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p><strong>Klien:</strong> <?php echo htmlspecialchars($item['client']); ?></p>
                        </div>
                        <div class="card-actions">
                             <a href="admin_portofolio_form.php?id=<?php echo $item['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                            </a>
                            <a href="admin_portofolio_delete.php?id=<?php echo $item['id']; ?>" class="btn-icon btn-danger btn-delete" title="Hapus">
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

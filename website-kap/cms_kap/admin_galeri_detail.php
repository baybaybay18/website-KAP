<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Cek apakah ID album ada di URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: admin_galeri.php');
    exit();
}
$album_id = $_GET['id'];

$pdo = get_pdo_connection();

// Proses upload file jika ada file yang dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    $upload_dir = 'uploads/';
    // Buat direktori jika belum ada
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file = $_FILES['media_file'];
    
    // Cek jika tidak ada error saat upload
    if ($file['error'] === UPLOAD_ERR_OK) {
        $file_name = uniqid() . '-' . basename($file['name']);
        $target_path = $upload_dir . $file_name;
        
        // Pindahkan file ke folder uploads
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            // Simpan path file ke database
            $sql = "INSERT INTO gallery_media (album_id, file_url, created_at) VALUES (?, ?, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$album_id, $target_path]);
        }
    }
    // Refresh halaman untuk menampilkan gambar baru
    header('Location: admin_galeri_detail.php?id=' . $album_id);
    exit();
}


// Ambil detail album dari database
$stmt_album = $pdo->prepare("SELECT * FROM gallery_albums WHERE id = ?");
$stmt_album->execute([$album_id]);
$album = $stmt_album->fetch();

if (!$album) {
    header('Location: admin_galeri.php');
    exit();
}

// Ambil semua media dari album ini
$stmt_media = $pdo->prepare("SELECT * FROM gallery_media WHERE album_id = ? ORDER BY created_at DESC");
$stmt_media->execute([$album_id]);
$media_items = $stmt_media->fetchAll();


$page_title = 'Detail Album: ' . htmlspecialchars($album['title']);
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
             <a href="admin_galeri.php" class="back-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar Album
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>

        <!-- Bagian Upload -->
        <div class="card" style="margin-bottom: 2rem;">
            <div class="card-header">
                <h3>Unggah Media Baru</h3>
            </div>
            <div class="card-body">
                <form action="admin_galeri_detail.php?id=<?php echo $album_id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="media_file">Pilih file gambar atau video:</label>
                        <input type="file" id="media_file" name="media_file" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Unggah</button>
                </form>
            </div>
        </div>

        <!-- Bagian Grid Media -->
        <div class="grid-container">
            <?php if (empty($media_items)): ?>
                <p>Belum ada media di album ini. Silakan unggah media baru.</p>
            <?php else: ?>
                <?php foreach ($media_items as $item): ?>
                    <div class="card-media">
                        <img src="<?php echo htmlspecialchars($item['file_url']); ?>" alt="Media Item" class="media-thumbnail">
                        <div class="media-actions">
                            <a href="admin_media_delete.php?media_id=<?php echo $item['id']; ?>&album_id=<?php echo $album_id; ?>" class="btn-icon btn-danger btn-delete" title="Hapus Media">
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


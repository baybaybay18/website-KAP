<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Inisialisasi variabel
$album = [
    'id' => null,
    'title' => '',
    'description' => ''
];
$mode = 'add';
$page_title = 'Buat Album Baru';

// Cek jika ini adalah mode edit
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mode = 'edit';
    $page_title = 'Edit Album';
    $album_id = $_GET['id'];

    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("SELECT * FROM gallery_albums WHERE id = ?");
    $stmt->execute([$album_id]);
    $album = $stmt->fetch();

    if (!$album) {
        // Jika album tidak ditemukan, kembali ke halaman daftar
        header('Location: admin_galeri.php');
        exit();
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $album_id = $_POST['id'] ?? null;
    
    $pdo = get_pdo_connection();
    
    if ($mode == 'add') {
        // Mode Tambah: Jalankan query INSERT
        $sql = "INSERT INTO gallery_albums (title, description, created_at) VALUES (?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description]);
    } else {
        // Mode Edit: Jalankan query UPDATE
        $sql = "UPDATE gallery_albums SET title = ?, description = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $album_id]);
    }
    
    header('Location: admin_galeri.php');
    exit();
}

include 'templates/header.php';
include 'templates/sidebar.php';
?>

<main class="main-content">
    <header class="top-header">
        <button id="sidebar-toggle" title="Toggle Sidebar">
             <svg xmlns="http://www.w.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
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
                Kembali
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>

        <div class="form-container" style="max-width: 800px;">
            <form action="admin_galeri_form.php<?php echo ($mode == 'edit') ? '?id=' . $album['id'] : ''; ?>" method="POST">
                <input type="hidden" name="id" value="<?php echo $album['id']; ?>">
                
                <div class="form-group">
                    <label for="title">Judul Album</label>
                    <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($album['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Deskripsi Album</label>
                    <textarea id="description" name="description" class="form-control" rows="5"><?php echo htmlspecialchars($album['description']); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Album</button>
                    <a href="admin_galeri.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Inisialisasi variabel
$berita = [
    'id' => null,
    'title' => '',
    'content' => '',
    'category' => '',
    'tags' => '',
    'status' => 'draft',
    'publish_date' => date('Y-m-d'),
    'featured_image_url' => null
];
$mode = 'add';
$page_title = 'Tulis Berita Baru';

// Cek jika ini adalah mode edit
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mode = 'edit';
    $page_title = 'Edit Berita';
    $berita_id = $_GET['id'];

    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([$berita_id]);
    $berita = $stmt->fetch();

    if (!$berita) {
        header('Location: admin_berita.php');
        exit();
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? 'Umum';
    $tags = $_POST['tags'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $publish_date = $_POST['publish_date'] ?? date('Y-m-d');
    $berita_id = $_POST['id'] ?? null;
    $author_id = $_SESSION['user_id']; // Ambil ID penulis dari sesi login

    $pdo = get_pdo_connection();
    
    if ($mode == 'add') {
        // Mode Tambah: Jalankan query INSERT
        $sql = "INSERT INTO berita (title, content, category, tags, status, publish_date, author_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $content, $category, $tags, $status, $publish_date, $author_id]);
    } else {
        // Mode Edit: Jalankan query UPDATE
        $sql = "UPDATE berita SET title = ?, content = ?, category = ?, tags = ?, status = ?, publish_date = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $content, $category, $tags, $status, $publish_date, $berita_id]);
    }
    
    header('Location: admin_berita.php');
    exit();
}

include 'templates/header.php';
include 'templates/sidebar.php';
?>

<main class="main-content">
    <header class="top-header">
        <button id="sidebar-toggle" title="Toggle Sidebar">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="user-menu">
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>

    <div class="page-content-wrapper">
        <div class="page-header">
            <a href="admin_berita.php" class="back-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>

        <div class="form-container">
            <form action="admin_berita_form.php<?php echo ($mode == 'edit') ? '?id=' . $berita['id'] : ''; ?>" method="POST">
                <input type="hidden" name="id" value="<?php echo $berita['id']; ?>">
                
                <div class="form-row">
                    <div class="form-group main-column">
                        <label for="title">Judul Berita</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($berita['title']); ?>" required>
                        
                        <label for="content">Isi Berita</label>
                        <textarea id="content" name="content" class="form-control" rows="15"><?php echo htmlspecialchars($berita['content']); ?></textarea>
                        <small class="form-text">Area ini akan ditingkatkan menjadi Rich Text Editor (WYSIWYG) di tahap selanjutnya.</small>
                    </div>

                    <div class="form-group side-column">
                        <div class="card">
                             <label for="publish_date">Tanggal Publikasi</label>
                            <input type="date" id="publish_date" name="publish_date" class="form-control" value="<?php echo htmlspecialchars($berita['publish_date']); ?>">

                            <label for="category">Kategori</label>
                            <input type="text" id="category" name="category" class="form-control" value="<?php echo htmlspecialchars($berita['category']); ?>" placeholder="Contoh: Keuangan, Pajak">
                           
                            <label for="tags">Tags (pisahkan dengan koma)</label>
                            <input type="text" id="tags" name="tags" class="form-control" value="<?php echo htmlspecialchars($berita['tags']); ?>" placeholder="Contoh: audit, laporan, tips">
                            
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="draft" <?php echo ($berita['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($berita['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Berita</button>
                    <a href="admin_berita.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

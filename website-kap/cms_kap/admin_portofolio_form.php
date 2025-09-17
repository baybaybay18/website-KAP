<?php
require_once 'auth-guard.php';
require_once 'database.php';

$pdo = get_pdo_connection();

$mode = 'add'; // Default mode
$portfolio_item = [
    'id' => '',
    'title' => '',
    'client' => '',
    'project_date' => '',
    'description' => '',
    'image_url' => ''
];

// Cek apakah ini mode edit
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mode = 'edit';
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM portfolios WHERE id = ?");
    $stmt->execute([$id]);
    $portfolio_item = $stmt->fetch();

    if (!$portfolio_item) {
        header('Location: admin_portofolio.php');
        exit();
    }
}

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $client = $_POST['client'] ?? '';
    $project_date = $_POST['project_date'] ?? '';
    $description = $_POST['description'] ?? '';
    
    $image_url = $portfolio_item['image_url']; // Gunakan gambar lama sebagai default

    // Proses upload gambar
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Hapus gambar lama jika ada
        if (!empty($image_url) && file_exists($image_url)) {
            unlink($image_url);
        }

        $file_name = uniqid() . '-' . basename($_FILES['image']['name']);
        $target_path = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
            $image_url = $target_path;
        }
    }

    if ($mode === 'add') {
        $sql = "INSERT INTO portfolios (title, client, project_date, description, image_url) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $client, $project_date, $description, $image_url]);
    } else {
        $sql = "UPDATE portfolios SET title = ?, client = ?, project_date = ?, description = ?, image_url = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $client, $project_date, $description, $image_url, $id]);
    }

    header('Location: admin_portofolio.php');
    exit();
}

$page_title = $mode === 'add' ? 'Tambah Portofolio' : 'Edit Portofolio';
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
            <a href="admin_portofolio.php" class="back-button">
                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar Portofolio
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>

        <form class="form-layout" action="admin_portofolio_form.php<?php echo $mode === 'edit' ? '?id=' . $portfolio_item['id'] : ''; ?>" method="POST" enctype="multipart/form-data">
            <div class="form-main-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Detail Proyek</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="title">Judul Proyek</label>
                            <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($portfolio_item['title']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="client">Nama Klien</label>
                            <input type="text" id="client" name="client" class="form-control" value="<?php echo htmlspecialchars($portfolio_item['client']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="project_date">Tanggal Proyek</label>
                            <input type="date" id="project_date" name="project_date" class="form-control" value="<?php echo htmlspecialchars($portfolio_item['project_date']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Deskripsi Singkat</label>
                            <textarea id="description" name="description" class="form-control" rows="5"><?php echo htmlspecialchars($portfolio_item['description']); ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-side-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Gambar Proyek</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <div class="image-upload-preview" id="image-preview">
                                <img src="<?php echo !empty($portfolio_item['image_url']) ? htmlspecialchars($portfolio_item['image_url']) : 'https://placehold.co/400x300/EFEFEF/AAAAAA?text=Pilih+Gambar'; ?>" alt="Preview Gambar">
                            </div>
                            <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Portofolio</button>
                <a href="admin_portofolio.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

<?php
include 'templates/footer.php';
?>

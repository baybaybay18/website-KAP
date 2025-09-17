<?php
require_once 'auth-guard.php';
require_once 'database.php';

$pdo = get_pdo_connection();

$mode = 'add'; // Default mode
$team_member = [
    'id' => '',
    'name' => '',
    'position' => '',
    'photo_url' => '',
    'social_links' => '[]'
];
$social_links_array = [];

// Cek apakah ini mode edit
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mode = 'edit';
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM teams WHERE id = ?");
    $stmt->execute([$id]);
    $team_member = $stmt->fetch();

    if (!$team_member) {
        // Jika ID tidak ditemukan, kembali ke halaman daftar
        header('Location: admin_tim.php');
        exit();
    }
    $social_links_array = json_decode($team_member['social_links'], true) ?: [];
}


// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $position = $_POST['position'] ?? '';
    $social_links_input = $_POST['social_links'] ?? [];

    // Filter link sosial yang kosong
    $social_links = array_filter($social_links_input, function($value) {
        return !empty($value);
    });
    $social_links_json = json_encode(array_values($social_links));
    
    $photo_url = $team_member['photo_url']; // Gunakan foto lama sebagai default

    // Proses upload foto
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Hapus foto lama jika ada dan bukan placeholder
        if (!empty($photo_url) && file_exists($photo_url) && strpos($photo_url, 'placehold.co') === false) {
            unlink($photo_url);
        }

        $file_name = uniqid() . '-' . basename($_FILES['photo']['name']);
        $target_path = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_path)) {
            $photo_url = $target_path;
        }
    }


    if ($mode === 'add') {
        $sql = "INSERT INTO teams (name, position, photo_url, social_links) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $position, $photo_url, $social_links_json]);
    } else {
        $sql = "UPDATE teams SET name = ?, position = ?, photo_url = ?, social_links = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $position, $photo_url, $social_links_json, $id]);
    }

    header('Location: admin_tim.php');
    exit();
}


$page_title = $mode === 'add' ? 'Tambah Anggota Tim' : 'Edit Anggota Tim';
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
            <a href="admin_tim.php" class="back-button">
                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar Tim
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>

        <form class="form-layout" action="admin_tim_form.php<?php echo $mode === 'edit' ? '?id=' . $team_member['id'] : ''; ?>" method="POST" enctype="multipart/form-data">
            <div class="form-main-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Informasi Dasar</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($team_member['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="position">Jabatan</label>
                            <input type="text" id="position" name="position" class="form-control" value="<?php echo htmlspecialchars($team_member['position']); ?>" required>
                        </div>
                    </div>
                </div>
            </div>
            <div class="form-side-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Foto Profil</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <div class="image-upload-preview" id="photo-preview">
                                <img src="<?php echo !empty($team_member['photo_url']) ? htmlspecialchars($team_member['photo_url']) : 'https://placehold.co/300x300/EFEFEF/AAAAAA?text=Pilih+Foto'; ?>" alt="Preview Foto">
                            </div>
                            <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h3>Tautan Sosial Media</h3>
                    </div>
                    <div class="card-body" id="social-links-container">
                        <?php if (empty($social_links_array)): ?>
                            <div class="social-link-item">
                                <input type="url" name="social_links[]" class="form-control" placeholder="https://linkedin.com/in/nama">
                                <button type="button" class="btn-icon btn-danger remove-social-link" style="display: none;">&times;</button>
                            </div>
                        <?php else: ?>
                            <?php foreach ($social_links_array as $index => $link): ?>
                                <div class="social-link-item">
                                    <input type="url" name="social_links[]" class="form-control" placeholder="https://linkedin.com/in/nama" value="<?php echo htmlspecialchars($link); ?>">
                                    <button type="button" class="btn-icon btn-danger remove-social-link" <?php echo $index === 0 ? 'style="display: none;"' : ''; ?>>&times;</button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer">
                        <button type="button" id="add-social-link" class="btn btn-secondary">Tambah Tautan</button>
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Anggota</button>
                <a href="admin_tim.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

<?php
include 'templates/footer.php';
?>

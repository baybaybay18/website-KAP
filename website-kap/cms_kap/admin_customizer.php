<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Keamanan: Fitur ini hanya untuk Master Admin
if ($_SESSION['role'] !== 'master_admin') {
    die('Akses Ditolak. Halaman ini hanya dapat diakses oleh Master Admin.');
}

$pdo = get_pdo_connection();

// Ambil semua settings dari database
$stmt = $pdo->query("SELECT * FROM settings");
$settings_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$settings = [
    'site_title' => $settings_raw['site_title'] ?? 'Nama Situs Default',
    'primary_color' => $settings_raw['primary_color'] ?? '#0d6efd',
    'logo_url' => $settings_raw['logo_url'] ?? '',
    'footer_copyright' => $settings_raw['footer_copyright'] ?? '© ' . date('Y') . ' Nama Situs Anda.',
];


// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted_settings = $_POST['settings'] ?? [];

    // Proses upload logo
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Hapus logo lama jika ada
        if (!empty($settings['logo_url']) && file_exists($settings['logo_url'])) {
            unlink($settings['logo_url']);
        }

        $file_name = 'logo-' . time() . '-' . basename($_FILES['logo']['name']);
        $target_path = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_path)) {
            $posted_settings['logo_url'] = $target_path;
        }
    } else {
        // Pertahankan logo lama jika tidak ada yang diupload
        $posted_settings['logo_url'] = $settings['logo_url'];
    }


    // Simpan semua settings ke database
    $sql = "INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value";
    $stmt = $pdo->prepare($sql);

    foreach ($posted_settings as $key => $value) {
        $stmt->execute(['key' => $key, 'value' => $value]);
    }
    
    // Redirect untuk refresh halaman dan menghindari resubmit
    header('Location: admin_customizer.php?success=1');
    exit();
}


$page_title = 'Website Customizer';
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
            <h1>Website Customizer</h1>
        </div>

        <div class="info-box">
            <p>Ubah tampilan visual website publik Anda dari halaman ini. Semua perubahan akan langsung diterapkan pada tampilan website Anda.</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="success-box">
                <p>Pengaturan berhasil disimpan!</p>
            </div>
        <?php endif; ?>

        <form class="form-layout" action="admin_customizer.php" method="POST" enctype="multipart/form-data">
            <div class="form-main-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Pengaturan Umum</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="site_title">Judul Situs</label>
                            <input type="text" id="site_title" name="settings[site_title]" class="form-control" value="<?php echo htmlspecialchars($settings['site_title']); ?>">
                            <small>Ini akan muncul di tab browser dan judul website.</small>
                        </div>
                        <div class="form-group">
                            <label for="logo">Logo Situs</label>
                            <div class="image-upload-preview" style="max-width: 200px; margin-bottom: 10px;">
                                <img src="<?php echo !empty($settings['logo_url']) ? htmlspecialchars($settings['logo_url']) : 'https://placehold.co/200x60/EFEFEF/AAAAAA?text=Upload+Logo'; ?>" alt="Logo Preview">
                            </div>
                            <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                            <small>Rekomendasi format: PNG transparan. Kosongkan jika tidak ingin mengubah.</small>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h3>Pengaturan Tampilan</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="primary_color">Warna Utama</label>
                            <input type="color" id="primary_color" name="settings[primary_color]" class="form-control" value="<?php echo htmlspecialchars($settings['primary_color']); ?>">
                            <small>Warna ini akan digunakan untuk tombol, link, dan elemen penting lainnya.</small>
                        </div>
                    </div>
                </div>
                 <div class="card">
                    <div class="card-header">
                        <h3>Pengaturan Footer</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="footer_copyright">Teks Copyright Footer</label>
                            <input type="text" id="footer_copyright" name="settings[footer_copyright]" class="form-control" value="<?php echo htmlspecialchars($settings['footer_copyright']); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions-sticky">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>

<?php
include 'templates/footer.php';
?>

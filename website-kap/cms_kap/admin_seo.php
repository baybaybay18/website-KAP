<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Keamanan: Fitur ini hanya untuk Master Admin
if ($_SESSION['role'] !== 'master_admin') {
    die('Akses Ditolak. Halaman ini hanya dapat diakses oleh Master Admin.');
}

$pdo = get_pdo_connection();

// Ambil semua settings SEO dari database
$stmt = $pdo->query("SELECT * FROM settings WHERE setting_key LIKE 'meta_%'");
$settings_raw = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$settings = [
    'meta_title' => $settings_raw['meta_title'] ?? '',
    'meta_description' => $settings_raw['meta_description'] ?? '',
    'meta_keywords' => $settings_raw['meta_keywords'] ?? '',
];

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $posted_settings = $_POST['settings'] ?? [];

    // Simpan semua settings ke database
    $sql = "INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value) ON DUPLICATE KEY UPDATE setting_value = :value";
    $stmt = $pdo->prepare($sql);

    foreach ($posted_settings as $key => $value) {
        $stmt->execute(['key' => $key, 'value' => $value]);
    }
    
    // Redirect untuk refresh halaman dan menghindari resubmit
    header('Location: admin_seo.php?success=1');
    exit();
}

$page_title = 'SEO Manager';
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
            <h1>SEO Manager</h1>
        </div>

        <div class="info-box">
            <p>Atur bagaimana website Anda tampil di mesin pencari seperti Google. Pengaturan ini akan diterapkan sebagai nilai default untuk seluruh situs.</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="success-box">
                <p>Pengaturan SEO berhasil disimpan!</p>
            </div>
        <?php endif; ?>

        <form class="form-layout" action="admin_seo.php" method="POST">
            <div class="form-main-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Pengaturan SEO Global</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" id="meta_title" name="settings[meta_title]" class="form-control" value="<?php echo htmlspecialchars($settings['meta_title']); ?>">
                            <small>Judul yang tampil di tab browser dan hasil pencarian Google. Usahakan sekitar 50-60 karakter.</small>
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Meta Description</label>
                            <textarea id="meta_description" name="settings[meta_description]" class="form-control" rows="4"><?php echo htmlspecialchars($settings['meta_description']); ?></textarea>
                            <small>Deskripsi singkat tentang situs Anda yang muncul di bawah judul di hasil pencarian. Usahakan sekitar 150-160 karakter.</small>
                        </div>
                        <div class="form-group">
                            <label for="meta_keywords">Meta Keywords</label>
                            <input type="text" id="meta_keywords" name="settings[meta_keywords]" class="form-control" value="<?php echo htmlspecialchars($settings['meta_keywords']); ?>">
                            <small>Kata kunci yang relevan dengan bisnis Anda, pisahkan dengan koma (contoh: kantor akuntan publik, cpa, audit, pajak).</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions-sticky">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan SEO</button>
            </div>
        </form>
    </div>

<?php
include 'templates/footer.php';
?>

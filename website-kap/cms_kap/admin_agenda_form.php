<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Inisialisasi variabel
$agenda = [
    'id' => null,
    'title' => '',
    'description' => '',
    'start_date' => '',
    'end_date' => '',
    'location' => '',
    'status' => 'draft',
    'image_url' => null
];
$mode = 'add';
$page_title = 'Tambah Agenda Baru';

// Cek jika ini adalah mode edit
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mode = 'edit';
    $page_title = 'Edit Agenda';
    $agenda_id = $_GET['id'];

    $pdo = get_pdo_connection();
    $stmt = $pdo->prepare("SELECT * FROM agenda WHERE id = ?");
    $stmt->execute([$agenda_id]);
    $agenda = $stmt->fetch();

    if (!$agenda) {
        // Jika ID tidak ditemukan, kembalikan ke halaman daftar
        header('Location: admin_agenda.php');
        exit();
    }
}

// Proses form saat disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $location = $_POST['location'] ?? '';
    $status = $_POST['status'] ?? 'draft';
    $agenda_id = $_POST['id'] ?? null;
    
    $pdo = get_pdo_connection();
    
    if ($mode == 'add') {
        // Mode Tambah: Jalankan query INSERT
        $sql = "INSERT INTO agenda (title, description, start_date, end_date, location, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $start_date, $end_date, $location, $status]);
    } else {
        // Mode Edit: Jalankan query UPDATE
        $sql = "UPDATE agenda SET title = ?, description = ?, start_date = ?, end_date = ?, location = ?, status = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $description, $start_date, $end_date, $location, $status, $agenda_id]);
    }
    
    // Setelah selesai, arahkan kembali ke halaman daftar agenda
    header('Location: admin_agenda.php');
    exit();
}


include 'templates/header.php';
include 'templates/sidebar.php';
?>

<main class="main-content">
    <header class="top-header">
        <button id="sidebar-toggle" title="Toggle Sidebar">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
        <div class="user-menu">
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </header>

    <div class="page-content-wrapper">
        <div class="page-header">
            <a href="admin_agenda.php" class="back-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>

        <div class="form-container">
            <form action="admin_agenda_form.php<?php echo ($mode == 'edit') ? '?id=' . $agenda['id'] : ''; ?>" method="POST">
                <!-- Hidden input untuk menyimpan ID saat mode edit -->
                <input type="hidden" name="id" value="<?php echo $agenda['id']; ?>">
                
                <div class="form-row">
                    <div class="form-group main-column">
                        <label for="title">Judul Agenda</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($agenda['title']); ?>" required>
                        
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="8"><?php echo htmlspecialchars($agenda['description']); ?></textarea>

                        <label for="location">Lokasi</label>
                        <input type="text" id="location" name="location" class="form-control" value="<?php echo htmlspecialchars($agenda['location']); ?>">
                    </div>

                    <div class="form-group side-column">
                        <div class="card">
                            <label for="start_date">Tanggal & Waktu Mulai</label>
                            <input type="datetime-local" id="start_date" name="start_date" class="form-control" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($agenda['start_date'] ?? 'now'))); ?>">
                            
                            <label for="end_date">Tanggal & Waktu Selesai</label>
                            <input type="datetime-local" id="end_date" name="end_date" class="form-control" value="<?php echo htmlspecialchars(date('Y-m-d\TH:i', strtotime($agenda['end_date'] ?? 'now'))); ?>">

                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="draft" <?php echo ($agenda['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($agenda['status'] == 'published') ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Simpan Agenda</button>
                    <a href="admin_agenda.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

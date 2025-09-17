<?php
// 1. Panggil file esensial
require_once 'auth-guard.php';
require_once 'database.php';

// 2. Set judul halaman
$page_title = "Manajemen Berita";

// 3. Ambil semua data berita dari database
// Kita menggunakan LEFT JOIN untuk mendapatkan nama penulis dari tabel 'admins'
try {
    $pdo = get_pdo_connection();
    $sql = "SELECT berita.*, admins.username AS author_name 
            FROM berita 
            LEFT JOIN admins ON berita.author_id = admins.id 
            ORDER BY berita.publish_date DESC";
    $stmt = $pdo->query($sql);
    $beritas = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error: Tidak bisa mengambil data berita. " . $e->getMessage());
}

// 4. Sertakan file template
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
            <h1>Manajemen Berita Kegiatan</h1>
            <a href="admin_berita_form.php" class="btn btn-primary">Tulis Berita Baru</a>
        </div>

        <div class="info-box">
            <p>Di halaman ini, Anda dapat mengelola semua berita. Gunakan tombol "Tulis Berita Baru" untuk membuat tulisan baru. Tombol aksi di setiap baris memungkinkan Anda untuk mengubah atau menghapus berita.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Judul Berita</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Tanggal Terbit</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($beritas)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data berita yang ditambahkan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($beritas as $berita): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($berita['title']); ?></td>
                                <td><?php echo htmlspecialchars($berita['author_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($berita['category']); ?></td>
                                <td><?php echo date('d M Y', strtotime($berita['publish_date'])); ?></td>
                                <td>
                                    <span class="badge <?php echo $berita['status'] == 'published' ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo ucfirst($berita['status']); ?>
                                    </span>
                                </td>
                                <td class="action-buttons">
                                    <a href="admin_berita_form.php?id=<?php echo $berita['id']; ?>" class="btn-icon" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </a>
                                    <a href="#" class="btn-icon btn-danger btn-delete" title="Hapus">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

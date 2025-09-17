<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Keamanan: Fitur ini hanya untuk Master Admin
if ($_SESSION['role'] !== 'master_admin') {
    // Jika bukan master admin, kembalikan ke dashboard atau tampilkan pesan error
    // header('Location: admin_dashboard.php');
    // exit();
    die('Akses Ditolak. Halaman ini hanya dapat diakses oleh Master Admin.');
}

$pdo = get_pdo_connection();

// Ambil semua data admin
$stmt = $pdo->query("SELECT id, username, email, role FROM admins ORDER BY username ASC");
$users = $stmt->fetchAll();

$page_title = 'Manajemen Admin';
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
            <h1>Manajemen Admin</h1>
            <a href="admin_users_form.php" class="btn btn-primary">Tambah Admin Baru</a>
        </div>

        <div class="info-box">
            <p>Sebagai Master Admin, Anda dapat mengelola semua akun admin yang memiliki akses ke CMS ini. Anda bisa menambah admin baru dengan peran terbatas atau mengubah data admin yang sudah ada.</p>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Peran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="4">Belum ada pengguna admin.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td>
                                        <span class="badge <?php echo $user['role'] === 'master_admin' ? 'badge-primary' : 'badge-secondary'; ?>">
                                            <?php echo htmlspecialchars($user['role']); ?>
                                        </span>
                                    </td>
                                    <td class="table-actions">
                                        <a href="admin_users_form.php?id=<?php echo $user['id']; ?>" class="btn-icon btn-edit" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                        </a>
                                        <?php if ($_SESSION['user_id'] !== $user['id']): // Master admin tidak bisa menghapus dirinya sendiri ?>
                                            <a href="admin_users_delete.php?id=<?php echo $user['id']; ?>" class="btn-icon btn-danger btn-delete" title="Hapus">
                                                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php
include 'templates/footer.php';
?>

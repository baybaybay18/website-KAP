<?php
require_once 'auth-guard.php';
require_once 'database.php';

// Keamanan: Fitur ini hanya untuk Master Admin
if ($_SESSION['role'] !== 'master_admin') {
    die('Akses Ditolak. Halaman ini hanya dapat diakses oleh Master Admin.');
}

$pdo = get_pdo_connection();

$mode = 'add';
$user = [
    'id' => '',
    'username' => '',
    'email' => '',
    'role' => 'admin' // Default role untuk user baru
];
$errors = [];

// Cek apakah ini mode edit
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mode = 'edit';
    $id = $_GET['id'];

    $stmt = $pdo->prepare("SELECT id, username, email, role FROM admins WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    if (!$user) {
        header('Location: admin_users.php');
        exit();
    }
}

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'admin';

    // Validasi
    if (empty($username)) $errors[] = 'Username wajib diisi.';
    if (empty($email)) $errors[] = 'Email wajib diisi.';
    if ($mode === 'add' && empty($password)) $errors[] = 'Password wajib diisi untuk admin baru.';
    if ($mode === 'edit' && $user['id'] === $_SESSION['user_id'] && $role !== 'master_admin') {
        $errors[] = 'Master Admin tidak dapat mengubah perannya sendiri.';
    }

    // Cek duplikasi username/email
    if (empty($errors)) {
        $sql = "SELECT id FROM admins WHERE (username = ? OR email = ?) AND id != ?";
        $stmt_check = $pdo->prepare($sql);
        $check_id = ($mode === 'edit') ? $id : 0;
        $stmt_check->execute([$username, $email, $check_id]);
        if ($stmt_check->fetch()) {
            $errors[] = 'Username atau Email sudah digunakan oleh akun lain.';
        }
    }


    if (empty($errors)) {
        if ($mode === 'add') {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO admins (username, email, password, role) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $email, $hashed_password, $role]);
        } else {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $sql = "UPDATE admins SET username = ?, email = ?, password = ?, role = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$username, $email, $hashed_password, $role, $id]);
            } else {
                // Jangan update password jika kosong
                $sql = "UPDATE admins SET username = ?, email = ?, role = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$username, $email, $role, $id]);
            }
        }
        header('Location: admin_users.php');
        exit();
    }
}


$page_title = $mode === 'add' ? 'Tambah Admin Baru' : 'Edit Admin';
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
            <a href="admin_users.php" class="back-button">
                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Daftar Admin
            </a>
            <h1><?php echo $page_title; ?></h1>
        </div>
        
        <?php if (!empty($errors)): ?>
            <div class="error-box">
                <h4>Error:</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="form-layout" action="admin_users_form.php<?php echo $mode === 'edit' ? '?id=' . $user['id'] : ''; ?>" method="POST">
            <div class="form-main-column">
                <div class="card">
                    <div class="card-header">
                        <h3>Detail Akun</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" class="form-control">
                            <?php if ($mode === 'edit'): ?>
                                <small>Kosongkan jika tidak ingin mengubah password.</small>
                            <?php endif; ?>
                        </div>
                         <div class="form-group">
                            <label for="role">Peran (Role)</label>
                            <select id="role" name="role" class="form-control" <?php echo ($mode === 'edit' && $user['id'] === $_SESSION['user_id']) ? 'disabled' : ''; ?>>
                                <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="master_admin" <?php echo ($user['role'] === 'master_admin') ? 'selected' : ''; ?>>Master Admin</option>
                            </select>
                             <?php if ($mode === 'edit' && $user['id'] === $_SESSION['user_id']): ?>
                                 <input type="hidden" name="role" value="master_admin" />
                             <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
             <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="admin_users.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>

<?php
include 'templates/footer.php';
?>

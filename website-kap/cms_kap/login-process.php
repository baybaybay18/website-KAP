<?php
require_once 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header('Location: index.php?error=1');
        exit();
    }

    $pdo = get_pdo_connection();

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Password cocok, buat sesi
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        
        // Arahkan ke dashboard
        header('Location: admin_dashboard.php');
        exit();
    } else {
        // Password atau username salah
        header('Location: index.php?error=1');
        exit();
    }
} else {
    // Jika diakses langsung, kembalikan ke halaman login
    header('Location: index.php');
    exit();
}
?>

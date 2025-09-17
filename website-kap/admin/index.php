 <?php
session_start();
if (isset($_SESSION['is_loggedin']) && $_SESSION['is_loggedin'] === true) {
    header('Location: dashboard.php');
    exit;
}

// --- GANTI USERNAME DAN PASSWORD DI SINI ---
$username = 'admin';
$password = 'kapkarsam2025'; // Ganti dengan password yang kuat
// -----------------------------------------

$error_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        if ($_POST['username'] === $username && password_verify($_POST['password'], password_hash($password, PASSWORD_DEFAULT))) {
            $_SESSION['is_loggedin'] = true;
            header('Location: dashboard.php');
            exit;
        } else {
            $error_message = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center h-screen p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-xl p-8">
        <h1 class="text-3xl font-bold text-center text-slate-800 mb-2">CMS Login</h1>
        <p class="text-center text-slate-500 mb-6">KAP DR. KARSAM CPA & PARTNER</p>
        <?php if ($error_message): ?>
            <p class="bg-red-100 text-red-700 p-3 rounded-lg text-center mb-4"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <form action="index.php" method="POST">
            <div class="mb-4">
                <label for="username" class="block text-slate-700 font-semibold mb-2">Username</label>
                <input id="username" name="username" type="text" required class="w-full p-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-slate-700 font-semibold mb-2">Password</label>
                <input id="password" name="password" type="password" required class="w-full p-3 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition-colors">Masuk</button>
        </form>
    </div>
</body>
</html>
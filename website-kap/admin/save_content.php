 <?php
session_start();
if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
    header('HTTP/1.1 403 Forbidden');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content_file = '../data/content.json';
    $existing_data = json_decode(file_get_contents($content_file), true) ?: [];

    // Data baru dengan struktur yang lebih kompleks
    $new_data = [
        'site_settings' => $_POST['site_settings'] ?? [],
        'navigation'    => array_values($_POST['navigation'] ?? []),
        'hero'          => $_POST['hero'] ?? [],
        'services'      => array_values($_POST['services'] ?? []),
        'industries'    => array_values($_POST['industries'] ?? []),
        'about'         => $_POST['about'] ?? [],
        'team'          => array_values($_POST['team'] ?? []),
        'clients'       => array_values($_POST['clients'] ?? []),
        'contact'       => $_POST['contact'] ?? [],
    ];
    
    $final_data = array_replace_recursive($existing_data, $new_data);

    if (file_put_contents($content_file, json_encode($final_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))) {
        header('Location: dashboard.php?success=1#' . ($_POST['active_tab'] ?? 'umum'));
    } else {
        die('Gagal menyimpan file. Periksa izin folder /data.');
    }
} else {
    header('Location: dashboard.php');
}
exit;
?>

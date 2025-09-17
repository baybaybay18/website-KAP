 <?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
    echo json_encode(['success' => false, 'error' => 'Akses ditolak. Silakan login terlebih dahulu.']);
    exit;
}

$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if (isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $error = $file['error'];
    
    if ($error !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'error' => 'Gagal mengunggah file. Kode error: ' . $error]);
        exit;
    }

    $file_name = $file['name'];
    $file_tmp = $file['tmp_name'];
    $file_size = $file['size'];
    $file_ext_arr = explode('.', $file_name);
    $file_ext = strtolower(end($file_ext_arr));
    
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($file_ext, $allowed_ext)) {
        echo json_encode(['success' => false, 'error' => 'Format file tidak diizinkan. Hanya (JPG, PNG, GIF, WEBP).']);
        exit;
    }

    if ($file_size > 2097152) { // 2MB
        echo json_encode(['success' => false, 'error' => 'Ukuran file maksimal adalah 2MB.']);
        exit;
    }
    
    // Buat nama file unik untuk menghindari tumpang tindih
    $new_file_name = uniqid('', true) . '.' . $file_ext;
    $destination = $upload_dir . $new_file_name;
    
    if (move_uploaded_file($file_tmp, $destination)) {
        echo json_encode(['success' => true, 'url' => 'uploads/' . $new_file_name]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Gagal memindahkan file yang diunggah.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Tidak ada file yang diunggah.']);
}
?>
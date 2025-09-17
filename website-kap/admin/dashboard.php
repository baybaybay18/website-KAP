 <?php
session_start();
if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
    header('Location: index.php');
    exit;
}
$content_file = '../data/content.json';
if (!file_exists($content_file)) {
    die("File content.json tidak ditemukan! Harap buat file tersebut di dalam folder 'data'.");
}
$data = json_decode(file_get_contents($content_file), true);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><title>Dashboard CMS - KAP DR. KARSAM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 4px D15px rgba(0,0,0,0.08); margin-bottom: 2rem; }
        .card h2 { font-size: 1.5rem; font-weight: 700; color: #00224D; border-bottom: 2px solid #f0f0f0; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        label { display: block; font-weight: 600; color: #333; margin-bottom: 0.5rem; }
        input[type='text'], input[type='file'], textarea { width: 100%; padding: 0.75rem 1rem; border: 1px solid #ddd; border-radius: 8px; transition: all 0.3s; }
        input[type='text']:focus, textarea:focus { outline: none; border-color: #0056b3; box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.2); }
        textarea { min-height: 120px; resize: vertical; }
        .btn-primary { background-color: #0056b3; color: white; font-weight: 700; padding: 0.8rem 2rem; border-radius: 8px; transition: background-color 0.3s; cursor: pointer; }
        .btn-primary:hover { background-color: #003d7e; }
        .repeater-item { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 1.5rem; margin-bottom: 1rem; }
        .btn-delete, .btn-add { font-weight: 600; border-radius: 8px; padding: 0.5rem 1rem; transition: background-color 0.3s, color 0.3s; border: none; cursor: pointer; }
        .btn-delete { background-color: #fee2e2; color: #b91c1c; float: right; }
        .btn-delete:hover { background-color: #ef4444; color: white; }
        .btn-add { background-color: #d1fae5; color: #065f46; margin-top: 1rem; display: inline-block; }
        .btn-add:hover { background-color: #10b981; color: white; }
        #image-gallery .image-item { border: 1px solid #ddd; border-radius: 8px; padding: 0.5rem; text-align: center; }
        #image-gallery img { max-height: 100px; max-width: 100%; margin: 0 auto 0.5rem auto; border-radius: 4px; }
        .copy-url-btn { background-color: #e0e7ff; color: #3730a3; font-size: 0.8rem; padding: 0.25rem 0.5rem; border-radius: 6px; cursor: pointer; }
        .copy-url-btn:hover { background-color: #4338ca; color: white; }
    </style>
</head>
<body class="bg-slate-100">
    <div class="container mx-auto p-4 md:p-8">
        <div class="flex flex-wrap justify-between items-center mb-8">
            <h1 class="text-4xl font-bold text-slate-800">Dashboard CMS</h1>
            <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg mt-4 md:mt-0">Logout</a>
        </div>
        
        <div id="toast" class="hidden fixed top-5 right-5 bg-green-500 text-white py-2 px-4 rounded-lg shadow-lg"></div>

        <!-- GALERI GAMBAR -->
        <div class="card">
            <h2><i class="fas fa-images mr-2"></i>Galeri Gambar</h2>
            <div class="mb-4 p-4 border border-dashed rounded-lg">
                <label for="image_upload">Unggah Gambar Baru</label>
                <input type="file" id="image_upload" name="image_upload" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"/>
                <button type="button" id="upload-btn" class="btn-primary mt-4">Unggah</button>
            </div>
            <div id="image-gallery" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                <!-- Gambar akan dimuat di sini oleh JavaScript -->
            </div>
        </div>

        <form action="save_content.php" method="POST">
            <!-- PENGATURAN SEO -->
            <div class="card">
                <h2><i class="fas fa-search mr-2"></i>Pengaturan SEO & Meta</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div><label for="meta_title">Judul Website</label><input type="text" id="meta_title" name="meta[title]" value="<?php echo htmlspecialchars($data['meta']['title'] ?? ''); ?>"></div>
                    <div><label for="meta_keywords">Kata Kunci (pisahkan koma)</label><input type="text" id="meta_keywords" name="meta[keywords]" value="<?php echo htmlspecialchars($data['meta']['keywords'] ?? ''); ?>"></div>
                </div>
                <div class="mt-6"><label for="meta_description">Deskripsi Website</label><textarea id="meta_description" name="meta[description]"><?php echo htmlspecialchars($data['meta']['description'] ?? ''); ?></textarea></div>
            </div>

            <!-- BAGIAN HERO -->
            <div class="card">
                <h2><i class="fas fa-star mr-2"></i>Bagian Hero (Tampilan Awal)</h2>
                <div class="grid gap-6">
                    <div><label for="hero_title">Judul Utama</label><input type="text" id="hero_title" name="hero[title]" value="<?php echo htmlspecialchars($data['hero']['title'] ?? ''); ?>"></div>
                    <div><label for="hero_description">Deskripsi</label><textarea id="hero_description" name="hero[description]"><?php echo htmlspecialchars($data['hero']['description'] ?? ''); ?></textarea></div>
                    <div><label for="hero_button_text">Teks Tombol</label><input type="text" id="hero_button_text" name="hero[button_text]" value="<?php echo htmlspecialchars($data['hero']['button_text'] ?? ''); ?>"></div>
                </div>
            </div>

            <!-- BAGIAN LAYANAN -->
            <div class="card"><h2><i class="fas fa-concierge-bell mr-2"></i>Layanan Profesional</h2><div id="services-list"></div><button type="button" class="btn-add" onclick="addRepeaterItem('services')"><i class="fas fa-plus mr-2"></i>Tambah Layanan</button></div>
            
            <!-- BAGIAN INDUSTRI -->
            <div class="card"><h2><i class="fas fa-industry mr-2"></i>Industri yang Dilayani</h2><div id="industries-list"></div><button type="button" class="btn-add" onclick="addRepeaterItem('industries')"><i class="fas fa-plus mr-2"></i>Tambah Industri</button></div>

            <!-- TENTANG KAMI -->
            <div class="card">
                <h2><i class="fas fa-info-circle mr-2"></i>Tentang Kami</h2>
                <div class="grid gap-6">
                    <input type="hidden" name="about[title]" value="<?php echo htmlspecialchars($data['about']['title'] ?? ''); ?>">
                    <div><label for="about_lead">Kalimat Pembuka (Lead)</label><input type="text" id="about_lead" name="about[lead]" value="<?php echo htmlspecialchars($data['about']['lead'] ?? ''); ?>"></div>
                    <div><label for="about_paragraph">Paragraf Utama (HTML didukung)</label><textarea id="about_paragraph" name="about[paragraph]"><?php echo htmlspecialchars($data['about']['paragraph'] ?? ''); ?></textarea></div>
                </div>
            </div>

            <!-- TIM KAMI -->
            <div class="card"><h2><i class="fas fa-users mr-2"></i>Tim Profesional</h2><div id="team-list"></div><button type="button" class="btn-add" onclick="addRepeaterItem('team')"><i class="fas fa-plus mr-2"></i>Tambah Anggota Tim</button></div>

            <!-- KLIEN/TESTIMONI -->
            <div class="card"><h2><i class="fas fa-handshake mr-2"></i>Klien & Testimoni</h2><div id="clients-list"></div><button type="button" class="btn-add" onclick="addRepeaterItem('clients')"><i class="fas fa-plus mr-2"></i>Tambah Klien</button></div>

             <!-- KONTAK -->
            <div class="card">
                <h2><i class="fas fa-phone-alt mr-2"></i>Informasi Kontak</h2>
                <div class="grid md:grid-cols-2 gap-6">
                    <div><label for="contact_address">Alamat</label><input type="text" id="contact_address" name="contact[address]" value="<?php echo htmlspecialchars($data['contact']['address'] ?? ''); ?>"></div>
                    <div><label for="contact_email">Email</label><input type="text" id="contact_email" name="contact[email]" value="<?php echo htmlspecialchars($data['contact']['email'] ?? ''); ?>"></div>
                    <div><label for="contact_phone">Telepon</label><input type="text" id="contact_phone" name="contact[phone]" value="<?php echo htmlspecialchars($data['contact']['phone'] ?? ''); ?>"></div>
                    <div><label for="contact_whatsapp">Nomor WhatsApp (tanpa +)</label><input type="text" id="contact_whatsapp" name="contact[whatsapp]" value="<?php echo htmlspecialchars($data['contact']['whatsapp'] ?? ''); ?>"></div>
                    <div class="md:col-span-2"><label for="contact_instagram">Link Instagram</label><input type="text" id="contact_instagram" name="contact[instagram]" value="<?php echo htmlspecialchars($data['contact']['instagram'] ?? ''); ?>"></div>
                </div>
            </div>

            <button type="submit" class="w-full btn-primary text-xl mt-4">Simpan Semua Perubahan</button>
        </form>
    </div>

    <script>
        const initialData = <?php echo json_encode($data); ?>;
        
        // Fungsi untuk menampilkan notifikasi singkat (toast)
        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }

        // Fungsi untuk menyalin URL ke clipboard
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                showToast('URL berhasil disalin!');
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
                showToast('Gagal menyalin URL.');
            });
        }
        
        // Fungsi memuat gambar ke galeri
        async function loadGallery() {
            try {
                const response = await fetch('get_images.php');
                const images = await response.json();
                const gallery = document.getElementById('image-gallery');
                gallery.innerHTML = '';
                const siteUrl = window.location.origin + window.location.pathname.replace('admin/dashboard.php', '');

                images.forEach(imageUrl => {
                    const fullUrl = siteUrl + imageUrl;
                    gallery.innerHTML += `
                        <div class="image-item">
                            <img src="${'../' + imageUrl}" alt="Gambar Galeri">
                            <button type="button" class="copy-url-btn" onclick="copyToClipboard('${fullUrl}')">Salin URL</button>
                        </div>`;
                });
            } catch (error) {
                console.error('Gagal memuat galeri:', error);
            }
        }

        // Fungsi menangani upload gambar
        document.getElementById('upload-btn').addEventListener('click', async () => {
            const fileInput = document.getElementById('image_upload');
            if (fileInput.files.length === 0) {
                alert('Pilih file untuk diunggah!');
                return;
            }
            const formData = new FormData();
            formData.append('image', fileInput.files[0]);

            try {
                const response = await fetch('upload.php', { method: 'POST', body: formData });
                const result = await response.json();

                if (result.success) {
                    showToast('Gambar berhasil diunggah!');
                    fileInput.value = ''; // Reset input file
                    loadGallery(); // Muat ulang galeri
                } else {
                    alert('Gagal mengunggah: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengunggah.');
            }
        });
        
        function createRepeaterFields(type, item, index) {
            let fields = '';
            switch (type) {
                case 'services':
                case 'industries':
                    fields = `
                        <input type="text" name="${type}[${index}][title]" value="${item.title || ''}" placeholder="Judul" class="font-bold mb-2">
                        <input type="text" name="${type}[${index}][icon]" value="${item.icon || ''}" placeholder="Ikon FontAwesome (e.g., fas fa-stamp)" class="mb-2">
                        <textarea name="${type}[${index}][description]" placeholder="Deskripsi">${item.description || ''}</textarea>`;
                    break;
                case 'team':
                case 'clients':
                    const imageUrlLabel = type === 'team' ? 'URL Gambar (300x300)' : 'URL Logo (60x60)';
                    const imageUrlPlaceholder = type === 'team' ? 'https://.../foto-tim.jpg' : 'https://.../logo-klien.png';
                     fields = `
                        <input type="text" name="${type}[${index}][name]" value="${item.name || ''}" placeholder="Nama Lengkap" class="font-bold mb-2">
                        ${type === 'clients' ? `<input type="text" name="${type}[${index}][title]" value="${item.title || ''}" placeholder="Jabatan/Titel" class="mb-2">` : ''}
                        ${type === 'team' ? `<input type="text" name="${type}[${index}][position]" value="${item.position || ''}" placeholder="Jabatan" class="mb-2">` : ''}
                        <label class="text-sm font-medium">${imageUrlLabel}</label>
                        <input type="text" name="${type}[${index}][image_url]" value="${item.image_url || ''}" placeholder="${imageUrlPlaceholder}">
                        ${type === 'clients' ? `<textarea name="${type}[${index}][quote]" placeholder="Kutipan Testimoni">${item.quote || ''}</textarea>` : ''}
                        `;
                    break;
            }
            return `<div class="repeater-item grid gap-2">${fields}<button type="button" class="btn-delete" onclick="this.parentElement.remove()">Hapus</button></div>`;
        }
        function renderRepeater(type) {
            const container = document.getElementById(`${type}-list`);
            container.innerHTML = '';
            if (initialData[type] && Array.isArray(initialData[type])) {
                initialData[type].forEach((item, index) => { container.innerHTML += createRepeaterFields(type, item, index); });
            }
        }
        function addRepeaterItem(type) {
            const container = document.getElementById(`${type}-list`);
            const newIndex = container.children.length;
            container.insertAdjacentHTML('beforeend', createRepeaterFields(type, {}, newIndex));
        }

        document.addEventListener('DOMContentLoaded', () => {
            loadGallery();
            renderRepeater('services');
            renderRepeater('industries');
            renderRepeater('team');
            renderRepeater('clients');
        });
    </script>
</body>
</html>

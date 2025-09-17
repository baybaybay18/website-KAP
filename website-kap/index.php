 <?php
// --- FUNGSI: Menampilkan website utama kepada pengunjung ---

// 1. Membaca data konten dari file JSON
$content_file = __DIR__ . '/data/content.json';
if (!file_exists($content_file)) {
    die("Sistem belum siap. Silakan login ke panel admin untuk membuat file konten.");
}
$data = json_decode(file_get_contents($content_file), true);
if ($data === null) {
    die("Terjadi kesalahan saat membaca data konten. Pastikan format JSON benar.");
}

// 2. Memisahkan data agar mudah digunakan
$meta       = $data['meta'] ?? [];
$hero       = $data['hero'] ?? [];
$services   = $data['services'] ?? [];
$industries = $data['industries'] ?? [];
$about      = $data['about'] ?? [];
$team       = $data['team'] ?? [];
$clients    = $data['clients'] ?? [];
$contact    = $data['contact'] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo htmlspecialchars($meta['title'] ?? 'KAP DR. KARSAM CPA & PARTNER'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta['description'] ?? 'KAP terpercaya di Bandung.'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($meta['keywords'] ?? 'kantor akuntan publik, jasa audit'); ?>">
    <meta name="author" content="KAP DR. KARSAM CPA & PARTNER">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root { --primary-color: #0056b3; --secondary-color: #003d7e; --accent-color: #4dabf7; --dark-blue: #00224D; --light-gray: #f9fafb; --text-color: #333; --text-light: #666; --white: #fff; --border-radius: 12px; --shadow-sm: 0 4px 15px rgba(0, 0, 0, 0.06); --shadow-md: 0 8px 25px rgba(0, 0, 0, 0.1); }
        html { scroll-behavior: smooth; }
        body { margin: 0; font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; line-height: 1.7; color: var(--text-color); background-color: var(--white); -webkit-font-smoothing: antialiased; }
        .container { width: 90%; max-width: 1140px; margin: 0 auto; padding: 0 15px; }
        h1, h2, h3, h4 { font-weight: 700; }
        h1 { font-size: 3.5rem; line-height: 1.2; } h2 { font-size: 2.5rem; text-align: center; margin-bottom: 3rem; }
        section { padding: 5rem 0; overflow-x: hidden; }
        a { text-decoration: none; color: var(--primary-color); transition: color 0.3s; }
        a:hover { color: var(--accent-color); }
        * { box-sizing: border-box; }
        .hidden { display: none !important; }
        .navbar { background-color: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 1rem 0; position: sticky; top: 0; z-index: 1000; transition: background-color 0.3s; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; }
        .logo-text { font-weight: 700; font-size: 1.2rem; color: var(--dark-blue); text-decoration: none; letter-spacing: 0.5px; }
        .main-nav ul { margin: 0; padding: 0; list-style: none; display: flex; align-items: center; }
        .main-nav ul li { position: relative; margin: 0 1.5rem; }
        .main-nav ul li a { color: var(--dark-blue); font-weight: 500; padding: 10px 5px; display: flex; align-items: center; gap: 6px; transition: color 0.3s; cursor: pointer; user-select: none; letter-spacing: 0.5px; }
        .main-nav ul li a:hover { color: var(--primary-color); }
        .main-nav ul li a .fa-chevron-down { font-size: 0.7em; transition: transform 0.3s; }
        .main-nav ul li a.open .fa-chevron-down { transform: rotate(180deg); }
        .submenu { display: none; position: absolute; top: calc(100% + 15px); left: 50%; transform: translateX(-50%) translateY(10px); background-color: var(--white); box-shadow: var(--shadow-md); border-radius: var(--border-radius); list-style: none; margin: 0; padding: 10px 0; width: 280px; z-index: 1001; opacity: 0; visibility: hidden; transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s ease; }
        .submenu.open { display: block; opacity: 1; visibility: visible; transform: translateX(-50%) translateY(0); }
        .submenu li a { padding: 12px 20px; font-weight: 500; display: block; color: var(--text-color); }
        .submenu li a:hover { background-color: var(--light-gray); color: var(--primary-color); }
        .menu-toggle { display: none; width: 28px; height: 22px; border: 2px solid var(--dark-blue); border-radius: 3px; background: transparent; cursor: pointer; padding: 0; }
        .hero { background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-color) 100%); color: var(--white); padding: 7rem 0; text-align: center; position: relative; overflow: hidden; }
        .hero-content { max-width: 800px; margin: 0 auto; }
        .hero h1 { font-weight: 700; }
        .hero p { font-size: 1.2rem; margin-bottom: 2.5rem; opacity: 0.9; font-weight: 400; text-align: justify; }
        .cta-button { background: var(--white); color: var(--primary-color); padding: 1rem 2.5rem; font-weight: 700; border-radius: 50px; transition: all 0.3s; box-shadow: 0 4px 15px rgba(0, 86, 179, 0.3); display: inline-block; }
        .cta-button:hover { background-color: var(--accent-color); color: var(--white); transform: translateY(-3px); box-shadow: 0 8px 20px rgba(77, 171, 247, 0.4); }
        .hero-bg-shape { position: absolute; content: ''; width: 500px; height: 500px; background: rgba(255, 255, 255, 0.05); border-radius: 50%; bottom: -250px; right: -150px; pointer-events: none; }
        .services, .industries { background-color: var(--light-gray); }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .feature-card { background: var(--white); padding: 2.5rem 2rem; border-radius: var(--border-radius); box-shadow: var(--shadow-sm); text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #eee; display: flex; flex-direction: column; }
        .feature-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-md); }
        .feature-card .icon-wrapper { width: 70px; height: 70px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, var(--primary-color), var(--accent-color)); color: var(--white); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 2rem; }
        .feature-card h3 { margin: 0 0 0.5rem 0; font-size: 1.25rem; min-height: 3.2em; display: flex; align-items: center; justify-content: center; }
        .feature-card p { color: var(--text-light); text-align: justify; flex-grow: 1; }
        .slider-wrapper { position: relative; max-width: 1100px; margin: 0 auto; }
        .slider-container { overflow: hidden; }
        .slider-content { display: flex; gap: 2%; transition: transform 0.5s ease-in-out; }
        .service-slider .feature-card { flex: 0 0 32%; }
        .testimonial-slider .testimonial-card { flex: 0 0 49%; }
        .about-container { display: flex; align-items: center; gap: 4rem; }
        .about-image { flex: 1; }
        .image-placeholder { width: 100%; padding-top: 100%; position: relative; background-color: var(--primary-color); border-radius: var(--border-radius); box-shadow: var(--shadow-md); display: flex; justify-content: center; align-items: center; color: var(--white); font-size: 1.5rem; font-weight: 600; text-align: center; }
        .image-placeholder span { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); padding: 1rem; }
        .about-text { flex: 1; text-align: left; }
        .about-text h2 { text-align: left; margin-bottom: 1.5rem; }
        .about-text .lead { font-size: 1.1rem; color: var(--text-light); }
        .about-text p { text-align: justify; }
        .team-section { background-color: var(--white); }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; }
        .team-card { background: var(--white); border-radius: var(--border-radius); box-shadow: var(--shadow-sm); text-align: center; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; display: flex; flex-direction: column; }
        .team-card:hover { transform: translateY(-10px); box-shadow: var(--shadow-md); }
        .team-image { height: 280px; }
        .team-image img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
        .team-info { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; }
        .team-info h3 { margin: 0 0 0.25rem 0; font-size: 1.2rem; min-height: 5rem; display: flex; align-items: center; justify-content: center; }
        .team-info p { margin: 0 0 1rem 0; color: var(--primary-color); font-weight: 600; min-height: 2rem; }
        .team-socials { display: flex; justify-content: center; gap: 1rem; margin-top: auto; }
        .team-socials a { width: 40px; height: 40px; display: flex; justify-content: center; align-items: center; background-color: var(--light-gray); color: var(--text-light); border-radius: 50%; font-size: 1rem; transition: background-color 0.3s, color 0.3s; }
        .team-socials a:hover { background-color: var(--primary-color); color: var(--white); }
        .testimonials { background-color: var(--light-gray); }
        .testimonial-card { background: var(--white); padding: 2.5rem; border-radius: var(--border-radius); border: 1px solid #eee; display: flex; flex-direction: column; }
        .testimonial-card .quote-icon { font-size: 2rem; color: var(--accent-color); margin-bottom: 1rem; }
        .testimonial-card blockquote { font-style: italic; color: var(--text-light); margin: 0 0 1.5rem 0; padding: 0; font-size: 1.05rem; border: none; text-align: justify; flex-grow: 1; }
        .testimonial-author { display: flex; align-items: center; gap: 15px; }
        .testimonial-author img { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; }
        .author-info h4 { margin: 0 0 5px 0; font-size: 1rem; min-height: 3.5rem; display: flex; align-items: center; }
        .author-info p { margin: 0; font-size: 0.9rem; color: #777; }
        .slider-btn { position: absolute; top: 50%; transform: translateY(-50%); width: 50px; height: 50px; background-color: rgba(255, 255, 255, 0.9); border: 1px solid #eee; border-radius: 50%; font-size: 1.2rem; color: var(--primary-color); cursor: pointer; box-shadow: var(--shadow-sm); z-index: 10; transition: all 0.3s; display:flex; justify-content:center; align-items:center; }
        .slider-btn:hover { background-color: var(--primary-color); color: var(--white); }
        .slider-btn:disabled { opacity: 0.4; cursor: not-allowed; }
        .prev-btn { left: -25px; } .next-btn { right: -25px; }
        .contact-section { background-color: var(--white); }
        .contact-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .contact-card { background-color: var(--light-gray); padding: 2.5rem; border-radius: var(--border-radius); text-align: center; }
        .contact-card i { font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem; }
        .contact-card h3 { margin-bottom: 0.5rem; }
        .contact-card p { color: var(--text-light); }
        .location-map { padding: 0; }
        .map-container { border-radius: 0; overflow: hidden; }
        .animate-on-scroll { opacity: 0; transition: opacity 0.8s ease-out, transform 0.8s ease-out; }
        .animate-on-scroll.fade-up { transform: translateY(40px); }
        .animate-on-scroll.fade-left { transform: translateX(40px); }
        .animate-on-scroll.fade-right { transform: translateX(-40px); }
        .animate-on-scroll.is-visible { opacity: 1; transform: translate(0, 0); }
        .site-footer { background-color: var(--dark-blue); color: #ccc; padding-top: 4rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 3rem; margin-bottom: 3rem; }
        .footer-about p { margin-bottom: 1.5rem; max-width: 350px; }
        .footer-socials { display: flex; gap: 10px; }
        .social-icon { display: flex; justify-content: center; align-items: center; width: 40px; height: 40px; background-color: rgba(255, 255, 255, 0.1); color: var(--white); border: none; border-radius: 50%; font-size: 1.1rem; cursor: pointer; transition: all 0.3s; }
        .social-icon:hover { background-color: var(--primary-color); transform: scale(1.1); }
        .footer-links h4, .footer-contact h4 { font-size: 1.2rem; color: var(--white); margin-bottom: 1.5rem; }
        .footer-links ul { list-style: none; padding: 0; }
        .footer-links ul li { margin-bottom: 0.8rem; }
        .footer-links ul li a { color: #ccc; }
        .footer-links ul li a:hover { color: var(--white); padding-left: 5px; }
        .footer-contact p { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 0.8rem; }
        .footer-contact p i { color: var(--accent-color); margin-top:5px; }
        .footer-bottom { border-top: 1px solid rgba(255, 255, 255, 0.1); text-align: center; padding: 1.5rem 0; }
        .footer-bottom p { margin: 0; font-size: 0.9rem; }
        .back-to-top-btn { position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px; background: var(--primary-color); color: var(--white); border: none; border-radius: 50%; font-size: 1.5rem; cursor: pointer; display: flex; justify-content: center; align-items: center; box-shadow: var(--shadow-md); z-index: 1000; opacity: 0; visibility: hidden; transform: translateY(20px); transition: opacity 0.3s, visibility 0.3s, transform 0.3s; }
        .back-to-top-btn.visible { opacity: 1; visibility: visible; transform: translateY(0); }
        .back-to-top-btn:hover { background-color: var(--accent-color); }
        .whatsapp-float-button { position: fixed; bottom: 20px; left: 20px; width: 60px; height: 60px; background-color: #25D366; color: var(--white); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 2rem; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); z-index: 1000; transition: transform 0.3s, box-shadow 0.3s; animation: pulse 2s infinite; }
        .whatsapp-float-button:hover { transform: scale(1.1); box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4); animation: none; }
        @keyframes pulse { 0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); } 70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(37, 211, 102, 0); } 100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); } }
        @media (max-width: 992px) {
            h1 { font-size: 2.5rem; } h2 { font-size: 2rem; }
            .menu-toggle { display: block; }
            .main-nav { display: none; position: absolute; top: 100%; left: 0; width: 100%; background-color: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
            .main-nav.active { display: block; }
            .main-nav ul { flex-direction: column; align-items: flex-start; padding: 10px 0; }
            .main-nav ul li { width: 100%; margin: 0; }
            .main-nav ul li a { padding: 15px 20px; width: 100%; justify-content: space-between; border-bottom: 1px solid #f0f0f0; }
            .submenu { position: static; display: none; width: 100%; box-shadow: none; transform: none; padding: 0 0 0 20px; background-color: #f8f9fa; opacity: 1; visibility: visible; border-bottom: 1px solid #f0f0f0; }
            .submenu.open { display: block; }
            .about-container { flex-direction: column; }
            .service-slider .feature-card { flex: 0 0 80%; }
            .testimonial-card { flex: 0 0 100%; }
            .prev-btn { left: 10px; } .next-btn { right: 10px; }
            .footer-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 576px) { .service-slider .feature-card { flex: 0 0 100%; } }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container">
            <a href="index.php" class="logo-text">KAP DR. KARSAM CPA</a>
            <h2 href "index.php" class="logo-text">izin</h2>
            <button class="menu-toggle" aria-label="Buka menu"></button>
            <nav class="main-nav">
                <ul>
                    <li class="has-dropdown"><a href="#layanan">Layanan <i class="fas fa-chevron-down"></i></a>
                        <ul class="submenu">
                            <?php foreach ($services as $service): ?><li><a href="#layanan"><?php echo htmlspecialchars($service['title']); ?></a></li><?php endforeach; ?>
                        </ul>
                    </li>
                    <li><a href="#industri">Industri</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="#tim">Tim Kami</a></li>
                    <li><a href="#testimoni">Klien</a></li>
                    <li><a href="#kontak-info">Kontak</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <section class="hero">
            <div class="hero-content container">
                <h1 class="animate-on-scroll fade-up"><?php echo htmlspecialchars($hero['title'] ?? 'Judul Hero'); ?></h1>
                <p class="animate-on-scroll fade-up" data-delay="100"><?php echo htmlspecialchars($hero['description'] ?? 'Deskripsi hero.'); ?></p>
                <a href="#kontak-info" class="cta-button animate-on-scroll fade-up" data-delay="200"><?php echo htmlspecialchars($hero['button_text'] ?? 'Tombol Aksi'); ?></a>
            </div>
            <div class="hero-bg-shape"></div>
        </section>
        <section id="layanan" class="services">
            <div class="container">
                <h2 class="animate-on-scroll fade-up">Layanan Profesional Kami</h2>
                <div class="slider-wrapper service-slider-wrapper animate-on-scroll fade-up" data-delay="100">
                    <div class="slider-container">
                        <div class="slider-content service-slider">
                            <?php foreach ($services as $service): ?>
                                <div class="feature-card">
                                    <div class="icon-wrapper"><i class="<?php echo htmlspecialchars($service['icon']); ?>"></i></div>
                                    <h3><?php echo htmlspecialchars($service['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <button class="slider-btn prev-btn" aria-label="Geser ke kiri"><i class="fas fa-chevron-left"></i></button>
                    <button class="slider-btn next-btn" aria-label="Geser ke kanan"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>
        <section id="industri" class="industries">
            <div class="container">
                <h2 class="animate-on-scroll fade-up">Melayani Berbagai Industri</h2>
                <div class="feature-grid">
                    <?php foreach ($industries as $index => $industry): ?>
                        <div class="feature-card animate-on-scroll fade-up" data-delay="<?php echo ($index + 1) * 100; ?>">
                            <div class="icon-wrapper"><i class="<?php echo htmlspecialchars($industry['icon']); ?>"></i></div>
                            <h3><?php echo htmlspecialchars($industry['title']); ?></h3>
                            <p><?php echo htmlspecialchars($industry['description']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section id="tentang" class="about">
            <div class="container about-container">
                <div class="about-image animate-on-scroll fade-right"><div class="image-placeholder"><span>KAP DR. KARSAM CPA</span></div></div>
                <div class="about-text animate-on-scroll fade-left">
                    <h2><?php echo htmlspecialchars($about['title'] ?? 'Tentang Kami'); ?></h2>
                    <p class="lead"><?php echo htmlspecialchars($about['lead'] ?? ''); ?></p>
                    <p><?php echo $about['paragraph'] ?? ''; ?></p>
                </div>
            </div>
        </section>
        <section id="tim" class="team-section">
            <div class="container">
                <h2 class="animate-on-scroll fade-up">Tim Profesional Kami</h2>
                <div class="team-grid">
                    <?php foreach ($team as $index => $member): ?>
                        <div class="team-card animate-on-scroll fade-up" data-delay="<?php echo ($index + 1) * 100; ?>">
                            <div class="team-image"><img src="<?php echo htmlspecialchars($member['image_url']); ?>" alt="Foto <?php echo htmlspecialchars($member['name']); ?>"></div>
                            <div class="team-info">
                                <h3><?php echo htmlspecialchars($member['name']); ?></h3>
                                <p><?php echo htmlspecialchars($member['position']); ?></p>
                                <div class="team-socials">
                                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="mailto:<?php echo htmlspecialchars($contact['email'] ?? ''); ?>" aria-label="Email"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <section id="testimoni" class="testimonials">
            <div class="container">
                <h2 class="animate-on-scroll fade-up">Dipercaya oleh Berbagai Klien</h2>
                <div class="slider-wrapper testimonial-slider-wrapper animate-on-scroll fade-up" data-delay="100">
                    <div class="slider-container">
                        <div class="slider-content testimonial-slider">
                            <?php foreach ($clients as $client): ?>
                                <div class="testimonial-card">
                                    <i class="fas fa-quote-left quote-icon"></i>
                                    <blockquote><?php echo htmlspecialchars($client['quote']); ?></blockquote>
                                    <div class="testimonial-author">
                                        <img src="<?php echo htmlspecialchars($client['image_url']); ?>" alt="Logo <?php echo htmlspecialchars($client['name']); ?>">
                                        <div class="author-info"><h4><?php echo htmlspecialchars($client['name']); ?></h4><p><?php echo htmlspecialchars($client['title']); ?></p></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <button class="slider-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
                    <button class="slider-btn next-btn"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </section>
        <section id="kontak-info" class="contact-section">
            <div class="container">
                <h2 class="animate-on-scroll fade-up">Hubungi Kami</h2>
                <div class="contact-grid">
                    <div class="contact-card animate-on-scroll fade-up" data-delay="100"><i class="fas fa-map-marker-alt"></i><h3>Alamat Kantor</h3><p><?php echo htmlspecialchars($contact['address'] ?? ''); ?></p></div>
                    <div class="contact-card animate-on-scroll fade-up" data-delay="200"><i class="fas fa-envelope"></i><h3>Email Resmi</h3><p><a href="mailto:<?php echo htmlspecialchars($contact['email'] ?? ''); ?>"><?php echo htmlspecialchars($contact['email'] ?? ''); ?></a></p></div>
                    <div class="contact-card animate-on-scroll fade-up" data-delay="300"><i class="fas fa-phone"></i><h3>Telepon & WhatsApp</h3><p><a href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp'] ?? ''); ?>" target="_blank"><?php echo htmlspecialchars($contact['phone'] ?? ''); ?></a></p></div>
                </div>
            </div>
        </section>
        <section id="lokasi" class="location-map">
            <div class="map-container animate-on-scroll fade-up">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5954694460144!2d107.67566277499687!3d-6.938883993059886!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68ddc0722731ad%3A0x2859188d2a6a5871!2sJl.%20Fisioterapi%2069%2C%2Cipamokolan%2C%20Kec.%20Rancasari%2C%20Kota%20Bandung%2C%20Jawa%20Barat%2040292!5e0!3m2!1sen!2sid!4v1721721245781!5m2!1sen!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
    </main>
    <footer id="kontak" class="site-footer">
        <div class="container footer-grid">
            <div class="footer-about">
                <a href="index.php" class="logo-text" style="color: var(--white);">KAP DR. KARSAM</a>
                <p style="margin-top: 1rem;">Partner terpercaya Anda dalam jasa akuntansi, perpajakan, dan audit profesional.</p>
                <div class="footer-socials">
                    <a href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp'] ?? ''); ?>" target="_blank" class="social-icon" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="<?php echo htmlspecialchars($contact['instagram'] ?? '#'); ?>" target="_blank" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="mailto:<?php echo htmlspecialchars($contact['email'] ?? ''); ?>" class="social-icon" aria-label="Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            <div class="footer-links"><h4>Navigasi Cepat</h4><ul><li><a href="#layanan">Layanan</a></li><li><a href="#industri">Industri</a></li><li><a href="#tentang">Tentang Kami</a></li><li><a href="#tim">Tim Kami</a></li><li><a href="#testimoni">Klien</a></li></ul></div>
            <div class="footer-contact"><h4>Hubungi Kami</h4><p><i class="fas fa-map-marker-alt"></i> <span><?php echo htmlspecialchars($contact['address'] ?? ''); ?></span></p><p><i class="fas fa-envelope"></i> <span><?php echo htmlspecialchars($contact['email'] ?? ''); ?></span></p><p><i class="fas fa-phone"></i> <span><?php echo htmlspecialchars($contact['phone'] ?? ''); ?></span></p></div>
        </div>
        <div class="footer-bottom"><p>&copy; <?php echo date("Y"); ?> KAP DR. KARSAM CPA & PARTNER. All Rights Reserved.</p></div>
    </footer>
    <button id="back-to-top" class="back-to-top-btn" aria-label="Kembali ke atas"><i class="fas fa-arrow-up"></i></button>
    <a href="https://wa.me/<?php echo htmlspecialchars($contact['whatsapp'] ?? ''); ?>" target="_blank" class="whatsapp-float-button" aria-label="Hubungi kami di WhatsApp"><i class="fab fa-whatsapp"></i></a>
    <script>
        'use strict';
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggle = document.querySelector('.menu-toggle');
            const mainNav = document.querySelector('.main-nav');
            if (menuToggle && mainNav) { menuToggle.addEventListener('click', () => mainNav.classList.toggle('active')); }
            document.querySelectorAll('.has-dropdown > a').forEach(toggle => {
                toggle.addEventListener('click', event => {
                    event.preventDefault();
                    const submenu = toggle.nextElementSibling;
                    const isCurrentlyOpen = submenu.classList.contains('open');
                    document.querySelectorAll('.submenu.open').forEach(openSubmenu => { if (openSubmenu !== submenu) { openSubmenu.classList.remove('open'); openSubmenu.previousElementSibling.classList.remove('open'); } });
                    submenu.classList.toggle('open');
                    toggle.classList.toggle('open');
                });
            });
            document.addEventListener('click', event => { if (!event.target.closest('.has-dropdown')) { document.querySelectorAll('.submenu.open').forEach(submenu => { submenu.classList.remove('open'); submenu.previousElementSibling.classList.remove('open'); }); } });
            const animatedElements = document.querySelectorAll('.animate-on-scroll');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const delay = parseInt(entry.target.dataset.delay) || 0;
                        setTimeout(() => { entry.target.classList.add('is-visible'); }, delay);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            animatedElements.forEach(element => { observer.observe(element); });
            const backToTopButton = document.getElementById('back-to-top');
            if (backToTopButton) {
                window.addEventListener('scroll', () => { backToTopButton.classList.toggle('visible', window.scrollY > 300); });
                backToTopButton.addEventListener('click', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); });
            }
            function initializeSlider(wrapperSelector, config) {
                const sliderWrapper = document.querySelector(wrapperSelector);
                if (!sliderWrapper) return;
                const slider = sliderWrapper.querySelector('.slider-content');
                if (!slider || slider.children.length === 0) return;
                const prevBtn = sliderWrapper.querySelector('.prev-btn');
                const nextBtn = sliderWrapper.querySelector('.next-btn');
                let currentIndex = 0;
                let autoSlideInterval;
                const slides = slider.children;
                const totalSlides = slides.length;
                let slidesToScroll;
                const updateConfig = () => {
                    if (window.innerWidth > 992) slidesToScroll = config.desktop;
                    else if (window.innerWidth > 576) slidesToScroll = config.tablet;
                    else slidesToScroll = config.mobile;
                    const showButtons = totalSlides > Math.floor(slidesToScroll);
                    if(prevBtn) prevBtn.style.display = showButtons ? 'flex' : 'none';
                    if(nextBtn) nextBtn.style.display = showButtons ? 'flex' : 'none';
                };
                function updateSliderPosition() {
                    const slideWidth = slides[0].offsetWidth;
                    const gap = parseInt(window.getComputedStyle(slider).gap) || 0;
                    const offset = currentIndex * (slideWidth + gap);
                    slider.style.transform = `translateX(-${offset}px)`;
                }
                function slideNext() {
                    const maxIndex = totalSlides - Math.floor(slidesToScroll);
                    currentIndex = (currentIndex >= maxIndex) ? 0 : currentIndex + 1;
                    updateSliderPosition();
                }
                function slidePrev() {
                    const maxIndex = totalSlides - Math.floor(slidesToScroll);
                    currentIndex = (currentIndex <= 0) ? maxIndex : currentIndex - 1;
                    updateSliderPosition();
                }
                if(nextBtn) nextBtn.addEventListener('click', slideNext);
                if(prevBtn) prevBtn.addEventListener('click', slidePrev);
                const startAutoSlide = () => { stopAutoSlide(); autoSlideInterval = setInterval(slideNext, 5000); };
                const stopAutoSlide = () => clearInterval(autoSlideInterval);
                sliderWrapper.addEventListener('mouseenter', stopAutoSlide);
                sliderWrapper.addEventListener('mouseleave', startAutoSlide);
                window.addEventListener('resize', () => { updateConfig(); updateSliderPosition(); });
                updateConfig();
                updateSliderPosition();
                startAutoSlide();
            }
            initializeSlider('.service-slider-wrapper', { desktop: 3, tablet: 2, mobile: 1 });
            initializeSlider('.testimonial-slider-wrapper', { desktop: 2, tablet: 1, mobile: 1 });
        });
    </script>
</body>
</html>
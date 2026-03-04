<?php
include 'includes/config.php';

// Ambil data galeri dari database
$query = "SELECT * FROM galeri WHERE tipe='foto' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri - Portal Diskominfosantik</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #7EC8E3;
            --primary-dark: #5BA9C7;
            --accent: #A8D8EA;
            --accent-light: #D4EBF8;
            --text-primary: #2C3E50;
            --text-secondary: #546E7A;
            --text-tertiary: #78909C;
            --bg-light: #F8FBFD;
            --bg-white: #FFFFFF;
            --border: #E3F2F7;
            --shadow-sm: 0 2px 8px rgba(126, 200, 227, 0.12);
            --shadow-md: 0 4px 20px rgba(126, 200, 227, 0.15);
            --shadow-lg: 0 8px 32px rgba(126, 200, 227, 0.2);
            --transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            color: var(--text-primary);
            background: var(--bg-light);
            -webkit-font-smoothing: antialiased;
        }

        .cormorant {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* Header */
        .header {
            background: var(--bg-white);
            border-bottom: 1px solid var(--border);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 16px;
            text-decoration: none;
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon img {
            width: 28px;
            height: 28px;
            filter: brightness(0) invert(1);
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary);
        }

        .logo-subtitle {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-tertiary);
            text-transform: uppercase;
        }

        .nav {
            display: flex;
            gap: 48px;
        }

        .nav-link {
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: var(--transition);
            padding: 8px 0;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        /* Hero */
        .hero {
            background: linear-gradient(135deg, #7EC8E3 0%, #A8D8EA 100%);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            opacity: 0.03;
            background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.05) 35px, rgba(255,255,255,.05) 70px);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .hero-icon img {
            width: 48px;
            height: 48px;
            filter: brightness(0) invert(1);
        }

        .hero-title {
            font-size: 48px;
            font-weight: 800;
            color: white;
            margin-bottom: 16px;
        }

        .hero-subtitle {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Gallery */
        .section {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 64px;
        }

        .section-badge {
            display: inline-block;
            padding: 6px 16px;
            background: var(--primary);
            color: white;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            border-radius: 50px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 48px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 16px;
        }

        .section-description {
            font-size: 18px;
            color: var(--text-secondary);
            max-width: 600px;
            margin: 0 auto;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 32px;
        }

        .gallery-card {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
        }

        .gallery-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .gallery-image {
            width: 100%;
            height: 280px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #E3F2F7, #D4EBF8);
        }

        .gallery-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .gallery-card:hover .gallery-image img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);
            opacity: 0;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gallery-card:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .gallery-info {
            padding: 24px;
        }

        .gallery-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .gallery-date {
            font-size: 14px;
            color: var(--text-tertiary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-state img {
            width: 200px;
            opacity: 0.3;
            margin-bottom: 24px;
        }

        .empty-state h3 {
            font-size: 24px;
            color: var(--text-secondary);
            margin-bottom: 12px;
        }

        .empty-state p {
            color: var(--text-tertiary);
        }

        /* Lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .lightbox.active {
            display: flex;
        }

        .lightbox-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .lightbox-content img {
            max-width: 100%;
            max-height: 85vh;
            object-fit: contain;
            border-radius: 12px;
        }

        .lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 24px;
            transition: var(--transition);
        }

        .lightbox-close:hover {
            background: var(--primary);
            color: white;
            transform: rotate(90deg);
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #5BA9C7 0%, #7EC8E3 100%);
            color: white;
            padding: 80px 0 32px;
            margin-top: 100px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 100px;
            margin-bottom: 64px;
        }

        .footer-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 32px;
        }

        .footer-contact p {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.85);
        }

        .footer-contact img {
            width: 24px;
            height: 24px;
            opacity: 0.9;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
        }

        @media (max-width: 768px) {
            .nav { display: none; }
            .hero-title { font-size: 36px; }
            .section-title { font-size: 32px; }
            .gallery-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; gap: 48px; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <img src="pengumuman.png" alt="Logo">
                    </div>
                    <div class="logo-text">
                        <div class="logo-title">Diskominfosantik</div>
                        <div class="logo-subtitle">Kabupaten Bekasi</div>
                    </div>
                </a>
                <nav class="nav">
                    <a href="index.php" class="nav-link">Beranda</a>
                    <a href="berita.php" class="nav-link">Berita</a>
                    <a href="pengumuman.php" class="nav-link">Pengumuman</a>
                    <a href="galeri.php" class="nav-link active">Galeri</a>
                </nav>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <img src="galeri.png" alt="Galeri">
                </div>
                <h1 class="hero-title cormorant">Galeri Kegiatan</h1>
                <p class="hero-subtitle">Dokumentasi kegiatan dan momen penting Diskominfosantik Kabupaten Bekasi</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Dokumentasi</div>
                <h2 class="section-title cormorant">Koleksi Foto</h2>
                <p class="section-description">
                    Kumpulan dokumentasi kegiatan, acara, dan momen bersejarah Diskominfosantik
                </p>
            </div>

            <?php if(mysqli_num_rows($result) > 0): ?>
                <div class="gallery-grid">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="gallery-card" onclick="openLightbox('uploads/galeri/<?php echo $row['file']; ?>')">
                            <div class="gallery-image">
                                <img src="uploads/galeri/<?php echo $row['file']; ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>">
                                <div class="gallery-overlay">
                                    <div class="gallery-overlay-icon">🔍</div>
                                </div>
                            </div>
                            <div class="gallery-info">
                                <h3 class="gallery-title"><?php echo htmlspecialchars($row['judul']); ?></h3>
                                <p class="gallery-date"><?php echo date('d F Y', strtotime($row['created_at'])); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <img src="galeri.png" alt="Tidak ada galeri">
                    <h3>Belum Ada Foto</h3>
                    <p>Galeri foto kegiatan akan ditampilkan di sini</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <div class="lightbox-content" onclick="event.stopPropagation()">
            <div class="lightbox-close" onclick="closeLightbox()">×</div>
            <img id="lightbox-img" src="" alt="Preview">
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <h3 class="footer-title">Hubungi Kami</h3>
                    <div class="footer-contact">
                        <p><img src="ins.png" alt="Instagram"><span>Instagram: @bekasikab_diskominfosantik</span></p>
                        <p><img src="tlp.png" alt="Telepon"><span>0895-3425-04298</span></p>
                        <p><img src="lok.png" alt="Lokasi"><span>Sukamahi, Kec. Cikarang Pusat, Kabupaten Bekasi, Jawa Barat 17530</span></p>
                    </div>
                </div>
                <div>
                    <h3 class="footer-title">Jam Layanan</h3>
                    <div class="footer-contact">
                        <p>📅 Senin - Jumat</p>
                        <p>🕐 08:00 - 16:00 WIB</p>
                        <p>⚠️ Kecuali Hari Libur Nasional</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y'); ?> Diskominfosantik Kabupaten Bekasi. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        function openLightbox(imgSrc) {
            document.getElementById('lightbox').classList.add('active');
            document.getElementById('lightbox-img').src = imgSrc;
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
</body>
</html>
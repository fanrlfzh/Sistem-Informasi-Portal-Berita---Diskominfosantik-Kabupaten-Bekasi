<?php
include 'includes/config.php';

// Ambil berita kategori "Pengumuman"
$query = "SELECT *
          FROM news
          WHERE kategori = 'Pengumuman'
          AND status = 'publish'
          ORDER BY created_at DESC";

$pengumuman = mysqli_query($conn, $query);

// Tambahkan penanganan error
if (!$pengumuman) {
    die("Database Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - Portal Diskominfosantik</title>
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

        /* Section */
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

        /* Pengumuman Grid */
        .pengumuman-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(500px, 1fr));
            gap: 32px;
        }

        .pengumuman-card {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .pengumuman-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 0;
            background: var(--primary);
            transition: var(--transition);
        }

        .pengumuman-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .pengumuman-card:hover::before {
            height: 100%;
        }

        .pengumuman-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .pengumuman-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: var(--accent-light);
            color: var(--primary-dark);
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
        }

        .pengumuman-badge svg {
            width: 16px;
            height: 16px;
        }

        .pengumuman-date {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-tertiary);
            font-weight: 500;
        }

        .pengumuman-date svg {
            width: 16px;
            height: 16px;
            stroke: var(--text-tertiary);
        }

        .pengumuman-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            line-height: 1.3;
            letter-spacing: -0.3px;
        }

        .pengumuman-excerpt {
            font-size: 15px;
            color: var(--text-secondary);
            line-height: 1.7;
            margin-bottom: 24px;
            flex: 1;
        }

        .pengumuman-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .pengumuman-category {
            font-size: 13px;
            color: var(--text-tertiary);
            font-weight: 600;
        }

        .pengumuman-read {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .pengumuman-read svg {
            width: 16px;
            height: 16px;
            transition: var(--transition);
        }

        .pengumuman-card:hover .pengumuman-read {
            gap: 12px;
        }

        .pengumuman-card:hover .pengumuman-read svg {
            transform: translateX(4px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 100px 40px;
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 24px;
            background: var(--bg-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-icon img {
            width: 60px;
            height: 60px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 12px;
        }

        .empty-text {
            font-size: 16px;
            color: var(--text-tertiary);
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

        /* Responsive */
        @media (max-width: 768px) {
            .nav { display: none; }
            .hero-title { font-size: 36px; }
            .section-title { font-size: 32px; }
            .pengumuman-grid { 
                grid-template-columns: 1fr; 
                gap: 24px;
            }
            .footer-grid { 
                grid-template-columns: 1fr; 
                gap: 48px; 
            }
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
                    <a href="pengumuman.php" class="nav-link active">Pengumuman</a>
                    <a href="galeri.php" class="nav-link">Galeri</a>
                </nav>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <img src="pengumuman.png" alt="Pengumuman">
                </div>
                <h1 class="hero-title cormorant">Pengumuman Resmi</h1>
                <p class="hero-subtitle">Informasi dan pengumuman resmi dari Diskominfosantik Kabupaten Bekasi</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Informasi Resmi</div>
                <h2 class="section-title cormorant">Pengumuman Terbaru</h2>
                <p class="section-description">
                    Dapatkan informasi terkini dan pengumuman resmi dari kami
                </p>
            </div>

            <?php if(mysqli_num_rows($pengumuman) > 0): ?>
            <div class="pengumuman-grid">
                <?php while($p = mysqli_fetch_assoc($pengumuman)): ?>
                <a href="detail_pengumuman.php?id=<?= $p['id']; ?>" class="pengumuman-card">
                    <div class="pengumuman-header">
                        <div class="pengumuman-badge">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            Pengumuman
                        </div>
                        <div class="pengumuman-date">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <?= date('d F Y', strtotime($p['created_at'])); ?>
                        </div>
                    </div>
                    
                    <h3 class="pengumuman-title"><?= htmlspecialchars($p['judul']); ?></h3>
                    <p class="pengumuman-excerpt">
                        <?= substr(strip_tags($p['isi']), 0, 180); ?>...
                    </p>

                    <div class="pengumuman-footer">
                        <div class="pengumuman-category">
                            <?= isset($p['kategori']) ? htmlspecialchars($p['kategori']) : 'Pengumuman'; ?>
                        </div>
                        <span class="pengumuman-read">
                            Baca Selengkapnya
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </span>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <img src="pengumuman.png" alt="Tidak ada pengumuman">
                </div>
                <h3 class="empty-title">Belum Ada Pengumuman</h3>
                <p class="empty-text">Pengumuman resmi akan ditampilkan di halaman ini</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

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
                        <p>Senin - Jumat</p>
                        <p>08:00 - 16:00 WIB</p>
                        <p>Kecuali Hari Libur Nasional</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y'); ?> Diskominfosantik Kabupaten Bekasi. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
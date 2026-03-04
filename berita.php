<?php
include 'includes/config.php';

$query = mysqli_query(
    $conn,
    "SELECT * FROM news 
     WHERE status='publish' 
     ORDER BY created_at DESC"
);
$totalBerita = mysqli_num_rows($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Informasi - Portal Diskominfosantik</title>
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

        /* Stats Bar */
        .stats-bar {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 24px 32px;
            margin-bottom: 48px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-sm);
        }

        .stats-item {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stats-icon {
            width: 56px;
            height: 56px;
            background: var(--accent-light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stats-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--primary);
        }

        .stats-info h4 {
            font-size: 14px;
            color: var(--text-tertiary);
            font-weight: 600;
            margin-bottom: 4px;
        }

        .stats-info p {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
        }

        /* Berita Grid */
        .berita-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 32px;
        }

        .berita-card {
            background: var(--bg-white);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
        }

        .berita-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .berita-image {
            width: 100%;
            height: 240px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(135deg, #E3F2F7, #D4EBF8);
        }

        .berita-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .berita-card:hover .berita-image img {
            transform: scale(1.1);
        }

        .berita-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: var(--primary);
            color: white;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(10px);
        }

        .berita-content {
            padding: 28px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .berita-date {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .berita-date svg {
            width: 16px;
            height: 16px;
        }

        .berita-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 12px;
            line-height: 1.3;
            letter-spacing: -0.3px;
        }

        .berita-excerpt {
            font-size: 15px;
            color: var(--text-secondary);
            line-height: 1.7;
            flex: 1;
            margin-bottom: 20px;
        }

        .berita-footer {
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .berita-author {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-tertiary);
            font-weight: 600;
        }

        .berita-read {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        .berita-read svg {
            width: 16px;
            height: 16px;
            transition: var(--transition);
        }

        .berita-card:hover .berita-read {
            gap: 12px;
        }

        .berita-card:hover .berita-read svg {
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
            .berita-grid { 
                grid-template-columns: 1fr; 
                gap: 24px;
            }
            .stats-bar {
                flex-direction: column;
                gap: 20px;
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
                        <img src="berita.png" alt="Logo">
                    </div>
                    <div class="logo-text">
                        <div class="logo-title">Diskominfosantik</div>
                        <div class="logo-subtitle">Kabupaten Bekasi</div>
                    </div>
                </a>
                <nav class="nav">
                    <a href="index.php" class="nav-link">Beranda</a>
                    <a href="berita.php" class="nav-link active">Berita</a>
                    <a href="pengumuman.php" class="nav-link">Pengumuman</a>
                    <a href="galeri.php" class="nav-link">Galeri</a>
                </nav>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <img src="berita.png" alt="Berita">
                </div>
                <h1 class="hero-title cormorant">Berita & Informasi</h1>
                <p class="hero-subtitle">Dapatkan berita terkini dan informasi terpercaya dari Diskominfosantik</p>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Terkini</div>
                <h2 class="section-title cormorant">Berita Terbaru</h2>
                <p class="section-description">
                    Informasi dan berita terbaru dari Diskominfosantik Kabupaten Bekasi
                </p>
            </div>

            <!-- Stats Bar -->
            <div class="stats-bar">
                <div class="stats-item">
                    <div class="stats-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                    </div>
                    <div class="stats-info">
                        <h4>Total Berita</h4>
                        <p><?= $totalBerita; ?></p>
                    </div>
                </div>
            </div>

            <?php if ($totalBerita > 0): ?>
            <div class="berita-grid">
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                <a href="detail.php?id=<?= $row['id']; ?>" class="berita-card">
                    <div class="berita-image">
                        <img src="uploads/news/<?= $row['gambar']; ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
                        <div class="berita-badge">Berita</div>
                    </div>
                    <div class="berita-content">
                        <div class="berita-date">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <?= date('d F Y', strtotime($row['created_at'])); ?>
                        </div>
                        <h3 class="berita-title"><?= htmlspecialchars($row['judul']); ?></h3>
                        <p class="berita-excerpt">
                            <?= substr(strip_tags($row['isi']), 0, 150); ?>...
                        </p>
                        <div class="berita-footer">
                            <div class="berita-author">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                                Admin
                            </div>
                            <span class="berita-read">
                                Baca Selengkapnya
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline points="12 5 19 12 12 19"></polyline>
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <img src="berita.png" alt="Tidak ada berita">
                </div>
                <h3 class="empty-title">Belum Ada Berita</h3>
                <p class="empty-text">Berita terbaru akan ditampilkan di halaman ini</p>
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
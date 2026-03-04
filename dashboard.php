<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('Location: login.php');
    exit;
}

include '../includes/config.php';

$admin_username = $_SESSION['admin'];
$admin_nama = $_SESSION['admin_nama'] ?? $admin_username;

function getCount($conn, $table, $condition = '') {
    $query = "SELECT COUNT(*) as total FROM $table";
    if ($condition) $query .= " WHERE $condition";
    $result = mysqli_query($conn, $query);
    if ($result) { $data = mysqli_fetch_assoc($result); return $data['total']; }
    return 0;
}

function getTotalViews($conn) {
    $query = mysqli_query($conn, "SELECT SUM(views) as total FROM news");
    if ($query) { $result = mysqli_fetch_assoc($query); return $result['total'] ?? 0; }
    return 0;
}

$total_berita         = getCount($conn, 'news');
$total_berita_publish = getCount($conn, 'news', "status = 'publish'");
$total_berita_draft   = getCount($conn, 'news', "status = 'draft'");
$total_pengumuman     = getCount($conn, 'pengumuman');
$total_galeri         = getCount($conn, 'galeri');
$total_views          = getTotalViews($conn);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Portal Diskominfosantik</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

body {
    font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
    color: #333;
    min-height: 100vh;

    /* ── BACKGROUND IMAGE ── */
    background-image: url('../bg_dashboard.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;
}

/* dark overlay supaya konten tetap terbaca */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background: rgba(10, 20, 50, 0.62);
    backdrop-filter: blur(2px);
    z-index: 0;
}

/* semua konten di atas overlay */
.header, .container { position: relative; z-index: 1; }

/* ── HEADER ── */
.header {
    background: rgba(255,255,255,.08);
    border-bottom: 1px solid rgba(255,255,255,.12);
    backdrop-filter: blur(16px);
    padding: 18px 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
}

.header h1 {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -.02em;
}

.header-right {
    display: flex;
    gap: 14px;
    align-items: center;
    font-size: 14px;
}

.btn {
    padding: 9px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 600;
    transition: all .25s;
}

.btn-logout {
    background: rgba(255,255,255,.15);
    color: #fff;
    border: 1px solid rgba(255,255,255,.25);
}

.btn-logout:hover {
    background: rgba(255,255,255,.25);
}

/* ── CONTAINER ── */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 32px 24px;
}

/* ── WELCOME BOX ── */
.welcome-box {
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.18);
    backdrop-filter: blur(20px);
    color: #fff;
    padding: 32px 36px;
    border-radius: 20px;
    margin-bottom: 28px;
    box-shadow: 0 8px 32px rgba(0,0,0,.2);
}

.welcome-box h2 {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 6px;
}

.welcome-box p {
    font-size: 14px;
    opacity: .8;
    line-height: 1.6;
}

/* ── STATS ── */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.stat-box {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.18);
    backdrop-filter: blur(16px);
    padding: 22px 24px;
    border-radius: 16px;
    box-shadow: 0 4px 16px rgba(0,0,0,.15);
    transition: all .25s cubic-bezier(.23,1,.32,1);
    position: relative;
    overflow: hidden;
}

.stat-box::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 16px 16px 0 0;
}

.stat-box:hover {
    transform: translateY(-5px);
    background: rgba(255,255,255,.18);
    box-shadow: 0 12px 32px rgba(0,0,0,.25);
}

.stat-box h3 {
    font-size: 34px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 6px;
    letter-spacing: -.03em;
}

.stat-box p {
    color: rgba(255,255,255,.7);
    font-size: 13px;
    font-weight: 500;
}

/* stat accent colors */
.stat-box.indigo::before  { background: #818cf8; }
.stat-box.green::before   { background: #34d399; }
.stat-box.orange::before  { background: #fbbf24; }
.stat-box.purple::before  { background: #a78bfa; }
.stat-box.red::before     { background: #f87171; }
.stat-box.blue::before    { background: #60a5fa; }

/* ── SECTION TITLE ── */
.section-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 16px;
    color: rgba(255,255,255,.8);
    letter-spacing: .04em;
    text-transform: uppercase;
}

/* ── MENU GRID ── */
.menu-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 16px;
    margin-bottom: 28px;
}

.menu-card {
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.16);
    backdrop-filter: blur(16px);
    padding: 28px;
    border-radius: 18px;
    text-decoration: none;
    color: #fff;
    transition: all .28s cubic-bezier(.23,1,.32,1);
    position: relative;
    overflow: hidden;
}

.menu-card::after {
    content: '→';
    position: absolute;
    bottom: 20px; right: 22px;
    font-size: 20px;
    opacity: 0;
    transform: translateX(-8px);
    transition: all .25s;
    color: rgba(255,255,255,.6);
}

.menu-card:hover {
    background: rgba(255,255,255,.18);
    transform: translateY(-5px);
    box-shadow: 0 16px 40px rgba(0,0,0,.25);
    border-color: rgba(255,255,255,.28);
}

.menu-card:hover::after {
    opacity: 1;
    transform: translateX(0);
}

.menu-card h3 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 10px;
}

.menu-card p {
    font-size: 13.5px;
    opacity: .7;
    line-height: 1.65;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .stats { grid-template-columns: repeat(2, 1fr); }
    .menu-grid { grid-template-columns: 1fr; }
    .header { flex-direction: column; gap: 12px; text-align: center; }
    .welcome-box { padding: 24px; }
}
</style>
</head>
<body>

<!-- Header -->
<div class="header">
    <h1>🏛️ Portal Diskominfosantik — Admin Panel</h1>
    <div class="header-right">
        <span>Halo, <strong><?= htmlspecialchars($admin_nama); ?></strong></span>
        <a href="logout.php" class="btn btn-logout">Logout</a>
    </div>
</div>

<!-- Main -->
<div class="container">

    <!-- Welcome -->
    <div class="welcome-box">
        <h2>👋 Selamat Datang, <?= htmlspecialchars($admin_nama); ?>!</h2>
        <p>Kelola semua konten Portal Diskominfosantik Kabupaten Bekasi dengan mudah melalui dashboard ini.</p>
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-box indigo">
            <h3><?= number_format($total_berita); ?></h3>
            <p>📰 Total Berita</p>
        </div>
        <div class="stat-box green">
            <h3><?= number_format($total_berita_publish); ?></h3>
            <p>✅ Berita Published</p>
        </div>
        <div class="stat-box orange">
            <h3><?= number_format($total_berita_draft); ?></h3>
            <p>📝 Berita Draft</p>
        </div>
        <div class="stat-box purple">
            <h3><?= number_format($total_pengumuman); ?></h3>
            <p>📢 Total Pengumuman</p>
        </div>
        <div class="stat-box red">
            <h3><?= number_format($total_galeri); ?></h3>
            <p>🖼️ Total Galeri</p>
        </div>
        <div class="stat-box blue">
            <h3><?= number_format($total_views); ?></h3>
            <p>👁️ Total Views</p>
        </div>
    </div>

    <!-- Menu -->
    <h2 class="section-title">Menu Utama</h2>

    <div class="menu-grid">
        <a href="berita_list.php" class="menu-card">
            <h3>📰 Kelola Berita</h3>
            <p>Tambah, edit, atau hapus berita. Lihat semua berita yang telah dipublikasikan dan draft.</p>
        </a>
        <a href="pengumuman_list.php" class="menu-card">
            <h3>📢 Kelola Pengumuman</h3>
            <p>Kelola pengumuman penting untuk ditampilkan di website portal.</p>
        </a>
        <a href="galeri_list.php" class="menu-card">
            <h3>🖼️ Kelola Galeri</h3>
            <p>Upload dan kelola galeri foto dan video untuk dokumentasi kegiatan.</p>
        </a>
        <a href="../index.php" target="_blank" class="menu-card">
            <h3>🌐 Lihat Website</h3>
            <p>Buka website portal untuk melihat tampilan publik.</p>
        </a>
    </div>

</div>
</body>
</html>
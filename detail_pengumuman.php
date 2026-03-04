<?php
include 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM news WHERE id = $id AND kategori = 'Pengumuman' AND status = 'publish'";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    echo "<script>alert('Pengumuman tidak ditemukan!'); window.location='pengumuman.php';</script>";
    exit;
}

$item = mysqli_fetch_assoc($result);
mysqli_query($conn, "UPDATE news SET views = views + 1 WHERE id = $id");

$related = mysqli_query($conn,
    "SELECT * FROM news WHERE id != $id AND kategori = 'Pengumuman' AND status = 'publish' ORDER BY created_at DESC LIMIT 3"
);

function formatTanggalIndo($date) {
    $bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $t = strtotime($date);
    return date('d', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($item['judul']); ?> | Diskominfosantik</title>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

:root {
    --bg:        #f0ece4;
    --surface:   #faf8f4;
    --dark:      #141414;
    --navy:      #0f1f4b;
    --muted:     #6b6b6b;
    --border:    #e0d9ce;
    --sidebar-w: 260px;
    --sb-block:  #B3EBF2;
    --sb-accent: #0ea5c9;
    --sb-dark:   #0f3460;
    --sb-text:   #1a4a6b;
    --sb-muted:  #94a3b8;
    --sb-border: #e4f6f9;
}

html, body { min-height: 100vh; }
body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--dark); display: flex; }

/* ── SIDEBAR ── */
.sidebar {
    width: var(--sidebar-w); flex-shrink: 0;
    background: #fff; border-right: 1px solid var(--sb-border);
    min-height: 100vh; display: flex; flex-direction: column;
    position: sticky; top: 0; height: 100vh; overflow-y: auto;
}
.sidebar-top { padding: 28px 20px 20px; }
.brand-logo {
    width: 52px; height: 52px; border-radius: 16px;
    background: linear-gradient(135deg, #0ea5c9, #38bdf8);
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; margin-bottom: 14px;
    box-shadow: 0 6px 20px rgba(14,165,201,.3);
    position: relative; animation: logoPulse 4s ease-in-out infinite;
}
.brand-logo::after {
    content: ''; position: absolute; inset: -6px; border-radius: 20px;
    border: 2px solid transparent;
    border-top-color: var(--sb-block); border-right-color: var(--sb-block);
    animation: spin 3s linear infinite; opacity: .8;
}
@keyframes spin { to { transform: rotate(360deg); } }
@keyframes logoPulse {
    0%,100% { box-shadow: 0 6px 20px rgba(14,165,201,.3); }
    50%      { box-shadow: 0 8px 28px rgba(14,165,201,.5); }
}
.brand-name { font-size: 14px; font-weight: 700; color: var(--sb-dark); line-height: 1.3; }
.brand-sub {
    display: inline-flex; align-items: center; gap: 5px; margin-top: 7px;
    background: #edfbfd; border: 1px solid var(--sb-block); border-radius: 20px;
    padding: 4px 10px; font-size: 10px; font-weight: 700;
    letter-spacing: .07em; text-transform: uppercase; color: var(--sb-accent);
}
.dot-live {
    width: 6px; height: 6px; border-radius: 50%; background: #22c55e;
    box-shadow: 0 0 0 3px rgba(34,197,94,.2); animation: blink 2s infinite;
}
@keyframes blink { 0%,100%{opacity:1} 50%{opacity:.2} }
.sidebar-divider { margin: 4px 20px 0; height: 1px; background: var(--sb-border); }
.sidebar-nav { flex: 1; padding: 16px 12px; display: flex; flex-direction: column; gap: 3px; }
.nav-label {
    font-size: 9px; font-weight: 800; letter-spacing: .18em; text-transform: uppercase;
    color: var(--sb-muted); padding: 0 10px; margin: 8px 0 6px;
}
.nav-label:first-child { margin-top: 0; }
.nav-link {
    display: flex; align-items: center; gap: 12px; padding: 11px 13px;
    border-radius: 14px; text-decoration: none; color: var(--sb-muted);
    font-size: 13.5px; font-weight: 600; position: relative; overflow: hidden;
    border: 1px solid transparent; cursor: pointer; user-select: none;
    transition: color .22s, border-color .22s;
}
.nav-link::before {
    content: ''; position: absolute; inset: 0; border-radius: 13px;
    background: var(--sb-block); transform: translateX(-108%);
    transition: transform .35s cubic-bezier(.23,1,.32,1); z-index: 0;
}
.nav-link:hover::before, .nav-link.active::before { transform: translateX(0); }
.nav-link:hover { color: var(--sb-text); border-color: rgba(179,235,242,.5); }
.nav-link.active { color: var(--sb-dark); font-weight: 700; border-color: rgba(179,235,242,.7); }
.nav-link .ni, .nav-link .nav-text { position: relative; z-index: 1; }
.active-bar {
    display: none; position: absolute; left: 0; top: 18%; bottom: 18%;
    width: 3px; border-radius: 0 3px 3px 0; background: var(--sb-accent); z-index: 2;
    animation: barIn .3s cubic-bezier(.23,1,.32,1) both;
}
.nav-link.active .active-bar { display: block; }
@keyframes barIn { from{transform:scaleY(0)} to{transform:scaleY(1)} }
.nav-link .ni {
    width: 34px; height: 34px; border-radius: 10px; display: grid;
    place-items: center; flex-shrink: 0; background: #f0fafc;
    border: 1px solid #ddf4f8; transition: transform .28s cubic-bezier(.34,1.56,.64,1), background .2s;
}
.nav-link:hover .ni { transform: scale(1.12) rotate(-6deg); background: rgba(255,255,255,.9); }
.nav-link.active .ni { transform: scale(1.05); background: rgba(255,255,255,.95); box-shadow: 0 2px 10px rgba(14,165,201,.18); }
.nav-link .ni img {
    width: 20px; height: 20px; object-fit: contain;
    filter: brightness(0) saturate(100%) invert(60%) sepia(10%) saturate(300%) hue-rotate(175deg);
    transition: filter .2s;
}
.nav-link:hover .ni img, .nav-link.active .ni img {
    filter: brightness(0) saturate(100%) invert(18%) sepia(70%) saturate(600%) hue-rotate(175deg);
}
.nav-link .ni svg { color: var(--sb-muted); transition: color .2s; }
.nav-link:hover .ni svg, .nav-link.active .ni svg { color: var(--sb-text); }
.nav-link .ripple {
    position: absolute; border-radius: 50%; background: rgba(14,165,201,.2);
    transform: scale(0); animation: rippleAnim .6s linear forwards;
    pointer-events: none; z-index: 3;
}
@keyframes rippleAnim { to { transform: scale(5); opacity: 0; } }
.sidebar-footer {
    margin: 0 12px 16px; padding: 16px; border-radius: 18px;
    background: #edfbfd; border: 1px solid var(--sb-block);
    position: relative; overflow: hidden;
}
.sidebar-footer::before {
    content: ''; position: absolute; top: -20px; right: -20px;
    width: 80px; height: 80px; border-radius: 50%;
    background: radial-gradient(circle, var(--sb-block), transparent 70%); opacity: .5;
}
.sidebar-footer-label { font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .14em; color: var(--sb-muted); margin-bottom: 5px; position: relative; }
.sidebar-footer p { font-size: 11px; color: var(--sb-text); line-height: 1.6; opacity: .75; position: relative; }
.sidebar-footer-year {
    margin-top: 8px; font-size: 36px; font-weight: 800; letter-spacing: -.06em; line-height: 1;
    background: linear-gradient(90deg, var(--sb-accent), var(--sb-block));
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text; opacity: .45; position: relative;
}

/* ── MAIN ── */
.main { flex: 1; min-width: 0; background: var(--surface); }
.topbar {
    background: #fff; border-bottom: 1px solid var(--border);
    padding: 0 40px; height: 52px; display: flex; align-items: center;
    gap: 8px; font-size: 13px; position: sticky; top: 0; z-index: 20;
    box-shadow: 0 1px 0 var(--border);
}
.topbar a { color: var(--muted); text-decoration: none; transition: color .15s; }
.topbar a:hover { color: var(--navy); }
.topbar .sep { color: #c8c0b5; font-size: 11px; }
.topbar .cur { color: var(--dark); font-weight: 600; }

/* ── ARTICLE ── */
.article-outer { max-width: 820px; margin: 0 auto; padding: 48px 40px 80px; }

.pengumuman-banner {
    background: linear-gradient(135deg, #B3EBF2 0%, #e0f7fa 100%);
    border-radius: 20px; padding: 36px 40px; margin-bottom: 40px;
    display: flex; align-items: center; gap: 24px;
    box-shadow: 0 4px 24px rgba(14,165,201,.12);
    animation: up .6s .05s ease both;
}
.pengumuman-icon-box {
    width: 68px; height: 68px; flex-shrink: 0; border-radius: 18px;
    background: rgba(255,255,255,.75); display: grid; place-items: center;
    box-shadow: 0 4px 16px rgba(14,165,201,.2);
}
.pengumuman-icon-box img { width: 36px; height: 36px; object-fit: contain; }
.pengumuman-banner-meta { flex: 1; }
.pengumuman-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--sb-accent); color: #fff;
    font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase;
    padding: 5px 14px; border-radius: 20px; margin-bottom: 10px;
}
.pengumuman-tag::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #fff; animation: blink 1.5s infinite; }
.pengumuman-banner-date { font-size: 13px; color: var(--sb-text); font-weight: 500; opacity: .75; display: flex; align-items: center; gap: 6px; }
.pengumuman-views { display: flex; align-items: center; gap: 5px; font-size: 13px; color: var(--sb-text); opacity: .65; font-weight: 500; margin-top: 6px; }

.photo-card {
    border-radius: 20px; overflow: hidden; margin-bottom: 40px;
    box-shadow: 0 2px 4px rgba(0,0,0,.04), 0 8px 24px rgba(0,0,0,.08);
}
.photo-card img { width: 100%; display: block; max-height: 420px; object-fit: cover; filter: brightness(.96) contrast(1.04) saturate(1.08); }

.article-title {
    font-family: 'Instrument Serif', serif;
    font-size: clamp(26px, 3.5vw, 42px); line-height: 1.25;
    color: var(--dark); margin-bottom: 32px; letter-spacing: -.02em;
    animation: up .6s .1s ease both;
}
.article-divider { display: flex; align-items: center; gap: 12px; margin-bottom: 32px; }
.article-divider .line { flex: 1; height: 1px; background: var(--border); }
.article-divider .diamond { width: 8px; height: 8px; background: var(--sb-accent); transform: rotate(45deg); border-radius: 2px; }
.article-body { font-size: 17px; line-height: 1.9; color: #2c2c2c; font-weight: 300; animation: up .6s .18s ease both; }
.article-body p { margin-bottom: 22px; }
.article-body p:first-child { font-size: 18.5px; font-weight: 400; color: var(--dark); }

.btn-area { margin-top: 40px; padding-top: 32px; border-top: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
.btn-back {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 13px 24px; background: var(--sb-accent); color: #fff;
    text-decoration: none; border-radius: 12px; font-size: 14px; font-weight: 600;
    transition: all .25s; box-shadow: 0 4px 16px rgba(14,165,201,.3);
}
.btn-back:hover { background: #0891b2; transform: translateX(-3px); box-shadow: 0 8px 24px rgba(14,165,201,.4); }
.share-label { font-size: 12px; color: var(--muted); font-weight: 500; text-transform: uppercase; letter-spacing: .07em; }

/* ── RELATED ── */
.related-outer { background: var(--bg); padding: 52px 40px 64px; border-top: 1px solid var(--border); max-width: 820px; margin: 0 auto; }
.related-header { margin-bottom: 28px; }
.related-header h3 { font-family: 'Instrument Serif', serif; font-size: 28px; font-weight: 400; color: var(--dark); font-style: italic; }
.related-header p { font-size: 13px; color: var(--muted); margin-top: 4px; }
.related-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 18px; }
.rcard { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 24px; text-decoration: none; color: var(--dark); display: flex; flex-direction: column; gap: 12px; transition: all .25s cubic-bezier(.23,1,.32,1); position: relative; overflow: hidden; }
.rcard::after { content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--sb-accent), var(--sb-block)); transform: scaleX(0); transform-origin: left; transition: transform .3s ease; }
.rcard:hover { border-color: var(--sb-block); transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,0,0,.08); }
.rcard:hover::after { transform: scaleX(1); }
.rcard-index { font-size: 11px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--sb-accent); }
.rcard h4 { font-size: 14.5px; font-weight: 600; line-height: 1.5; flex: 1; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
.rcard-arrow { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: var(--navy); text-transform: uppercase; letter-spacing: .06em; margin-top: auto; }

@keyframes up { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
.rcard:nth-child(1){animation:up .5s .1s ease both}
.rcard:nth-child(2){animation:up .5s .2s ease both}
.rcard:nth-child(3){animation:up .5s .3s ease both}

@media (max-width: 860px) {
    body { flex-direction: column; }
    .sidebar { width:100%;min-height:auto;height:auto;position:static;flex-direction:row;align-items:center;padding:12px 16px; }
    .sidebar-top { padding:0;margin-right:auto; }
    .brand-logo { width:36px;height:36px;font-size:16px;margin:0;border-radius:10px;animation:none; }
    .brand-logo::after { display:none; }
    .brand-name { font-size:12px; }
    .brand-sub,.sidebar-divider,.sidebar-footer { display:none; }
    .sidebar-nav { padding:0 0 0 10px;flex-direction:row;gap:2px;flex:1;overflow-x:auto; }
    .nav-label { display:none; }
    .nav-link { padding:7px 10px;font-size:12px;border-radius:10px; }
    .nav-link .ni { width:26px;height:26px;border-radius:7px; }
    .active-bar { display:none; }
    .article-outer,.related-outer { padding:24px 20px 48px; }
    .related-grid { grid-template-columns:1fr; }
    .topbar { padding:0 20px; }
    .pengumuman-banner { flex-direction:column;padding:24px;gap:16px;text-align:center; }
}
</style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-top">
        <div class="brand-logo">🏛️</div>
        <div class="brand-name">Diskominfosantik</div>
        <div class="brand-sub"><span class="dot-live"></span>Portal Resmi</div>
    </div>
    <div class="sidebar-divider"></div>
    <div class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="index.php" class="nav-link">
            <span class="active-bar"></span>
            <span class="ni"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
            <span class="nav-text">Beranda</span>
        </a>
        <a href="berita.php" class="nav-link">
            <span class="active-bar"></span>
            <span class="ni"><img src="berita.png" alt="Berita"></span>
            <span class="nav-text">Berita</span>
        </a>
        <a href="galeri.php" class="nav-link">
            <span class="active-bar"></span>
            <span class="ni"><img src="galeri.png" alt="Galeri"></span>
            <span class="nav-text">Galeri</span>
        </a>
        <a href="pengumuman.php" class="nav-link active">
            <span class="active-bar"></span>
            <span class="ni"><img src="pengumuman.png" alt="Pengumuman"></span>
            <span class="nav-text">Pengumuman</span>
        </a>
    </div>
    <div class="sidebar-footer">
        <div class="sidebar-footer-label">Instansi</div>
        <p>Dinas Komunikasi &amp;<br>Informatika Kab. Bekasi</p>
        <div class="sidebar-footer-year">2026</div>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <a href="index.php">Beranda</a>
        <span class="sep">›</span>
        <a href="pengumuman.php">Pengumuman</a>
        <span class="sep">›</span>
        <span class="cur"><?= mb_strimwidth(htmlspecialchars($item['judul']), 0, 55, '…'); ?></span>
    </div>

    <div class="article-outer">

        <div class="pengumuman-banner">
            <div class="pengumuman-icon-box">
                <img src="pengumuman.png" alt="Pengumuman">
            </div>
            <div class="pengumuman-banner-meta">
                <div class="pengumuman-tag">Pengumuman Resmi</div>
                <div class="pengumuman-banner-date">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <?= formatTanggalIndo($item['created_at']); ?>
                </div>
                <div class="pengumuman-views">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    <?= number_format($item['views']); ?> views
                </div>
            </div>
        </div>

        <?php if($item['gambar']): ?>
        <div class="photo-card">
            <img src="uploads/news/<?= $item['gambar']; ?>" alt="<?= htmlspecialchars($item['judul']); ?>">
        </div>
        <?php endif; ?>

        <h1 class="article-title"><?= htmlspecialchars($item['judul']); ?></h1>

        <div class="article-divider">
            <div class="line"></div>
            <div class="diamond"></div>
            <div class="line"></div>
        </div>

        <div class="article-body">
            <?php
            $paragraphs = explode("\n", trim($item['isi']));
            foreach($paragraphs as $p) {
                $p = trim($p);
                if($p) echo '<p>' . htmlspecialchars($p) . '</p>';
            }
            ?>
        </div>

        <div class="btn-area">
            <a href="pengumuman.php" class="btn-back">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M5 12l7 7M5 12l7-7"/></svg>
                Kembali ke Pengumuman
            </a>
            <span class="share-label">Diskominfosantik · <?= formatTanggalIndo($item['created_at']); ?></span>
        </div>
    </div>

    <?php if(mysqli_num_rows($related) > 0): ?>
    <div class="related-outer">
        <div class="related-header">
            <h3>Pengumuman Lainnya</h3>
            <p>Informasi resmi lain yang perlu Anda ketahui</p>
        </div>
        <div class="related-grid">
            <?php $i = 1; while($r = mysqli_fetch_assoc($related)): ?>
            <a href="detail_pengumuman.php?id=<?= $r['id']; ?>" class="rcard">
                <div class="rcard-index">Pengumuman 0<?= $i++; ?></div>
                <h4><?= htmlspecialchars($r['judul']); ?></h4>
                <div class="rcard-arrow">
                    Baca
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
            </a>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.querySelectorAll('.nav-link').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateX(-14px)';
    setTimeout(() => {
        el.style.transition = 'opacity .3s ease, transform .3s cubic-bezier(.23,1,.32,1), color .22s, border-color .22s';
        el.style.opacity = '';
        el.style.transform = '';
    }, 100 + i * 65);
});

document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        ripple.classList.add('ripple');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height) * 2.2;
        ripple.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px;`;
        this.appendChild(ripple);
        const ni = this.querySelector('.ni');
        if(ni) { ni.style.transform = 'scale(.82) rotate(10deg)'; setTimeout(()=>{ni.style.transform='';},280); }
        ripple.addEventListener('animationend', () => ripple.remove());
    });
});
</script>
</body>
</html>
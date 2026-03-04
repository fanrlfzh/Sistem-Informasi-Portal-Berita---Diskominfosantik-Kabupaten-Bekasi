<?php
include '../includes/config.php';

// Proteksi halaman
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// Ambil semua galeri
$query = "SELECT * FROM galeri ORDER BY created_at DESC";
$galeri = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Galeri - Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{
    background: radial-gradient(circle at top left,#1f3c88,#0b132b);
    color:#fff;
    min-height:100vh;
}

.navbar{
    background:rgba(0,0,0,.3);
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.navbar h2{font-size:20px}

.nav-right a{
    color:#fff;
    text-decoration:none;
    margin-left:15px;
    padding:10px 20px;
    border-radius:8px;
    font-size:14px;
    transition:.3s;
}

.btn-dashboard{background:#3a86ff}
.btn-dashboard:hover{background:#2a76ef}

.btn-add{background:#10b981}
.btn-add:hover{background:#059669}

.btn-logout{background:#e63946}
.btn-logout:hover{background:#d62828}

.container{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

.header{
    margin-bottom:30px;
}

.header h1{font-size:26px}
.header p{color:#cbd5f5;font-size:14px;margin-top:5px}

/* GRID */
.galeri-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:20px;
}

.galeri-card{
    background:rgba(255,255,255,.1);
    border-radius:16px;
    overflow:hidden;
    position:relative;
    transition:.3s;
}

.galeri-card:hover{
    transform:translateY(-5px);
    box-shadow:0 10px 30px rgba(0,0,0,.3);
}

.galeri-image{
    width:100%;
    height:200px;
    object-fit:cover;
    background:rgba(0,0,0,.2);
}

.galeri-info{
    padding:15px;
}

.galeri-title{
    font-size:16px;
    margin-bottom:8px;
    font-weight:600;
}

.galeri-meta{
    font-size:12px;
    color:#cbd5f5;
    margin-bottom:12px;
}

.galeri-badge{
    display:inline-block;
    padding:4px 10px;
    background:rgba(76,201,240,.3);
    color:#4cc9f0;
    border-radius:20px;
    font-size:11px;
    font-weight:500;
    margin-bottom:10px;
}

.galeri-actions{
    display:flex;
    gap:8px;
}

.action-btn{
    flex:1;
    padding:8px;
    text-align:center;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    transition:.3s;
}

.btn-delete{background:#e63946;color:#fff}
.btn-delete:hover{background:#d62828}

.video-icon{
    position:absolute;
    top:10px;
    right:10px;
    background:rgba(0,0,0,.7);
    color:#fff;
    padding:8px 12px;
    border-radius:8px;
    font-size:12px;
}

.empty{
    text-align:center;
    padding:60px 20px;
    color:#cbd5f5;
}
</style>

<script>
function confirmDelete(id, judul) {
    if(confirm('Yakin ingin menghapus "' + judul + '"?')) {
        window.location = 'galeri_hapus.php?id=' + id;
    }
}
</script>
</head>

<body>

<nav class="navbar">
    <h2>🖼️ Kelola Galeri</h2>
    <div class="nav-right">
        <a href="dashboard.php" class="btn-dashboard">Dashboard</a>
        <a href="galeri_tambah.php" class="btn-add">+ Upload Galeri</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="container">

    <div class="header">
        <h1>Daftar Galeri Foto & Video</h1>
        <p>Kelola foto dan video dokumentasi kegiatan</p>
    </div>

    <?php if(mysqli_num_rows($galeri) > 0): ?>
    <div class="galeri-grid">
        <?php while($g = mysqli_fetch_assoc($galeri)): ?>
        <div class="galeri-card">
            <?php if($g['tipe'] == 'foto'): ?>
                <img src="../uploads/galeri/<?= $g['file']; ?>" class="galeri-image" alt="<?= htmlspecialchars($g['judul']); ?>">
            <?php else: ?>
                <div class="galeri-image"></div>
                <div class="video-icon">🎥 Video</div>
            <?php endif; ?>
            
            <div class="galeri-info">
                <span class="galeri-badge"><?= ucfirst($g['tipe']); ?></span>
                <div class="galeri-title"><?= htmlspecialchars($g['judul']); ?></div>
                <div class="galeri-meta"><?= date('d M Y', strtotime($g['created_at'])); ?></div>
                
                <div class="galeri-actions">
                    <a href="javascript:void(0)" 
                       onclick="confirmDelete(<?= $g['id']; ?>, '<?= addslashes($g['judul']); ?>')" 
                       class="action-btn btn-delete">Hapus</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="empty">
        <p>Belum ada galeri. <a href="galeri_tambah.php" style="color:#4cc9f0">Upload galeri pertama</a></p>
    </div>
    <?php endif; ?>

</div>

</body>
</html>
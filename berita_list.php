<?php
include '../includes/config.php';

// Proteksi halaman
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// Ambil semua berita (sesuai struktur tabel news yang sebenarnya)
$query = "SELECT * FROM news ORDER BY created_at DESC";
$berita = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Berita - Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif}
body{
    background: radial-gradient(circle at top left,#1f3c88,#0b132b);
    color:#fff;
    min-height:100vh;
}

/* NAVBAR */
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

/* CONTENT */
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

/* TABLE */
.table-card{
    background:rgba(255,255,255,.1);
    padding:25px;
    border-radius:16px;
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    text-align:left;
    padding:12px;
    background:rgba(0,0,0,.2);
    font-size:13px;
    color:#cbd5f5;
}

table td{
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,.1);
    font-size:14px;
}

.badge{
    padding:4px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:500;
}

.badge-publish{background:#10b981;color:#fff}
.badge-draft{background:#6b7280;color:#fff}

.action-btn{
    display:inline-block;
    padding:6px 12px;
    margin-right:5px;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
    transition:.3s;
}

.btn-edit{background:#3a86ff;color:#fff}
.btn-edit:hover{background:#2a76ef}

.btn-delete{background:#e63946;color:#fff}
.btn-delete:hover{background:#d62828}

.empty{
    text-align:center;
    padding:40px;
    color:#cbd5f5;
}
</style>

<script>
function confirmDelete(id, judul) {
    if(confirm('Yakin ingin menghapus berita "' + judul + '"?')) {
        window.location = 'berita_hapus.php?id=' + id;
    }
}
</script>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <h2>📄 Kelola Berita</h2>
    <div class="nav-right">
        <a href="dashboard.php" class="btn-dashboard">Dashboard</a>
        <a href="berita_tambah.php" class="btn-add">+ Tambah Berita</a>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container">

    <div class="header">
        <h1>Daftar Semua Berita</h1>
        <p>Kelola berita yang sudah dipublikasikan atau masih draft</p>
    </div>

    <div class="table-card">
        <?php if(mysqli_num_rows($berita) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                while($b = mysqli_fetch_assoc($berita)): 
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($b['judul']); ?></td>
                    <td><?= date('d M Y H:i', strtotime($b['created_at'])); ?></td>
                    <td><?= number_format($b['views']); ?></td>
                    <td>
                        <span class="badge badge-<?= $b['status']; ?>">
                            <?= ucfirst($b['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="berita_edit.php?id=<?= $b['id']; ?>" class="action-btn btn-edit">Edit</a>
                        <a href="javascript:void(0)" 
                           onclick="confirmDelete(<?= $b['id']; ?>, '<?= addslashes($b['judul']); ?>')" 
                           class="action-btn btn-delete">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty">
            <p>Belum ada berita. <a href="berita_tambah.php" style="color:#4cc9f0">Tambah berita pertama</a></p>
        </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
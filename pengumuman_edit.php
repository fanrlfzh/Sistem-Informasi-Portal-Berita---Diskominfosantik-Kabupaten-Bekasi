<?php
include '../includes/config.php';

// Proteksi halaman
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data pengumuman
$query = "SELECT * FROM pengumuman WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    echo "<script>alert('Pengumuman tidak ditemukan!'); window.location='pengumuman_list.php';</script>";
    exit;
}

$pengumuman = mysqli_fetch_assoc($result);

// PROSES UPDATE
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    
    $update = "UPDATE pengumuman SET 
               judul = '$judul',
               isi = '$isi'
               WHERE id = $id";
    
    if(mysqli_query($conn, $update)) {
        echo "<script>alert('Pengumuman berhasil diupdate!'); window.location='pengumuman_list.php';</script>";
    } else {
        echo "<script>alert('Gagal mengupdate pengumuman!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pengumuman - Admin</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background: radial-gradient(circle at top left,#1f3c88,#0b132b);
    color:#fff;
}

.wrapper{
    display:flex;
    min-height:100vh;
}

.sidebar{
    width:300px;
    padding:30px;
    background: linear-gradient(180deg,#0b132b,#1c2541);
}

.sidebar h2{
    font-size:20px;
    margin-bottom:12px;
}

.sidebar p{
    font-size:14px;
    line-height:1.6;
    color:#cbd5f5;
    margin-bottom:25px;
}

.btn-back{
    display:block;
    text-align:center;
    padding:14px;
    border-radius:12px;
    background: linear-gradient(135deg,#3a86ff,#4cc9f0);
    color:#fff;
    text-decoration:none;
    font-weight:500;
    transition:.3s;
}

.btn-back:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(76,201,240,.4);
}

.content{
    flex:1;
    padding:40px;
}

.form-card{
    max-width:700px;
    background:#fff;
    color:#222;
    padding:35px;
    border-radius:20px;
    box-shadow:0 20px 45px rgba(0,0,0,.2);
}

.form-card h1{
    font-size:24px;
    margin-bottom:6px;
}

.form-card span{
    font-size:14px;
    color:#666;
}

.form-group{
    margin-top:22px;
}

label{
    display:block;
    font-size:14px;
    font-weight:500;
    margin-bottom:6px;
}

input[type="text"],
textarea{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:14px;
    transition:.3s;
}

textarea{
    resize:vertical;
    min-height:200px;
}

input:focus,
textarea:focus{
    outline:none;
    border-color:#3a86ff;
    box-shadow:0 0 0 3px rgba(58,134,255,.2);
}

.btn-save{
    margin-top:30px;
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background: linear-gradient(135deg,#3a86ff,#4cc9f0);
    color:#fff;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:.3s;
}

.btn-save:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 30px rgba(76,201,240,.4);
}

@media(max-width:768px){
    .wrapper{
        flex-direction:column;
    }
    .sidebar{
        width:100%;
    }
    .content{
        padding:25px;
    }
}
</style>
</head>

<body>

<div class="wrapper">

    <aside class="sidebar">
        <h2>Edit Pengumuman</h2>
        <p>
            Ubah data pengumuman yang sudah ada.
            Pastikan semua informasi sudah benar sebelum menyimpan.
        </p>

        <a href="pengumuman_list.php" class="btn-back">← Kembali ke Daftar Pengumuman</a>
    </aside>

    <main class="content">
        <div class="form-card">
            <h1>Edit Pengumuman</h1>
            <span>ID: #<?= $pengumuman['id']; ?></span>

            <form method="post">
                
                <div class="form-group">
                    <label>Judul Pengumuman *</label>
                    <input type="text" name="judul" value="<?= htmlspecialchars($pengumuman['judul']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Isi Pengumuman *</label>
                    <textarea name="isi" required><?= htmlspecialchars($pengumuman['isi']); ?></textarea>
                </div>

                <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
            </form>
        </div>
    </main>

</div>

</body>
</html>
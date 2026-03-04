<?php
include '../includes/config.php';

// CEK LOGIN - PROTEKSI HALAMAN
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// PROSES SIMPAN BERITA
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $status = $_POST['status'];
    
    // Upload gambar (opsional)
    $gambar = '';
    if(!empty($_FILES['gambar']['name'])) {
        $file_name = $_FILES['gambar']['name'];
        $file_tmp = $_FILES['gambar']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        // Validasi ekstensi
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        if(in_array($file_ext, $allowed)) {
            // Buat folder jika belum ada
            $upload_dir = '../uploads/news/';
            if(!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $gambar = time() . '_' . $file_name;
            $upload_path = $upload_dir . $gambar;
            move_uploaded_file($file_tmp, $upload_path);
        }
    }
    
    // Insert ke database (sesuai struktur tabel news)
    $query = "INSERT INTO news (judul, isi, gambar, status, created_at) 
              VALUES ('$judul', '$isi', '$gambar', '$status', NOW())";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Berita berhasil ditambahkan!'); window.location='berita_list.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan berita: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Berita - Admin</title>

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

/* SIDEBAR */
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

/* CONTENT */
.content{
    flex:1;
    padding:40px;
}

/* FORM CARD */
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
textarea,
select,
input[type="file"]{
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
textarea:focus,
select:focus{
    outline:none;
    border-color:#3a86ff;
    box-shadow:0 0 0 3px rgba(58,134,255,.2);
}

/* BUTTON */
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

/* RESPONSIVE */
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

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <p>
            Tambahkan berita baru untuk dipublikasikan
            di portal informasi publik Diskominfosantik.
        </p>

        <a href="berita_list.php" class="btn-back">← Kembali ke Daftar Berita</a>
    </aside>

    <!-- CONTENT -->
    <main class="content">
        <div class="form-card">
            <h1>Tambah Berita Baru</h1>
            <span>Lengkapi semua data berita dengan benar</span>

            <form method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Judul Berita *</label>
                    <input type="text" name="judul" placeholder="Masukkan judul berita" required>
                </div>

                <div class="form-group">
                    <label>Gambar (opsional)</label>
                    <input type="file" name="gambar" accept="image/*">
                    <small style="color:#666; font-size:12px;">Format: JPG, JPEG, PNG, GIF | Max 5MB</small>
                </div>

                <div class="form-group">
                    <label>Isi Berita *</label>
                    <textarea name="isi" placeholder="Tulis isi berita secara lengkap..." required></textarea>
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" required>
                        <option value="draft">Draft (Belum Dipublish)</option>
                        <option value="publish">Publish (Langsung Tayang)</option>
                    </select>
                </div>

                <button type="submit" class="btn-save">💾 Simpan Berita</button>
            </form>
        </div>
    </main>

</div>

</body>
</html>
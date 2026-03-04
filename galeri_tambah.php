<?php
include '../includes/config.php';

// CEK LOGIN
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// PROSES SIMPAN GALERI
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $tipe = $_POST['tipe'];
    $file = '';
    
    if($tipe == 'foto') {
        // Upload foto
        if(!empty($_FILES['file']['name'])) {
            $file_name = $_FILES['file']['name'];
            $file_tmp = $_FILES['file']['tmp_name'];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if(in_array($file_ext, $allowed)) {
                // Buat folder jika belum ada
                $upload_dir = '../uploads/galeri/';
                if(!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file = time() . '_' . $file_name;
                $upload_path = $upload_dir . $file;
                move_uploaded_file($file_tmp, $upload_path);
            } else {
                echo "<script>alert('Format file tidak didukung!');</script>";
                $file = '';
            }
        }
    } else {
        // Link video YouTube
        $file = mysqli_real_escape_string($conn, $_POST['video_link']);
    }
    
    if(!empty($file)) {
        $query = "INSERT INTO galeri (judul, file, tipe, created_at) 
                  VALUES ('$judul', '$file', '$tipe', NOW())";
        
        if(mysqli_query($conn, $query)) {
            echo "<script>alert('Galeri berhasil ditambahkan!'); window.location='galeri_list.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan galeri: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Upload Galeri - Admin</title>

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
input[type="file"],
select{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:14px;
    transition:.3s;
}

input:focus,
select:focus{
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

.hidden{
    display:none;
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

<script>
function toggleInput() {
    var tipe = document.getElementById('tipe').value;
    var fotoInput = document.getElementById('foto-input');
    var videoInput = document.getElementById('video-input');
    
    if(tipe == 'foto') {
        fotoInput.classList.remove('hidden');
        videoInput.classList.add('hidden');
    } else {
        fotoInput.classList.add('hidden');
        videoInput.classList.remove('hidden');
    }
}
</script>
</head>

<body>

<div class="wrapper">

    <aside class="sidebar">
        <h2>Upload Galeri</h2>
        <p>
            Upload foto atau tambahkan link video YouTube untuk galeri kegiatan Diskominfosantik.
        </p>

        <a href="galeri_list.php" class="btn-back">← Kembali ke Galeri</a>
    </aside>

    <main class="content">
        <div class="form-card">
            <h1>Upload Galeri Baru</h1>
            <span>Upload foto atau tambahkan video dokumentasi</span>

            <form method="post" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label>Judul *</label>
                    <input type="text" name="judul" placeholder="Masukkan judul galeri" required>
                </div>

                <div class="form-group">
                    <label>Tipe *</label>
                    <select name="tipe" id="tipe" onchange="toggleInput()" required>
                        <option value="foto">Foto</option>
                        <option value="video">Video (YouTube)</option>
                    </select>
                </div>

                <div class="form-group" id="foto-input">
                    <label>Upload Foto *</label>
                    <input type="file" name="file" accept="image/*">
                    <small style="color:#666; font-size:12px;">Format: JPG, JPEG, PNG, GIF | Max 5MB</small>
                </div>

                <div class="form-group hidden" id="video-input">
                    <label>Link Video YouTube *</label>
                    <input type="text" name="video_link" placeholder="https://www.youtube.com/watch?v=...">
                    <small style="color:#666; font-size:12px;">Masukkan link YouTube lengkap</small>
                </div>

                <button type="submit" class="btn-save">📤 Upload Galeri</button>
            </form>
        </div>
    </main>

</div>

</body>
</html>
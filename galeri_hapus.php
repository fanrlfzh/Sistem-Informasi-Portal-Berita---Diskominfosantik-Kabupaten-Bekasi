<?php
include '../includes/config.php';

// Proteksi halaman
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data galeri untuk hapus file
$query = "SELECT * FROM galeri WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    $galeri = mysqli_fetch_assoc($result);
    
    // Hapus file jika tipe foto
    if($galeri['tipe'] == 'foto' && file_exists('../uploads/galeri/' . $galeri['file'])) {
        unlink('../uploads/galeri/' . $galeri['file']);
    }
    
    // Hapus dari database
    $delete = "DELETE FROM galeri WHERE id = $id";
    if(mysqli_query($conn, $delete)) {
        echo "<script>alert('Galeri berhasil dihapus!'); window.location='galeri_list.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus galeri!'); window.location='galeri_list.php';</script>";
    }
} else {
    echo "<script>alert('Galeri tidak ditemukan!'); window.location='galeri_list.php';</script>";
}
?>
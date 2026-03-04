<?php
include '../includes/config.php';

// Proteksi halaman
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data berita untuk hapus gambar
$query = "SELECT gambar FROM news WHERE id = $id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    $berita = mysqli_fetch_assoc($result);
    
    // Hapus gambar jika ada
    if($berita['gambar'] && file_exists('../uploads/news/' . $berita['gambar'])) {
        unlink('../uploads/news/' . $berita['gambar']);
    }
    
    // Hapus dari database
    $delete = "DELETE FROM news WHERE id = $id";
    if(mysqli_query($conn, $delete)) {
        echo "<script>alert('Berita berhasil dihapus!'); window.location='berita_list.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus berita!'); window.location='berita_list.php';</script>";
    }
} else {
    echo "<script>alert('Berita tidak ditemukan!'); window.location='berita_list.php';</script>";
}
?>
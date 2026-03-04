<?php
include '../includes/config.php';

// Proteksi halaman
if(!isset($_SESSION['admin']) || $_SESSION['admin'] == '') {
    header('location: login.php');
    exit;
}

// Ambil ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Hapus dari database
$delete = "DELETE FROM pengumuman WHERE id = $id";

if(mysqli_query($conn, $delete)) {
    echo "<script>alert('Pengumuman berhasil dihapus!'); window.location='pengumuman_list.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus pengumuman!'); window.location='pengumuman_list.php';</script>";
}
?>
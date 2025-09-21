<?php
session_start();
include 'cek_session.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($conn, "DELETE FROM surat_masuk WHERE id = $id");

    if ($hapus) {
        header('Location: surat_masukadmin.php');
    } else {
        echo "Gagal menghapus surat!";
    }
} else {
    echo "ID tidak ditemukan!";
}
?>

<?php
session_start();
include 'cek_session.php';
include 'koneksi.php';

// Pastikan hanya admin yang bisa akses
if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

// Pastikan ada ID yang dikirim
if (!isset($_POST['id'])) {
    echo "ID tidak ditemukan.";
    exit();
}

$id = $_POST['id'];
$no_surat = $_POST['no_surat'];
$asal = $_POST['asal'];
$tanggal = $_POST['tanggal'];
$perihal = $_POST['perihal'];
$deskripsi = $_POST['deskripsi'];

// Query update
$query = "UPDATE surat_masuk SET 
    no_surat = '$no_surat',
    asal = '$asal',
    tanggal = '$tanggal',
    perihal = '$perihal',
    deskripsi = '$deskripsi'
    WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Redirect setelah sukses update
    header("Location: surat_masuk_dataadmin.php?status=updated");
} else {
    echo "Gagal menyimpan perubahan: " . mysqli_error($conn);
}
?>

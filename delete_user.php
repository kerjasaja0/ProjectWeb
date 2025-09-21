<?php
session_start();
include 'cek_session.php'; // Cek session login untuk memastikan admin

// Jika role bukan admin, redirect ke halaman dashboard
if ($_SESSION['role'] != 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

include 'koneksi.php'; // Koneksi database

// Ambil id user dari parameter URL
$id = $_GET['id'];

// Hapus data user
$deleteQuery = "DELETE FROM users WHERE id = $id";
if (mysqli_query($conn, $deleteQuery)) {
    header('Location: manage_users.php'); // Redirect ke halaman manage users setelah sukses hapus
} else {
    echo "Failed to delete user!";
}
?>

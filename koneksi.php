<?php
// Konfigurasi database
$host = 'localhost';    // Host database (biasa 'localhost' untuk XAMPP)
$username = 'root';     // Username database (default 'root' di XAMPP)
$password = '';         // Password database (default kosong di XAMPP)
$dbname = 'surat_db';   // Nama database yang digunakan

// Membuat koneksi ke database
$conn = mysqli_connect($host, $username, $password, $dbname);

// Cek koneksi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

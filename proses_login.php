<?php
session_start();
include 'koneksi.php'; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek apakah username ada
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password yang terenkripsi
        if (password_verify($password, $user['password'])) {
            // Set session login
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Arahkan ke dashboard sesuai role
            if ($user['role'] === 'admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_user.php");
            }
            exit();
        } else {
            // Password salah
            header("Location: login.php?error=1");
            exit();
        }
    } else {
        // Username tidak ditemukan
        header("Location: login.php?error=1");
        exit();
    }
}
?>

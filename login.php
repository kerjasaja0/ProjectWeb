<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - Sistem Informasi Surat</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
  }

  body {
    background: linear-gradient(to right, #74ebd5, #ACB6E5);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px;
  }

  .login-container {
    background-color: #ffffff;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    width: 100%;
    max-width: 400px;
    text-align: center;
    animation: fadeIn 1s ease;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .logo-container {
    margin-bottom: 20px;
  }

  .logo-container img {
    width: 80px;
    height: auto;
  }

  .welcome-title {
    font-size: 18px;
    font-weight: 600;
    color: #2c3e50;
    margin: 5px 0;
    word-wrap: break-word;
    padding: 0 10px;
  }

  .login-container h2 {
    margin: 20px 0;
    color: #2c3e50;
    font-weight: 500;
  }

  .login-container input[type="text"],
  .login-container input[type="password"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
    transition: border-color 0.3s;
  }

  .login-container input:focus {
    border-color: #3498db;
    outline: none;
  }

  .login-container button {
    width: 100%;
    padding: 12px;
    background: #3498db;
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 16px;
    font-weight: 500;
    margin-top: 10px;
    cursor: pointer;
    transition: background 0.3s;
  }

  .login-container button:hover {
    background: #2980b9;
  }

  .login-container p {
    font-size: 14px;
    color: #333;
    margin-top: 15px;
  }

  .login-container a {
    color: #3498db;
    text-decoration: none;
    font-weight: 500;
  }

  .login-container a:hover {
    text-decoration: underline;
  }

  .error-message {
    background-color: #e74c3c;
    color: white;
    padding: 10px;
    margin-bottom: 16px;
    border-radius: 6px;
    font-size: 14px;
  }
</style>
</head>
<body>

<?php
session_start();
if (isset($_SESSION['role'])) {
  if ($_SESSION['role'] === 'admin') {
    header('Location: dashboard_admin.php');
  } else {
    header('Location: dashboard_user.php');
  }
  exit();
}
?>

<div class="login-container">
  <div class="logo-container">
    <img src="logo.png" alt="Logo">
  </div>
  <h1 class="welcome-title">SISTEM INFORMASI SURAT</h1>
  <h1 class="welcome-title">RS BHAYANGKARA TK.III AMBON</h1>
  <h2>Login</h2>

  <?php if (isset($_GET['error'])): ?>
    <div class="error-message">Username atau password salah!</div>
  <?php endif; ?>

  <form action="proses_login.php" method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk</button>
  </form>

  <p>Belum punya akun? <br><a href="#">Hubungi Admin</a></p>
</div>

</body>
</html>

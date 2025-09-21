<?php
session_start();
include 'cek_session.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

// Statistik
$resultMasuk = mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_masuk");
$totalMasuk = mysqli_fetch_assoc($resultMasuk)['total'];

$resultKeluar = mysqli_query($conn, "SELECT COUNT(*) AS total FROM surat_keluar");
$totalKeluar = mysqli_fetch_assoc($resultKeluar)['total'];

$resultUsers = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$totalUsers = mysqli_fetch_assoc($resultUsers)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Konten Utama */
        .content {
            margin-left: 220px;
            flex: 1;
            padding: 30px;
            background-color: #ecf0f1;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 220px;
            background-color: #2c3e50;
            color: white;
            padding-top: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li a {
            display: block;
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .sidebar ul li a:hover {
            background-color: #34495e;
        }
        .sidebar i {
            margin-right: 10px;
            font-size: 18px;
        }

        /* Warna ikon khusus sidebar*/
        .sidebar i.blue {
            color: #3498db;
        }

        .sidebar i.orange {
            color: #e67e22;
        }

        .sidebar i.green {
            color: #2ecc71;
        }

        .sidebar i.red {
            color: #e74c3c;
        }

        .sidebar i.gray {
            color: #bdc3c7;
        }

        /* Konten Utama */
        .content {
            flex: 1;
            padding: 30px;
            background-color: #ecf0f1;
        }

        /* pengaturan total surat */
        .header-top {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .header-top h2 {
            margin: 0;
            color: #2c3e50;
        }

        .stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        /* warna kotak total surat */
        .card {
            flex: 1;
            min-width: 250px;
            background-color: white;
            border-left: 5px solid #3498db;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        /* warna list kotak total surat */
        .card i {
            font-size: 30px;
            color: #3498db;
        }

        .card.green {
            border-left-color: #2ecc71;
        }

        .card.green i {
            color: #2ecc71;
        }

        .card.red {
            border-left-color: #e74c3c;
        }

        .card.red i {
            color: #e74c3c;
        }

        .card-content {
            flex: 1;
        }

        .card-content strong {
            font-size: 16px;
            color: #555;
        }

        .card-content span {
            display: block;
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        @media screen and (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                text-align: center;
            }

            .content {
                padding: 20px;
            }

            .stats {
                flex-direction: column;
            }
        }
        
/* warna kotak judul */ 
.header-top {
    background: linear-gradient(135deg, orange, #00c6ff);
    padding: 20px 20px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    text-align: center;
    margin-bottom: 30px;
    animation: fadeInDown 0.6s ease-in-out;
}

.header-top p {
    font-size: 28px;
    font-weight: 800;
    color: #ffffff;
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-family: Arial, sans-serif;
}

/* Animasi masuk */
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 600px) {
    .header-top p {
        font-size: 20px;
        letter-spacing: 0.5px;
    }
}

    </style>

</head>
<body>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
    <ul>
        <li><a href="dashboard_admin.php"><i class="fa fa-home blue"></i> Dashboard</a></li>
        <li><a href="surat_masuk_dataadmin.php"><i class="fa fa-envelope-open-text orange"></i> Surat Masuk</a></li>
        <li><a href="surat_keluar_dataadmin.php"><i class="fa fa-paper-plane green"></i> Surat Keluar</a></li>
        <li><a href="manage_users.php"><i class="fa fa-users-cog red"></i> Manage Users</a></li>
        <li><a href="logout.php"><i class="fa fa-sign-out-alt gray"></i> Logout</a></li>
    </ul>
    </div>

    <!-- Konten -->
    <div class="content">
            <div class="header-top">
               <marquee>  <p>Sistem Informasi Pencatatan Surat Masuk & Surat Keluar</p> </marquee>
            </div>
        <div class="dashboard-header">
        <h2>Selamat Datang, <?php echo $_SESSION['username']; ?> 👋</h2>
        
        <h4>Statistik Cepat:</h4>
        <div class="stats">
            <div class="card">
                <i class="fa fa-envelope"></i>
                <div class="card-content">
                    <strong>Total Surat Masuk</strong>
                    <span><?php echo $totalMasuk; ?></span>
                </div>
            </div>

            <div class="card green">
                <i class="fa fa-paper-plane"></i>
                <div class="card-content">
                    <strong>Total Surat Keluar</strong>
                    <span><?php echo $totalKeluar; ?></span>
                </div>
            </div>

            <div class="card red">
                <i class="fa fa-users"></i>
                <div class="card-content">
                    <strong>Total Pengguna</strong>
                    <span><?php echo $totalUsers; ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

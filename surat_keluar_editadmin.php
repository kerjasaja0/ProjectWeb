<style>
    body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}

.dashboard-container {
    max-width: 600px;
    margin: 40px auto;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.dashboard-container h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
}

.form-box label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #333;
}

.form-box input[type="text"],
.form-box input[type="date"],
.form-box textarea {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    font-size: 14px;
}

.form-box textarea {
    resize: vertical;
}

.button-group {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-primary {
    background-color: #007bff;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-weight: bold;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-weight: bold;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

</style>
<?php
session_start();
include 'cek_session.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM surat_keluar WHERE id = $id";
$result = mysqli_query($conn, $query);
$surat = mysqli_fetch_assoc($result);

if (!$surat) {
    echo "Surat tidak ditemukan!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_surat = $_POST['no_surat'];
    $tujuan = $_POST['tujuan'];
    $tanggal = $_POST['tanggal'];
    $perihal = $_POST['perihal'];
    $deskripsi = $_POST['deskripsi'];

    $update = "UPDATE surat_keluar SET 
        no_surat = '$no_surat',
        tujuan = '$tujuan',
        tanggal = '$tanggal',
        perihal = '$perihal',
        deskripsi = '$deskripsi'
        WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        header("Location: surat_keluar_dataadmin.php");
    } else {
        echo "Gagal update surat!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat Keluar</title>
</head>
<body>
<div class="dashboard-container">
    <h2>Edit Surat Keluar</h2>
    <form action="" method="POST"class="form-box">
        <label>No Surat:</label>
        <input type="text" name="no_surat" value="<?= $surat['no_surat'] ?>" required><br><br>

        <label>Nama Pengirim:</label>
        <input type="text" name="tujuan" value="<?= $surat['tujuan'] ?>" required><br><br>

        <label>Tanggal:</label>
        <input type="date" name="tanggal" value="<?= $surat['tanggal'] ?>" required><br><br>

        <label>Perihal:</label>
        <input type="text" name="perihal" value="<?= $surat['perihal'] ?>" required><br><br>

        <label>Deskripsi:</label>
        <textarea name="deskripsi" rows="4" required><?= $surat['deskripsi'] ?></textarea><br><br>

        <button type="submit" class="btn-primary">Simpan Perubahan</button>
        <button href="surat_keluar_dataadmin.php" class="btn-secondary">Batal</button>
    </form>
</div>
</body>
</html>

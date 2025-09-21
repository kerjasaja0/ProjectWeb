<style>
    /* Global Styles */
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f7fa;
}

.dashboard-container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 220px;
    background-color: #2c3e50;
    color: white;
    padding-top: 20px;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}

.sidebar ul {
    list-style-type: none;
    padding: 0;
}

.sidebar ul li a {
    display: block;
    color: white;
    padding: 15px 20px;
    text-decoration: none;
    transition: background-color 0.3s;
}

.sidebar ul li a:hover {
    background-color: #34495e;
}

/* Konten Utama */
.content {
    flex: 1;
    padding: 30px;
    background-color: #ecf0f1;
}

h3 {
    color: #333;
    text-align: center;
}

form {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    margin-bottom: 20px;
}

form input, form select, form textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
}

button[type="submit"] {
    width: 100%;
    padding: 12px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button[type="submit"]:hover {
    background-color: #45a049;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

table th {
    background-color: #4CAF50;
    color: white;
}

a {
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    .sidebar {
        width: 150px;
    }

    .content {
        margin-left: 160px;
        width: calc(100% - 160px);
    }
}

</style>


<?php
session_start();
include 'cek_session.php'; // Cek session login untuk memastikan admin
include 'koneksi.php'; // Pastikan koneksi database sudah benar

// Fungsi untuk menambah surat keluar
if (isset($_POST['submit_add'])) {
    $no_surat = $_POST['no_surat'];
    $tujuan = $_POST['tujuan'];
    $tanggal = $_POST['tanggal'];
    $perihal = $_POST['perihal'];
    $deskripsi = $_POST['deskripsi'];

    $query_add = "INSERT INTO surat_keluar (no_surat, tujuan, tanggal, perihal, deskripsi) 
                  VALUES ('$no_surat', '$tujuan', '$tanggal', '$perihal', '$deskripsi')";
    
    if (mysqli_query($conn, $query_add)) {
        echo "<script>alert('Surat keluar berhasil ditambahkan.');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fungsi untuk menghapus surat keluar
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query_delete = "DELETE FROM surat_keluar WHERE id = $id";
    if (mysqli_query($conn, $query_delete)) {
        echo "<script>alert('Surat berhasil dihapus.');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil semua data surat keluar
$query = "SELECT * FROM surat_keluar";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Keluar</title>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Menu -->
        <div class="sidebar">
            <ul>
                <li><a href="dashboard_admin.php">Dashboard</a></li>
                <li><a href="surat_masuk_dataadmin.php">Surat Masuk</a></li>
                <li><a href="surat_keluar_dataadmin.php">Surat Keluar</a></li>
                <li><a href="manage_users.php">Manage Users</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="content">
            <h3>Daftar Surat Keluar</h3>

            <!-- Form untuk tambah surat keluar -->
            <h4>Tambah Surat Keluar</h4>
            <form action="surat_keluar.php" method="POST">
                <label for="no_surat">No Surat:</label>
                <input type="text" id="no_surat" name="no_surat" required><br><br>

                <label for="tujuan">Tujuan:</label>
                <input type="text" id="tujuan" name="tujuan" required><br><br>

                <label for="tanggal">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" required><br><br>

                <label for="perihal">Perihal:</label>
                <input type="text" id="perihal" name="perihal" required><br><br>

                <label for="deskripsi">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea><br><br>

                <button type="submit" name="submit_add">Tambah Surat</button>
            </form>

            <!-- Tabel untuk menampilkan surat keluar -->
            <h4>Daftar Surat Keluar:</h4>
            <table>
                <thead>
                    <tr>
                        <th>No Surat</th>
                        <th>Tujuan</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?php echo $row['no_surat']; ?></td>
                            <td><?php echo $row['tujuan']; ?></td>
                            <td><?php echo $row['tanggal']; ?></td>
                            <td><?php echo $row['perihal']; ?></td>
                            <td><?php echo $row['deskripsi']; ?></td>
                            <td>
                                <a href="surat_keluar_edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
                                <a href="surat_keluar.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

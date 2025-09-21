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
.sidebar i {
    margin-right: 10px;
    font-size: 18px;
}

/* Warna ikon khusus */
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
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }


/* Responsive Design */
@media screen and (max-width: 768px) {
    .sidebar {
        width: 100px;
    }
}
    
</style>


<?php 
session_start();
include 'cek_session.php'; // Cek session login untuk memastikan admin
include 'koneksi.php'; // Koneksi database

// Fungsi untuk menambah surat masuk
if (isset($_POST['submit_add'])) {
    $no_surat = $_POST['no_surat'];
    $nama_pengirim = $_POST['nama_pengirim'];
    $tanggal = $_POST['tanggal'];
    $perihal = $_POST['perihal'];
    $deskripsi = $_POST['deskripsi'];

$file_name = '';
if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    $file_name = $_FILES['file']['name'];
    $file_tmp  = $_FILES['file']['tmp_name'];

    $upload_dir = 'uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $file_path = $upload_dir . basename($file_name);
    move_uploaded_file($file_tmp, $file_path);
}


    $query_add = "INSERT INTO surat_masuk (no_surat, nama_pengirim, tanggal, perihal, deskripsi, file) 
                  VALUES ('$no_surat', '$nama_pengirim', '$tanggal', '$perihal', '$deskripsi', '$file_name')";
    
    if (mysqli_query($conn, $query_add)) {
        echo "<script>alert('Surat masuk berhasil ditambahkan.');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fungsi untuk menghapus surat masuk
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query_delete = "DELETE FROM surat_masuk WHERE id = $id";
    if (mysqli_query($conn, $query_delete)) {
        echo "<script>alert('Surat berhasil dihapus.');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Ambil semua data surat masuk
$query = "SELECT * FROM surat_masuk";
$result = mysqli_query($conn, $query);

// Proses pencarian
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$tanggal_awal = isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : '';
$tanggal_akhir = isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : '';

$query = "SELECT * FROM surat_masuk WHERE 1=1";

if (!empty($keyword)) {
    $query .= " AND (no_surat LIKE '%$keyword%' 
                OR nama_pengirim LIKE '%$keyword%' 
                OR perihal LIKE '%$keyword%')";
}

if (!empty($tanggal_awal) && !empty($tanggal_akhir)) {
    $query .= " AND (tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir')";
} elseif (!empty($tanggal_awal)) {
    $query .= " AND tanggal >= '$tanggal_awal'";
} elseif (!empty($tanggal_akhir)) {
    $query .= " AND tanggal <= '$tanggal_akhir'";
}

// Jika tidak ada pencarian → tampilkan hanya 5 data terbaru
if (empty($keyword) && empty($tanggal_awal) && empty($tanggal_akhir)) {
    $query .= " ORDER BY id DESC LIMIT 5";
} else {
    $query .= " ORDER BY id DESC";
}

$result = mysqli_query($conn, $query);



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>    
    <title>Surat Masuk</title>
    <script>
function triggerUpload(id) {
    document.getElementById('file-input-' + id).click();
}

function uploadFile(id) {
    const fileInput = document.getElementById('file-input-' + id);
    const formData = new FormData();
    formData.append('id', id);
    formData.append('file', fileInput.files[0]);

    fetch('upload_file_ulang.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(result => {
        alert("File berhasil diperbarui.");
        location.reload(); // refresh halaman agar file baru muncul
    })
    .catch(error => {
        console.error('Upload error:', error);
        alert('Gagal upload file.');
    });
}
</script>
</head>

            <!-- Sidebar -->
<body>
    <div class="dashboard-container">
    <div class="sidebar">
    <ul>
        <li><a href="dashboard_admin.php"><i class="fa fa-home blue"></i> Dashboard</a></li>
        <li><a href="surat_masuk_dataadmin.php"><i class="fa fa-envelope-open-text orange"></i> Surat Masuk</a></li>
        <li><a href="surat_keluar_dataadmin.php"><i class="fa fa-paper-plane green"></i> Surat Keluar</a></li>
        <li><a href="manage_users.php"><i class="fa fa-users-cog red"></i> Manage Users</a></li>
        <li><a href="logout.php"><i class="fa fa-sign-out-alt gray"></i> Logout</a></li>
    </ul>
    </div>

                <!-- Form untuk tambah surat masuk -->
        <div class="content">
            <h3>Daftar Surat Masuk</h3>
            <h4>Tambah Surat Masuk</h4>
            <form action="surat_masuk_dataadmin.php" method="POST" enctype="multipart/form-data">
                <label for="no_surat">No Surat:</label>
                <input type="text" id="no_surat" name="no_surat" required><br><br>

                <label for="nama_pengirim">Nama Pengirim:</label>
                <input type="text" id="nama_pengirim" name="nama_pengirim" required><br><br>

                <label for="tanggal">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" required><br><br>

                <label for="perihal">Perihal:</label>
                <input type="text" id="perihal" name="perihal" required><br><br>

                <label for="deskripsi">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" required></textarea><br><br>

                <label for="file">Dokumen:</label>
                <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" required></textarea><br><br>

                <button type="submit" name="submit_add">Tambah Surat</button>
            </form>

            <!-- Tabel untuk menampilkan surat masuk -->
            <h4>Daftar Surat Masuk:</h4>
            <form method="GET" action="surat_masuk_dataadmin.php" style="margin-bottom: 20px;">
  <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">

    <!-- Kiri: Tombol Export dan Cetak -->
    <div style="display: flex; gap: 10px;">
      <a href="export_surat_masuk.php" 
         style="display: flex; align-items: center; gap: 6px; padding: 0 14px; height: 40px; background-color: #27ae60; color: white; text-decoration: none; border-radius: 4px;">
        📊 Export ke Excel
      </a>
      <a href="cetak_surat_masuk.php" target="_blank" 
         style="display: flex; align-items: center; gap: 6px; padding: 0 14px; height: 40px; background-color: #e67e22; color: white; text-decoration: none; border-radius: 4px;">
        🖨️ Cetak
      </a>
    </div>

    <!-- Kanan: Cari & Tanggal -->
    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0px;">

      <!-- Baris 1: Pencarian -->
      <div style="display: flex; align-items: center; gap: 10px;">
        <input type="text" name="cari" placeholder="Cari surat..." 
               value="<?= htmlspecialchars($keyword) ?>" 
               style="padding: 8px 12px; height: 40px; width: 200px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">

        <button type="submit" 
                style="display: flex; align-items: center; gap: 6px; height: 40px; padding: 0 14px; background-color: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
          🔍 Cari
        </button>

        <a href="surat_masuk_dataadmin.php" 
           style="display: flex; align-items: center; gap: 6px; height: 40px; padding: 0 14px; background-color: #95a5a6; color: white; text-decoration: none; border-radius: 4px; cursor: pointer; font-size: 14px;">
          🔄 Reset
        </a>
      </div>

      <!-- Baris 2: Tanggal -->
      <div style="display: flex; align-items: center; gap: 10px;">
        <input type="date" name="tanggal_awal" 
               value="<?= isset($_GET['tanggal_awal']) ? $_GET['tanggal_awal'] : '' ?>"
               style="padding: 8px 12px; height: 30px; border: 1px solid #ccc; border-radius: 4px;">
        <span style="padding: 0 4px; white-space: nowrap;">s/d</span>
        <input type="date" name="tanggal_akhir" 
               value="<?= isset($_GET['tanggal_akhir']) ? $_GET['tanggal_akhir'] : '' ?>"
               style="padding: 8px 12px; height: 30px; border: 1px solid #ccc; border-radius: 4px;">
      </div>

    </div>
  </div>
            <table>
                <thead>
                    <tr>
                        <th>No Surat</th>
                        <th>Nama Pengirim</th>
                        <th>Tanggal</th>
                        <th>Perihal</th>
                        <th>Deskripsi</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

    <tbody>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['no_surat']; ?></td>
        <td><?php echo $row['nama_pengirim']; ?></td>
        <td><?php echo $row['tanggal']; ?></td>
        <td><?php echo $row['perihal']; ?></td>
        <td><?php echo $row['deskripsi']; ?></td>
        <td>
    <?php if ($row['file']): ?>
        <a href="uploads/<?php echo $row['file']; ?>" target="_blank">Lihat File</a><br>
    <?php else: ?>
        Tidak ada file<br>
    <?php endif; ?>

    <!-- Tombol Upload Ulang -->
   <a href="javascript:void(0);" 
   onclick="triggerUpload(<?php echo $row['id']; ?>)" 
   style="display: inline-block; padding: 6px 9px; background-color: white; color: #007bff; text-decoration: none; border-radius: 4px;">
   Upload Ulang
</a>
<input type="file" id="file-input-<?php echo $row['id']; ?>" 
       style="display: none;" 
       onchange="uploadFile(<?php echo $row['id']; ?>)" 
       accept=".pdf,.jpg,.jpeg,.png">
</td>

        <td>
            <a href="surat_masuk_editadmin.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="surat_masuk_dataadmin.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus surat ini?');">Hapus</a>
        </td>
    </tr>
<?php } ?>

                </tbody>
        </div>
    </div>
</body>
</html>

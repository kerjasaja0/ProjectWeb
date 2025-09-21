<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Surat Keluar</title>
    <style>
        body {
            font-family: Arial;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <h2>Data Surat Keluar</h2>
    <button onclick="window.print()">Cetak Halaman</button>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Surat</th>
                <th>Tujuan</th>
                <th>Tanggal</th>
                <th>Perihal</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = "SELECT * FROM surat_keluar ORDER BY tanggal DESC";
            $result = mysqli_query($conn, $query);
            while ($data = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$no}</td>
                        <td>{$data['no_surat']}</td>
                        <td>{$data['tujuan']}</td>
                        <td>{$data['tanggal']}</td>
                        <td>{$data['perihal']}</td>
                        <td>{$data['deskripsi']}</td>
                      </tr>";
                $no++;
            }
            ?>
        </tbody>
    </table>
</body>
</html>

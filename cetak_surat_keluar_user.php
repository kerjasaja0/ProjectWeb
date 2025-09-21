<?php
include 'koneksi.php';
echo "<h3>Daftar Surat Keluar (Cetak)</h3>";
$query = "SELECT * FROM surat_keluar";
$result = mysqli_query($conn, $query);
echo "<table border='1'><tr><th>No Surat</th><th>Tujuan</th><th>Tanggal</th><th>Perihal</th><th>Deskripsi</th></tr>";
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['no_surat']}</td>
            <td>{$row['tujuan']}</td>
            <td>{$row['tanggal']}</td>
            <td>{$row['perihal']}</td>
            <td>{$row['deskripsi']}</td>
          </tr>";
}
echo "</table>";
?>
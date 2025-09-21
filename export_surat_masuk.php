<?php
include 'koneksi.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=surat_masuk.xls");

echo "<table border='1'>
<tr>
    <th>No Surat</th>
    <th>Nama Pengirim</th>
    <th>Tanggal</th>
    <th>Perihal</th>
    <th>Deskripsi</th>
</tr>";

$query = mysqli_query($conn, "SELECT * FROM surat_masuk");
while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>
        <td>{$row['no_surat']}</td>
        <td>{$row['nama_pengirim']}</td>
        <td>{$row['tanggal']}</td>
        <td>{$row['perihal']}</td>
        <td>{$row['deskripsi']}</td>
    </tr>";
}

echo "</table>";
?>

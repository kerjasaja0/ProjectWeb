<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];

    // Ambil nama file lama dari database
    $query = "SELECT file FROM surat_keluar WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $old_file = $data['file'];
        $upload_dir = 'uploads/';

        if (isset($_FILES['file']) && $_FILES['file']['error'] === 0) {
            $file_name = basename($_FILES['file']['name']);
            $file_tmp  = $_FILES['file']['tmp_name'];
            $file_path = $upload_dir . $file_name;

            // Hapus file lama jika ada dan berbeda dengan file yang akan di-upload
            if (!empty($old_file) && file_exists($upload_dir . $old_file)) {
                unlink($upload_dir . $old_file);
            }

            // Upload file baru
            move_uploaded_file($file_tmp, $file_path);

            // Update database
            $update_query = "UPDATE surat_keluar SET file = '$file_name' WHERE id = $id";
            if (mysqli_query($conn, $update_query)) {
                echo "File berhasil diperbarui.";
            } else {
                echo "Gagal memperbarui file: " . mysqli_error($conn);
            }
        } else {
            echo "File tidak valid.";
        }
    } else {
        echo "Data tidak ditemukan untuk ID: $id";
    }
}
?>

?>

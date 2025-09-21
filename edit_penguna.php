<style>
    
    /* Container utama halaman */
.dashboard-container {
    max-width: 600px;
    margin: 40px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    font-family: Arial, sans-serif;
}

/* Judul Halaman */
.dashboard-container h2 {
    text-align: center;
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

/* Formulir Input */
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Label dan Input Field */
label {
    font-size: 14px;
    color: #555;
}

input, select {
    padding: 10px;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    width: 100%;
    box-sizing: border-box;
}

/* Tombol Submit */
button {
    background-color: #28a745;
    color: white;
    padding: 12px;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s, transform 0.3s;
}

button:hover {
    background-color: #218838;
    transform: scale(1.05);
}

/* Tombol Kembali */
.back-btn {
    display: inline-block;
    padding: 12px 25px;
    background-color: #007bff;
    color: white;
    text-align: center;
    text-decoration: none;
    font-size: 16px;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s, transform 0.3s;
    margin-top: 20px;
}

.back-btn:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}

/* Responsive Styling */
@media (max-width: 768px) {
    .dashboard-container {
        padding: 15px;
        margin: 20px;
    }

    button, .back-btn {
        padding: 10px 20px;
        font-size: 14px;
    }
}

</style>
<?php
session_start();
include 'cek_session.php'; // Cek session login untuk memastikan admin

// Jika role bukan admin, redirect ke halaman dashboard
if ($_SESSION['role'] != 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

include 'koneksi.php'; // Koneksi database

// Ambil id user dari parameter URL
$id = $_GET['id'];

// Ambil data user dari database
$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Jika user tidak ditemukan
if (!$user) {
    echo "User not found!";
    exit();
}

// Proses update user
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $role = $_POST['role'];

    $updateQuery = "UPDATE users SET username = '$username', role = '$role' WHERE id = $id";
    if (mysqli_query($conn, $updateQuery)) {
        header('Location: manage_users.php'); // Redirect ke halaman manage users setelah sukses update
    } else {
        echo "Failed to update user!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>
<body>
    <div class="dashboard-container">
        <h2>Edit User</h2>

        <!-- Form untuk edit pengguna -->
        <form action="edit_user.php?id=<?php echo $user['id']; ?>" method="POST">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" value="<?php echo $user['username']; ?>" required><br><br>

            <label for="role">Role:</label>
            <select id="role" name="role">
                <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                <option value="user" <?php if ($user['role'] == 'user') echo 'selected'; ?>>User</option>
            </select><br><br>

            <button type="submit">Update User</button>
        </form>

        <br>
        <a href="manage_users.php" class="back-btn">Back to Manage Users</a>
    </div>
</body>
</html>

<style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            width: 80%;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .user-list table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .user-list th, .user-list td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .user-list th {
            background-color: #007bff;
            color: #fff;
        }

        .user-list tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .user-list tr:hover {
            background-color: #ddd;
        }

        .user-list a {
            color: #007bff;
            text-decoration: none;
        }

        .user-list a:hover {
            text-decoration: underline;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 30px;
            font-size: 16px;
        }

        .back-link a {
            color: #007bff;
            text-decoration: none;
        }

        .back-link a:hover {
            text-decoration: underline;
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

// Ambil data user dari database
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <h2>Manage Users</h2>
        <div class="user-list">
            <table border="1" cellpadding="10">
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $user['username']; ?></td>
                    <td><?php echo ucfirst($user['role']); ?></td>
                    <td>
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>">Edit</a> |
                        <a href="delete_user.php?id=<?php echo $user['id']; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <br>
        <a href="dashboard_admin.php" style="display: inline-block; padding: 12px 25px;background-color: #007bff;color: white;text-align: center;text-decoration: none;font-size: 16px;border-radius: 5px;box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);transition: background-color 0.3s, transform 0.3s;box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);">Back to Dashboard</a>
    </div>
</body>
</html>

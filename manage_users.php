<?php
session_start();
include 'cek_session.php';

if ($_SESSION['role'] != 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

include 'koneksi.php';
$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font dan Icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Styling -->
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f4f8, #d9e2ec);
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            max-width: 1000px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            padding: 30px 40px;
        }

        h2 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 25px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }

        .add-user-btn,
        .back-btn {
            display: inline-block;
            padding: 12px 22px;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            color: #fff;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s ease;
        }

        .add-user-btn {
            background-color: #28a745;
            margin-bottom: 20px;
        }

        .add-user-btn:hover {
            background-color: #218838;
            transform: scale(1.03);
        }

        .back-btn {
            background-color: #007bff;
            margin-top: 20px;
        }

        .back-btn:hover {
            background-color: #0056b3;
            transform: scale(1.03);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #007bff;
            color: white;
            padding: 14px;
            text-align: left;
            font-size: 16px;
        }

        td {
            padding: 14px;
            background-color: #f9f9f9;
            border-bottom: 1px solid #ddd;
        }

        td a {
            margin-right: 10px;
            color: #007bff;
            font-weight: 500;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
            transition: 0.3s;
        }

        td a:hover {
            background-color: #e0e0e0;
        }

        /* Tombol edit & delete styled */
        .edit-btn {
            background-color: #ffc107;
            color: #000;
        }

        .delete-btn {
            background-color: #dc3545;
            color: #fff;
        }

        td a.edit-btn:hover {
            background-color: #e0a800;
        }

        td a.delete-btn:hover {
            background-color: #c82333;
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 20px;
            }

            th, td {
                font-size: 14px;
                padding: 10px;
            }

            .add-user-btn, .back-btn {
                font-size: 14px;
                padding: 10px 18px;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <h2><i class="fas fa-users-cog"></i> Manage Users</h2>

    <a href="tambah_user.php" class="add-user-btn"><i class="fas fa-user-plus"></i> Tambah Pengguna</a>

    <div class="user-list">
        <table>
            <tr>
                <th>Username</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
            <?php while ($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo ucfirst($user['role']); ?></td>
                    <td>
                        <a href="edit_user.php?id=<?php echo $user['id']; ?>" class="edit-btn"><i class="fas fa-edit"></i> Edit</a>
                        <a href="delete_user.php?id=<?php echo $user['id']; ?>" class="delete-btn"
                           onclick="return confirm('Yakin ingin menghapus user ini?')"><i class="fas fa-trash"></i> Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <a href="dashboard_admin.php" class="back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(to right, #e0f7fa, #ffffff);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }

        .dashboard-container {
            background-color: #fff;
            padding: 40px 35px;
            border-radius: 12px;
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
        }
        
        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
            font-size: 26px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        label {
            font-weight: 500;
            color: #555;
            font-size: 14px;
        }

        input, select {
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
            font-size: 15px;
            transition: border-color 0.3s, background-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #007bff;
            background-color: #fff;
        }

        button {
            padding: 12px;
            background-color: green;
            color: #000;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: green;
            transform: scale(1.03);
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .back-btn:hover {
            background-color: #0056b3;
            transform: scale(1.03);
        }

        @media (max-width: 600px) {
            .dashboard-container {
                padding: 25px 20px;
            }

            h2 {
                font-size: 22px;
            }

            button, .back-btn {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

<?php
session_start();
include 'cek_session.php';

if ($_SESSION['role'] != 'admin') {
    header('Location: dashboard_admin.php');
    exit();
}

include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "User not found!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $role = $_POST['role'];

    $updateQuery = "UPDATE users SET username = '$username', role = '$role' WHERE id = $id";
    if (mysqli_query($conn, $updateQuery)) {
        header('Location: manage_users.php');
    } else {
        echo "Failed to update user!";
    }
}
?>

    <div class="dashboard-container">
        <h2>Edit Pengguna</h2>

        <form action="edit_user.php?id=<?php echo $user['id']; ?>" method="POST">
            <div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo $user['username']; ?>" required>
            </div>

            <div>
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                    <option value="user" <?php if ($user['role'] == 'user') echo 'selected'; ?>>User</option>
                </select>
            </div>

            <button type="submit">Update User</button>
        </form>

        <a href="manage_users.php" class="back-btn">← Kembali ke Manage Users</a>
    </div>

</body>
</html>

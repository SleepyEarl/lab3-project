<?php
require_once 'config/config.php';
require_once 'auth.php';
requireAdmin();

$users = $conn->query("SELECT id, username, email, role FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .main-container {
            margin-left: 260px;
            padding: 40px;
        }

        /* Layout header elements cleanly side-by-side */
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-actions h2 {
            margin: 0;
        }

        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9fa;
            font-weight: bold;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        tr:hover {
            background: #fafafa;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 12px;
            color: #fff;
            border: none;
            cursor: pointer;
            display: inline-block;
        }

        .btn-primary {
            background: #df6514;
        }

        .btn-primary:hover {
            background: #b64714;
        }

        .btn-success {
            background: #b95310;
            font-size: 14px;
            padding: 8px 16px;
            font-weight: 600;
        }

        .btn-success:hover {
            background: #964b05;
        }

        .btn-danger {
            background: #bb0a0a59;
        }

        .btn-danger:hover {
            background: #ac2626e1;
        }

        .text-muted {
            color: #666;
            font-size: 12px;
            font-style: italic;
        }
    </style>
</head>

<body>

    <?php include 'navbar.php'; ?>

    <div class="main-container">
        
        <div class="header-actions">
            <h2>User Management</h2>
            <a href="add_user.php" class="btn btn-success">+ Add New User</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td>
                                <?php if ((int)$row['id'] !== (int)$_SESSION['user_id']): ?>
                                    <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-primary">Edit</a>
                                    <a href="delete_user.php?id=<?= $row['id'] ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Delete user?')">Delete</a>
                                <?php else: ?>
                                    <span class="text-muted">(Currently Using)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>

</html>
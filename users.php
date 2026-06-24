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
    <title>Manage Users</title>
    <style>
        /* Add your existing sidebar CSS here */
        .main-container { margin-left: 260px; padding: 40px; }
        .table-container { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .btn { padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; color: #fff; }
        .btn-edit { background: #FFAE6E; }
        .btn-danger { background: #DC2626; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="main-container">
        <h2>User Management</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <span class="role-badge <?= ($row['role'] === 'admin') ? 'badge-admin' : 'badge-staff' ?>">
                                <?= htmlspecialchars($row['role']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_user.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="delete_user.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete user?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

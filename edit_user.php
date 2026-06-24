<?php
require_once 'config/config.php';
require_once 'auth.php';
requireAdmin();

$id = $_GET['id'] ?? 0;

if (isset($_SESSION['user_id']) && (int)$id === (int)$_SESSION['user_id']) {
    die("Security Action: You cannot edit your own account from this management dashboard.");
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) die("User not found.");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit User | Inventory Sys</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f9; }
        
        .main-container {
            margin-left: 260px;
            padding: 40px 48px;
        }

        .form-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            max-width: 500px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #374151;
        }

        input[type="text"],
        input[type="email"],
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            border: none;
            text-align: center;
            flex: 1;
        }

        .btn-primary {
            background-color: #e06d21; 
            color: white;
        }

        .btn-danger {
            background-color: #FEE2E2;
            color: #DC2626;
        }

        .btn:hover {
            opacity: 0.9;
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>
    <div class="main-container">
        <div class="form-card">
            <h2 style="margin-top: 0; margin-bottom: 20px;">Edit User Details</h2>
            
            <form action="process_user.php" method="POST">
                <input type="hidden" name="id" value="<?= $user['id'] ?>">

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="role">Account Role</label>
                    <select id="role" name="role">
                        <option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>Staff</option>
                        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <div class="btn-group">
                    <button type="submit" name="action" value="update" class="btn btn-primary">Update User</button>
                    <a href="delete_user.php?id=<?= $user['id'] ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete User</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
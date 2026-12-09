<?php
require_once 'config.php';
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) { header('Location: admin-dashboard.php'); exit(); }
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Records - Admin Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0d1b2a; display: flex; justify-content: center; padding: 20px 0; }
        .app-container { width: 92%; max-width: 1280px; background-color: #f4f7fe; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        header { background: #ffffff; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .logo { font-size: 22px; font-weight: 700; color: #0b2545; text-decoration: none; }
        .main-layout { padding: 30px; }
        table { width: 100%; background: #ffffff; border-collapse: collapse; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #334155; }
        th { background: #f8fafc; font-weight: 600; }
    </style>
</head>
<body>
<div class="app-container">
    <header><a href="admin-dashboard.php" class="logo">JobConnect Admin</a><a href="admin-dashboard.php" style="color:#2563eb; font-weight:600; text-decoration:none;">Dashboard</a></header>
    <div class="main-layout">
        <h2 style="font-size:22px; color:#0f172a; margin-bottom:20px; font-weight:700;">Manage Registered Users</h2>
        <table>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th></tr>
            <?php while($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
                <td><span style="background:#eff6ff; color:#2563eb; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;"><?php echo $u['role']; ?></span></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
<?php
require_once 'config.php';
if (empty($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $uid);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();
$user = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : ['name' => 'Guest User', 'email' => 'guest@jobconnect.com', 'role' => 'jobseeker'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0d1b2a; display: flex; justify-content: center; padding: 20px 0; }
        .app-container { width: 92%; max-width: 1280px; background-color: #f4f7fe; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        header { background: #ffffff; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .logo { font-size: 22px; font-weight: 700; color: #0b2545; text-decoration: none; }
        .main-layout { padding: 30px; }
        .profile-card { background: #ffffff; border-radius: 12px; padding: 35px; box-shadow: 0 2px 6px rgba(0,0,0,0.03); display: flex; gap: 30px; align-items: center; border: 1px solid #e2e8f0; }
        .avatar { width: 100px; height: 100px; background: #0f172a; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 36px; font-weight: bold; }
        .details h2 { font-size: 22px; color: #0f172a; margin-bottom: 5px; font-weight: 700; }
        .details p { font-size: 14px; color: #64748b; margin-bottom: 8px; }
        .badge { background: #eff6ff; color: #2563eb; padding: 5px 12px; border-radius: 6px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
    </style>
</head>
<body>
<div class="app-container">
    <header><a href="index.php" class="logo">JobConnect</a><a href="dashboard.php" style="color:#2563eb; font-weight:600; text-decoration:none;">Dashboard</a></header>
    <div class="main-layout">
        <div class="profile-card">
            <div class="avatar"><?php echo strtoupper(substr($user['name'], 0, 1)); ?></div>
            <div class="details">
                <h2><?php echo htmlspecialchars($user['name']); ?></h2>
                <p><i class="fa-solid fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                <span class="badge"><?php echo htmlspecialchars($user['role']); ?></span>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<?php
require_once 'config.php';
$err = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    if($user === 'Admin' && $pass === '555') {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_logged'] = true;
        header("Location: admin-dashboard.php");
        exit();
    } else { $err = "Invalid admin credentials."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0d1b2a; display: flex; justify-content: center; padding: 20px 0; }
        .app-container { width: 92%; max-width: 1280px; background-color: #f4f7fe; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        header { background: #ffffff; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .logo { font-size: 22px; font-weight: 700; color: #0b2545; text-decoration: none; }
        .main-layout { padding: 30px; }
        .form-card { background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.03); max-width: 500px; margin: 0 auto; border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; background: #f8fafc; font-size: 14px; }
        .btn { padding: 12px 20px; background: #0f172a; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 15px; }
    </style>
</head>
<body>
<div class="app-container">
    <header><a href="index.php" class="logo">JobConnect</a></header>
    <div class="main-layout">
        <div class="form-card">
            <h2 style="font-size:22px; color:#0f172a; margin-bottom:20px; font-weight:700;">System Administrator Login</h2>
            <?php if(!empty($err)): ?><div style="background:#fee2e2; color:#991b1b; padding:10px; border-radius:6px; margin-bottom:15px; font-size:13px;"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" required></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" class="btn">Login as Admin</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
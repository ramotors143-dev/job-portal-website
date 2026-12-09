<?php
require_once 'config.php';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $pass !== '') {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ? AND role = 'employer' LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            if ($row && password_verify($pass, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = (int)$row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_role'] = 'employer';
                header('Location: dashboard.php');
                exit();
            }
        }
    }
    $err = 'Invalid employer email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Login - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0d1b2a; display: flex; justify-content: center; padding: 20px 0; }
        .app-container { width: 92%; max-width: 1280px; background-color: #f4f7fe; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        header { background: #ffffff; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .logo { font-size: 22px; font-weight: 700; color: #0b2545; text-decoration: none; }
        .main-layout { padding: 30px; }
        .hero-section { background: linear-gradient(rgba(15, 23, 42, 0.78), rgba(15, 23, 42, 0.78)), url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80') center/cover; border-radius: 16px; padding: 65px 40px; color: #fff; margin-bottom: 30px; }
        .form-card { background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.03); max-width: 600px; margin: 0 auto; border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid #cbd5e1; outline: none; background: #f8fafc; font-size: 14px; }
        .btn { padding: 12px 20px; background: #1e293b; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 15px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
<div class="app-container">
    <header><a href="index.php" class="logo">JobConnect</a><a href="company-register.php" style="color:#2563eb; font-weight:600; text-decoration:none;">Register Company</a></header>
    <div class="main-layout">
        <div class="hero-section">
            <h1 style="font-size:36px; margin-bottom:10px; font-weight:700;">Employer Portal Login</h1>
            <p style="color:#cbd5e1; font-size:16px;">Access your hiring dashboard and review posted job applications.</p>
        </div>
        <?php if(!empty($err)): ?><div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <div class="form-card">
            <form method="POST">
                <div class="form-group"><label>Business Email *</label><input type="email" name="email" class="form-control" required></div>
                <div class="form-group"><label>Password *</label><input type="password" name="password" class="form-control" required></div>
                <button type="submit" class="btn">Sign In to Dashboard</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_role = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="jobconnect-style.css">
</head>
<body>

<div class="app-container">
    <header>
        <a href="index.php" class="logo">JobConnect</a>
        <div>
            <span>Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong></span>
            <a href="logout.php" class="btn" style="margin-left: 15px; background: #1e293b; padding: 8px 16px;">Logout</a>
        </div>
    </header>

    <div class="main-layout">
        <div class="welcome-card">
            <h1><?php echo ($user_role == 'employer') ? 'Employer Dashboard' : 'Job Seeker Dashboard'; ?></h1>
            <p>Manage your profile, applications, and job postings from one central place.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Account Type</h3>
                <div class="number" style="text-transform: capitalize;"><?php echo htmlspecialchars($user_role); ?></div>
            </div>
            <div class="stat-card">
                <h3>Profile Status</h3>
                <div class="number" style="color: #16a34a;">Active</div>
            </div>
            <div class="stat-card">
                <h3>Quick Action</h3>
                <div style="margin-top: 5px;">
                    <?php if($user_role == 'employer'): ?>
                        <a href="post-job.php" class="btn" style="padding: 8px 16px;">Post New Job</a>
                    <?php else: ?>
                        <a href="jobs.php" class="btn" style="padding: 8px 16px;">Browse Jobs</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
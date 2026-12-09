<?php
require_once 'config.php';
require_once 'application-status.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['user_logged_in']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

ensureApplicationStatusColumns($conn);

$userId = (int)$_SESSION['user_id'];
$st = $conn->prepare('SELECT id, job_title, applied_at, status, status_updated_at FROM applications WHERE user_id = ? ORDER BY id DESC');
$st->bind_param('i', $userId);
$st->execute();
$apps = $st->get_result()->fetch_all(MYSQLI_ASSOC);

$count = array_fill_keys(appStatuses(), 0);
foreach ($apps as $a) {
    $s = in_array($a['status'], appStatuses(), true) ? $a['status'] : 'Pending';
    $count[$s]++;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications - JobConnect</title>
    <style>
        /* Same design as the Home page (index.php) */
        * { box-sizing: border-box; }
        html { background-color: #0f172a; }
        body { background-color: #0f172a; color: #f8fafc; font-family: 'Inter', 'Segoe UI', Arial, sans-serif; margin: 0; padding: 24px 16px; min-height: 100vh; }

        .app-container { max-width: 1200px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.3); position: relative; }

        header { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #0f172a; font-size: 30px; font-weight: 700; text-decoration: none; }
        .nav-center { display: flex; align-items: center; }
        .nav-center a { color: #475569; text-decoration: none; margin: 0 14px; padding: 6px 0; border-bottom: 2px solid transparent; transition: color 0.2s, border-color 0.2s; }
        .nav-center a:hover, .nav-center a.active-nav { color: #0284c7; font-weight: 600; border-bottom-color: #0284c7; }
        .nav-right { display: flex; align-items: center; gap: 15px; }
        .user-greeting { font-size: 14px; font-weight: 600; color: #334155; }
        .btn-logout { color: #ef4444; text-decoration: none; font-weight: 600; }

        .main-content { padding: 30px; background-color: #ffffff; color: #1e293b; min-height: 520px; }
        .page-title { color: #0f172a; font-size: 26px; font-weight: 700; margin: 0 0 4px; }
        .page-sub { color: #64748b; font-size: 15px; margin: 0 0 24px; }

        /* status boxes */
        .cards { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 26px; }
        .cc { background-color: #1e293b; border: 1px solid #334155; border-radius: 8px; padding: 18px 20px; color: #ffffff; transition: transform 0.2s; }
        .cc:hover { transform: translateY(-3px); }
        .cc b { display: block; font-size: 30px; font-weight: 700; }
        .cc span { font-size: 12px; color: #94a3b8; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
        .cc.c1 b { color: #fcd34d; } .cc.c2 b { color: #38bdf8; } .cc.c3 b { color: #4ade80; } .cc.c4 b { color: #c084fc; } .cc.c5 b { color: #f87171; }

        /* table */
        .box { border: 1px solid #e2e8f0; border-radius: 10px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; color: #64748b; background-color: #f8fafc; padding: 14px 16px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 16px; border-bottom: 1px solid #e2e8f0; color: #475569; }
        tr:last-child td { border-bottom: none; }
        td strong { color: #0f172a; }
        .empty { text-align: center; color: #64748b; padding: 40px 10px; }
        .small { font-size: 12px; color: #94a3b8; }

        .st-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .st-pending { background: #fef3c7; color: #92400e; }
        .st-shortlisted { background: #e0f2fe; color: #0369a1; }
        .st-selected { background: #dcfce7; color: #15803d; }
        .st-hired { background: #f3e8ff; color: #7e22ce; }
        .st-rejected { background: #fee2e2; color: #b91c1c; }

        @media (max-width: 768px) {
            header { flex-direction: column; gap: 12px; padding: 15px; }
            .nav-center { flex-wrap: wrap; justify-content: center; }
            .main-content { padding: 16px; }
            .cards { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
<div class="app-container">

    <header>
        <a href="index.php" class="logo">JobConnect</a>
        <div class="nav-center">
            <a href="index.php">Home</a>
            <a href="jobs.php">Find Jobs</a>
            <a href="companies.php">Companies</a>
            <a href="career-advice.php">Career Advice</a>
            <a href="plans.php">My Plan</a>
            <a href="my-applications.php" class="active-nav">My Applications</a>
        </div>
        <div class="nav-right">
            <span class="user-greeting">Hello, <?php echo htmlspecialchars(strtoupper((string)($_SESSION['user_name'] ?? ''))); ?></span>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </header>

    <div class="main-content">
        <h1 class="page-title">My Applications</h1>
        <p class="page-sub">Track the status of every job you applied for.</p>

        <div class="cards">
            <?php $ci = 1; foreach (appStatuses() as $s): ?>
                <div class="cc c<?php echo $ci++; ?>"><b><?php echo (int)$count[$s]; ?></b><span><?php echo $s; ?></span></div>
            <?php endforeach; ?>
        </div>

        <div class="box">
            <table>
                <thead><tr><th>Job</th><th>Applied on</th><th>Status</th><th>Last update</th></tr></thead>
                <tbody>
                <?php if (!$apps): ?>
                    <tr><td colspan="4" class="empty">You have not applied for any job yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($apps as $a): ?>
                    <?php $s = in_array($a['status'], appStatuses(), true) ? $a['status'] : 'Pending'; ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($a['job_title']); ?></strong></td>
                        <td><?php echo htmlspecialchars(date('d M Y', strtotime($a['applied_at']))); ?></td>
                        <td><span class="st-badge <?php echo appStatusClass($s); ?>"><?php echo $s; ?></span></td>
                        <td class="small"><?php echo $a['status_updated_at'] ? htmlspecialchars(date('d M Y, h:i A', strtotime($a['status_updated_at']))) : '-'; ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php include 'chat-widget.php'; ?>
</div>
</body>
</html>

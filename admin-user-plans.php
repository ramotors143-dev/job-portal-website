<?php
/*
 * Admin: which user chose which plan.
 * Shows every Job Seeker, the plan he/she bought (or Free), start and end date, active or expired,
 * and how many job applications were used out of the plan limit.
 */
require_once 'config.php';
require_once 'admin-plan-guard.php';
require_once 'plan-config.php';

$q    = trim((string)($_GET['q'] ?? ''));
$fplan = trim((string)($_GET['plan'] ?? ''));
$fst  = trim((string)($_GET['status'] ?? ''));

/* plan names for the filter */
$planOptions = [];
try {
    $r = $conn->query('SELECT DISTINCT plan_label FROM user_subscriptions ORDER BY plan_label');
    while ($r && ($x = $r->fetch_assoc())) { $planOptions[] = (string)$x['plan_label']; }
} catch (Throwable $e) { /* ignore */ }

$sql = "SELECT u.id, u.name, u.email, u.created_at,
               s.plan_label, s.plan_key, s.price, s.days, s.app_limit, s.start_at, s.end_at,
               (s.end_at > NOW()) AS is_active,
               f.plan_label AS first_label, f.price AS first_price, f.start_at AS first_start,
               (SELECT COUNT(*) FROM user_subscriptions WHERE user_id = u.id) AS plan_changes
        FROM users u
        LEFT JOIN user_subscriptions s
               ON s.id = (SELECT MAX(id) FROM user_subscriptions WHERE user_id = u.id)
        LEFT JOIN user_subscriptions f
               ON f.id = (SELECT MIN(id) FROM user_subscriptions WHERE user_id = u.id)
        WHERE u.role = 'job_seeker'";
$params = []; $types = '';
if ($q !== '') {
    $sql .= ' AND (u.name LIKE ? OR u.email LIKE ?)';
    $like = '%' . $q . '%'; $params[] = $like; $params[] = $like; $types .= 'ss';
}
if ($fplan !== '') {
    $sql .= ' AND s.plan_label = ?'; $params[] = $fplan; $types .= 's';
}
if ($fst === 'active')  { $sql .= ' AND s.end_at > NOW()'; }
if ($fst === 'expired') { $sql .= ' AND s.end_at <= NOW()'; }
if ($fst === 'none')    { $sql .= ' AND s.id IS NULL'; }
$sql .= ' ORDER BY u.id DESC LIMIT 500';

$rows = [];
$stmt = $conn->prepare($sql);
if ($stmt) {
    if ($params) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $res = $stmt->get_result();
    while ($res && ($row = $res->fetch_assoc())) { $rows[] = $row; }
}

$total = count($rows); $active = 0; $paid = 0; $expired = 0;
foreach ($rows as &$row) {
    $st = userPlanStatus($conn, (int)$row['id']);
    $row['used']  = (int)($st['used'] ?? 0);
    $row['limit'] = $st['limit'] ?? null;
    if ($row['plan_label'] !== null) {
        if ((int)$row['is_active'] === 1) { $active++; } else { $expired++; }
        if ((int)$row['price'] > 0) { $paid++; }
    }
}
unset($row);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Plans - JobConnect Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        body { background: linear-gradient(180deg, #02050d 0%, #040a1a 60%, #061230 100%); color: #e2e8f0; min-height: 100vh; display: flex; }

        /* Sidebar (same look as Admin Dashboard) */
        .sidebar { width: 280px; min-height: 100vh; background: linear-gradient(180deg, #000206 0%, #010612 100%); padding: 26px 16px; position: sticky; top: 0; align-self: flex-start; height: 100vh; overflow-y: auto; border-right: 1px solid rgba(255,255,255,0.06); flex-shrink: 0; }
        .sidebar .brand { font-size: 24px; font-weight: 800; color: #2a8fe8; text-align: center; margin-bottom: 28px; }
        .sidebar a { display: flex; align-items: center; gap: 14px; color: #e2e8f0; text-decoration: none; font-size: 15px; font-weight: 600; padding: 13px 16px; border-radius: 10px; margin-bottom: 8px; transition: background .2s; }
        .sidebar a i { width: 20px; text-align: center; color: #93c5fd; }
        .sidebar a:hover { background: rgba(255,255,255,0.06); }
.sidebar a.on { background: #1d2a44; color: #fff; box-shadow: none; }
        .sidebar a.on i { color: #fff; }
        .sidebar a.out, .sidebar a.out i { color: #fb7185; }

        .main { flex: 1; padding: 34px 40px 60px; min-width: 0; }
        h1 { font-size: 30px; font-weight: 800; color: #fff; }
        .sub { color: #cbd5e1; font-size: 14px; margin: 4px 0 18px; padding-bottom: 16px; border-bottom: 1px solid rgba(59,130,246,0.45); }

        .flash { padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; line-height: 1.6; }
        .flash.ok { background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.5); color: #86efac; }
        .flash.err { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.5); color: #fca5a5; }

        .grid { display: grid; grid-template-columns: 1fr 380px; gap: 22px; align-items: start; }
        .card { background: #0f1f3d; border: 1px solid rgba(59,130,246,0.55); border-radius: 14px; box-shadow: 0 8px 24px rgba(0,0,0,0.35); padding: 22px; }
        .card h2 { font-size: 18px; color: #fff; margin-bottom: 14px; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .6px; color: #bfdbfe; padding: 12px 10px; background: #1b3a73; }
        th:first-child { border-radius: 8px 0 0 8px; } th:last-child { border-radius: 0 8px 8px 0; }
        td { padding: 14px 10px; border-bottom: 1px solid rgba(96,165,250,0.2); vertical-align: top; color: #e2e8f0; }
        .pname { font-weight: 700; color: #fff; }
        .pkey { font-size: 11px; color: #93c5fd; }
        .tag { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 20px; margin-top: 4px; }
        .tag.live { background: rgba(34,197,94,0.2); color: #86efac; }
        .tag.hid { background: rgba(148,163,184,0.25); color: #cbd5e1; }
        .tag.pop { background: rgba(13,140,255,0.3); color: #bfdbfe; margin-left: 4px; }

        .acts { display: flex; flex-wrap: wrap; gap: 6px; }
        .btn { border: none; border-radius: 8px; padding: 7px 12px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-edit { background: rgba(13,140,255,0.3); color: #bfdbfe; }
        .btn-hide { background: rgba(245,158,11,0.25); color: #fcd34d; }
        .btn-del { background: rgba(239,68,68,0.25); color: #fca5a5; }
        .btn-edit:hover, .btn-hide:hover, .btn-del:hover { filter: brightness(1.25); }
        .btn-main { background: #0d8cff; color: #fff; width: 100%; padding: 12px; font-size: 14px; box-shadow: 0 0 16px rgba(13,140,255,0.45); }
        .btn-light { background: rgba(148,163,184,0.25); color: #e2e8f0; }

        label { display: block; font-size: 13px; font-weight: 600; color: #dbeafe; margin: 12px 0 5px; }
        input[type=text], input[type=number], textarea { width: 100%; padding: 10px 12px; border: 1px solid rgba(147,197,253,0.4); border-radius: 8px; font-size: 14px; background: #091529; color: #fff; }
        input::placeholder, textarea::placeholder { color: #7f9cc8; }
        input:focus, textarea:focus { outline: none; border-color: #38bdf8; box-shadow: 0 0 0 2px rgba(56,189,248,0.25); }
        input[readonly] { opacity: .6; }
        textarea { min-height: 110px; resize: vertical; }
        .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .hint { font-size: 12px; color: #bfdbfe; margin-top: 4px; line-height: 1.5; }
        .check { display: flex; align-items: center; gap: 8px; margin: 12px 0 0; font-weight: 600; font-size: 14px; }
        .check input { width: 17px; height: 17px; }
        .note { background: #091529; border: 1px solid rgba(96,165,250,0.4); color: #dbeafe; border-radius: 10px; padding: 12px 14px; font-size: 13px; line-height: 1.6; margin-top: 16px; }
        .errs { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.5); color: #fca5a5; border-radius: 10px; padding: 10px 14px; font-size: 13px; margin-bottom: 8px; line-height: 1.7; }

        @media (max-width: 1100px) { .grid { grid-template-columns: 1fr; } .scroll { overflow-x: auto; } }
        @media (max-width: 800px) { body { flex-direction: column; } .sidebar { width: 100%; height: auto; min-height: 0; position: static; } .main { padding: 24px 18px 50px; } }
    
        .tbl { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tbl th { text-align: left; color: #93c5fd; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; padding: 10px 12px; border-bottom: 1px solid rgba(59,130,246,.45); white-space: nowrap; }
        .tbl td { padding: 12px; border-bottom: 1px solid rgba(59,130,246,.2); vertical-align: middle; }
        .tbl tr:hover td { background: rgba(59,130,246,.08); }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .pill.act { background: rgba(34,197,94,.2); color: #86efac; }
        .pill.exp { background: rgba(239,68,68,.2); color: #fca5a5; }
        .pill.none { background: rgba(148,163,184,.25); color: #cbd5e1; }
        .pill.plan { background: rgba(56,189,248,.2); color: #7dd3fc; }
        .bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
        .bar input, .bar select { background: #0a1429; color: #fff; border: 1px solid rgba(96,165,250,.5); border-radius: 8px; padding: 10px 12px; font-size: 14px; }
        .bar input { min-width: 260px; }
        .bar button { background: #1e90ff; color: #fff; border: 0; border-radius: 8px; padding: 10px 18px; font-weight: 700; cursor: pointer; }
        .small { color: #94a3b8; font-size: 12px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
        .stat { background: #0f1f3d; border: 1px solid rgba(59,130,246,.55); border-radius: 12px; padding: 16px 18px; }
        .stat b { display: block; font-size: 28px; color: #fff; }
        .stat span { font-size: 12px; color: #93c5fd; font-weight: 700; text-transform: uppercase; }
        .wrap { overflow-x: auto; }
        @media (max-width: 800px) { .stats { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">JobConnect Admin</div>
    <a href="admin-dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
    <a href="admin-applications.php"><i class="fa-solid fa-file-lines"></i> Manage Applications</a>
    <a href="admin-manage-jobs.php"><i class="fa-solid fa-briefcase"></i> Manage Jobs</a>
    <a href="admin-manage-users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
    <a href="admin-manage-companies.php"><i class="fa-solid fa-building"></i> Manage Companies</a>
    <a href="admin-manage-plans.php"><i class="fa-solid fa-crown"></i> Manage Plans</a>
    <a href="admin-user-plans.php" class="on"><i class="fa-solid fa-user-tag"></i> User Plans</a>
    <a href="admin-contact-messages.php"><i class="fa-solid fa-envelope"></i> Contact Messages</a>
    <a href="admin-logout.php" class="out"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="main">
    <h1>User Plans</h1>
    <p class="sub">See which user selected which plan, when it started and ends, and how many applications are used.</p>

    <div class="stats">
        <div class="stat"><b><?php echo (int)$total; ?></b><span>Users shown</span></div>
        <div class="stat"><b><?php echo (int)$active; ?></b><span>Active plans</span></div>
        <div class="stat"><b><?php echo (int)$paid; ?></b><span>Paid plans</span></div>
        <div class="stat"><b><?php echo (int)$expired; ?></b><span>Expired plans</span></div>
    </div>

    <form class="bar" method="get">
        <input type="text" name="q" value="<?php echo htmlspecialchars($q, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Search name or email">
        <select name="plan">
            <option value="">All plans</option>
            <?php foreach ($planOptions as $p): ?>
                <option value="<?php echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $p === $fplan ? 'selected' : ''; ?>><?php echo htmlspecialchars($p, ENT_QUOTES, 'UTF-8'); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="status">
            <option value="">Any status</option>
            <option value="active" <?php echo $fst === 'active' ? 'selected' : ''; ?>>Active</option>
            <option value="expired" <?php echo $fst === 'expired' ? 'selected' : ''; ?>>Expired</option>
            <option value="none" <?php echo $fst === 'none' ? 'selected' : ''; ?>>No plan</option>
        </select>
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Filter</button>
    </form>

    <div class="card wrap">
        <table class="tbl">
            <thead>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Plan selected</th><th>Plan updated (current)</th><th>Price</th><th>Start</th><th>End</th><th>Status</th><th>Applications used</th></tr>
            </thead>
            <tbody>
            <?php if (!$rows): ?>
                <tr><td colspan="10" class="small">No users found.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?php echo (int)$r['id']; ?></td>
                    <td><strong><?php echo htmlspecialchars((string)$r['name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td><?php echo htmlspecialchars((string)$r['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php
                        if ($r['first_label'] === null) { echo '<span class="pill none">No plan</span>'; }
                        else {
                            echo '<span class="pill plan">' . htmlspecialchars((string)$r['first_label'], ENT_QUOTES, 'UTF-8') . '</span>';
                            echo '<div class="small">' . ($r['first_start'] ? date('d M Y', strtotime((string)$r['first_start'])) : '') . '</div>';
                        }
                    ?></td>
                    <td><?php
                        if ($r['plan_label'] === null) { echo '<span class="pill none">No plan</span>'; }
                        else {
                            echo '<span class="pill plan">' . htmlspecialchars((string)$r['plan_label'], ENT_QUOTES, 'UTF-8') . '</span>';
                            echo (int)$r['plan_changes'] > 1
                                ? '<div class="small">Updated (' . ((int)$r['plan_changes'] - 1) . ' time' . ((int)$r['plan_changes'] > 2 ? 's' : '') . ')</div>'
                                : '<div class="small">Not updated</div>';
                        }
                    ?></td>
                    <td><?php echo $r['plan_label'] === null ? '-' : ((int)$r['price'] > 0 ? '&#8377;' . (int)$r['price'] : 'Free'); ?></td>
                    <td><?php echo $r['start_at'] ? date('d M Y', strtotime((string)$r['start_at'])) : '-'; ?></td>
                    <td><?php echo $r['end_at'] ? date('d M Y', strtotime((string)$r['end_at'])) : '-'; ?></td>
                    <td><?php
                        if ($r['plan_label'] === null) { echo '<span class="pill none">No plan</span>'; }
                        elseif ((int)$r['is_active'] === 1) { echo '<span class="pill act">Active</span>'; }
                        else { echo '<span class="pill exp">Expired</span>'; }
                    ?></td>
                    <td><?php
                        if ($r['plan_label'] === null) { echo '-'; }
                        else {
                            $lim = ($r['limit'] === null || (int)$r['limit'] <= 0) ? 'Unlimited' : (int)$r['limit'];
                            echo (int)$r['used'] . ' / ' . $lim;
                        }
                    ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

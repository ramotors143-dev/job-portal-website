<?php
/*
 * Admin: Plan Management
 *  - Add a new plan
 *  - Edit price, validity, applications, features
 *  - Hide / show a plan on the website
 *  - Delete a plan (users who already bought it keep their subscription)
 *
 * The website (signup, plans, payment) reads plans from the "plans" table, so every change shows up there at once.
 */
require_once 'config.php';
require_once 'admin-plan-guard.php';
require_once 'plan-config.php';

try {
    ensurePlanTables($conn);
} catch (Throwable $e) {
    die('Could not prepare the plan tables: ' . planEsc($e->getMessage()));
}

if (empty($_SESSION['plan_csrf'])) {
    $_SESSION['plan_csrf'] = bin2hex(random_bytes(16));
}
$csrf = $_SESSION['plan_csrf'];

$flashOk  = $_SESSION['plan_flash_ok'] ?? '';
$flashErr = $_SESSION['plan_flash_err'] ?? '';
unset($_SESSION['plan_flash_ok'], $_SESSION['plan_flash_err']);

function planRedirect(string $ok = '', string $err = ''): void
{
    if ($ok !== '')  { $_SESSION['plan_flash_ok']  = $ok; }
    if ($err !== '') { $_SESSION['plan_flash_err'] = $err; }
    header('Location: admin-manage-plans.php');
    exit();
}

function planSlug(string $label): string
{
    $s = strtolower(trim($label));
    $s = preg_replace('/[^a-z0-9]+/', '_', $s);
    $s = trim((string)$s, '_');
    if ($s === '') {
        $s = 'plan';
    }
    return substr($s, 0, 16);
}

$formErrors = [];
$edit = null;   // plan being edited (array) or null

/* ---------- Actions ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        planRedirect('', 'Security check failed. Please try again.');
    }

    $action = (string)($_POST['action'] ?? '');
    $id     = (int)($_POST['id'] ?? 0);

    try {
        /* ---- Delete ---- */
        if ($action === 'delete') {
            $cur = $conn->prepare('SELECT plan_key, label FROM plans WHERE id = ? LIMIT 1');
            $cur->bind_param('i', $id);
            $cur->execute();
            $r = $cur->get_result();
            $p = $r ? $r->fetch_assoc() : null;
            $cur->close();

            if (!$p) {
                planRedirect('', 'Plan not found.');
            }
            if ($p['plan_key'] === 'free') {
                planRedirect('', 'The Free plan cannot be deleted (the website needs it). You can edit it instead.');
            }

            $keep = $conn->prepare(
                'SELECT COUNT(*) AS c FROM user_subscriptions s
                 WHERE s.plan_key = ? AND s.end_at > NOW()
                   AND s.id = (SELECT MAX(id) FROM user_subscriptions WHERE user_id = s.user_id)'
            );
            $keep->bind_param('s', $p['plan_key']);
            $keep->execute();
            $kr = $keep->get_result();
            $active = (int)(($kr ? $kr->fetch_assoc() : ['c' => 0])['c']);
            $keep->close();

            $del = $conn->prepare('DELETE FROM plans WHERE id = ?');
            $del->bind_param('i', $id);
            $del->execute();
            $del->close();

            $msg = 'Plan "' . $p['label'] . '" deleted.';
            if ($active > 0) {
                $msg .= ' ' . $active . ' user(s) who already bought it keep their subscription until it ends.';
            }
            planRedirect($msg);
        }

        /* ---- Show / hide on the website ---- */
        if ($action === 'toggle') {
            $cur = $conn->prepare('SELECT plan_key, is_active FROM plans WHERE id = ? LIMIT 1');
            $cur->bind_param('i', $id);
            $cur->execute();
            $r = $cur->get_result();
            $p = $r ? $r->fetch_assoc() : null;
            $cur->close();

            if (!$p) {
                planRedirect('', 'Plan not found.');
            }
            if ($p['plan_key'] === 'free') {
                planRedirect('', 'The Free plan must always stay visible.');
            }
            $new = ((int)$p['is_active'] === 1) ? 0 : 1;
            $up = $conn->prepare('UPDATE plans SET is_active = ?, updated_at = NOW() WHERE id = ?');
            $up->bind_param('ii', $new, $id);
            $up->execute();
            $up->close();
            planRedirect($new ? 'Plan is now visible on the website.' : 'Plan is now hidden from the website (current users keep it).');
        }

        /* ---- Add / Edit ---- */
        if ($action === 'save') {
            $label    = trim((string)($_POST['label'] ?? ''));
            $price    = (int)($_POST['price'] ?? 0);
            $period   = trim((string)($_POST['period_text'] ?? ''));
            $days     = (int)($_POST['days'] ?? 0);
            $limit    = (int)($_POST['app_limit'] ?? 0);
            $features = trim((string)($_POST['features'] ?? ''));
            $popular  = !empty($_POST['is_popular']) ? 1 : 0;
            $active   = !empty($_POST['is_active']) ? 1 : 0;
            $sort     = (int)($_POST['sort_order'] ?? 0);

            // keep features tidy: one per line, max 10
            $featLines = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", '', $features))), 'strlen'));
            $featLines = array_slice($featLines, 0, 10);
            $features  = implode("\n", $featLines);

            $existingKey = '';
            if ($id > 0) {
                $cur = $conn->prepare('SELECT plan_key FROM plans WHERE id = ? LIMIT 1');
                $cur->bind_param('i', $id);
                $cur->execute();
                $r = $cur->get_result();
                $row = $r ? $r->fetch_assoc() : null;
                $cur->close();
                if (!$row) {
                    planRedirect('', 'Plan not found.');
                }
                $existingKey = (string)$row['plan_key'];
            }
            $isFree = ($existingKey === 'free');
            if ($isFree) {
                $price  = 0;
                $active = 1;
            }

            if ($label === '' || mb_strlen($label) > 60) {
                $formErrors[] = 'Plan name is required (max 60 characters).';
            }
            if ($price < 0 || $price > 100000) {
                $formErrors[] = 'Price must be between 0 and 100000.';
            }
            if (!$isFree && $price <= 0) {
                $formErrors[] = 'A paid plan needs a price above 0 (only the Free plan can be 0).';
            }
            if ($days < 1 || $days > 3650) {
                $formErrors[] = 'Validity must be between 1 and 3650 days.';
            }
            if ($limit < 0 || $limit > 100000) {
                $formErrors[] = 'Applications must be between 0 and 100000 (0 = unlimited).';
            }
            if (mb_strlen($period) > 30) {
                $formErrors[] = 'Billing text is too long (max 30 characters).';
            }

            if (!$formErrors) {
                if ($popular) {
                    $conn->query('UPDATE plans SET is_popular = 0');
                }

                if ($id > 0) {
                    $up = $conn->prepare(
                        'UPDATE plans SET label = ?, price = ?, period_text = ?, days = ?, app_limit = ?, features = ?,
                                is_active = ?, is_popular = ?, sort_order = ?, updated_at = NOW() WHERE id = ?'
                    );
                    $up->bind_param('sisiisiiii', $label, $price, $period, $days, $limit, $features, $active, $popular, $sort, $id);
                    $up->execute();
                    $up->close();
                    planRedirect('Plan "' . $label . '" updated. The website shows the new details now. Users who already bought it keep their old plan.');
                }

                // new plan: make a unique key from the name
                $base = planSlug($label);
                $key  = $base;
                $n    = 2;
                $chk  = $conn->prepare('SELECT id FROM plans WHERE plan_key = ? LIMIT 1');
                while (true) {
                    $chk->bind_param('s', $key);
                    $chk->execute();
                    $chk->store_result();
                    if ($chk->num_rows === 0) {
                        break;
                    }
                    $key = substr($base, 0, 16) . '_' . $n;
                    $n++;
                }
                $chk->close();

                $ins = $conn->prepare(
                    'INSERT INTO plans (plan_key, label, price, period_text, days, app_limit, features, is_active, is_popular, sort_order)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $ins->bind_param('ssisiisiii', $key, $label, $price, $period, $days, $limit, $features, $active, $popular, $sort);
                $ins->execute();
                $ins->close();
                planRedirect('Plan "' . $label . '" added.' . ($active ? ' It is live on the website.' : ' It is hidden for now.'));
            }

            // validation failed: show the form again with what the admin typed
            $edit = [
                'id' => $id, 'key' => $existingKey, 'label' => $label, 'price' => $price, 'period' => $period,
                'days' => $days, 'limit' => $limit, 'features' => $featLines, 'active' => (bool)$active,
                'popular' => (bool)$popular, 'sort' => $sort,
            ];
        }
    } catch (Throwable $e) {
        planRedirect('', 'Something went wrong: ' . $e->getMessage());
    }
}

/* ---------- Load plans + numbers ---------- */
$editId = (int)($_GET['edit'] ?? 0);
$plans  = [];
$res = $conn->query('SELECT * FROM plans ORDER BY sort_order ASC, price ASC, id ASC');
while ($res && ($r = $res->fetch_assoc())) {
    $plans[] = planFromRow($r);
}

$activeSubs = [];
$res = $conn->query(
    'SELECT s.plan_key, COUNT(*) AS c FROM user_subscriptions s
     WHERE s.end_at > NOW() AND s.id = (SELECT MAX(id) FROM user_subscriptions WHERE user_id = s.user_id)
     GROUP BY s.plan_key'
);
while ($res && ($r = $res->fetch_assoc())) {
    $activeSubs[$r['plan_key']] = (int)$r['c'];
}
$totalSubs = [];
$res = $conn->query('SELECT plan_key, COUNT(*) AS c FROM user_subscriptions GROUP BY plan_key');
while ($res && ($r = $res->fetch_assoc())) {
    $totalSubs[$r['plan_key']] = (int)$r['c'];
}

if ($edit === null && $editId > 0) {
    foreach ($plans as $pl) {
        if ($pl['id'] === $editId) {
            $edit = $pl;
            break;
        }
    }
}

$f = $edit ?? ['id' => 0, 'key' => '', 'label' => '', 'price' => 299, 'period' => '', 'days' => 30, 'limit' => 10, 'features' => [], 'active' => true, 'popular' => false, 'sort' => count($plans) + 1];
$isFreeEdit = ($f['key'] === 'free');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Management - JobConnect Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        body { background: radial-gradient(ellipse at 60% 80%, #06142f 0%, #030b1c 45%, #02060f 100%); background-attachment: fixed; color: #e2e8f0; min-height: 100vh; display: flex; }
        
		/* Sidebar (same look as Admin Dashboard) */
        .sidebar {
    width: 280px;
    background-color:#07132c;
    padding: 24px 20px;
    display: flex;
    flex-direction: column;
    border-right: 1px solid var(--border-color);
    box-shadow: 4px 0 24px rgba(0, 0, 0, 0.2);
}
        .sidebar .brand { font-size: 24px; font-weight: 800; color: #2a8fe8; text-align: center; margin-bottom: 28px; }
        .sidebar a { display: flex; align-items: center; gap: 14px; color: #e2e8f0; text-decoration: none; font-size: 15px; font-weight: 600; padding: 13px 16px; border-radius: 10px; margin-bottom: 8px; transition: background .2s; }
        .sidebar a i { width: 20px; text-align: center; color: #93c5fd; }
        .sidebar a:hover { background: rgba(59,130,246,0.25); }
        .sidebar a.on { background: #2f86e8; color: #fff; box-shadow: 0 0 14px rgba(47,134,232,0.5); }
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
    </style>
</head>
<body>

<div class="sidebar">
    <div class="brand">JobConnect Admin</div>
    <a href="admin-dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
     <li><a href="admin-applications.php" class="active"><i class="fa-solid fa-file-invoice"></i> Manage Applications</a></li>
    <a href="admin-manage-jobs.php"><i class="fa-solid fa-briefcase"></i> Manage Jobs</a>
    <a href="admin-manage-users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
    <a href="admin-manage-companies.php"><i class="fa-solid fa-building"></i> Manage Companies</a>
    <a href="admin-manage-plans.php" class="on"><i class="fa-solid fa-crown"></i> Manage Plans</a>
    <a href="admin-contact-messages.php"><i class="fa-solid fa-envelope"></i> Contact Messages</a>
    <a href="admin-manage-articles.php"><i class="fa-solid fa-newspaper"></i> Career Advice</a>
	<li><a href="admin-user-plans.php"><i class="fa-solid fa-user-tag"></i> User Plans</a></li>
    <a href="admin-logout.php" class="out"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="main">
    <h1>Plan Management</h1>
    <p class="sub">Create and control all website plans. Changes appear on the website at once.</p>

    <?php if ($flashOk !== ''): ?><div class="flash ok"><i class="fa-solid fa-circle-check"></i> <?php echo planEsc($flashOk); ?></div><?php endif; ?>
    <?php if ($flashErr !== ''): ?><div class="flash err"><i class="fa-solid fa-circle-exclamation"></i> <?php echo planEsc($flashErr); ?></div><?php endif; ?>

    <div class="grid">

        <!-- Plans list -->
        <div class="card">
            <h2>All plans (<?php echo count($plans); ?>)</h2>
            <div class="scroll">
            <table>
                <thead>
                <tr>
                    <th>Plan</th><th>Price</th><th>Validity</th><th>Applications</th><th>Users</th><th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($plans as $pl): ?>
                    <?php
                    $act = $activeSubs[$pl['key']] ?? 0;
                    $tot = $totalSubs[$pl['key']] ?? 0;
                    $confirmText = 'Delete "' . $pl['label'] . '"?' . ($act > 0 ? ' ' . $act . ' user(s) have this plan right now. They keep it until it ends.' : '') . ' This cannot be undone.';
                    ?>
                    <tr>
                        <td>
                            <div class="pname"><?php echo planEsc($pl['label']); ?></div>
                            <div class="pkey">key: <?php echo planEsc($pl['key']); ?></div>
                            <span class="tag <?php echo $pl['active'] ? 'live' : 'hid'; ?>"><?php echo $pl['active'] ? 'Live' : 'Hidden'; ?></span>
                            <?php if ($pl['popular']): ?><span class="tag pop">Most popular</span><?php endif; ?>
                        </td>
                        <td><?php echo $pl['price'] > 0 ? '&#8377;' . (int)$pl['price'] : 'Free'; ?><div class="pkey"><?php echo planEsc($pl['period']); ?></div></td>
                        <td><?php echo (int)$pl['days']; ?> days</td>
                        <td><?php echo planEsc(planLimitText($pl)); ?></td>
                        <td><strong><?php echo (int)$act; ?></strong> active<div class="pkey"><?php echo (int)$tot; ?> total</div></td>
                        <td>
                            <div class="acts">
                                <a class="btn btn-edit" href="admin-manage-plans.php?edit=<?php echo (int)$pl['id']; ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                                <?php if ($pl['key'] !== 'free'): ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="csrf" value="<?php echo planEsc($csrf); ?>">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?php echo (int)$pl['id']; ?>">
                                        <button class="btn btn-hide" type="submit"><?php echo $pl['active'] ? 'Hide' : 'Show'; ?></button>
                                    </form>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm(<?php echo planEsc(json_encode($confirmText)); ?>);">
                                        <input type="hidden" name="csrf" value="<?php echo planEsc($csrf); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int)$pl['id']; ?>">
                                        <button class="btn btn-del" type="submit"><i class="fa-solid fa-trash"></i> Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>

            <div class="note">
                <strong>Safe deletion:</strong> when a user buys a plan, a separate copy of it is saved in their subscription record
                (price, days, applications). Deleting or editing a plan here never removes or changes a plan a user already bought.
                The Free plan cannot be deleted, because new accounts use it.
            </div>
        </div>

        <!-- Add / edit form -->
        <div class="card">
            <h2><?php echo $f['id'] > 0 ? 'Edit plan' : 'Add new plan'; ?></h2>

            <?php if ($formErrors): ?>
                <div class="errs"><?php echo implode('<br>', array_map('planEsc', $formErrors)); ?></div>
            <?php endif; ?>

            <form method="POST" action="admin-manage-plans.php">
                <input type="hidden" name="csrf" value="<?php echo planEsc($csrf); ?>">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?php echo (int)$f['id']; ?>">

                <label>Plan name *</label>
                <input type="text" name="label" maxlength="60" value="<?php echo planEsc($f['label']); ?>" placeholder="e.g. Pro Plan" required>

                <div class="row2">
                    <div>
                        <label>Price (&#8377;) *</label>
                        <input type="number" name="price" min="0" max="100000" value="<?php echo (int)$f['price']; ?>" <?php echo $isFreeEdit ? 'readonly' : ''; ?> required>
                    </div>
                    <div>
                        <label>Billing text</label>
                        <input type="text" name="period_text" maxlength="30" value="<?php echo planEsc($f['period']); ?>" placeholder="e.g. 1 Month">
                    </div>
                </div>

                <div class="row2">
                    <div>
                        <label>Validity (days) *</label>
                        <input type="number" name="days" min="1" max="3650" value="<?php echo (int)$f['days']; ?>" required>
                    </div>
                    <div>
                        <label>Job applications *</label>
                        <input type="number" name="app_limit" min="0" max="100000" value="<?php echo (int)$f['limit']; ?>" required>
                    </div>
                </div>
                <div class="hint">Applications: write 0 for unlimited.</div>

                <label>Features (one per line)</label>
                <textarea name="features" placeholder="Resume builder&#10;Daily job alerts"><?php echo planEsc(implode("\n", $f['features'])); ?></textarea>

                <label>Order on website</label>
                <input type="number" name="sort_order" value="<?php echo (int)$f['sort']; ?>">
                <div class="hint">Smaller number shows first.</div>

                <label class="check"><input type="checkbox" name="is_active" value="1" <?php echo $f['active'] ? 'checked' : ''; ?> <?php echo $isFreeEdit ? 'disabled' : ''; ?>> Show on website</label>
                <label class="check"><input type="checkbox" name="is_popular" value="1" <?php echo $f['popular'] ? 'checked' : ''; ?>> Mark as "Most popular"</label>

                <?php if ($f['id'] > 0): ?>
                    <div class="note">Changes apply to <strong>new</strong> purchases. Users who already bought this plan keep what they bought.</div>
                <?php endif; ?>

                <div style="margin-top:16px; display:flex; gap:10px;">
                    <button type="submit" class="btn btn-main"><?php echo $f['id'] > 0 ? 'Save changes' : 'Add plan'; ?></button>
                    <?php if ($f['id'] > 0): ?><a href="admin-manage-plans.php" class="btn btn-light" style="padding:12px 16px;">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>

    </div>
</div>

</body>
</html>

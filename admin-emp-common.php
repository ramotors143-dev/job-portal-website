<?php
/*
 * Shared code of the EMPLOYER PANEL (inside the Admin area).
 * Admin logs in once, picks a company at the top, and then manages
 * that company's jobs, applicants and hiring.
 */
require_once 'config.php';
require_once 'application-status.php';

/*
 * Who can open the Employer Panel?
 *   - the Admin  (picks a company from the dropdown), or
 *   - a company account (user with role "employer"): it sees ONLY its own jobs and applicants.
 */
$isAdmin    = !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$isEmployer = !$isAdmin && !empty($_SESSION['user_logged_in']) && ($_SESSION['user_role'] ?? '') === 'employer';
if (!$isAdmin && !$isEmployer) {
    header('Location: login.php');
    exit();
}
$empUserId = (int)($_SESSION['user_id'] ?? 0);

require_once 'mail-helper.php';
require_once 'admin-sidebar.php';

if (empty($_SESSION['app_csrf'])) {
    $_SESSION['app_csrf'] = bin2hex(random_bytes(16));
}

function aeEsc($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function aeCsrfOk(): bool
{
    return isset($_POST['csrf']) && hash_equals($_SESSION['app_csrf'], (string)$_POST['csrf']);
}

function aeFlashSet(string $m, bool $bad = false): void
{
    $_SESSION['ae_flash'] = $m;
    $_SESSION['ae_flash_bad'] = $bad;
}

function aeFlashHtml(): string
{
    if (empty($_SESSION['ae_flash'])) {
        return '';
    }
    $bad = !empty($_SESSION['ae_flash_bad']);
    $h = '<div class="st-flash' . ($bad ? ' bad' : '') . '"><i class="fa-solid ' . ($bad ? 'fa-triangle-exclamation' : 'fa-circle-check') . '"></i> ' . aeEsc($_SESSION['ae_flash']) . '</div>';
    unset($_SESSION['ae_flash'], $_SESSION['ae_flash_bad']);
    return $h;
}

/* Adds jobs.skills if missing; says if applications has job_id */
function aeEnsureSchema(mysqli $conn): bool
{
    $cols = [];
    $r = $conn->query('SHOW COLUMNS FROM jobs');
    while ($row = $r->fetch_assoc()) {
        $cols[$row['Field']] = true;
    }
    if (!isset($cols['skills'])) {
        $conn->query('ALTER TABLE jobs ADD COLUMN skills VARCHAR(400) NULL');
    }
    ensureApplicationStatusColumns($conn);

    $has = false;
    $r = $conn->query('SHOW COLUMNS FROM applications');
    while ($row = $r->fetch_assoc()) {
        if ($row['Field'] === 'job_id') {
            $has = true;
        }
    }
    return $has;
}

/* Name column of the companies table */
function aeCompanyNameCol(mysqli $conn): string
{
    $cols = [];
    $r = $conn->query('SHOW COLUMNS FROM companies');
    while ($row = $r->fetch_assoc()) {
        $cols[] = $row['Field'];
    }
    foreach (['name', 'company_name', 'title'] as $c) {
        if (in_array($c, $cols, true)) {
            return $c;
        }
    }
    return $cols[1] ?? 'id';
}

/* [id => company name] */
function aeCompanies(mysqli $conn): array
{
    $out = [];
    try {
        $col = aeCompanyNameCol($conn);
        $r = $conn->query("SELECT id, `$col` AS cname FROM companies ORDER BY `$col`");
        while ($row = $r->fetch_assoc()) {
            $out[(int)$row['id']] = (string)$row['cname'];
        }
    } catch (Throwable $e) {
        $out = [];
    }
    return $out;
}

$hasJobId  = aeEnsureSchema($conn);
$companies = [];
$companyId = 0;
$companyName = '';

if ($isEmployer) {
    // A company account sees the jobs of the company whose NAME it has. It can never see another company.
    $st = $conn->prepare('SELECT name FROM users WHERE id = ? LIMIT 1');
    $st->bind_param('i', $empUserId);
    $st->execute();
    $u = $st->get_result()->fetch_assoc();
    $companyName = (string)($u['name'] ?? '');
    $companyId   = $empUserId;

    // Full name, short name or extra words (Limited, Pvt, Company ...) all find the same company
    if ($companyName !== '') {
        require_once __DIR__ . '/company-claim.php';
        $official = jcResolveCompany($conn, $companyName);
        if ($official !== null && $official !== $companyName) {
            $up = $conn->prepare('UPDATE users SET name = ? WHERE id = ?');
            $up->bind_param('si', $official, $empUserId);
            $up->execute();
            $companyName = $official;
        }
    }
    $scopeJ   = 'j.company_name';
    $scopeP   = 'company_name';
    $scopeVal = $companyName;
} else {
    $companies = aeCompanies($conn);
    if (isset($_GET['company']) && isset($companies[(int)$_GET['company']])) {
        $_SESSION['ae_company'] = (int)$_GET['company'];
    }
    $companyId = (int)($_SESSION['ae_company'] ?? 0);
    if (!isset($companies[$companyId])) {
        $companyId = (int)(array_key_first($companies) ?? 0);
        $_SESSION['ae_company'] = $companyId;
    }
    $companyName = $companies[$companyId] ?? '';
    $scopeJ   = 'j.company_name';
    $scopeP   = 'company_name';
    $scopeVal = $companyName;
}

/* "this application belongs to a job of the chosen company"  (one ? = company name) */
function aeOwnSql(bool $hasJobId, string $extra = ''): string
{
    global $scopeJ;
    $match = $hasJobId
        ? '(j.id = a.job_id OR ((a.job_id IS NULL OR a.job_id = 0) AND j.title = a.job_title))'
        : 'j.title = a.job_title';
    return 'EXISTS (SELECT 1 FROM jobs j WHERE ' . $scopeJ . ' = ? AND ' . $match . $extra . ')';
}

function aeStart(string $title, string $sub, string $active, bool $companyBar = true): void
{
    global $companies, $companyId, $companyName, $isEmployer;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo aeEsc($title); ?> - JobConnect Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-dashboard-style.css">
    <?php echo appStatusCss(); ?>
    <style>
        .company-bar { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; background: rgba(15,31,61,.85); border: 1px solid rgba(59,130,246,.45); border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; color: #cbd5e1; font-size: 14px; }
        .company-bar select { background: #0a1429; color: #fff; border: 1px solid rgba(96,165,250,.5); border-radius: 6px; padding: 8px 10px; font-size: 14px; min-width: 220px; }
        .company-bar b { color: #fff; }
        .ae-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .ae-card { background: rgba(15,31,61,.85); border: 1px solid rgba(59,130,246,.45); border-radius: 12px; padding: 18px 20px; }
        .ae-card b { display: block; font-size: 30px; color: #fff; }
        .ae-card span { font-size: 12px; color: #93c5fd; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; }
        .ae-btn { display: inline-block; background: #1e90ff; color: #fff; border: none; border-radius: 8px; padding: 10px 18px; font-size: 14px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .ae-btn:hover { filter: brightness(1.15); }
        .ae-btn.sm { padding: 6px 12px; font-size: 12px; }
        .ae-btn.gray { background: #475569; } .ae-btn.amber { background: #d97706; }
        .ae-form { max-width: 820px; background: rgba(15,31,61,.85); border: 1px solid rgba(59,130,246,.45); border-radius: 12px; padding: 24px; }
        .ae-form label { display: block; font-size: 13px; font-weight: 700; color: #dbeafe; margin: 14px 0 6px; }
        .ae-form input[type=text], .ae-form select, .ae-form textarea { width: 100%; padding: 11px 13px; border: 1px solid rgba(96,165,250,.45); border-radius: 8px; font-size: 14px; background: #0a1429; color: #fff; }
        .ae-form input:focus, .ae-form select:focus, .ae-form textarea:focus { outline: none; border-color: #38bdf8; }
        .ae-form textarea { min-height: 130px; resize: vertical; }
        .ae-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .ae-hint { font-size: 12px; color: #93c5fd; margin-top: 4px; }
        .ae-err { background: rgba(239,68,68,.15); border: 1px solid rgba(239,68,68,.5); color: #fca5a5; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; line-height: 1.7; }
        .ae-open { background: rgba(34,197,94,.2); color: #86efac; } .ae-closed { background: rgba(148,163,184,.25); color: #cbd5e1; }
        .ae-note { color: #cbd5e1; font-size: 13px; margin-bottom: 16px; }
        .ae-inline { display: inline-block; margin: 2px 4px 2px 0; }
        @media (max-width: 900px) { .ae-cards { grid-template-columns: repeat(2, 1fr); } .ae-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php adminSidebar($active, $isEmployer ? 'employer' : 'admin'); ?>

    <main class="main-content">
        <div class="header">
            <h1><?php echo aeEsc($title); ?></h1>
            <p><?php echo aeEsc($sub); ?></p>
        </div>

        <?php if ($companyBar && $isEmployer): ?>
            <div class="company-bar"><i class="fa-solid fa-building"></i> Your company: <b><?php echo aeEsc($companyName); ?></b></div>
        <?php elseif ($companyBar): ?>
            <form method="GET" class="company-bar">
                <i class="fa-solid fa-building"></i> Working for company:
                <?php if ($companies): ?>
                    <select name="company" onchange="this.form.submit()">
                        <?php foreach ($companies as $id => $n): ?>
                            <option value="<?php echo (int)$id; ?>" <?php echo $id === $companyId ? 'selected' : ''; ?>><?php echo aeEsc($n); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <noscript><button class="ae-btn sm" type="submit">Go</button></noscript>
                <?php else: ?>
                    <b>No company found. Add one in Manage Companies first.</b>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <?php echo aeFlashHtml(); ?>
<?php
}

function aeEnd(): void
{
    echo "    </main>\n</body>\n</html>\n";
}

/* Stops the page politely when there is no company to work with */
function aeNeedCompany(): void
{
    global $companyName;
    if ($companyName === '') {
        echo '<p class="ae-note">Please add a company in <b>Manage Companies</b> first.</p>';
        aeEnd();
        exit();
    }
}

<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

$userName = $_SESSION['user_name'] ?? 'User';
$perPage  = 6;

/* ---------- Helper functions ---------- */

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function fetchRows($conn, $sql, $types = '', $params = [])
{
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return [];
    }
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $res  = mysqli_stmt_get_result($stmt);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
    return $rows;
}

function timeAgo($datetime)
{
    $ts = strtotime((string)$datetime);
    if (!$ts) {
        return 'Recently';
    }
    $diff = time() - $ts;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        $m = floor($diff / 60);
        return $m . ' min ago';
    }
    if ($diff < 86400) {
        $h = floor($diff / 3600);
        return $h . ($h > 1 ? ' hours ago' : ' hour ago');
    }
    $d = floor($diff / 86400);
    if ($d < 30) {
        return $d . ($d > 1 ? ' days ago' : ' day ago');
    }
    if ($d < 365) {
        $mo = floor($d / 30);
        return $mo . ($mo > 1 ? ' months ago' : ' month ago');
    }
    $y = floor($d / 365);
    return $y . ($y > 1 ? ' years ago' : ' year ago');
}

function companyInitials($name)
{
    $words = preg_split('/\s+/', trim((string)$name));
    $out = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $out .= mb_strtoupper(mb_substr($w, 0, 1));
    }
    return $out !== '' ? $out : 'JC';
}

function pageUrl($p)
{
    $q = $_GET;
    $q['page'] = $p;
    return 'jobs.php?' . http_build_query($q);
}

/* ---------- Salary buckets (salary text jaise "140k - 180k" se) ---------- */

$salaryNum = "CAST(REPLACE(REPLACE(REPLACE(salary, '\$', ''), ',', ''), ' ', '') AS UNSIGNED)";

$salaryBuckets = [
    'lt80'    => ['label' => 'Under 80k',   'cond' => "($salaryNum > 0 AND $salaryNum < 80)"],
    '80-110'  => ['label' => '80k - 110k',  'cond' => "($salaryNum >= 80 AND $salaryNum < 110)"],
    '110-140' => ['label' => '110k - 140k', 'cond' => "($salaryNum >= 110 AND $salaryNum < 140)"],
    '140p'    => ['label' => '140k+',       'cond' => "($salaryNum >= 140)"],
];

/* ---------- Read filters from URL ---------- */

$keyword  = trim($_GET['keyword'] ?? '');
$location = trim($_GET['location'] ?? '');

$selTypes  = array_values(array_filter((array)($_GET['type'] ?? []), 'is_string'));
$selLocs   = array_values(array_filter((array)($_GET['loc'] ?? []), 'is_string'));
$selSalary = array_values(array_intersect(array_keys($salaryBuckets), (array)($_GET['salary'] ?? [])));

$sortOptions = [
    'recent' => ['label' => 'Most Recent', 'sql' => 'created_at DESC, id DESC'],
    'oldest' => ['label' => 'Oldest First', 'sql' => 'created_at ASC, id ASC'],
    'title'  => ['label' => 'Title A - Z',  'sql' => 'title ASC'],
];
$sort = $_GET['sort'] ?? 'recent';
if (!isset($sortOptions[$sort])) {
    $sort = 'recent';
}

$page = max(1, (int)($_GET['page'] ?? 1));

/* ---------- Build query ---------- */

$where  = ['1=1'];
$types  = '';
$params = [];

if ($keyword !== '') {
    $where[] = '(title LIKE ? OR company_name LIKE ?)';
    $like    = '%' . $keyword . '%';
    $types  .= 'ss';
    $params[] = $like;
    $params[] = $like;
}

if ($location !== '') {
    $where[]  = 'location LIKE ?';
    $types   .= 's';
    $params[] = '%' . $location . '%';
}

if (!empty($selTypes)) {
    $where[] = 'job_type IN (' . implode(',', array_fill(0, count($selTypes), '?')) . ')';
    $types  .= str_repeat('s', count($selTypes));
    $params  = array_merge($params, $selTypes);
}

if (!empty($selLocs)) {
    $where[] = 'location IN (' . implode(',', array_fill(0, count($selLocs), '?')) . ')';
    $types  .= str_repeat('s', count($selLocs));
    $params  = array_merge($params, $selLocs);
}

if (!empty($selSalary)) {
    $conds = [];
    foreach ($selSalary as $key) {
        $conds[] = $salaryBuckets[$key]['cond'];
    }
    $where[] = '(' . implode(' OR ', $conds) . ')';
}

$whereSql = implode(' AND ', $where);

/* ---------- Total + pagination ---------- */

$countRows  = fetchRows($conn, "SELECT COUNT(*) AS total FROM jobs WHERE $whereSql", $types, $params);
$totalJobs  = (int)($countRows[0]['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalJobs / $perPage));
$page       = min($page, $totalPages);
$offset     = ($page - 1) * $perPage;

$listSql = "SELECT id, title, company_name, location, job_type, salary, created_at
            FROM jobs
            WHERE $whereSql
            ORDER BY " . $sortOptions[$sort]['sql'] . "
            LIMIT ? OFFSET ?";
$jobs = fetchRows($conn, $listSql, $types . 'ii', array_merge($params, [$perPage, $offset]));

$showFrom = $totalJobs > 0 ? $offset + 1 : 0;
$showTo   = min($offset + $perPage, $totalJobs);

/* ---------- Sidebar filter options (counts) ---------- */

$typeOptions = fetchRows($conn, "SELECT job_type AS name, COUNT(*) AS c FROM jobs WHERE job_type IS NOT NULL AND job_type <> '' GROUP BY job_type ORDER BY c DESC");
// Saari locations (India + Remote + foreign countries)
$locOptions  = fetchRows($conn, "SELECT location AS name, COUNT(*) AS c FROM jobs WHERE location IS NOT NULL AND location <> '' GROUP BY location ORDER BY c DESC, location ASC");

$salaryCountRows = fetchRows($conn, "SELECT
        SUM(n > 0 AND n < 80)    AS lt80,
        SUM(n >= 80 AND n < 110) AS b80,
        SUM(n >= 110 AND n < 140) AS b110,
        SUM(n >= 140)            AS b140
    FROM (SELECT $salaryNum AS n FROM jobs) t");
$sc = $salaryCountRows[0] ?? [];
$salaryCounts = [
    'lt80'    => (int)($sc['lt80'] ?? 0),
    '80-110'  => (int)($sc['b80'] ?? 0),
    '110-140' => (int)($sc['b110'] ?? 0),
    '140p'    => (int)($sc['b140'] ?? 0),
];

/* ---------- Pagination window ---------- */

$pageStart = max(1, $page - 2);
$pageEnd   = min($totalPages, $page + 2);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Jobs - JobConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="jobs.css">
</head>
<body>

<div class="app-container">

    <!-- Header -->
    <header>
        <a href="index.php" class="logo">JobConnect</a>

        <nav class="nav-center">
            <a href="index.php">Home</a>
            <a href="jobs.php" class="active-nav">Find Jobs</a>
            <a href="companies.php">Companies</a>
            <a href="career-advice.php">Career Advice</a>
			<a href="plans.php">My Plan</a>
			<a href="my-applications.php">My Applications</a>
        </nav>

        <div class="nav-right">
            <span class="user-greeting">Hello, <?php echo e($userName); ?></span>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </header>

    <form method="GET" action="jobs.php" class="jobs-form">

        <div class="page-body">

            <!-- Hero + Search -->
            <section class="hero-section">
                <h1 class="hero-title">Find Jobs</h1>
                <p class="hero-subtitle">Search from thousands of job opportunities</p>

                <div class="search-box">
                    <div class="search-field">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="keyword" placeholder="Job title, keywords, or company" value="<?php echo e($keyword); ?>">
                    </div>
                    <div class="search-sep"></div>
                    <div class="search-field">
                        <i class="fa-solid fa-location-dot"></i>
                        <input type="text" name="location" placeholder="City, state, or remote" value="<?php echo e($location); ?>">
                    </div>
                    <button type="submit" class="search-btn">Search</button>
                </div>
            </section>

            <div class="jobs-layout">

                <!-- Sidebar Filters -->
                <aside class="filters">
                    <div class="filters-head">
                        <h2>Filters</h2>
                        <a href="jobs.php" class="clear-all">Clear All</a>
                    </div>

                    <?php if (!empty($typeOptions)): ?>
                    <details class="filter-group" open>
                        <summary>Job Type <i class="fa-solid fa-chevron-down"></i></summary>
                        <div class="filter-options">
                            <?php foreach ($typeOptions as $opt): ?>
                                <label class="filter-option">
                                    <input type="checkbox" name="type[]" value="<?php echo e($opt['name']); ?>" <?php echo in_array($opt['name'], $selTypes, true) ? 'checked' : ''; ?>>
                                    <span class="opt-name"><?php echo e($opt['name']); ?></span>
                                    <span class="opt-count">(<?php echo (int)$opt['c']; ?>)</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>
                    <?php endif; ?>

                    <?php if (!empty($locOptions)): ?>
                    <details class="filter-group" open>
                        <summary>Location <i class="fa-solid fa-chevron-down"></i></summary>
                        <div class="filter-options">
                            <?php foreach ($locOptions as $opt): ?>
                                <label class="filter-option">
                                    <input type="checkbox" name="loc[]" value="<?php echo e($opt['name']); ?>" <?php echo in_array($opt['name'], $selLocs, true) ? 'checked' : ''; ?>>
                                    <span class="opt-name"><?php echo e($opt['name']); ?></span>
                                    <span class="opt-count">(<?php echo (int)$opt['c']; ?>)</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>
                    <?php endif; ?>

                    <details class="filter-group" open>
                        <summary>Salary Range <i class="fa-solid fa-chevron-down"></i></summary>
                        <div class="filter-options">
                            <?php foreach ($salaryBuckets as $key => $bucket): ?>
                                <label class="filter-option">
                                    <input type="checkbox" name="salary[]" value="<?php echo e($key); ?>" <?php echo in_array($key, $selSalary, true) ? 'checked' : ''; ?>>
                                    <span class="opt-name"><?php echo e($bucket['label']); ?></span>
                                    <span class="opt-count">(<?php echo $salaryCounts[$key]; ?>)</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </details>

                    <button type="submit" class="apply-btn">Apply Filters</button>
                </aside>

                <!-- Results -->
                <section class="results">
                    <div class="results-head">
                        <p class="results-count">Showing <?php echo $showFrom; ?>-<?php echo $showTo; ?> of <?php echo $totalJobs; ?> jobs</p>
                        <div class="sort-box">
                            <label for="sort">Sort by</label>
                            <select name="sort" id="sort" onchange="this.form.submit()">
                                <?php foreach ($sortOptions as $key => $opt): ?>
                                    <option value="<?php echo e($key); ?>" <?php echo $sort === $key ? 'selected' : ''; ?>><?php echo e($opt['label']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <?php if (empty($jobs)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-briefcase"></i>
                            <h3>No jobs found</h3>
                            <p>Try changing your keywords or removing some filters.</p>
                            <a href="jobs.php" class="empty-btn">Reset Filters</a>
                        </div>
                    <?php else: ?>
                        <div class="job-list">
                            <?php foreach ($jobs as $job): ?>
                                <article class="job-row">
                                    <div class="job-avatar avatar-<?php echo abs(crc32($job['company_name'])) % 6; ?>">
                                        <?php echo e(companyInitials($job['company_name'])); ?>
                                    </div>

                                    <div class="job-main">
                                        <h3 class="job-title">
                                            <a href="job-details.php?id=<?php echo (int)$job['id']; ?>"><?php echo e($job['title']); ?></a>
                                        </h3>
                                        <p class="job-company"><?php echo e($job['company_name']); ?></p>
                                        <p class="job-location"><i class="fa-solid fa-location-dot"></i> <?php echo e($job['location']); ?></p>
                                    </div>

                                    <div class="job-side">
                                        <span class="job-posted">Posted <?php echo e(timeAgo($job['created_at'])); ?></span>
                                        <div class="job-side-bottom">
                                            <span class="job-type"><?php echo e($job['job_type'] ?: 'Full-Time'); ?></span>
                                            <span class="job-salary"><?php echo e($job['salary'] ?: 'Not disclosed'); ?></span>
                                            <a href="job-details.php?id=<?php echo (int)$job['id']; ?>" class="apply-now-btn">Apply Now</a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <?php if ($totalPages > 1): ?>
                        <nav class="pagination">
                            <?php if ($page > 1): ?>
                                <a href="<?php echo e(pageUrl($page - 1)); ?>" class="page-link"><i class="fa-solid fa-chevron-left"></i></a>
                            <?php endif; ?>

                            <?php for ($i = $pageStart; $i <= $pageEnd; $i++): ?>
                                <a href="<?php echo e(pageUrl($i)); ?>" class="page-link <?php echo $i === $page ? 'current' : ''; ?>"><?php echo $i; ?></a>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="<?php echo e(pageUrl($page + 1)); ?>" class="page-link"><i class="fa-solid fa-chevron-right"></i></a>
                            <?php endif; ?>
                        </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </section>

            </div>
        </div>

    </form>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-col footer-brand">
                <h3>JobConnect</h3>
                <p>Connecting talented professionals with top global companies. Your next career move starts here.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="jobs.php">Find Jobs</a></li>
                    <li><a href="companies.php">Companies</a></li>
                    <li><a href="career-advice.php">Career Advice</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Company</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Legal</h3>
                <ul>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                    <li><a href="terms.php">Terms &amp; Conditions</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 JobConnect. All rights reserved.
        </div>
    </footer>

</div>
<?php include 'chat-widget.php'; ?>
</body>
</html>

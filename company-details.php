<?php
session_start();

if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'config.php';

$userName = $_SESSION['user_name'] ?? 'User';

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

function companyInitials($name)
{
    $words = preg_split('/\s+/', trim((string)$name));
    $out = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $out .= mb_strtoupper(mb_substr($w, 0, 1));
    }
    return $out !== '' ? $out : 'JC';
}

// Company ke naam se logo (icon ya wordmark) aur banner ka naam
function brandInfo($name)
{
    $patterns = [
        '/google/i'                     => ['icon' => 'fa-brands fa-google',    'key' => 'google'],
        '/microsoft/i'                  => ['special' => 'microsoft',           'key' => 'microsoft'],
        '/amazon/i'                     => ['icon' => 'fa-brands fa-amazon',    'key' => 'amazon'],
        '/stripe/i'                     => ['icon' => 'fa-brands fa-stripe-s',  'key' => 'stripe'],
        '/adobe/i'                      => ['text' => 'Adobe',                  'key' => 'adobe'],
        '/mayo/i'                       => ['icon' => 'fa-solid fa-hospital',   'key' => 'mayo'],
        '/\btcs\b|tata consultancy/i'   => ['text' => 'tcs',                    'key' => 'tcs'],
        '/infosys/i'                    => ['text' => 'Infosys',                'key' => 'infosys'],
        '/wipro/i'                      => ['text' => 'wipro',                  'key' => 'wipro'],
        '/apple/i'                      => ['icon' => 'fa-brands fa-apple',     'key' => 'apple'],
        '/\bibm\b/i'                    => ['text' => 'IBM',                    'key' => 'ibm'],
    ];

    foreach ($patterns as $regex => $info) {
        if (preg_match($regex, (string)$name)) {
            return $info;
        }
    }

    return ['text' => companyInitials($name), 'key' => 'default'];
}

// Company ki extra details (website, headquarters, founded, perks)
function companyFacts($name)
{
    $facts = [
        '/google/i' => [
            'website' => 'www.google.com', 'hq' => 'Mountain View, California, USA', 'founded' => '1998',
            'perks'   => ['Health Insurance', 'Free Gourmet Food', 'Remote Work Options', 'Learning & Development Budget'],
        ],
        '/microsoft/i' => [
            'website' => 'www.microsoft.com', 'hq' => 'Redmond, Washington, USA', 'founded' => '1975',
            'perks'   => ['Health & Dental Care', 'Stock Awards', 'Flexible Work', 'Learning Budget'],
        ],
        '/amazon/i' => [
            'website' => 'aws.amazon.com', 'hq' => 'Seattle, Washington, USA', 'founded' => '2006',
            'perks'   => ['AWS Certification Support', 'Healthcare Benefits', 'Stock Equity', 'Hybrid Work Options'],
        ],
        '/stripe/i' => [
            'website' => 'www.stripe.com', 'hq' => 'San Francisco, California, USA', 'founded' => '2010',
            'perks'   => ['Stock Options', 'Retirement Matching', 'Home Office Allowance', 'Mental Health Days'],
        ],
        '/adobe/i' => [
            'website' => 'www.adobe.com', 'hq' => 'San Jose, California, USA', 'founded' => '1982',
            'perks'   => ['Creative Allowance', 'Hybrid Work Culture', 'Retirement Matching', 'Creative Workshops'],
        ],
        '/mayo/i' => [
            'website' => 'www.mayoclinic.org', 'hq' => 'Rochester, Minnesota, USA', 'founded' => '1889',
            'perks'   => ['Medical Research Grants', 'Health & Dental Care', 'Flexible Schedules', 'Wellness Stipend'],
        ],
        '/ogilvy/i' => [
            'website' => 'www.ogilvy.com', 'hq' => 'New York, USA', 'founded' => '1948',
            'perks'   => ['Comprehensive Healthcare', 'Parental Leave', 'Performance Bonus', 'Global Relocation'],
        ],
        '/\btcs\b|tata consultancy/i' => [
            'website' => 'www.tcs.com', 'hq' => 'Mumbai, Maharashtra, India', 'founded' => '1968',
            'perks'   => ['Health Insurance', 'Training & Certification', 'Global Projects', 'Performance Bonus'],
        ],
        '/infosys/i' => [
            'website' => 'www.infosys.com', 'hq' => 'Bengaluru, Karnataka, India', 'founded' => '1981',
            'perks'   => ['Health Insurance', 'Learning Platform Access', 'Hybrid Work', 'Employee Stock Plans'],
        ],
        '/wipro/i' => [
            'website' => 'www.wipro.com', 'hq' => 'Bengaluru, Karnataka, India', 'founded' => '1945',
            'perks'   => ['Health Insurance', 'Upskilling Programs', 'Flexible Work', 'Performance Bonus'],
        ],
        '/apple/i' => [
            'website' => 'www.apple.com', 'hq' => 'Cupertino, California, USA', 'founded' => '1976',
            'perks'   => ['Product Discounts', 'Health Benefits', 'Employee Stock Purchase', 'Wellness Programs'],
        ],
        '/\bibm\b/i' => [
            'website' => 'www.ibm.com', 'hq' => 'Armonk, New York, USA', 'founded' => '1911',
            'perks'   => ['Health Insurance', 'Skills Academy', 'Flexible Work', 'Retirement Plan'],
        ],
    ];

    foreach ($facts as $regex => $info) {
        if (preg_match($regex, (string)$name)) {
            return $info;
        }
    }

    return [
        'website' => '',
        'hq'      => '',
        'founded' => '',
        'perks'   => ['Health Insurance', 'Learning & Development Budget', 'Flexible Work Options', 'Performance Bonus'],
    ];
}

/* ---------- Load company ---------- */

$companyId   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$companyRows = $companyId > 0 ? fetchRows($conn, "SELECT * FROM companies WHERE id = ?", 'i', [$companyId]) : [];

if (empty($companyRows)) {
    http_response_code(404);
    echo '<p>Company not found. <a href="companies.php">Back to Companies</a></p>';
    exit();
}

$company   = $companyRows[0];
$brand     = brandInfo($company['company_name']);
$facts     = companyFacts($company['company_name']);
$employees = !empty($company['employees']) ? $company['employees'] : '10k+ employees';
$hq        = $facts['hq'] !== '' ? $facts['hq'] : ($company['location'] ?? '');
$aboutText = !empty($company['description'])
    ? $company['description']
    : $company['company_name'] . ' is a leading organization that hires talented professionals.';

/* ---------- Open positions (is company ki jobs) ---------- */

$jobs = fetchRows(
    $conn,
    "SELECT id, title, location, job_type, salary
     FROM jobs
     WHERE company_name = ?
     ORDER BY created_at DESC, id DESC
     LIMIT 50",
    's',
    [$company['company_name']]
);

$overviewJobs = array_slice($jobs, 0, 4);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($company['company_name']); ?> - Company Profile - JobConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="company-styles.css">
</head>
<body>

<div class="app-container">

    <!-- Header -->
    <header>
        <a href="index.php" class="logo">JobConnect</a>

        <nav class="nav-center">
            <a href="index.php">Home</a>
            <a href="jobs.php">Find Jobs</a>
            <a href="companies.php" class="active-nav">Companies</a>
            <a href="career-advice.php">Career Advice</a>
        </nav>

        <div class="nav-right">
            <span class="user-greeting">Hello, <?php echo e($userName); ?></span>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </header>

    <div class="page-body">

        <!-- Company hero (har company ka apna logo aur banner) -->
        <section class="company-hero banner-<?php echo e($brand['key']); ?>">
            <div class="hero-left">
                <div class="hero-logo brand-<?php echo e($brand['key']); ?>">
                    <?php if (($brand['special'] ?? '') === 'microsoft'): ?>
                        <div class="ms-logo"><span></span><span></span><span></span><span></span></div>
                    <?php elseif (!empty($brand['icon'])): ?>
                        <i class="<?php echo e($brand['icon']); ?>"></i>
                    <?php else: ?>
                        <span class="logo-text"><?php echo e($brand['text']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="hero-text">
                    <h1 class="hero-name"><?php echo e($company['company_name']); ?></h1>
                    <p class="hero-meta">
                        <span><?php echo e($company['industry']); ?></span>
                        <span class="meta-dot">&bull;</span>
                        <span><?php echo e($employees); ?></span>
                    </p>
                </div>
            </div>


        </section>

        <!-- Tabs -->
        <div class="tabs">
            <button type="button" class="tab-btn active" data-tab="overview">Overview</button>
            <button type="button" class="tab-btn" data-tab="jobs">Jobs</button>
            <button type="button" class="tab-btn" data-tab="about">About</button>
        </div>

        <!-- Overview tab -->
        <div class="tab-panel active" id="tab-overview">
            <div class="overview-grid">

                <div class="card">
                    <h2 class="card-title">About <?php echo e($company['company_name']); ?></h2>
                    <p class="card-text"><?php echo e($aboutText); ?></p>

                    <ul class="fact-list">
                        <?php if ($facts['website'] !== ''): ?>
                        <li>
                            <i class="fa-solid fa-globe"></i>
                            <div>
                                <span class="fact-label">Website</span>
                                <a href="https://<?php echo e($facts['website']); ?>" target="_blank" rel="noopener noreferrer" class="fact-value fact-link"><?php echo e($facts['website']); ?></a>
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if ($hq !== ''): ?>
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <div>
                                <span class="fact-label">Headquarters</span>
                                <span class="fact-value"><?php echo e($hq); ?></span>
                            </div>
                        </li>
                        <?php endif; ?>
                        <?php if ($facts['founded'] !== ''): ?>
                        <li>
                            <i class="fa-regular fa-calendar"></i>
                            <div>
                                <span class="fact-label">Founded</span>
                                <span class="fact-value"><?php echo e($facts['founded']); ?></span>
                            </div>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="card">
                    <h2 class="card-title">Open Positions</h2>
                    <?php if (empty($overviewJobs)): ?>
                        <p class="card-text">No open positions right now. Please check again soon.</p>
                    <?php else: ?>
                        <ul class="position-list">
                            <?php foreach ($overviewJobs as $j): ?>
                                <li>
                                    <a href="job-details.php?id=<?php echo (int)$j['id']; ?>" class="position-item">
                                        <i class="fa-solid fa-circle-chevron-right"></i>
                                        <span><?php echo e($j['title']); ?> (<?php echo e($j['location']); ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <?php if (count($jobs) > 4): ?>
                            <button type="button" class="see-all-btn" data-tab="jobs">See all <?php echo count($jobs); ?> jobs</button>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

            </div>
        </div>

        <!-- Jobs tab -->
        <div class="tab-panel" id="tab-jobs">
            <div class="card">
                <h2 class="card-title">All Open Positions (<?php echo count($jobs); ?>)</h2>
                <?php if (empty($jobs)): ?>
                    <p class="card-text">No open positions right now. Please check again soon.</p>
                <?php else: ?>
                    <div class="job-rows">
                        <?php foreach ($jobs as $j): ?>
                            <div class="job-row">
                                <div class="job-row-main">
                                    <h3><?php echo e($j['title']); ?></h3>
                                    <p><i class="fa-solid fa-location-dot"></i> <?php echo e($j['location']); ?></p>
                                </div>
                                <div class="job-row-side">
                                    <span class="job-type"><?php echo e($j['job_type'] ?: 'Full-Time'); ?></span>
                                    <span class="job-salary"><?php echo e($j['salary'] ?: 'Not disclosed'); ?></span>
                                    <a href="job-details.php?id=<?php echo (int)$j['id']; ?>" class="job-apply">Apply Now</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- About tab -->
        <div class="tab-panel" id="tab-about">
            <div class="card">
                <h2 class="card-title">About <?php echo e($company['company_name']); ?></h2>
                <p class="card-text"><?php echo e($aboutText); ?></p>

                <div class="about-stats">
                    <div class="about-stat">
                        <span class="fact-label">Industry</span>
                        <span class="fact-value"><?php echo e($company['industry']); ?></span>
                    </div>
                    <div class="about-stat">
                        <span class="fact-label">Company Size</span>
                        <span class="fact-value"><?php echo e($employees); ?></span>
                    </div>
                    <?php if ($facts['founded'] !== ''): ?>
                    <div class="about-stat">
                        <span class="fact-label">Founded</span>
                        <span class="fact-value"><?php echo e($facts['founded']); ?></span>
                    </div>
                    <?php endif; ?>
                    <?php if ($hq !== ''): ?>
                    <div class="about-stat">
                        <span class="fact-label">Headquarters</span>
                        <span class="fact-value"><?php echo e($hq); ?></span>
                    </div>
                    <?php endif; ?>
                </div>

                <h2 class="card-title perks-title">Culture &amp; Perks</h2>
                <div class="perk-grid">
                    <?php foreach ($facts['perks'] as $perk): ?>
                        <div class="perk-item"><i class="fa-solid fa-circle-check"></i> <?php echo e($perk); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>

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

<script>
(function () {
    // Tabs
    var tabButtons = document.querySelectorAll('.tab-btn');
    var panels     = document.querySelectorAll('.tab-panel');

    function showTab(name) {
        tabButtons.forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-tab') === name);
        });
        panels.forEach(function (p) {
            p.classList.toggle('active', p.id === 'tab-' + name);
        });
    }

    tabButtons.forEach(function (b) {
        b.addEventListener('click', function () { showTab(b.getAttribute('data-tab')); });
    });

    document.querySelectorAll('.see-all-btn').forEach(function (b) {
        b.addEventListener('click', function () { showTab(b.getAttribute('data-tab')); });
    });

    // Follow button (browser me save hota hai)
    var followBtn = document.getElementById('followBtn');
    var followKey = 'jobconnect_followed_companies';
    var companyId = followBtn.getAttribute('data-company-id');

    function getFollowed() {
        try { return JSON.parse(localStorage.getItem(followKey)) || []; }
        catch (err) { return []; }
    }

    function setFollowed(list) {
        try { localStorage.setItem(followKey, JSON.stringify(list)); }
        catch (err) { /* ignore */ }
    }

    function refreshFollow() {
        var on = getFollowed().indexOf(companyId) !== -1;
        followBtn.classList.toggle('following', on);
        followBtn.querySelector('.follow-label').textContent = on ? 'Following' : 'Follow';
    }

    followBtn.addEventListener('click', function () {
        var list = getFollowed();
        var idx  = list.indexOf(companyId);
        if (idx === -1) { list.push(companyId); } else { list.splice(idx, 1); }
        setFollowed(list);
        refreshFollow();
    });

    refreshFollow();
})();
</script>

<?php include 'chat-widget.php'; ?>

</body>
</html>

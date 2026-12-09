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

function companyInitials($name)
{
    $words = preg_split('/\s+/', trim((string)$name));
    $out = '';

    foreach (array_slice($words, 0, 2) as $word) {
        $out .= mb_strtoupper(mb_substr($word, 0, 1));
    }

    return $out !== '' ? $out : 'JC';
}

/* ---------- Company logo information ---------- */

function brandInfo($name)
{
    $patterns = [
        '/google/i' => [
            'icon' => 'fa-brands fa-google',
            'class' => 'brand-google'
        ],
        '/microsoft/i' => [
            'icon' => 'fa-brands fa-microsoft',
            'class' => 'brand-microsoft'
        ],
        '/amazon/i' => [
            'icon' => 'fa-brands fa-amazon',
            'class' => 'brand-amazon'
        ],
        '/stripe/i' => [
            'icon' => 'fa-brands fa-stripe-s',
            'class' => 'brand-stripe'
        ],
        '/adobe/i' => [
            'text' => 'Adobe',
            'class' => 'brand-adobe'
        ],
        '/mayo/i' => [
            'icon' => 'fa-solid fa-hospital',
            'class' => 'brand-mayo'
        ],
        '/\btcs\b|tata consultancy/i' => [
            'text' => 'tcs',
            'class' => 'brand-tcs'
        ],
        '/infosys/i' => [
            'text' => 'Infosys',
            'class' => 'brand-infosys'
        ],
        '/wipro/i' => [
            'text' => 'wipro',
            'class' => 'brand-wipro'
        ],
    ];

    foreach ($patterns as $regex => $info) {
        if (preg_match($regex, (string)$name)) {
            return $info;
        }
    }

    return [
        'text' => companyInitials($name),
        'class' => 'brand-default'
    ];
}

/* ---------- Search and filter ---------- */

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$where = ['1=1'];
$types = '';
$params = [];

if ($search !== '') {
    $where[] = '(company_name LIKE ? OR industry LIKE ?)';
    $like = '%' . $search . '%';

    $types .= 'ss';
    $params[] = $like;
    $params[] = $like;
}

if ($category !== '') {
    $where[] = 'industry LIKE ?';
    $types .= 's';
    $params[] = '%' . $category . '%';
}

$sql = "SELECT * FROM companies WHERE " . implode(' AND ', $where) . " ORDER BY id ASC";
$companies = [];

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($res) {
        $companies = mysqli_fetch_all($res, MYSQLI_ASSOC);
    }

    mysqli_stmt_close($stmt);
}

/* ---------- Benefits section ---------- */

$benefits = [
    [
        'icon' => 'fa-solid fa-arrow-trend-up',
        'title' => 'Better Career Growth',
        'text' => 'Learn and grow with industry leaders'
    ],
    [
        'icon' => 'fa-solid fa-hand-holding-dollar',
        'title' => 'Competitive Salaries',
        'text' => 'Get rewarded for your talent'
    ],
    [
        'icon' => 'fa-solid fa-earth-americas',
        'title' => 'Global Opportunities',
        'text' => 'Work on international projects'
    ],
    [
        'icon' => 'fa-solid fa-users',
        'title' => 'Professional Network',
        'text' => 'Build valuable connections'
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Companies - JobConnect</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="c.css">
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
			<a href="plans.php">My Plan</a>
			<a href="my-applications.php">My Applications</a>
        </nav>

        <div class="nav-right">
            <span class="user-greeting">Hello, <?php echo e($userName); ?></span>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </header>

    <div class="page-body">

        <!-- Hero and search -->
        <section class="hero-section">
            <h1 class="hero-title">Our Top Companies</h1>
            <p class="hero-subtitle">Connect with leading companies and build your future.</p>

            <form action="companies.php" method="GET" class="search-box">
                <div class="search-field">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        name="search"
                        placeholder="Search companies..."
                        value="<?php echo e($search); ?>"
                    >
                </div>

                <button type="submit" class="search-btn">Search</button>
            </form>
        </section>

        <!-- Companies grid -->
        <?php if (empty($companies)): ?>
            <div class="empty-state">
                <i class="fa-solid fa-building"></i>
                <h3>No companies found</h3>
                <p>Try a different name or industry.</p>
                <a href="companies.php" class="empty-btn">Show All Companies</a>
            </div>
        <?php else: ?>
            <div class="company-grid">
                <?php foreach ($companies as $row): ?>
                    <?php
                        $brand = brandInfo($row['company_name']);

                        $logoFile = !empty($row['logo'])
                            ? 'uploads/' . $row['logo']
                            : '';

                        $hasLogo = $logoFile !== ''
                            && file_exists($logoFile)
                            && filesize($logoFile) > 0;

                        $employees = !empty($row['employees'])
                            ? $row['employees']
                            : '10k+ employees';

                        // Adobe icon is displayed before checking the uploaded logo.
                        $isAdobe = preg_match('/adobe/i', $row['company_name']);
                    ?>

                    <article class="company-card">
                        <div class="company-logo <?php echo e($brand['class']); ?>">
                            <?php if ($isAdobe): ?>
                                <i class="fa-brands fa-adobe"></i>
                            <?php elseif ($hasLogo): ?>
                                <img
                                    src="<?php echo e($logoFile); ?>"
                                    alt="<?php echo e($row['company_name']); ?> logo"
                                    class="company-logo-img"
                                >
                            <?php elseif (!empty($brand['icon'])): ?>
                                <i class="<?php echo e($brand['icon']); ?>"></i>
                            <?php else: ?>
                                <span class="logo-text"><?php echo e($brand['text']); ?></span>
                            <?php endif; ?>
                        </div>

                        <h3 class="company-name"><?php echo e($row['company_name']); ?></h3>
                        <p class="company-industry"><?php echo e($row['industry']); ?></p>
                        <p class="company-employees"><?php echo e($employees); ?></p>

                        <a
                            href="company-details.php?id=<?php echo (int)$row['id']; ?>"
                            class="view-btn"
                        >View Profile</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Why work with top companies -->
        <section class="why-section">
            <h2 class="why-title">Why Work With Top Companies?</h2>

            <div class="why-grid">
                <?php foreach ($benefits as $benefit): ?>
                    <div class="why-card">
                        <i class="<?php echo e($benefit['icon']); ?>"></i>
                        <h4><?php echo e($benefit['title']); ?></h4>
                        <p><?php echo e($benefit['text']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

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

<?php include 'chat-widget.php'; ?>

</body>
</html>

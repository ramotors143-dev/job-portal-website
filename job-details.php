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
        return floor($diff / 60) . ' min ago';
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

// Company ke naam se logo (icon ya wordmark)
function brandInfo($name)
{
    $patterns = [
        '/google/i'                   => ['icon' => 'fa-brands fa-google',    'class' => 'brand-google'],
        '/microsoft/i'                => ['icon' => 'fa-brands fa-microsoft', 'class' => 'brand-microsoft'],
        '/amazon/i'                   => ['icon' => 'fa-brands fa-amazon',    'class' => 'brand-amazon'],
        '/stripe/i'                   => ['icon' => 'fa-brands fa-stripe-s',  'class' => 'brand-stripe'],
        '/adobe/i'                    => ['text' => 'Adobe',                  'class' => 'brand-adobe'],
        '/mayo/i'                     => ['icon' => 'fa-solid fa-hospital',   'class' => 'brand-mayo'],
        '/\btcs\b|tata consultancy/i' => ['text' => 'tcs',                    'class' => 'brand-tcs'],
        '/infosys/i'                  => ['text' => 'Infosys',                'class' => 'brand-infosys'],
        '/wipro/i'                    => ['text' => 'wipro',                  'class' => 'brand-wipro'],
    ];

    foreach ($patterns as $regex => $info) {
        if (preg_match($regex, (string)$name)) {
            return $info;
        }
    }

    return ['text' => companyInitials($name), 'class' => 'brand-default'];
}

// Job title ke hisaab se skills, responsibilities aur qualification
function jobProfile($title)
{
    $profiles = [
        [
            'match'  => '/clinical|health|patient|medical|nursing|biomedical|laborator/i',
            'field'  => 'Healthcare, Life Sciences or a related field',
            'skills' => ['Patient Care', 'Clinical Research', 'Medical Records', 'Healthcare Compliance', 'Data Analysis'],
            'duties' => [
                'Support clinical operations and maintain high quality patient care',
                'Maintain accurate medical and research records',
                'Coordinate with doctors, nurses and administrative teams',
                'Follow healthcare regulations and compliance standards',
            ],
        ],
        [
            'match'  => '/financ|fraud|risk|audit|tax|treasury|credit|billing|payment|investment|aml|kyc|revenue|quantitative/i',
            'field'  => 'Finance, Accounting, Economics or a related field',
            'skills' => ['Financial Analysis', 'Excel', 'Risk Assessment', 'Compliance', 'Reporting'],
            'duties' => [
                'Analyze financial data and prepare accurate reports',
                'Identify risks and recommend improvements',
                'Ensure compliance with financial regulations',
                'Work with cross-functional teams on financial planning',
            ],
        ],
        [
            'match'  => '/motion|3d|video|animator|multimedia/i',
            'field'  => 'Design, Animation, Media or a related field',
            'skills' => ['Adobe After Effects', 'Premiere Pro', 'Photoshop', 'Storyboarding', 'Visual Storytelling'],
            'duties' => [
                'Create engaging animations, videos and visual assets',
                'Turn creative briefs into finished media content',
                'Collaborate with designers, writers and marketing teams',
                'Maintain brand consistency across all media',
            ],
        ],
        [
            'match'  => '/design|\bui\b|\bux\b|interaction|graphic|brand identity|packaging|art director|creative/i',
            'field'  => 'Design, HCI, Fine Arts or a related field',
            'skills' => ['Figma', 'Adobe XD', 'Wireframing', 'Prototyping', 'User Research'],
            'duties' => [
                'Design clean, user-friendly interfaces and visual assets',
                'Create wireframes, prototypes and design systems',
                'Work closely with developers and product managers',
                'Gather feedback and improve designs continuously',
            ],
        ],
        [
            'match'  => '/seo|sem|marketing|social media|content|copywriter|public relations|brand|growth|communications/i',
            'field'  => 'Marketing, Communications, Business or a related field',
            'skills' => ['SEO', 'Content Strategy', 'Google Analytics', 'Social Media', 'Copywriting'],
            'duties' => [
                'Plan and run marketing campaigns across channels',
                'Create engaging content for the brand',
                'Track performance and report on key metrics',
                'Work with design and sales teams to grow reach',
            ],
        ],
        [
            'match'  => '/\bsales\b|account executive|partnership|business development/i',
            'field'  => 'Business, Marketing or a related field',
            'skills' => ['CRM Tools', 'Lead Generation', 'Negotiation', 'Communication', 'Pipeline Management'],
            'duties' => [
                'Identify and develop new business opportunities',
                'Manage client relationships and sales pipeline',
                'Prepare proposals and close deals',
                'Meet and exceed sales targets',
            ],
        ],
        [
            'match'  => '/machine learning|data scientist|\bai\b/i',
            'field'  => 'Computer Science, Data Science or a related field',
            'skills' => ['Python', 'TensorFlow', 'SQL', 'Statistics', 'Model Deployment'],
            'duties' => [
                'Build, train and deploy machine learning models',
                'Clean and prepare large datasets',
                'Evaluate model performance and improve accuracy',
                'Work with engineers to ship AI features',
            ],
        ],
        [
            'match'  => '/security/i',
            'field'  => 'Computer Science, Cyber Security or a related field',
            'skills' => ['Network Security', 'SIEM', 'Incident Response', 'Python', 'Linux'],
            'duties' => [
                'Monitor systems and detect security threats',
                'Respond to and investigate security incidents',
                'Apply security best practices across infrastructure',
                'Run regular audits and vulnerability checks',
            ],
        ],
        [
            'match'  => '/mobile|android|ios|app developer/i',
            'field'  => 'Computer Science or a related field',
            'skills' => ['Kotlin', 'Swift', 'Flutter', 'REST APIs', 'Git'],
            'duties' => [
                'Develop and maintain mobile apps for Android and iOS',
                'Work with designers to build smooth user experiences',
                'Integrate APIs and third-party services',
                'Fix bugs and improve app performance',
            ],
        ],
        [
            'match'  => '/\bqa\b|test|quality assurance/i',
            'field'  => 'Computer Science or a related field',
            'skills' => ['Selenium', 'Test Automation', 'API Testing', 'JIRA', 'CI/CD'],
            'duties' => [
                'Design and run automated test suites',
                'Find, track and report software defects',
                'Work with developers to improve quality',
                'Maintain test plans and documentation',
            ],
        ],
        [
            'match'  => '/devops|reliability|\bsre\b|platform|cloud|infrastructure|systems|distributed|firmware/i',
            'field'  => 'Computer Science, Engineering or a related field',
            'skills' => ['Linux', 'Docker', 'Kubernetes', 'CI/CD', 'AWS'],
            'duties' => [
                'Build and maintain reliable, scalable infrastructure',
                'Automate deployments and monitoring',
                'Troubleshoot production issues quickly',
                'Work with developers to improve system performance',
            ],
        ],
        [
            'match'  => '/sql|database/i',
            'field'  => 'Computer Science, IT or a related field',
            'skills' => ['SQL', 'MySQL', 'Database Design', 'Query Optimization', 'Git'],
            'duties' => [
                'Design, write and optimize SQL queries and stored procedures',
                'Maintain database performance and data integrity',
                'Work with developers on data models and reports',
                'Handle backups, security and access control',
            ],
        ],
        [
            'match'  => '/front|web|react|javascript/i',
            'field'  => 'Computer Science or a related field',
            'skills' => ['HTML', 'CSS', 'JavaScript', 'React', 'Git'],
            'duties' => [
                'Develop and maintain responsive web applications',
                'Work with UI/UX designers and backend developers',
                'Ensure cross-browser compatibility',
                'Optimize applications for performance',
            ],
        ],
        [
            'match'  => '/full stack|backend|back-end|software|developer|engineer/i',
            'field'  => 'Computer Science or a related field',
            'skills' => ['PHP', 'MySQL', 'REST APIs', 'JavaScript', 'Git'],
            'duties' => [
                'Design, build and maintain scalable applications',
                'Write clean, tested and well-documented code',
                'Work with product and design teams on new features',
                'Review code and improve system performance',
            ],
        ],
    ];

    foreach ($profiles as $p) {
        if (preg_match($p['match'], (string)$title)) {
            return $p;
        }
    }

    return [
        'field'  => 'a relevant field',
        'skills' => ['Communication', 'Teamwork', 'Problem Solving', 'Time Management', 'MS Office'],
        'duties' => [
            'Carry out day-to-day responsibilities of the role',
            'Collaborate with team members and stakeholders',
            'Meet deadlines and quality standards',
            'Share ideas to improve processes',
        ],
    ];
}

// Job title se category (hero ki background image iske hisaab se badalti hai)
function jobCategory($title)
{
    $map = [
        'healthcare' => '/clinical|health|patient|medical|nursing|biomedical|laborator/i',
        'finance'    => '/financ|fraud|risk|audit|tax|treasury|credit|billing|payment|investment|aml|kyc|revenue|quantitative/i',
        'design'     => '/motion|3d|video|animator|multimedia|design|\bui\b|\bux\b|interaction|graphic|brand identity|packaging|art director|creative/i',
        'marketing'  => '/\bseo\b|\bsem\b|marketing|social media|content|copywriter|public relations|brand|growth|communications|\bsales\b|account executive|partnership|business development/i',
        'software'   => '/machine learning|data scientist|\bai\b|security|mobile|android|ios|app developer|\bqa\b|test|quality assurance|devops|reliability|\bsre\b|platform|cloud|infrastructure|systems|distributed|firmware|sql|database|front|web|react|javascript|full stack|backend|back-end|software|developer|engineer|architect/i',
    ];

    foreach ($map as $category => $regex) {
        if (preg_match($regex, (string)$title)) {
            return $category;
        }
    }

    return 'general';
}

/* ---------- Load job ---------- */

$jobId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$jobRows = $jobId > 0 ? fetchRows($conn, "SELECT * FROM jobs WHERE id = ?", 'i', [$jobId]) : [];

if (empty($jobRows)) {
    http_response_code(404);
    echo '<p>Job not found. <a href="jobs.php">Back to Find Jobs</a></p>';
    exit();
}

$job     = $jobRows[0];
$jobType = !empty($job['job_type']) ? $job['job_type'] : 'Full-Time';
$salary  = !empty($job['salary']) ? $job['salary'] : 'Not disclosed';

/* ---------- Company info ---------- */

$companyRows = fetchRows($conn, "SELECT * FROM companies WHERE company_name = ? LIMIT 1", 's', [$job['company_name']]);
$company     = $companyRows[0] ?? null;

$aboutText = !empty($company['description'])
    ? $company['description']
    : $job['company_name'] . ' is a growing organization that hires talented professionals and helps them build a successful career.';

$companyWebsite = '';
if (!empty($company['website']) && preg_match('#^https?://#i', $company['website'])) {
    $companyWebsite = $company['website'];
}

/* ---------- Experience level (title se) ---------- */

if (preg_match('/senior|lead|director|architect|head|principal|manager/i', $job['title'])) {
    $level = 'Senior Level';
    $years = '5+ years';
} elseif (preg_match('/intern|junior|trainee|associate|coordinator/i', $job['title']) || stripos($jobType, 'intern') !== false) {
    $level = 'Entry Level';
    $years = '0-1 years';
} else {
    $level = 'Mid Level';
    $years = '2-4 years';
}

$profile      = jobProfile($job['title']);
$brand        = brandInfo($job['company_name']);
$heroCategory = jobCategory($job['title']);

/* ---------- Similar jobs ---------- */

$similarJobs = fetchRows(
    $conn,
    "SELECT id, title, company_name, location, salary
     FROM jobs
     WHERE id <> ?
     ORDER BY (company_name = ?) DESC, created_at DESC, id DESC
     LIMIT 3",
    'is',
    [$jobId, $job['company_name']]
);

/* ---------- Apply form handling ---------- */

$msg     = '';
$msgType = '';
$form    = [
    'name'   => $userName !== 'User' ? $userName : '',
    'email'  => '',
    'phone'  => '',
    'github' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_submit'])) {

    $form['name']   = trim($_POST['name'] ?? '');
    $form['email']  = trim($_POST['email'] ?? '');
    $form['phone']  = trim($_POST['phone'] ?? '');
    $form['github'] = trim($_POST['github_link'] ?? '');

    $userId = (int)($_SESSION['user_id'] ?? 1);
    $errors = [];

    if ($form['name'] === '') {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
   // Phone: +91 ya seedha 10 digit, dono chalenge
$phoneDigits = preg_replace('/[\s\-()]/', '', $form['phone']);
if (preg_match('/^\+91(\d{10})$/', $phoneDigits, $pm)) {
    $phoneDigits = $pm[1];
}
if ($form['phone'] === '') {
    $errors[] = 'Please enter your phone number.';
} elseif (!preg_match('/^[6-9]\d{9}$/', $phoneDigits)) {
    $errors[] = 'Please enter a valid 10-digit Indian mobile number, for example +91 9876543210.';
} else {
    $form['phone'] = '+91 ' . $phoneDigits; // database me hamesha ek jaisa format
}

    if (!filter_var($form['github'], FILTER_VALIDATE_URL)) {
        $errors[] = 'Please enter a valid GitHub / Portfolio URL.';
    }

    $resumeName = '';
    if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Please upload your resume or degree (PDF or photo).';
    } else {
        $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));
        $allowedMimes = [
            'pdf'  => ['application/pdf'],
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
        ];
        $mime = '';
        if (class_exists('finfo')) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['resume']['tmp_name']) ?: '';
        }
        if (!isset($allowedMimes[$ext]) || !in_array($mime, $allowedMimes[$ext], true)) {
            $errors[] = 'Resume must be a valid PDF, JPG or PNG file.';
        } elseif ($_FILES['resume']['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Resume file must be smaller than 5 MB.';
        }
    }

    if (empty($errors)) {
        $dup = fetchRows(
            $conn,
            "SELECT id FROM applications WHERE user_email = ? AND job_id = ? LIMIT 1",
            'si',
            [$form['email'], $jobId]
        );

        if (!empty($dup)) {
            $errors[] = 'You have already applied for this job with this email.';
        }
    }

    if (empty($errors)) {
        $targetDir = 'uploads/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $resumeName = time() . '_' . rand(1000, 9999) . '.' . $ext;

        if (!move_uploaded_file($_FILES['resume']['tmp_name'], $targetDir . $resumeName)) {
            $errors[] = 'Could not save your resume. Please try again.';
        }
    }

	// Plan check: Free plan 5 applications, expired plan, no plan
    require_once 'plan-config.php';
    $planStatus = userPlanStatus($conn, (int)$userId);
    if (!$planStatus['can_apply']) {
        $errors[] = $planStatus['reason'];
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO applications (user_id, job_id, user_name, user_email, phone, resume, job_title, github_link)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $saved = false;
        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'iissssss',
                $userId,
                $jobId,
                $form['name'],
                $form['email'],
                $form['phone'],
                $resumeName,
                $job['title'],
                $form['github']
            );
            $saved = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }

        if ($saved) {
            $msg     = 'Application submitted successfully! A confirmation email has been sent to you.';
            $msgType = 'success';

            $subject = 'Your Job Application Has Been Submitted!';
            $body    = "Dear " . $form['name'] . ",\n\n"
                     . "Thank you for applying through JobConnect.\n"
                     . "Your application for " . $job['title'] . " at " . $job['company_name'] . " has been submitted successfully.\n\n"
                     . "Regards,\nJobConnect Team";
            @mail($form['email'], $subject, $body, 'From: no-reply@jobconnect.com');

            $form = ['name' => $userName !== 'User' ? $userName : '', 'email' => '', 'phone' => '', 'github' => ''];
        } else {
            $msg     = 'Sorry, we could not submit your application. Please try again.';
            $msgType = 'error';
        }
    } else {
        $msg     = implode(' ', $errors);
        $msgType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($job['title']); ?> at <?php echo e($job['company_name']); ?> - JobConnect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="jobcss.css">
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
        </nav>

        <div class="nav-right">
            <span class="user-greeting">Hello, <?php echo e($userName); ?></span>
            <a href="logout.php" class="btn-logout">Log Out</a>
        </div>
    </header>

    <div class="page-body">

        <?php if ($msg !== ''): ?>
            <div class="alert <?php echo $msgType === 'success' ? 'alert-success' : 'alert-error'; ?>">
                <i class="fa-solid <?php echo $msgType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>"></i>
                <?php echo e($msg); ?>
            </div>
        <?php endif; ?>

        <!-- Job hero card -->
        <section class="job-hero hero-<?php echo e($heroCategory); ?>">
            <div class="job-hero-top">
                <div class="hero-logo <?php echo e($brand['class']); ?>">
                    <?php if (!empty($brand['icon'])): ?>
                        <i class="<?php echo e($brand['icon']); ?>"></i>
                    <?php else: ?>
                        <span class="logo-text"><?php echo e($brand['text']); ?></span>
                    <?php endif; ?>
                </div>

                <div class="hero-info">
                    <h1 class="hero-title"><?php echo e($job['title']); ?></h1>
                    <p class="hero-company"><?php echo e($job['company_name']); ?></p>

                    <div class="hero-meta">
                        <span><i class="fa-solid fa-location-dot"></i> <?php echo e($job['location']); ?></span>
                        <span><i class="fa-solid fa-briefcase"></i> <?php echo e($jobType); ?></span>
                        <span><i class="fa-solid fa-money-bill-wave"></i> <?php echo e($salary); ?></span>
                    </div>
                </div>
            </div>

            <div class="hero-actions">
                <button type="button" class="apply-btn" id="openApply">Apply Now</button>
            </div>
        </section>

        <div class="details-layout">

            <!-- Main content -->
            <main class="details-main">
                <div class="detail-card">

                    <h2 class="detail-heading">Job Description</h2>
                    <p class="detail-text">We are looking for a talented <strong><?php echo e($job['title']); ?></strong> to join our team at <?php echo e($job['company_name']); ?>.</p>
                    <?php if (!empty($job['description'])): ?>
                        <p class="detail-text"><?php echo e($job['description']); ?></p>
                    <?php endif; ?>

                    <h2 class="detail-heading">Key Responsibilities</h2>
                    <ul class="detail-list">
                        <?php foreach ($profile['duties'] as $duty): ?>
                            <li><?php echo e($duty); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <h2 class="detail-heading">Required Skills</h2>
                    <div class="skill-list">
                        <?php foreach ($profile['skills'] as $skill): ?>
                            <span class="skill-chip"><?php echo e($skill); ?></span>
                        <?php endforeach; ?>
                    </div>

                    <h2 class="detail-heading">Qualifications</h2>
                    <ul class="detail-list">
                        <li>Bachelor's degree in <?php echo e($profile['field']); ?></li>
                        <li><?php echo e($years); ?> of relevant experience</li>
                    </ul>

                    <h2 class="detail-heading">About <?php echo e($job['company_name']); ?></h2>
                    <p class="detail-text"><?php echo e($aboutText); ?></p>
                    <?php if ($companyWebsite !== ''): ?>
                        <p class="detail-text"><a href="<?php echo e($companyWebsite); ?>" target="_blank" rel="noopener noreferrer" class="company-link"><?php echo e($companyWebsite); ?></a></p>
                    <?php endif; ?>

                </div>
            </main>

            <!-- Sidebar -->
            <aside class="details-side">

                <div class="side-card">
                    <h3 class="side-title">Job Overview</h3>
                    <ul class="overview-list">
                        <li>
                            <i class="fa-regular fa-calendar"></i>
                            <div><span class="ov-label">Posted</span><span class="ov-value"><?php echo e(timeAgo($job['created_at'])); ?></span></div>
                        </li>
                        <li>
                            <i class="fa-solid fa-briefcase"></i>
                            <div><span class="ov-label">Job Type</span><span class="ov-value"><?php echo e($jobType); ?></span></div>
                        </li>
                        <li>
                            <i class="fa-solid fa-chart-simple"></i>
                            <div><span class="ov-label">Experience Level</span><span class="ov-value"><?php echo e($level); ?></span></div>
                        </li>
                        <li>
                            <i class="fa-solid fa-location-dot"></i>
                            <div><span class="ov-label">Location</span><span class="ov-value"><?php echo e($job['location']); ?></span></div>
                        </li>
                        <li>
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <div><span class="ov-label">Salary</span><span class="ov-value"><?php echo e($salary); ?></span></div>
                        </li>
                    </ul>
                </div>

                <?php if (!empty($similarJobs)): ?>
                <div class="side-card">
                    <h3 class="side-title">Similar Jobs</h3>
                    <div class="similar-list">
                        <?php foreach ($similarJobs as $s): ?>
                            <a href="job-details.php?id=<?php echo (int)$s['id']; ?>" class="similar-item">
                                <div class="similar-logo avatar-<?php echo abs(crc32($s['company_name'])) % 6; ?>">
                                    <?php echo e(companyInitials($s['company_name'])); ?>
                                </div>
                                <div class="similar-info">
                                    <h4><?php echo e($s['title']); ?></h4>
                                    <p><?php echo e($s['company_name']); ?></p>
                                    <p class="similar-meta"><?php echo e($s['location']); ?></p>
                                </div>
                                <i class="fa-solid fa-chevron-right similar-arrow"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

            </aside>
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

<!-- Apply popup -->
<div class="modal-overlay <?php echo $msgType === 'error' ? 'open' : ''; ?>" id="applyModal">
    <div class="modal-box">
        <button type="button" class="modal-close" id="closeApply" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>

        <h2 class="modal-title">Submit Your Application</h2>
        <p class="modal-sub">Applying for <strong><?php echo e($job['title']); ?></strong> at <?php echo e($job['company_name']); ?></p>

        <form method="POST" enctype="multipart/form-data" class="apply-form">
            <div class="form-group">
                <label for="f-name">Full Name *</label>
                <input type="text" id="f-name" name="name" placeholder="Enter your full name" value="<?php echo e($form['name']); ?>" required>
            </div>

            <div class="form-group">
                <label for="f-email">Email Address *</label>
                <input type="email" id="f-email" name="email" placeholder="Enter your email" value="<?php echo e($form['email']); ?>" required>
            </div>

            <div class="form-group">
                <label for="f-phone">Phone Number *</label>
                <input type="text" id="f-phone" name="phone" placeholder="Enter phone number" value="<?php echo e($form['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label for="f-github">GitHub / Portfolio URL *</label>
                <input type="url" id="f-github" name="github_link" placeholder="https://github.com/your-username" value="<?php echo e($form['github']); ?>" required>
            </div>

            <div class="form-group">
                <label for="f-resume">Degree / Resume (PDF or Photo) *</label>
                <input type="file" id="f-resume" name="resume" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <button type="submit" name="apply_submit" class="submit-btn">Confirm &amp; Submit Application</button>
        </form>
    </div>
</div>

<script>
(function () {
    var modal    = document.getElementById('applyModal');
    var openBtn  = document.getElementById('openApply');
    var closeBtn = document.getElementById('closeApply');

    function openModal()  { modal.classList.add('open'); }
    function closeModal() { modal.classList.remove('open'); }

    openBtn.addEventListener('click', openModal);
    closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', function (ev) {
        if (ev.target === modal) { closeModal(); }
    });

    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') { closeModal(); }
    });

})();
</script>

<?php include 'chat-widget.php'; ?>

</body>
</html>

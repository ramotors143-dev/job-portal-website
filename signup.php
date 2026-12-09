<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'plan-config.php';

$plans = getPlans();

$error = '';
$success = '';
$selectedPlan = $_POST['plan'] ?? 'free';
if (!isset($plans[$selectedPlan])) {
    $selectedPlan = 'free';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'job_seeker';
    $planKey = $_POST['plan'] ?? 'free';
    if ($role === 'employer') {
        $planKey = 'free';   // companies do not need a job-seeker plan
    }

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Please enter a valid name, email address and password.';
    } elseif (!in_array($role, ['job_seeker', 'employer'], true)) {
        $error = 'Please select a valid account type.';
    } elseif (!isset($plans[$planKey])) {
        $error = 'Please select a valid plan.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must contain at least 6 characters.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif ($role !== 'employer' && $planKey === 'free' && freePlanEmailUsed($conn, $email)) {
        $error = 'The Free plan was already used with this email. Please choose the Standard or Premium plan.';
    } else {
        $check = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        if (!$check) {
            $error = 'Unable to check this email. Please try again.';
        } else {
            $check->bind_param('s', $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = 'An account with this email already exists.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $freeKey = 'free';
                $newUserId = 0;
                $created = false;

                if ($planKey === 'free') {
                    // Free plan starts right now
                    $days = (int)$plans['free']['days'];
                    $insert = $conn->prepare(
                        'INSERT INTO users (name, email, password, role, plan, plan_start, plan_end)
                         VALUES (?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? DAY))'
                    );
                    if ($insert) {
                        $insert->bind_param('sssssi', $name, $email, $hashed_password, $role, $freeKey, $days);
                    }
                } else {
                    // Paid plan: account is created first, plan starts after payment
                    $insert = $conn->prepare('INSERT INTO users (name, email, password, role, plan) VALUES (?, ?, ?, ?, ?)');
                    if ($insert) {
                        $insert->bind_param('sssss', $name, $email, $hashed_password, $role, $freeKey);
                    }
                }

                if ($insert) {
                    if ($insert->execute()) {
                        $created = true;
                        $newUserId = (int)$insert->insert_id;
                    } else {
                        $error = 'Registration failed. Please try again.';
                    }
                    $insert->close();
                } else {
                    $error = 'Unable to create your account. Please run plans-setup.sql in phpMyAdmin first.';
                }

                if ($created && $planKey === 'free') {
                    claimFreePlanEmail($conn, $email);
                    activatePlan($conn, $newUserId, 'free');
                }

                if ($created) {
                    if ($role === 'employer') {
                        $success = 'Company account created successfully! Please log in and choose "Employer" to open your Employer Panel.';
                    } elseif ($planKey === 'free') {
                        $success = 'Account created successfully! Your Free plan is active for '
                                 . $plans['free']['days'] . ' days (' . planLimitText($plans['free']) . ' job applications). You can now log in.';
                    } else {
                        // Log the user in and send to payment
                        session_regenerate_id(true);
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['user_id'] = $newUserId;
                        $_SESSION['user_name'] = $name;
                        $_SESSION['user_role'] = $role;
                        header('Location: pay.php?plan=' . urlencode($planKey));
                        exit();
                    }
                }
            }
            $check->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an Account - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- External CSS file linked -->
    <link rel="stylesheet" href="signup-style.css">
    <style>
        /* Plan selector */
        .plan-selector {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 22px;
        }
        .plan-option {
            position: relative;
            cursor: pointer;
            display: block;
        }
        .plan-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .plan-box {
            display: flex;
            flex-direction: column;
            gap: 4px;
            height: 100%;
            padding: 16px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            text-align: center;
            transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
        }
        .plan-option:hover .plan-box {
            transform: translateY(-2px);
        }
        .plan-option input:checked + .plan-box {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            background: #f5f9ff;
        }
        .plan-name {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
        }
        .plan-price {
            font-size: 22px;
            font-weight: 800;
            color: #2563eb;
        }
        .plan-price small {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }
        .plan-info {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.5;
        }
        @media (max-width: 600px) {
            .plan-selector { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="app-container">

    <!-- Header / Navbar -->
    <header>
        <a href="index.php" class="logo">JobConnect</a>
        <div class="nav-buttons">

            <a href="login.php" class="btn btn-light">Log In</a>
            <a href="signup.php" class="btn btn-primary">Sign Up</a>
        </div>
    </header>

    <!-- Main Content Layout -->
    <div class="main-layout">

        <!-- Left Content Area -->
        <div class="left-content">

            <!-- Dark Overlay High-Quality Hero Banner -->
            <div class="hero-section">
                <h1>Join JobConnect Community</h1>
                <p>Create an account to search jobs, apply instantly, or hire talent.</p>
            </div>

            <h2 class="section-title">Create Your Account</h2>

            <!-- Alerts -->
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>
            <?php if(!empty($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <!-- Signup Form Card -->
            <div class="form-card">
                <form action="signup.php" method="POST">

                    <label style="font-size:14px; font-weight:600; color:#334155; margin-bottom:8px; display:block;">Register as *</label>
                    <div class="role-selector">
                        <label class="role-option">
                            <input type="radio" name="role" value="job_seeker" checked>
                            <i class="fa-solid fa-user-tie"></i>
                            <span>Job Seeker</span>
                        </label>
                        <label class="role-option">
                            <input type="radio" name="role" value="employer">
                            <i class="fa-solid fa-building"></i>
                            <span>Employer</span>
                        </label>
                    </div>

                    <div id="planBlock">
                    <label style="font-size:14px; font-weight:600; color:#334155; margin-bottom:8px; display:block;">Choose your plan *</label>
                    <div class="plan-selector">
                        <?php foreach ($plans as $key => $plan): ?>
                            <label class="plan-option">
                                <input type="radio" name="plan" value="<?php echo planEsc($key); ?>" <?php echo $selectedPlan === $key ? 'checked' : ''; ?>>
                                <div class="plan-box">
                                    <span class="plan-name"><?php echo planEsc($plan['label']); ?></span>
                                    <span class="plan-price">
                                        <?php echo $plan['price'] > 0 ? '&#8377;' . (int)$plan['price'] . ' <small>/ ' . planEsc($plan['period']) . '</small>' : 'Free'; ?>
                                    </span>
                                    <span class="plan-info">
                                        <?php echo planEsc(planLimitText($plan)); ?> job applications<br>
                                        Validity: <?php echo (int)$plan['days']; ?> days
                                    </span>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    </div>

                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Reesa Patel" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" class="form-control" placeholder="e.g. reesa@example.com" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Password *</label>
                            <input type="password" name="password" class="form-control" placeholder="At least 6 characters" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password *</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <div style="font-size:13px; color:#64748b; margin-bottom:20px;">
                        By clicking Sign Up, you agree to our <a href="terms.php" style="color:#2563eb; text-decoration:none;">Terms of Service</a> and <a href="privacy.php" style="color:#2563eb; text-decoration:none;">Privacy Policy</a>.
                    </div>

                    <button type="submit" name="signup" id="signupBtn" class="btn btn-primary" style="width:100%; padding: 12px; font-size:15px;">Create Account</button>
                </form>
            </div>

        </div>

        <!-- Right Sidebar Area -->
        <div class="right-sidebar">

            <div class="widget-box">
                <h4>Member Benefits</h4>
                <div class="widget-item"><i class="fa-solid fa-circle-check"></i> <span>Direct profile visibility to top tech recruiters</span></div>
                <div class="widget-item"><i class="fa-solid fa-circle-check"></i> <span>Save & organize dream job applications</span></div>
                <div class="widget-item"><i class="fa-solid fa-circle-check"></i> <span>Instant salary insights and career guidance</span></div>
                <div class="widget-item"><i class="fa-solid fa-circle-check"></i> <span>Free plan: <?php echo (int)$plans['free']['days']; ?> days, <?php echo planEsc(planLimitText($plans['free'])); ?> job applications</span></div>
            </div>

            <div class="cta-card">
                <h4>Already registered?</h4>
                <p style="font-size:13px; color:#64748b; margin-bottom:15px;">Sign in to manage your account and applications.</p>
                <a href="login.php" class="btn btn-dark" style="width:100%;">Log In Now</a>
            </div>

        </div>

    </div>

</div>

<script>
    // Button text: Free = Create Account, Paid = Continue to Payment
    (function () {
        var btn = document.getElementById('signupBtn');
        var radios = document.querySelectorAll('input[name="plan"]');
        function update() {
            var val = document.querySelector('input[name="plan"]:checked').value;
            btn.textContent = (val === 'free') ? 'Create Account' : 'Create Account & Continue to Payment';
        }
        radios.forEach(function (r) { r.addEventListener('change', update); });
        update();
    })();
</script>

<?php include 'chat-widget.php'; ?><script>
(function () {
    var block = document.getElementById('planBlock');
    function sync() {
        var emp = document.querySelector('input[name="role"]:checked').value === 'employer';
        block.style.display = emp ? 'none' : '';
    }
    document.querySelectorAll('input[name="role"]').forEach(function (r) { r.addEventListener('change', sync); });
    sync();
})();
</script>
</body>
</html>

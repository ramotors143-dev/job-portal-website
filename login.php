<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'plan-config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $loginAs = ($_POST['login_as'] ?? 'job_seeker') === 'employer' ? 'employer' : 'job_seeker';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '') {
        $stmt = $conn->prepare('SELECT id, name, email, password, role, plan_start FROM users WHERE email = ? LIMIT 1');
        if (!$stmt) {
            $error = 'Setup incomplete: please run plans-setup.sql in phpMyAdmin first.';
        } else {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result ? $result->fetch_assoc() : null;
            $stmt->close();

            $isEmp = $user && $user['role'] === 'employer';
            if ($user && password_verify($password, $user['password']) && (($loginAs === 'employer') !== $isEmp)) {
                $error = $isEmp
                    ? 'This is a company account. Please choose "Employer" and log in again.'
                    : 'This is a job seeker account. Please choose "Job Seeker" and log in again.';
            } elseif ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = (int)$user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                // Company account -> Employer Panel (no plan needed)
                if ($user['role'] === 'employer') {
                    header('Location: admin-emp-dashboard.php');
                    exit();
                }
                // No plan chosen yet -> choose a plan first
                header('Location: ' . (empty($user['plan_start']) ? 'plans.php' : 'index.php'));
                exit();
            }
            if ($error === '') {
                $error = 'Wrong email or password.';
            }
        }
    } else {
        $error = 'Please enter a valid email address and password.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="login-style.css">
</head>
<body>

<div class="login-card">

    <!-- Left blue panel -->
    <aside class="login-left">
        <h1 class="brand">JobConnect</h1>
        <p class="tagline">Your next career move<br>starts here.</p>

        <ul class="feature-list">
            <li><span class="feat-icon"><i class="fa-solid fa-briefcase"></i></span> Find your dream job</li>
            <li><span class="feat-icon"><i class="fa-solid fa-building"></i></span> Connect with top companies</li>
            <li><span class="feat-icon"><i class="fa-solid fa-chart-line"></i></span> Build your future</li>
        </ul>

        <svg class="left-art" viewBox="0 0 320 170" aria-hidden="true">
            <rect x="70" y="20" width="180" height="112" rx="8" fill="#0b1f45" stroke="#3b82f6" stroke-width="3" opacity=".9"/>
            <rect x="82" y="32" width="156" height="88" rx="4" fill="#1d4ed8" opacity=".55"/>
            <rect x="96" y="48" width="70" height="8" rx="4" fill="#bfdbfe" opacity=".8"/>
            <rect x="96" y="66" width="110" height="6" rx="3" fill="#93c5fd" opacity=".6"/>
            <rect x="96" y="80" width="90" height="6" rx="3" fill="#93c5fd" opacity=".6"/>
            <rect x="96" y="94" width="100" height="6" rx="3" fill="#93c5fd" opacity=".6"/>
            <path d="M40 140h240l-14 18a10 10 0 0 1-8 4H62a10 10 0 0 1-8-4z" fill="#3b82f6" opacity=".7"/>
        </svg>
    </aside>

    <!-- Right form panel -->
    <section class="login-right">

        <div class="auth-tabs">
            <a href="login.php" class="auth-tab active">Login</a>
            <a href="signup.php" class="auth-tab">Register</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo planEsc($error); ?></div>
        <?php endif; ?>

        <style>
            .login-as { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:18px; }
            .login-as label { cursor:pointer; margin:0; }
            .login-as input { position:absolute; opacity:0; pointer-events:none; }
            .login-as span { display:flex; align-items:center; justify-content:center; gap:8px; padding:11px 8px; border:1.5px solid #cbd5e1; border-radius:10px; font-size:14px; font-weight:600; color:#334155; background:#fff; transition:.15s; }
            .login-as input:checked + span { border-color:#0284c7; background:#e0f2fe; color:#0369a1; }
            .login-as input:focus-visible + span { outline:2px solid #0284c7; }
        </style>
        <form action="login.php" method="POST" class="login-form">
            <div class="login-as">
                <label><input type="radio" name="login_as" value="job_seeker" <?php echo (($_POST['login_as'] ?? '') !== 'employer') ? 'checked' : ''; ?>><span><i class="fa-solid fa-user-tie"></i> Job Seeker</span></label>
                <label><input type="radio" name="login_as" value="employer" <?php echo (($_POST['login_as'] ?? '') === 'employer') ? 'checked' : ''; ?>><span><i class="fa-solid fa-building"></i> Employer</span></label>
            </div>


            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="pass-wrap">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" required>
                    <button type="button" class="eye-btn" id="eyeBtn" aria-label="Show password"><i class="fa-regular fa-eye"></i></button>
                </div>
            </div>

            

            <button type="submit" name="login" class="login-btn">Login</button>
        </form>

        <p class="bottom-text">Don't have an account? <a href="signup.php">Register</a></p>

    </section>
</div>

<script>
    // Show / hide password
    (function () {
        var btn = document.getElementById('eyeBtn');
        var input = document.getElementById('password');
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
        });
    })();
</script>

<?php include 'chat-widget.php'; ?>
</body>
</html>

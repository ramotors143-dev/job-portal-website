<?php
require_once 'config.php';

// Admin login protection
if (
    !isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true
) {
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
        isset($_POST['login_submit'])) {

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Admin credentials
        if ($username === 'Admin' &&
            $password === '555') {

            session_regenerate_id(true);
            $_SESSION['admin_logged_in'] = true;

            header('Location: admin-dashboard.php');
            exit();
        } else {
            $error = 'Invalid username or password!';
        }
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, initial-scale=1.0">
        <title>Admin Login - JobConnect</title>
        <link rel="stylesheet"
              href="admin-dashboard-style.css">
    </head>
    <body class="login-body">

        <div class="login-container">
            <h2>JobConnect Admin Login</h2>

            <?php if ($error !== ''): ?>
                <p class="error-msg">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <form method="POST"
                  action="admin-dashboard.php">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text"
                           name="username"
                           required
                           autocomplete="username"
                           placeholder="Enter admin username">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password"
                           name="password"
                           required
                           autocomplete="current-password"
                           placeholder="Enter admin password">
                </div>

                <button type="submit"
                        name="login_submit"
                        class="login-btn">
                    Login
                </button>
            </form>
        </div>

    </body>
    </html>
    <?php
    exit();
}

// Database counts helper function (Safe from false results)
function getCount(mysqli $conn, string $table): int
{
    $allowedTables = [
        'jobs', 'applications', 'users', 'companies'
    ];

    if (!in_array($table, $allowedTables, true)) {
        return 0;
    }

    $result = $conn->query("SELECT COUNT(*) AS total FROM `$table`");

    if ($result && $result instanceof mysqli_result) {
        $row = $result->fetch_assoc();
        return (int) ($row['total'] ?? 0);
    }

    return 0;
}

$total_jobs = getCount($conn, 'jobs');
$total_apps = getCount($conn, 'applications');
$total_users = getCount($conn, 'users');
$total_companies = getCount($conn, 'companies');

// Latest five applications (Safe query execution)
$recent_apps = [];
$app_query = $conn->query(
    "SELECT user_name, job_title, status, applied_at
     FROM applications
     ORDER BY id DESC
     LIMIT 5"
);

if ($app_query && $app_query instanceof mysqli_result) {
    while ($row = $app_query->fetch_assoc()) {
        $recent_apps[] = $row;
    }
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - JobConnect</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet"
          href="admin-dashboard-style.css">
</head>
<body>

    <div class="sidebar">
        <h2>JobConnect Admin</h2>

        <ul>
            <li>
                <a href="admin-dashboard.php" class="active">
                    <i class="fa-solid fa-chart-pie"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="admin-applications.php">
                    <i class="fa-solid fa-file-invoice"></i>
                    Manage Applications
                </a>
            </li>
            <li>
                <a href="admin-manage-jobs.php">
                    <i class="fa-solid fa-briefcase"></i>
                    Manage Jobs
                </a>
            </li>
            <li>
                <a href="admin-manage-users.php">
                    <i class="fa-solid fa-users"></i>
                    Manage Users
                </a>
            </li>
            <li>
                <a href="admin-manage-companies.php">
                    <i class="fa-solid fa-building"></i>
                    Manage Companies
                </a>
            </li>
            <li>
                <a href="admin-contact-messages.php">
                    <i class="fa-solid fa-envelope"></i>
                    Contact Messages
                </a>
            </li>
            <li>
                <a href="admin-manage-articles.php">
                    <i class="fa-solid fa-newspaper"></i>
                    Career Advice
                </a>
            </li>
			
			<li>
                <a href="admin-manage-plans.php">
                   <i class="fa-solid fa-credit-card"></i>
                   Manage Plans
               </a>
           </li>
		  
    <li>
        <a href="admin-user-plans.php"><i class="fa-solid fa-user-tag"></i> User Plans</a>
    </li>
			
            <li>
                <a href="admin-logout.php" class="logout-link">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </li>
        </ul>
    </div>

    <main class="main-content">
        <div class="header">
            <h1>Dashboard Overview</h1>
            <p>Welcome to JobConnect Admin Panel</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h3>Total Jobs</h3>
                <div class="number"><?php echo $total_jobs; ?></div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <h3>Total Applications</h3>
                <div class="number"><?php echo $total_apps; ?></div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3>Total Users</h3>
                <div class="number"><?php echo $total_users; ?></div>
            </div>

            <div class="stat-card">
                <div class="icon-box">
                    <i class="fa-solid fa-building"></i>
                </div>
                <h3>Total Companies</h3>
                <div class="number"><?php echo $total_companies; ?></div>
            </div>
        </div>

        <h2 class="section-title">Recent Applications</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Applicant</th>
                        <th>Job Title</th>
                        <th>Status</th>
                        <th>Applied At</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($recent_apps)): ?>
                        <?php foreach ($recent_apps as $app): ?>
                            <?php
                            $status = strtolower(
                                trim((string)($app['status'] ?? 'pending'))
                            );

                            $statusClass = 'badge-pending';

                            if ($status === 'shortlisted') {
                                $statusClass = 'badge-shortlisted';
                            } elseif ($status === 'hired') {
                                $statusClass = 'badge-hired';
                            } elseif ($status === 'rejected') {
                                $statusClass = 'badge-rejected';
                            }
                            ?>
                            <tr>
                                <td><?php echo e($app['user_name']); ?></td>
                                <td><?php echo e($app['job_title']); ?></td>
                                <td>
                                    <span class="badge <?php echo $statusClass; ?>">
                                        <?php echo e(ucfirst($status)); ?>
                                    </span>
                                </td>
                                <td><?php echo e($app['applied_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="no-data">
                                No recent applications found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
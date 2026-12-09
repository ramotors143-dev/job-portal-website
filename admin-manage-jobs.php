<?php
require_once 'config.php';

// Admin login protection
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin-dashboard.php");
    exit();
}

$message = '';
$error = '';

// 1. Handle Add Job Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_job'])) {
    $title = trim($_POST['title'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 1);
    $job_type = trim($_POST['job_type'] ?? 'Full-Time');
    $salary = trim($_POST['salary'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!empty($title) && !empty($company_name) && !empty($location) && !empty($description)) {
        $stmt = $conn->prepare("INSERT INTO jobs (title, company_name, location, category_id, job_type, salary, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisss", $title, $company_name, $location, $category_id, $job_type, $salary, $description);
        
        if ($stmt->execute()) {
            $message = "Job added successfully and published on website!";
        } else {
            $error = "Failed to add job.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
}

// 2. Handle Delete Job Request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $del_stmt = $conn->prepare("DELETE FROM jobs WHERE id = ?");
    $del_stmt->bind_param("i", $delete_id);
    if ($del_stmt->execute()) {
        header("Location: admin-manage-jobs.php?msg=deleted");
        exit();
    } else {
        $error = "Failed to delete job.";
    }
    $del_stmt->close();
}

if (isset($_GET['msg']) && $_GET['msg'] === 'deleted') {
    $message = "Job deleted successfully!";
}

// 3. Fetch All Jobs from Database
$jobs_query = $conn->query("SELECT * FROM jobs ORDER BY id DESC");
$jobs = [];
if ($jobs_query) {
    while ($row = $jobs_query->fetch_assoc()) {
        $jobs[] = $row;
    }
}

function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Jobs - JobConnect Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-manage-jobs-style.css">
</head>
<body>

    <!-- Sidebar Menu -->
    <div class="sidebar">
        <h2>JobConnect Admin</h2>
        <ul>
            <li><a href="admin-dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="admin-applications.php"><i class="fa-solid fa-file-invoice"></i> Manage Applications</a></li>
            <li><a href="admin-manage-jobs.php" class="active"><i class="fa-solid fa-briefcase"></i> Manage Jobs</a></li>
            <li><a href="admin-manage-users.php"><i class="fa-solid fa-users"></i> Manage Users</a></li>
            <li><a href="admin-manage-companies.php"><i class="fa-solid fa-building"></i> Manage Companies</a></li>
            <li><a href="admin-contact-messages.php"><i class="fa-solid fa-envelope"></i> Contact Messages</a></li>
            <li><a href="admin-manage-articles.php"><i class="fa-solid fa-newspaper"></i> Career Advice</a></li>
            <li><a href="admin-manage-plans.php"><i class="fa-solid fa-credit-card"></i> Manage Plans</a></li>   
			<li><a href="admin-user-plans.php"><i class="fa-solid fa-user-tag"></i> User Plans</a></li>			
		   <li><a href="admin-logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header">
            <h1>Manage Jobs</h1>
            <p>Add new job listings or remove existing ones from the website</p>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo e($message); ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo e($error); ?></div>
        <?php endif; ?>

        <!-- Add Job Form Section -->
        <div class="form-card">
            <h2 class="section-title" style="margin-top:0;">Post a New Job</h2>
            <form action="admin-manage-jobs.php" method="POST">
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Job Title *</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Senior PHP Developer" required>
                    </div>

                    <div class="form-group">
                        <label>Company Name *</label>
                        <input type="text" name="company_name" class="form-control" placeholder="e.g. Google Engineering" required>
                    </div>

                    <div class="form-group">
                        <label>Location *</label>
                        <input type="text" name="location" class="form-control" placeholder="e.g. Bengaluru, India or Remote" required>
                    </div>

                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category_id" class="form-control" required>
                            <option value="1">Software Engineering</option>
                            <option value="2">Marketing & Sales</option>
                            <option value="3">Healthcare</option>
                            <option value="4">Finance</option>
                            <option value="5">Design & Creative</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Job Type *</label>
                        <select name="job_type" class="form-control" required>
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Remote">Remote</option>
                            <option value="Contract">Contract</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Salary Range *</label>
                        <input type="text" name="salary" class="form-control" placeholder="e.g. $120k - $150k" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Job Description & Requirements *</label>
                        <textarea name="description" class="form-control" placeholder="Write comprehensive job description..." required></textarea>
                    </div>
                </div>
                <button type="submit" name="add_job" class="btn-submit"><i class="fa-solid fa-plus"></i> Publish Job Listing</button>
            </form>
        </div>

        <!-- Existing Jobs Table -->
        <h2 class="section-title">All Listed Jobs</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job Title</th>
                        <th>Company</th>
                        <th>Location</th>
                        <th>Type</th>
                        <th>Salary</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($jobs)): ?>
                        <?php foreach ($jobs as $job): ?>
                            <tr>
                                <td><?php echo e($job['id']); ?></td>
                                <td><strong><?php echo e($job['title']); ?></strong></td>
                                <td><?php echo e($job['company_name']); ?></td>
                                <td><?php echo e($job['location']); ?></td>
                                <td><?php echo e($job['job_type']); ?></td>
                                <td><?php echo e($job['salary']); ?></td>
                                <td>
                                    <a href="admin-manage-jobs.php?delete_id=<?php echo $job['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this job?');">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">No jobs found in database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
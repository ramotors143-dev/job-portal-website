<?php
require_once 'config.php';

if (empty($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: company-login.php');
    exit();
}
if (($_SESSION['user_role'] ?? '') !== 'employer') {
    header('Location: dashboard.php');
    exit();
}

$message = '';
$error = '';
$title = '';
$companyName = $_SESSION['user_name'] ?? '';
$location = '';
$categoryId = 1;
$jobType = 'Full-Time';
$salary = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $companyName = trim($_POST['company_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $jobType = trim($_POST['job_type'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $allowedTypes = ['Full-Time', 'Part-Time', 'Remote', 'Contract'];
    if ($title === '' || $companyName === '' || $location === '' || $description === '') {
        $error = 'Please fill in all required fields.';
    } elseif (!in_array($categoryId, [1, 2, 3, 4, 5], true)) {
        $error = 'Please select a valid job category.';
    } elseif (!in_array($jobType, $allowedTypes, true)) {
        $error = 'Please select a valid job type.';
    } else {
        $employerId = (int)$_SESSION['user_id'];
        $stmt = $conn->prepare('INSERT INTO jobs (employer_id, title, company_name, location, category_id, job_type, salary, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        if ($stmt) {
            $stmt->bind_param('isssisss', $employerId, $title, $companyName, $location, $categoryId, $jobType, $salary, $description);
            if ($stmt->execute()) {
                $message = 'Your job has been posted successfully.';
                $title = $location = $salary = $description = '';
            } else {
                $error = 'Could not post the job. Please try again.';
            }
            $stmt->close();
        } else {
            $error = 'Could not prepare the job form. Please try again.';
        }
    }
}
function postJobEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post a Job - JobConnect</title>
    <link rel="stylesheet" href="post-job-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="app-container">
    <header>
        <a href="index.php" class="logo">JobConnect</a>
        <nav><a href="dashboard.php">Dashboard</a><a href="jobs.php">Find Jobs</a></nav>
        <div class="nav-buttons"><a href="logout.php" class="btn btn-light">Log Out</a></div>
    </header>
    <div class="main-layout">
        <div class="left-content" style="width:100%;">
            <section class="hero-section">
                <h1>Post a New Job</h1>
                <p>Share your opening and connect with suitable candidates.</p>
            </section>
            <?php if ($message !== ''): ?><div class="alert-success"><?php echo postJobEscape($message); ?></div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="alert-error"><?php echo postJobEscape($error); ?></div><?php endif; ?>
            <div class="form-card">
                <form method="POST" action="post-job.php">
                    <div class="form-group"><label>Job Title *</label><input class="form-control" type="text" name="title" value="<?php echo postJobEscape($title); ?>" required></div>
                    <div class="form-row">
                        <div class="form-group"><label>Company Name *</label><input class="form-control" type="text" name="company_name" value="<?php echo postJobEscape($companyName); ?>" required></div>
                        <div class="form-group"><label>Location *</label><input class="form-control" type="text" name="location" value="<?php echo postJobEscape($location); ?>" required></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Category *</label><select class="form-control" name="category_id" required><option value="1" <?php echo $categoryId === 1 ? 'selected' : ''; ?>>Software Engineering</option><option value="2" <?php echo $categoryId === 2 ? 'selected' : ''; ?>>Marketing &amp; Sales</option><option value="3" <?php echo $categoryId === 3 ? 'selected' : ''; ?>>Healthcare</option><option value="4" <?php echo $categoryId === 4 ? 'selected' : ''; ?>>Finance</option><option value="5" <?php echo $categoryId === 5 ? 'selected' : ''; ?>>Design &amp; Creative</option></select></div>
                        <div class="form-group"><label>Job Type *</label><select class="form-control" name="job_type" required><option <?php echo $jobType === 'Full-Time' ? 'selected' : ''; ?>>Full-Time</option><option <?php echo $jobType === 'Part-Time' ? 'selected' : ''; ?>>Part-Time</option><option <?php echo $jobType === 'Remote' ? 'selected' : ''; ?>>Remote</option><option <?php echo $jobType === 'Contract' ? 'selected' : ''; ?>>Contract</option></select></div>
                    </div>
                    <div class="form-group"><label>Salary Range</label><input class="form-control" type="text" name="salary" value="<?php echo postJobEscape($salary); ?>" placeholder="e.g. ₹3 LPA - ₹5 LPA"></div>
                    <div class="form-group"><label>Job Description &amp; Requirements *</label><textarea class="form-control" name="description" required><?php echo postJobEscape($description); ?></textarea></div>
                    <button class="btn btn-primary" type="submit">Publish Job</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>

<?php
require_once 'config.php';

if (empty($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$id = max(0, (int)($_GET['id'] ?? 0));
$isAdmin = !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$userId = (int)($_SESSION['user_id'] ?? 0);
$job = null;
$error = '';

if ($id > 0) {
    if ($isAdmin) {
        $stmt = $conn->prepare('SELECT * FROM jobs WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id);
    } else {
        $stmt = $conn->prepare('SELECT * FROM jobs WHERE id = ? AND employer_id = ? LIMIT 1');
        $stmt->bind_param('ii', $id, $userId);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $job = $result ? $result->fetch_assoc() : null;
    $stmt->close();
}

if (!$job) {
    http_response_code(404);
    exit('Job not found or you do not have permission to edit it. <a href="dashboard.php">Go back</a>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    if ($title === '') {
        $error = 'Job title is required.';
    } else {
        if ($isAdmin) {
            $stmt = $conn->prepare('UPDATE jobs SET title = ?, salary = ? WHERE id = ?');
            $stmt->bind_param('ssi', $title, $salary, $id);
        } else {
            $stmt = $conn->prepare('UPDATE jobs SET title = ?, salary = ? WHERE id = ? AND employer_id = ?');
            $stmt->bind_param('ssii', $title, $salary, $id, $userId);
        }
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: dashboard.php');
            exit();
        }
        $stmt->close();
        $error = 'Could not update this job. Please try again.';
    }
    $job['title'] = $title;
    $job['salary'] = $salary;
}
function editEscape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Job - JobConnect</title><link rel="stylesheet" href="post-job-style.css"></head>
<body><div class="app-container"><header><a href="index.php" class="logo">JobConnect</a><a href="dashboard.php">Dashboard</a></header><div class="main-layout"><div class="left-content" style="width:100%;"><h1 class="section-title">Edit Job Posting</h1><?php if ($error !== ''): ?><div class="alert-error"><?php echo editEscape($error); ?></div><?php endif; ?><div class="form-card"><form method="POST"><div class="form-group"><label>Job Title</label><input type="text" name="title" value="<?php echo editEscape($job['title']); ?>" class="form-control" required></div><div class="form-group"><label>Salary Range</label><input type="text" name="salary" value="<?php echo editEscape($job['salary']); ?>" class="form-control"></div><button type="submit" class="btn btn-primary">Update Job Listing</button></form></div></div></div></div></body></html>

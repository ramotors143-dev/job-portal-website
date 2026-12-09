<?php
require_once 'config.php';

if (empty($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

$jobId = max(0, (int)($_GET['id'] ?? 0));
$isAdmin = !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
$userId = (int)($_SESSION['user_id'] ?? 0);

if ($jobId > 0) {
    if ($isAdmin) {
        $stmt = $conn->prepare('DELETE FROM jobs WHERE id = ?');
        $stmt->bind_param('i', $jobId);
    } else {
        $stmt = $conn->prepare('DELETE FROM jobs WHERE id = ? AND employer_id = ?');
        $stmt->bind_param('ii', $jobId, $userId);
    }
    $stmt->execute();
    $stmt->close();
}

header('Location: ' . ($isAdmin ? 'admin-manage-jobs.php' : 'dashboard.php'));
exit();
?>

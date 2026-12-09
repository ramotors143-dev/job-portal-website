<?php
require_once 'config.php';
if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}
$id = max(0, (int)($_GET['id'] ?? 0));
if ($id > 0) {
    $stmt = $conn->prepare('DELETE FROM articles WHERE id = ?');
    if ($stmt) { $stmt->bind_param('i', $id); $stmt->execute(); $stmt->close(); }
}
header('Location: admin-manage-articles.php');
exit();
?>

<?php
/* The payment page asks this every 2 seconds: "has the phone scanned the QR yet?" */
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'plan-config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (empty($_SESSION['user_logged_in']) || empty($_SESSION['user_id'])) {
    echo json_encode(['scanned' => false]);
    exit();
}

$orderId = (string)($_GET['o'] ?? '');
echo json_encode(['scanned' => qrIsScanned($conn, $orderId, (int)$_SESSION['user_id'])]);

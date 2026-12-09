<?php
/*
 * Opened by the PHONE when the demo QR code is scanned.
 * It only marks the QR as scanned. The plan is started on the laptop after "Confirm Demo Payment".
 */
require_once 'config.php';
require_once 'plan-config.php';

ensureQrTable($conn);

$token = (string)($_GET['t'] ?? '');
$state = 'invalid';

if (preg_match('/^[a-f0-9]{16,64}$/', $token)) {
    $stmt = $conn->prepare(
        'SELECT id, scanned_at, (created_at > DATE_SUB(NOW(), INTERVAL 30 MINUTE)) AS fresh FROM qr_scans WHERE token = ? LIMIT 1'
    );
    if ($stmt) {
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if ($row) {
            if (empty($row['fresh']) && empty($row['scanned_at'])) {
                $state = 'expired';
            } else {
                if (empty($row['scanned_at'])) {
                    $up = $conn->prepare('UPDATE qr_scans SET scanned_at = NOW() WHERE id = ?');
                    if ($up) {
                        $rid = (int)$row['id'];
                        $up->bind_param('i', $rid);
                        $up->execute();
                        $up->close();
                    }
                }
                $state = 'ok';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scan - JobConnect</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Arial, sans-serif; }
        body { background: #0d1b2a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: #fff; border-radius: 18px; padding: 34px 26px; max-width: 380px; width: 100%; text-align: center; }
        .icon { width: 70px; height: 70px; border-radius: 50%; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; font-size: 34px; }
        .ok { background: #dcfce7; color: #16a34a; }
        .bad { background: #fee2e2; color: #dc2626; }
        h1 { font-size: 22px; color: #0f172a; margin-bottom: 10px; }
        p { font-size: 14px; color: #475569; line-height: 1.7; }
        .demo { margin-top: 18px; font-size: 12px; color: #64748b; background: #f1f5f9; border-radius: 8px; padding: 10px; }
    </style>
</head>
<body>
<div class="card">
    <?php if ($state === 'ok'): ?>
        <div class="icon ok">&#10003;</div>
        <h1>QR scanned successfully</h1>
        <p>Now go back to your <strong>laptop</strong> and click <strong>Confirm Demo Payment</strong> to finish.</p>
        <div class="demo">JobConnect demo payment (college project). No money is charged.</div>
    <?php elseif ($state === 'expired'): ?>
        <div class="icon bad">!</div>
        <h1>QR code expired</h1>
        <p>Please refresh the payment page on your laptop and scan the new QR code.</p>
    <?php else: ?>
        <div class="icon bad">&#10007;</div>
        <h1>Invalid QR code</h1>
        <p>This QR code is not valid. Please scan the QR shown on the payment page.</p>
    <?php endif; ?>
</div>
</body>
</html>

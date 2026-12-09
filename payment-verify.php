<?php
/*
 * Razorpay sends the user here after payment.
 * We verify the signature on the server, then start the plan.
 */
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_logged_in']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'plan-config.php';

$userId = (int)$_SESSION['user_id'];
$plans  = getPlans();

$ok      = false;
$message = '';
$planKey = '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: plans.php');
    exit();
}

$orderId   = trim((string)($_POST['razorpay_order_id'] ?? ''));
$paymentId = trim((string)($_POST['razorpay_payment_id'] ?? ''));
$signature = trim((string)($_POST['razorpay_signature'] ?? ''));

if ($orderId === '' || $paymentId === '' || $signature === '') {
    $message = 'Payment details are missing.';
} else {
    // The order must belong to this user (plan and amount come from our database, not from the browser)
    $stmt = $conn->prepare('SELECT id, plan, status FROM payments WHERE razorpay_order_id = ? AND user_id = ? LIMIT 1');
    if (!$stmt) {
        $message = 'Setup incomplete: please run plans-setup.sql in phpMyAdmin first.';
    } else {
        $stmt->bind_param('si', $orderId, $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $pay = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        if (!$pay) {
            $message = 'This payment order was not found.';
        } elseif ($pay['status'] === 'paid') {
            $ok      = true;
            $planKey = $pay['plan'];
        } else {
            $isDemo = defined('PAYMENT_DEMO_MODE') && PAYMENT_DEMO_MODE && strpos($orderId, 'demo_') === 0;
            if ($isDemo && qrScanRequired() && !qrIsScanned($conn, $orderId, $userId)) {
                $message = 'The QR code was not scanned yet. Please scan the QR with your phone, then confirm the demo payment.';
                $valid   = false;
                $skipFail = true;
            } else {
                $valid = $isDemo || hash_equals(hash_hmac('sha256', $orderId . '|' . $paymentId, RAZORPAY_KEY_SECRET), $signature);
            }

            if ($valid && getPlanAny($conn, (string)$pay['plan']) !== null) {
                $upd = $conn->prepare("UPDATE payments SET status = 'paid', razorpay_payment_id = ? WHERE id = ? AND status = 'created'");
                if ($upd) {
                    $payRowId = (int)$pay['id'];
                    $upd->bind_param('si', $paymentId, $payRowId);
                    $upd->execute();
                    $upd->close();
                }

                if (activatePlan($conn, $userId, $pay['plan'])) {
                    $ok      = true;
                    $planKey = $pay['plan'];
                } else {
                    $message = 'Payment received but the plan could not be started. Please contact support with payment id ' . $paymentId . '.';
                }
            } elseif (empty($skipFail)) {
                $upd = $conn->prepare("UPDATE payments SET status = 'failed' WHERE id = ? AND status = 'created'");
                if ($upd) {
                    $payRowId = (int)$pay['id'];
                    $upd->bind_param('i', $payRowId);
                    $upd->execute();
                    $upd->close();
                }
                $message = 'Payment could not be verified. If money was deducted, please contact support with payment id ' . $paymentId . '.';
            }
        }
    }
}

$plan = $ok ? getPlanAny($conn, (string)$planKey) : null;
$st   = $plan ? userPlanStatus($conn, $userId) : null;
$isDemoTxn = ($ok && strpos($orderId, 'demo_') === 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment <?php echo $ok ? 'Successful' : 'Failed'; ?> - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="plan-style.css">
</head>
<body>

<div class="plan-page">

    <div class="plan-top">
        <a href="index.php" class="plan-logo">JobConnect</a>
        <div class="plan-top-links">
            <a href="logout.php" class="logout">Log Out</a>
        </div>
    </div>

    <div class="plan-body">
        <div class="pay-card">

            <?php if ($ok && $plan): ?>

                <div class="icon-circle icon-ok"><i class="fa-solid fa-check"></i></div>
                <h2><?php echo $isDemoTxn ? 'Demo Payment Successful' : 'Payment successful'; ?></h2>
                <p>Your <strong><?php echo planEsc($plan['label']); ?></strong> is active now.</p>

                <div class="pay-rows">
                    <div class="pay-row"><span>Plan</span><strong><?php echo planEsc($plan['label']); ?></strong></div>
                    <div class="pay-row"><span>Plan start date</span><strong><?php echo planEsc($st && $st['plan_start'] ? date('d M Y, h:i A', strtotime($st['plan_start'])) : '-'); ?></strong></div>
                    <div class="pay-row"><span>Plan expiry date</span><strong><?php echo planEsc($st && $st['plan_end'] ? date('d M Y, h:i A', strtotime($st['plan_end'])) : '-'); ?></strong></div>
                    <div class="pay-row"><span>Job apply validity</span><strong><?php echo (int)$plan['days']; ?> days</strong></div>
                    <div class="pay-row"><span>Job applications</span><strong><?php echo planEsc(planLimitText($plan)); ?></strong></div>
                    <?php if ($paymentId !== ''): ?>
                        <div class="pay-row"><span><?php echo $isDemoTxn ? 'Demo Transaction ID' : 'Payment id'; ?></span><strong style="font-size:12px;"><?php echo planEsc($paymentId); ?></strong></div>
                    <?php endif; ?>
                </div>

                <a href="jobs.php" class="plan-btn">Start Applying to Jobs</a>
                <div class="pay-links"><a href="plans.php">View my plan</a></div>

            <?php else: ?>

                <div class="icon-circle icon-bad"><i class="fa-solid fa-xmark"></i></div>
                <h2>Payment not completed</h2>
                <p><?php echo planEsc($message !== '' ? $message : 'Something went wrong. Please try again.'); ?></p>

                <a href="plans.php" class="plan-btn" style="margin-top:14px;">Back to plans</a>

            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>

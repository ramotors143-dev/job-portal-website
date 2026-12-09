<?php
require_once 'config.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_logged_in']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once 'plan-config.php';

$userId  = (int)$_SESSION['user_id'];
$plans   = getPlans();
$planKey = (string)($_GET['plan'] ?? '');

if (!isset($plans[$planKey]) || (int)$plans[$planKey]['price'] <= 0) {
    header('Location: plans.php');
    exit();
}
$plan = $plans[$planKey];

$userName  = (string)($_SESSION['user_name'] ?? '');
$userEmail = '';
$ue = $conn->prepare('SELECT email FROM users WHERE id = ? LIMIT 1');
if ($ue) {
    $ue->bind_param('i', $userId);
    $ue->execute();
    $r = $ue->get_result();
    $row = $r ? $r->fetch_assoc() : null;
    $userEmail = (string)($row['email'] ?? '');
    $ue->close();
}

$error   = '';
$orderId = '';
$amountPaise = (int)$plan['price'] * 100;

$demo = defined('PAYMENT_DEMO_MODE') && PAYMENT_DEMO_MODE;

if ($demo) {
    $orderId = 'demo_' . $userId . '_' . time();
    $ins = $conn->prepare("INSERT INTO payments (user_id, plan, amount, razorpay_order_id, status) VALUES (?, ?, ?, ?, 'created')");
    if (!$ins) {
        $error = 'Setup incomplete: please run plans-setup.sql in phpMyAdmin first.';
    } else {
        $price = (int)$plan['price'];
        $ins->bind_param('isis', $userId, $planKey, $price, $orderId);
        if (!$ins->execute()) {
            $error = 'Could not save the payment. Please try again.';
        }
        $ins->close();
    }
    $qrToken = ($error === '') ? qrCreateToken($conn, $orderId, $userId) : '';
} elseif (!planKeyReady(RAZORPAY_KEY_ID) || !planKeyReady(RAZORPAY_KEY_SECRET)) {
    $error = 'Razorpay keys are not set yet. Open app-keys.php and paste your Razorpay Test Key ID and Key Secret.';
} else {
    $res = razorpayCreateOrder($amountPaise, 'jc_' . $userId . '_' . time());

    if (!$res['ok'] || empty($res['data']['id'])) {
        $detail = $res['error'] !== '' ? $res['error'] : (string)($res['data']['error']['description'] ?? 'Unknown error');
        $error  = 'Could not start the payment: ' . $detail;
    } else {
        $orderId = (string)$res['data']['id'];

        $ins = $conn->prepare("INSERT INTO payments (user_id, plan, amount, razorpay_order_id, status) VALUES (?, ?, ?, ?, 'created')");
        if (!$ins) {
            $error = 'Setup incomplete: please run plans-setup.sql in phpMyAdmin first.';
        } else {
            $price = (int)$plan['price'];
            $ins->bind_param('isis', $userId, $planKey, $price, $orderId);
            if (!$ins->execute()) {
                $error = 'Could not save the payment. Please try again.';
            }
            $ins->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="plan-style.css">
</head>
<body>

<div class="plan-page">

    <div class="plan-top">
        <a href="index.php" class="plan-logo">JobConnect</a>
        <div class="plan-top-links">
            <a href="plans.php">All plans</a>
            <a href="logout.php" class="logout">Log Out</a>
        </div>
    </div>

    <div class="plan-body">
        <div class="pay-card">

            <?php if ($error !== ''): ?>

                <div class="icon-circle icon-bad"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h2>Payment not started</h2>
                <p><?php echo planEsc($error); ?></p>
                <div class="pay-links"><a href="plans.php">Back to plans</a></div>

            <?php else: ?>

                <div class="icon-circle icon-pay"><i class="fa-solid fa-credit-card"></i></div>
                <h2>Complete your payment</h2>
                <p>You are buying the <strong><?php echo planEsc($plan['label']); ?></strong> plan.</p>

                <div class="pay-rows">
                    <div class="pay-row"><span>Plan</span><strong><?php echo planEsc($plan['label']); ?></strong></div>
                    <div class="pay-row"><span>Job apply validity</span><strong><?php echo (int)$plan['days']; ?> days</strong></div>
                    <div class="pay-row"><span>Job applications</span><strong><?php echo planEsc(planLimitText($plan)); ?></strong></div>
                    <div class="pay-row total"><span>Total</span><strong>&#8377;<?php echo (int)$plan['price']; ?></strong></div>
                </div>

                <?php if ($demo): ?>
                    <?php
                    $demoTxn     = 'DEMO' . date('ymd') . random_int(100000, 999999);
                    $needScan    = qrScanRequired();
                    $scanUrl     = ($qrToken !== '') ? qrScanUrl($qrToken) : '';
                    ?>
                    <div class="msg msg-info" style="text-align:left;"><i class="fa-solid fa-circle-info"></i> <strong>Demo payment</strong> (college project). Scanning this QR does not charge any money, and no real payment is made.</div>

                    <div class="qr-box">
                        <div id="qrcode"></div>
                        <div class="qr-note">Demo QR code for <strong>&#8377;<?php echo (int)$plan['price']; ?></strong><br>Ref: <?php echo planEsc($demoTxn); ?></div>
                        <?php if ($needScan && $scanUrl !== ''): ?>
                            <div id="scanStatus" class="scan-status waiting"><i class="fa-solid fa-spinner fa-spin"></i> Waiting for scan... Scan the QR with your phone camera.</div>
                        <?php endif; ?>
                        <?php if ($scanUrl !== ''): ?>
                            <div class="scan-link">Scan link: <?php echo planEsc($scanUrl); ?></div>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="payment-verify.php" id="confirmForm" style="<?php echo ($needScan && $scanUrl !== '') ? 'display:none;' : ''; ?>">
                        <input type="hidden" name="razorpay_order_id" value="<?php echo planEsc($orderId); ?>">
                        <input type="hidden" name="razorpay_payment_id" value="<?php echo planEsc($demoTxn); ?>">
                        <input type="hidden" name="razorpay_signature" value="demo">
                        <button type="submit" class="plan-btn">Confirm Demo Payment</button>
                    </form>
                    <div class="pay-links"><a href="plans.php">Cancel and go back</a></div>

                    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
                    <script>
                        (function () {
                            var scanUrl  = <?php echo json_encode($scanUrl, JSON_HEX_TAG); ?>;
                            var orderId  = <?php echo json_encode($orderId, JSON_HEX_TAG); ?>;
                            var needScan = <?php echo ($needScan && $scanUrl !== '') ? 'true' : 'false'; ?>;
                            var box = document.getElementById('qrcode');

                            if (typeof QRCode === 'undefined' || !scanUrl) {
                                box.innerHTML = '<div style="padding:30px 10px;color:#b91c1c;font-size:13px;">QR could not be created (check internet connection and refresh).</div>';
                            } else {
                                new QRCode(box, { text: scanUrl, width: 200, height: 200, correctLevel: QRCode.CorrectLevel.M });
                            }

                            if (!needScan) { return; }

                            var status = document.getElementById('scanStatus');
                            var form   = document.getElementById('confirmForm');
                            var timer  = setInterval(function () {
                                fetch('qr-status.php?o=' + encodeURIComponent(orderId), { cache: 'no-store' })
                                    .then(function (r) { return r.json(); })
                                    .then(function (d) {
                                        if (d && d.scanned) {
                                            clearInterval(timer);
                                            status.className = 'scan-status done';
                                            status.innerHTML = '<i class="fa-solid fa-circle-check"></i> QR scanned successfully. Now confirm the demo payment.';
                                            form.style.display = 'block';
                                        }
                                    })
                                    .catch(function () {});
                            }, 2000);
                        })();
                    </script>
                <?php else: ?>
                <div id="payMsg" class="msg msg-error" style="display:none; text-align:left;"></div>

                <button type="button" id="payBtn" class="plan-btn">Pay &#8377;<?php echo (int)$plan['price']; ?> with Razorpay</button>

                <div class="pay-links"><a href="plans.php">Cancel and go back</a></div>

                <form id="verifyForm" method="POST" action="payment-verify.php" style="display:none;">
                    <input type="hidden" name="razorpay_order_id" id="f_order">
                    <input type="hidden" name="razorpay_payment_id" id="f_payment">
                    <input type="hidden" name="razorpay_signature" id="f_signature">
                </form>

                <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
                <script>
                    (function () {
                        var msg = document.getElementById('payMsg');

                        function showMsg(text) {
                            msg.textContent = text;
                            msg.style.display = 'block';
                        }

                        var options = {
                            key: <?php echo json_encode(RAZORPAY_KEY_ID, JSON_HEX_TAG); ?>,
                            amount: <?php echo (int)$amountPaise; ?>,
                            currency: 'INR',
                            name: 'JobConnect',
                            description: <?php echo json_encode($plan['label'] . ' plan - ' . $plan['days'] . ' days', JSON_HEX_TAG); ?>,
                            order_id: <?php echo json_encode($orderId, JSON_HEX_TAG); ?>,
                            prefill: {
                                name: <?php echo json_encode($userName, JSON_HEX_TAG); ?>,
                                email: <?php echo json_encode($userEmail, JSON_HEX_TAG); ?>
                            },
                            theme: { color: '#1d6fd8' },
                            handler: function (response) {
                                document.getElementById('f_order').value = response.razorpay_order_id;
                                document.getElementById('f_payment').value = response.razorpay_payment_id;
                                document.getElementById('f_signature').value = response.razorpay_signature;
                                document.getElementById('verifyForm').submit();
                            },
                            modal: {
                                ondismiss: function () {
                                    showMsg('Payment window closed. Click the button to try again.');
                                }
                            }
                        };

                        if (typeof Razorpay === 'undefined') {
                            showMsg('Could not load Razorpay. Please check your internet connection and refresh.');
                            return;
                        }

                        var rzp = new Razorpay(options);
                        rzp.on('payment.failed', function (resp) {
                            showMsg('Payment failed: ' + (resp.error && resp.error.description ? resp.error.description : 'please try again.'));
                        });

                        document.getElementById('payBtn').addEventListener('click', function () {
                            msg.style.display = 'none';
                            rzp.open();
                        });

                        // Open the payment window automatically
                        rzp.open();
                    })();
                </script>
                <?php endif; ?>

            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>

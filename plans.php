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

$userId = (int)$_SESSION['user_id'];
$plans  = getPlans();

$error = $_SESSION['plan_error'] ?? '';
unset($_SESSION['plan_error']);
$success = '';

$status = userPlanStatus($conn, $userId);

/* Start the Free plan (only once, only if no plan was ever started) */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'choose_free') {
    $myEmail = planUserEmail($conn, $userId);
    if ($status['has_plan'] || ($myEmail !== '' && freePlanEmailUsed($conn, $myEmail))) {
        $error = 'The Free plan can be used only once per email. Please choose the Standard or Premium plan.';
    } elseif (!claimFreePlanEmail($conn, $myEmail)) {
        $error = 'The Free plan can be used only once per email. Please choose the Standard or Premium plan.';
    } else {
        if (activatePlan($conn, $userId, 'free')) {
            $success = 'Your Free plan is active now: ' . $plans['free']['days'] . ' days, ' . planLimitText($plans['free']) . ' job applications.';
            $status = userPlanStatus($conn, $userId);
        } else {
            $error = 'Could not start the Free plan. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Your Plan - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="plan-style.css">
</head>
<body>

<div class="plan-page">

    <div class="plan-top">
        <a href="index.php" class="plan-logo">JobConnect</a>
        <div class="plan-top-links">
            <a href="jobs.php">Find Jobs</a>
            <a href="logout.php" class="logout">Log Out</a>
        </div>
    </div>

    <div class="plan-body">

        <h1 class="plan-title">Choose Your Plan</h1>
        <p class="plan-sub">Pick a plan and apply to jobs within the plan time.</p>

        <?php if ($error !== ''): ?>
            <div class="msg msg-error"><i class="fa-solid fa-circle-exclamation"></i> <?php echo planEsc($error); ?></div>
        <?php endif; ?>
        <?php if ($success !== ''): ?>
            <div class="msg msg-success"><i class="fa-solid fa-circle-check"></i> <?php echo planEsc($success); ?></div>
        <?php endif; ?>

        <?php if ($status['has_plan']): ?>
            <div class="current-plan">
                <div>
                    <h3>Your current plan</h3>
                    <div class="cp-name">
                        <?php echo planEsc($status['label']); ?>
                        <?php if (!$status['active']): ?><span class="cp-expired">EXPIRED</span><?php endif; ?>
                    </div>
                </div>
                <div class="cp-stats">
                    <div class="cp-stat">
                        <strong><?php echo (int)$status['used']; ?> / <?php echo planEsc($status['limit_text']); ?></strong>
                        <span>Applications used</span>
                    </div>
                    <div class="cp-stat">
                        <strong><?php echo (int)$status['days_left']; ?></strong>
                        <span>Days left</span>
                    </div>
                    <div class="cp-stat">
                        <strong><?php echo planEsc($status['plan_end'] ? date('d M Y', strtotime($status['plan_end'])) : '-'); ?></strong>
                        <span>Ends on</span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="msg msg-info"><i class="fa-solid fa-circle-info"></i> You have not started a plan yet. Choose a plan below to start applying for jobs.</div>
        <?php endif; ?>

        <div class="plans-grid">
            <?php foreach ($plans as $key => $plan): ?>
                <div class="plan-card <?php echo !empty($plan['popular']) ? 'popular' : ''; ?>">
                    <?php if (!empty($plan['popular'])): ?><span class="badge-popular">MOST POPULAR</span><?php endif; ?>

                    <h3><?php echo planEsc($plan['label']); ?></h3>
                    <div class="price">
                        <?php if ($plan['price'] > 0): ?>&#8377;<?php echo (int)$plan['price']; ?> <small>/ <?php echo planEsc($plan['period']); ?></small>
                        <?php else: ?>&#8377;0 <small>/ Free</small><?php endif; ?>
                    </div>

                    <ul>
                        <li><i class="fa-solid fa-circle-check"></i> <?php echo planEsc(planLimitText($plan)); ?> job applications</li>
                        <li><i class="fa-solid fa-circle-check"></i> Job apply validity: <?php echo (int)$plan['days']; ?> days</li>
                        <?php foreach ($plan['features'] as $f): ?>
                            <li><i class="fa-solid fa-circle-check"></i> <?php echo planEsc($f); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($key === 'free'): ?>
                        <?php if (!$status['has_plan']): ?>
                            <form method="POST" action="plans.php">
                                <input type="hidden" name="action" value="choose_free">
                                <button type="submit" class="plan-btn">Start Free Plan</button>
                            </form>
                        <?php else: ?>
                            <span class="plan-btn disabled">
                                <?php echo ($status['plan_key'] === 'free' && $status['active']) ? 'Current plan' : 'Already used'; ?>
                            </span>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php $isCurrent = ($status['plan_key'] === $key && $status['active']); ?>
                        <a href="pay.php?plan=<?php echo urlencode($key); ?>" class="plan-btn">
                            <?php
                            $isUpgrade = $status['has_plan'] && $status['active'] && isset($plans[$status['plan_key']])
                                         && (int)$plans[$status['plan_key']]['price'] < (int)$plan['price'];
                            echo $isCurrent ? 'Renew for &#8377;' : ($isUpgrade ? 'Upgrade for &#8377;' : 'Buy for &#8377;');
                            echo (int)$plan['price'];
                            ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="note">A new paid plan starts from the day of payment. Payment is a demo payment (college project), no real money is charged.</p>

    </div>
</div>

</body>
</html>

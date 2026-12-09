<?php
/*
 * JobConnect - plan settings + helper functions
 * Used by: login.php, signup.php, plans.php, pay.php, payment-verify.php, google-login.php
 * and by your Apply page (see the snippet given with these files).
 */

require_once __DIR__ . '/app-keys.php';

/* ---------- Plans (managed by the admin in admin-manage-plans.php) ---------- */

/* Built-in plans: used only until the admin plan tables exist / when they are empty */
function defaultPlans(): array
{
    // limit = 0 means unlimited job applications
    return [
        'free' => [
            'label' => 'Free Plan', 'price' => 0, 'period' => 'Free', 'days' => 4, 'limit' => 5,
            'features' => ['Account creation free', 'Basic profile', 'Basic job search'],
            'active' => true, 'popular' => false, 'sort' => 1,
        ],
        'standard' => [
            'label' => 'Standard Plan', 'price' => 199, 'period' => '1 Month', 'days' => 30, 'limit' => 25,
            'features' => ['Resume builder', 'Daily job alerts', 'Application tracking'],
            'active' => true, 'popular' => false, 'sort' => 2,
        ],
        'premium' => [
            'label' => 'Premium Plan', 'price' => 399, 'period' => '2 Months', 'days' => 60, 'limit' => 0,
            'features' => ['Advanced resume builder', 'Priority profile visibility', 'Personalized job alerts', 'Advanced application tracking'],
            'active' => true, 'popular' => true, 'sort' => 3,
        ],
    ];
}

/* Create the plan tables (and the built-in plans) if they do not exist yet */
function ensurePlanTables(mysqli $conn): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $conn->query(
        "CREATE TABLE IF NOT EXISTS plans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            plan_key VARCHAR(20) NOT NULL UNIQUE,
            label VARCHAR(60) NOT NULL,
            price INT NOT NULL DEFAULT 0,
            period_text VARCHAR(30) NOT NULL DEFAULT '',
            days INT NOT NULL DEFAULT 30,
            app_limit INT NOT NULL DEFAULT 0,
            features TEXT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            is_popular TINYINT(1) NOT NULL DEFAULT 0,
            sort_order INT NOT NULL DEFAULT 0,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )"
    );

    // Subscriptions are kept separately, as a copy (snapshot) of the plan at purchase time,
    // so editing or deleting a plan never changes a plan a user has already bought.
    $conn->query(
        "CREATE TABLE IF NOT EXISTS user_subscriptions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            plan_key VARCHAR(20) NOT NULL,
            plan_label VARCHAR(60) NOT NULL,
            price INT NOT NULL DEFAULT 0,
            days INT NOT NULL,
            app_limit INT NOT NULL DEFAULT 0,
            start_at DATETIME NOT NULL,
            end_at DATETIME NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_sub_user (user_id)
        )"
    );

    $res = $conn->query('SELECT COUNT(*) AS c FROM plans');
    $row = $res ? $res->fetch_assoc() : null;
    if ($row && (int)$row['c'] === 0) {
        $stmt = $conn->prepare(
            'INSERT INTO plans (plan_key, label, price, period_text, days, app_limit, features, is_active, is_popular, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)'
        );
        if ($stmt) {
            foreach (defaultPlans() as $key => $d) {
                $feat = implode("\n", $d['features']);
                $pop  = $d['popular'] ? 1 : 0;
                $stmt->bind_param('ssisiisii', $key, $d['label'], $d['price'], $d['period'], $d['days'], $d['limit'], $feat, $pop, $d['sort']);
                $stmt->execute();
            }
            $stmt->close();
        }
    }
}

/* Database row -> plan array */
function planFromRow(array $r): array
{
    $features = array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", '', (string)($r['features'] ?? '')))), 'strlen'));
    return [
        'id'       => (int)$r['id'],
        'key'      => (string)$r['plan_key'],
        'label'    => (string)$r['label'],
        'price'    => (int)$r['price'],
        'period'   => (string)$r['period_text'],
        'days'     => (int)$r['days'],
        'limit'    => (int)$r['app_limit'],
        'features' => $features,
        'active'   => (bool)$r['is_active'],
        'popular'  => (bool)$r['is_popular'],
        'sort'     => (int)$r['sort_order'],
    ];
}

/* Plans shown on the website (active only), in the order set by the admin */
function getPlans(): array
{
    static $cache = null;
    if ($cache !== null) {
        return $cache;
    }

    $conn = $GLOBALS['conn'] ?? null;
    if ($conn instanceof mysqli) {
        try {
            ensurePlanTables($conn);
            $res = $conn->query('SELECT * FROM plans WHERE is_active = 1 ORDER BY sort_order ASC, price ASC, id ASC');
            if ($res) {
                $out = [];
                while ($r = $res->fetch_assoc()) {
                    $pl = planFromRow($r);
                    $out[$pl['key']] = $pl;
                }
                if ($out) {
                    return $cache = $out;
                }
            }
        } catch (Throwable $e) {
            // fall back to the built-in plans
        }
    }
    return $cache = defaultPlans();
}

/* One plan by key, even if it is hidden from the website (used for payments and subscriptions) */
function getPlanAny(mysqli $conn, string $key): ?array
{
    try {
        ensurePlanTables($conn);
        $stmt = $conn->prepare('SELECT * FROM plans WHERE plan_key = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $key);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $stmt->close();
            if ($row) {
                return planFromRow($row);
            }
        }
    } catch (Throwable $e) {
        // use the built-in plans below
    }
    $d = defaultPlans();
    return isset($d[$key]) ? array_merge(['id' => 0, 'key' => $key], $d[$key]) : null;
}

/* "Unlimited" or the number of applications */
function planLimitText(array $plan): string
{
    return (int)$plan['limit'] <= 0 ? 'Unlimited' : (string)(int)$plan['limit'];
}


function planEsc($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function planKeyReady(string $value): bool
{
    return $value !== '' && stripos($value, 'YOUR_') === false && stripos($value, 'XXXX') === false;
}

/* ---------- Current plan of a user (read from the user's own subscription record) ---------- */

function latestSubscription(mysqli $conn, int $userId): ?array
{
    $stmt = $conn->prepare(
        "SELECT id, plan_key, plan_label, price, days, app_limit, start_at, end_at,
                (end_at > NOW()) AS is_active,
                CEIL(TIMESTAMPDIFF(MINUTE, NOW(), end_at) / 1440) AS days_left
         FROM user_subscriptions WHERE user_id = ? ORDER BY id DESC LIMIT 1"
    );
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();
    return $row ?: null;
}

/* Users who bought a plan before subscriptions existed: copy their plan into a subscription record once */
function migrateLegacySubscription(mysqli $conn, int $userId): ?array
{
    $stmt = $conn->prepare('SELECT plan, plan_start, plan_end FROM users WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return null;
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $u = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$u || empty($u['plan_start']) || empty($u['plan_end'])) {
        return null;
    }

    $plan = getPlanAny($conn, (string)$u['plan']) ?? getPlanAny($conn, 'free');
    if (!$plan) {
        return null;
    }

    $ins = $conn->prepare(
        'INSERT INTO user_subscriptions (user_id, plan_key, plan_label, price, days, app_limit, start_at, end_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    if (!$ins) {
        return null;
    }
    $key = (string)$u['plan'];
    $ins->bind_param('issiiiss', $userId, $key, $plan['label'], $plan['price'], $plan['days'], $plan['limit'], $u['plan_start'], $u['plan_end']);
    $ins->execute();
    $ins->close();

    return latestSubscription($conn, $userId);
}

function userPlanStatus(mysqli $conn, int $userId): array
{
    $s = [
        'plan_key'   => null,
        'label'      => 'No plan',
        'limit'      => 0,
        'limit_text' => '0',
        'unlimited'  => false,
        'plan_start' => null,
        'days'       => 0,
        'used'       => 0,
        'remaining'  => 0,
        'has_plan'   => false,
        'active'     => false,
        'days_left'  => 0,
        'plan_end'   => null,
        'can_apply'  => false,
        'reason'     => 'Please choose a plan to start applying for jobs.',
    ];

    try {
        ensurePlanTables($conn);
        $sub = latestSubscription($conn, $userId);
        if (!$sub) {
            $sub = migrateLegacySubscription($conn, $userId);
        }
    } catch (Throwable $e) {
        $s['reason'] = 'Plan system is not set up yet. Open the website once more or run plans-setup.sql in phpMyAdmin.';
        return $s;
    }

    if (!$sub) {
        return $s;
    }

    // Everything below comes from the saved subscription, not from the current plan list,
    // so admin edits or deletes of a plan never change a plan the user already bought.
    $limit = (int)$sub['app_limit'];

    $s['plan_key']   = (string)$sub['plan_key'];
    $s['label']      = (string)$sub['plan_label'];
    $s['limit']      = $limit;
    $s['limit_text'] = $limit <= 0 ? 'Unlimited' : (string)$limit;
    $s['unlimited']  = ($limit <= 0);
    $s['plan_start'] = $sub['start_at'];
    $s['days']       = (int)$sub['days'];
    $s['has_plan']   = true;
    $s['plan_end']   = $sub['end_at'];
    $s['active']     = (bool)$sub['is_active'];
    $s['days_left']  = $s['active'] ? max(1, (int)$sub['days_left']) : 0;

    // Applications made since this subscription started
    $c = $conn->prepare('SELECT COUNT(*) AS c FROM applications WHERE user_id = ? AND applied_at >= ?');
    if ($c) {
        $c->bind_param('is', $userId, $sub['start_at']);
        $c->execute();
        $r  = $c->get_result();
        $cr = $r ? $r->fetch_assoc() : null;
        $c->close();
        $s['used'] = (int)($cr['c'] ?? 0);
    }
    $s['remaining'] = $s['unlimited'] ? PHP_INT_MAX : max(0, $limit - $s['used']);

    if (!$s['active']) {
        $s['reason'] = 'Your ' . $s['label'] . ' has expired. Please buy a plan to continue applying.';
    } elseif (!$s['unlimited'] && $s['used'] >= $limit) {
        $s['reason'] = 'You have used all ' . $limit . ' job applications of your ' . $s['label'] . '. Please upgrade to apply more.';
    } else {
        $s['can_apply'] = true;
        $s['reason']    = '';
    }

    return $s;
}


/* ---------- Free plan: only once per email ---------- */

function ensureFreeUsedTable(mysqli $conn): void
{
    $conn->query(
        "CREATE TABLE IF NOT EXISTS free_plan_used (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(190) NOT NULL UNIQUE,
            used_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        )"
    );
}

/* Has this email already used the Free plan? */
function freePlanEmailUsed(mysqli $conn, string $email): bool
{
    ensureFreeUsedTable($conn);
    $email = strtolower(trim($email));
    $stmt = $conn->prepare('SELECT id FROM free_plan_used WHERE email = ? LIMIT 1');
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    $used = $stmt->num_rows > 0;
    $stmt->close();
    return $used;
}

/* Mark the Free plan as used for this email. Returns false if it was already used. */
function claimFreePlanEmail(mysqli $conn, string $email): bool
{
    ensureFreeUsedTable($conn);
    $email = strtolower(trim($email));
    $stmt = $conn->prepare('INSERT IGNORE INTO free_plan_used (email) VALUES (?)');
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $claimed = ($stmt->affected_rows === 1);
    $stmt->close();
    return $claimed;
}

function planUserEmail(mysqli $conn, int $userId): string
{
    $stmt = $conn->prepare('SELECT email FROM users WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return '';
    }
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();
    return (string)($row['email'] ?? '');
}

/* ---------- Demo QR payment: phone scan detection ---------- */

function ensureQrTable(mysqli $conn): void
{
    $conn->query(
        "CREATE TABLE IF NOT EXISTS qr_scans (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id VARCHAR(64) NOT NULL UNIQUE,
            token VARCHAR(64) NOT NULL UNIQUE,
            user_id INT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            scanned_at DATETIME NULL
        )"
    );
}

/* Create a scan token for a demo payment order */
function qrCreateToken(mysqli $conn, string $orderId, int $userId): string
{
    ensureQrTable($conn);
    $token = bin2hex(random_bytes(12));
    $stmt = $conn->prepare('INSERT INTO qr_scans (order_id, token, user_id) VALUES (?, ?, ?)');
    if (!$stmt) {
        return '';
    }
    $stmt->bind_param('ssi', $orderId, $token, $userId);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok ? $token : '';
}

/* Has the phone opened the QR link for this order? */
function qrIsScanned(mysqli $conn, string $orderId, int $userId): bool
{
    ensureQrTable($conn);
    $stmt = $conn->prepare('SELECT scanned_at FROM qr_scans WHERE order_id = ? AND user_id = ? LIMIT 1');
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('si', $orderId, $userId);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $stmt->close();
    return !empty($row['scanned_at']);
}

function qrScanRequired(): bool
{
    return !defined('QR_REQUIRE_SCAN') || QR_REQUIRE_SCAN;
}

/* The link inside the QR code (the phone must open it, so it needs the laptop's network address) */
function qrScanUrl(string $token): string
{
    $base = defined('QR_BASE_URL') ? trim((string)QR_BASE_URL) : '';

    if ($base === '') {
        $host     = (string)($_SERVER['HTTP_HOST'] ?? 'localhost');
        $port     = preg_match('/:(\d+)$/', $host, $m) ? ':' . $m[1] : '';
        $hostOnly = preg_replace('/:\d+$/', '', $host);

        if (in_array($hostOnly, ['localhost', '127.0.0.1', '[::1]', '::1'], true)) {
            $ip = gethostbyname(gethostname());
            if (filter_var($ip, FILTER_VALIDATE_IP) && $ip !== '127.0.0.1') {
                $hostOnly = $ip;
            }
        }
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $dir    = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? ''))), '/');
        $base   = $scheme . '://' . $hostOnly . $port . $dir;
    }

    return rtrim($base, '/') . '/qr-scan.php?t=' . urlencode($token);
}

/* ---------- Start a plan from now (saves a copy of the plan as the user's subscription) ---------- */

function activatePlan(mysqli $conn, int $userId, string $planKey): bool
{
    $plan = getPlanAny($conn, $planKey);
    if (!$plan) {
        return false;
    }
    $days  = (int)$plan['days'];
    $limit = (int)$plan['limit'];
    $price = (int)$plan['price'];
    $label = (string)$plan['label'];

    try {
        ensurePlanTables($conn);

        $stmt = $conn->prepare(
            'INSERT INTO user_subscriptions (user_id, plan_key, plan_label, price, days, app_limit, start_at, end_at)
             VALUES (?, ?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? DAY))'
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('issiiii', $userId, $planKey, $label, $price, $days, $limit, $days);
        $ok = $stmt->execute();
        $stmt->close();
        if (!$ok) {
            return false;
        }

        // Keep the users table in sync (used by the login page)
        $u = $conn->prepare(
            'UPDATE users SET plan = ?, plan_start = NOW(), plan_end = DATE_ADD(NOW(), INTERVAL ? DAY) WHERE id = ?'
        );
        if ($u) {
            $u->bind_param('sii', $planKey, $days, $userId);
            $u->execute();
            $u->close();
        }
        return true;
    } catch (Throwable $e) {
        return false;
    }
}


/* ---------- Small HTTP helper (Google + Razorpay) ---------- */

function planHttpJson(string $url, ?array $postJson = null, ?string $userPwd = null): array
{
    $ch = curl_init($url);
    $verify = !(defined('DEV_DISABLE_SSL_VERIFY') && DEV_DISABLE_SSL_VERIFY);

    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_SSL_VERIFYPEER => $verify,
        CURLOPT_SSL_VERIFYHOST => $verify ? 2 : 0,
    ];
    if ($postJson !== null) {
        $opts[CURLOPT_POST]       = true;
        $opts[CURLOPT_POSTFIELDS] = json_encode($postJson);
        $opts[CURLOPT_HTTPHEADER] = ['Content-Type: application/json'];
    }
    if ($userPwd !== null) {
        $opts[CURLOPT_USERPWD] = $userPwd;
    }
    curl_setopt_array($ch, $opts);

    $body = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($body === false) {
        return ['ok' => false, 'status' => 0, 'error' => $err, 'data' => null];
    }
    return [
        'ok'     => $code >= 200 && $code < 300,
        'status' => $code,
        'error'  => '',
        'data'   => json_decode($body, true),
    ];
}

function razorpayCreateOrder(int $amountPaise, string $receipt): array
{
    return planHttpJson(
        'https://api.razorpay.com/v1/orders',
        ['amount' => $amountPaise, 'currency' => 'INR', 'receipt' => $receipt],
        RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET
    );
}

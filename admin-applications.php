<?php
require_once 'config.php';
require_once 'application-status.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}


/* =====================================================================
 *  EMAIL SETTINGS  (only these 2 lines need your change)
 *
 *  How to get a Gmail App Password (free, 2 minutes):
 *   1. Open https://myaccount.google.com/security and turn ON "2-Step Verification".
 *   2. Open https://myaccount.google.com/apppasswords , type "JobConnect", click Create.
 *   3. Google shows a 16 letter password. Paste it in MAIL_PASS below (no spaces).
 *  Never use your normal Gmail password here.
 * ===================================================================== */
if (!defined('MAIL_ENABLED'))   define('MAIL_ENABLED', true);                  // false = never send emails
if (!defined('MAIL_USER'))      define('MAIL_USER','r.a.motors143@gmail.com');     // <-- your Gmail
if (!defined('MAIL_PASS'))      define('MAIL_PASS','bfzwljkqnhjfnikh');       // <-- 16 letter App Password
if (!defined('MAIL_HOST'))      define('MAIL_HOST', 'smtp.gmail.com');
if (!defined('MAIL_PORT'))      define('MAIL_PORT', 587);
if (!defined('MAIL_SECURE'))    define('MAIL_SECURE', 'tls');                  // 'tls' (587), 'ssl' (465) or 'none'
if (!defined('MAIL_FROM_NAME')) define('MAIL_FROM_NAME', 'JobConnect');

/* ---------- Email sender (SMTP, no extra library) ---------- */
if (!function_exists('jcSendMail')) {

    function jcMailClean(string $s): string
    {
        // stops header injection (line breaks inside names / subjects)
        return trim(str_replace(["\r", "\n", "\0"], ' ', $s));
    }

    function jcMailEncodeHeader(string $s): string
    {
        $s = jcMailClean($s);
        return preg_match('/^[\x20-\x7E]*$/', $s) ? $s : '=?UTF-8?B?' . base64_encode($s) . '?=';
    }

    /* Reads one full SMTP reply, returns [code, text] */
    function jcSmtpRead($fp): array
    {
        $text = '';
        while (($line = fgets($fp, 515)) !== false) {
            $text .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }
        return [(int)substr($text, 0, 3), trim($text)];
    }

    /* Sends a command and checks the reply code */
    function jcSmtpCmd($fp, ?string $cmd, array $okCodes, string &$error): bool
    {
        if ($cmd !== null) {
            fwrite($fp, $cmd . "\r\n");
        }
        [$code, $text] = jcSmtpRead($fp);
        if (!in_array($code, $okCodes, true)) {
            $error = 'Mail server said: ' . ($text !== '' ? $text : 'no answer');
            return false;
        }
        return true;
    }

    function jcSendMail(string $toEmail, string $toName, string $subject, string $body, &$error = ''): bool
    {
        $error = '';

        if (!MAIL_ENABLED) {
            $error = 'Email sending is turned off in admin-applications.php (MAIL_ENABLED).';
            return false;
        }
        if (MAIL_USER === 'yourname@gmail.com' || MAIL_PASS === 'xxxxxxxxxxxxxxxx') {
            $error = 'Email is not set up yet. Open admin-applications.php, find EMAIL SETTINGS at the top and add your Gmail and App Password.';
            return false;
        }
        $toEmail = jcMailClean($toEmail);
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            $error = 'The user email address is not valid.';
            return false;
        }

        $secure = MAIL_SECURE === 'ssl' ? 'ssl://' : '';
        $fp = @stream_socket_client($secure . MAIL_HOST . ':' . MAIL_PORT, $errno, $errstr, 15);
        if (!$fp) {
            $error = 'Could not connect to the mail server (' . $errstr . '). Check your internet connection and the EMAIL SETTINGS in admin-applications.php.';
            return false;
        }
        stream_set_timeout($fp, 15);

        $host = 'localhost';
        $ok = jcSmtpCmd($fp, null, [220], $error)
            && jcSmtpCmd($fp, 'EHLO ' . $host, [250], $error);

        if ($ok && MAIL_SECURE === 'tls') {
            $ok = jcSmtpCmd($fp, 'STARTTLS', [220], $error);
            if ($ok && !@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                $error = 'Could not start a secure (TLS) connection. Make sure PHP extension openssl is on in php.ini.';
                $ok = false;
            }
            $ok = $ok && jcSmtpCmd($fp, 'EHLO ' . $host, [250], $error);
        }

        if ($ok && MAIL_SECURE !== 'none') {
            $ok = jcSmtpCmd($fp, 'AUTH LOGIN', [334], $error)
                && jcSmtpCmd($fp, base64_encode(MAIL_USER), [334], $error);
            if ($ok && !jcSmtpCmd($fp, base64_encode(str_replace(' ', '', MAIL_PASS)), [235], $error)) {
                $error = 'Gmail login failed. Check MAIL_USER and the 16 letter App Password in admin-applications.php.';
                $ok = false;
            }
        }

        if ($ok) {
            $ok = jcSmtpCmd($fp, 'MAIL FROM:<' . MAIL_USER . '>', [250], $error)
                && jcSmtpCmd($fp, 'RCPT TO:<' . $toEmail . '>', [250, 251], $error)
                && jcSmtpCmd($fp, 'DATA', [354], $error);
        }

        if ($ok) {
            $headers = [
                'Date: ' . date('r'),
                'From: ' . jcMailEncodeHeader(MAIL_FROM_NAME) . ' <' . MAIL_USER . '>',
                'To: ' . jcMailEncodeHeader($toName) . ' <' . $toEmail . '>',
                'Subject: ' . jcMailEncodeHeader($subject),
                'Message-ID: <' . bin2hex(random_bytes(8)) . '@jobconnect.local>',
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
                'Content-Transfer-Encoding: base64',
            ];
            $data = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($body), 76, "\r\n");
            fwrite($fp, $data . "\r\n.\r\n");
            $ok = jcSmtpCmd($fp, null, [250], $error);
        }

        if ($fp) {
            @fwrite($fp, "QUIT\r\n");
            @fclose($fp);
        }
        return $ok;
    }
}

/* ---------- Selected / Hired / Rejected email for an application ---------- */
if (!function_exists('notifyApplicant')) {

    /* Builds [subject, body] for Selected / Hired / Rejected, or null for other statuses */
    function applicationEmailText(string $status, string $name, string $job): ?array
    {
        $name = trim($name) !== '' ? trim($name) : 'Applicant';
        if ($status === 'Selected') {
            return [
                'Congratulations! Your Job Application Has Been Selected',
                "Dear {$name},\n\n"
                . "Congratulations!\n\n"
                . "We are happy to inform you that your application for the position of {$job} has been selected.\n\n"
                . "Thank you for choosing JobConnect.\n\n"
                . "Best Regards,\nJobConnect Team\n",
            ];
        }
        if ($status === 'Hired') {
            return [
                'Congratulations! You Have Been Hired',
                "Dear {$name},\n\n"
                . "Congratulations!\n\n"
                . "We are delighted to inform you that you have been hired for the position of {$job}.\n\n"
                . "Our team will contact you soon with the next steps.\n\n"
                . "Thank you for choosing JobConnect.\n\n"
                . "Best Regards,\nJobConnect Team\n",
            ];
        }
        if ($status === 'Rejected') {
            return [
                'Update on Your Job Application',
                "Dear {$name},\n\n"
                . "Thank you for applying for the position of {$job}.\n\n"
                . "Unfortunately, your application has not been selected for this position.\n\n"
                . "We appreciate your interest in JobConnect and wish you success in your career.\n\n"
                . "Best Regards,\nJobConnect Team\n",
            ];
        }
        return null;
    }

    /*
     * Sends the Selected / Hired / Rejected email for one application.
     * Returns a short message for the admin. The same status is never emailed twice.
     * $sent is set to true only when an email really went out.
     */
    function notifyApplicant(mysqli $conn, int $appId, string $status, bool &$sent): string
    {
        $sent = false;
        if (!in_array($status, ['Selected', 'Hired', 'Rejected'], true)) {
            return '';
        }

        $st = $conn->prepare('SELECT a.user_name, a.user_email, a.job_title, a.notified_status, u.email AS reg_email
                              FROM applications a LEFT JOIN users u ON u.id = a.user_id WHERE a.id = ? LIMIT 1');
        $st->bind_param('i', $appId);
        $st->execute();
        $a = $st->get_result()->fetch_assoc();
        if (!$a) {
            return '';
        }
        if (($a['notified_status'] ?? '') === $status) {
            return ' (Email was already sent earlier, so it was not sent again.)';
        }

        $to   = trim((string)($a['user_email'] ?: $a['reg_email']));
        $name = (string)$a['user_name'];
        $mail = applicationEmailText($status, $name, (string)$a['job_title']);
        if ($mail === null) {
            return '';
        }

        $err = '';
        if (jcSendMail($to, $name, $mail[0], $mail[1], $err)) {
            $up = $conn->prepare('UPDATE applications SET notified_status = ? WHERE id = ?');
            $up->bind_param('si', $status, $appId);
            $up->execute();
            $sent = true;
            return ' Email sent to ' . $to . '.';
        }
        return ' But the email could NOT be sent: ' . $err;
    }

}

ensureApplicationStatusColumns($conn);

if (empty($_SESSION['app_csrf'])) {
    $_SESSION['app_csrf'] = bin2hex(random_bytes(16));
}

$flash = '';
$flashBad = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $okToken = isset($_POST['csrf']) && hash_equals($_SESSION['app_csrf'], (string)$_POST['csrf']);
    $appId   = (int)($_POST['app_id'] ?? 0);
    $newSt   = (string)($_POST['status'] ?? '');
    if ($okToken && setApplicationStatus($conn, $appId, $newSt)) {
        $sent = false;
        $extra = notifyApplicant($conn, $appId, $newSt, $sent);
        $_SESSION['app_flash'] = 'Application status updated to ' . $newSt . '.' . $extra;
        $_SESSION['app_flash_bad'] = ($extra !== '' && !$sent && strpos($extra, 'NOT') !== false);
    }
    header('Location: admin-applications.php');
    exit();
}
if (!empty($_SESSION['app_flash'])) {
    $flash = $_SESSION['app_flash'];
    $flashBad = !empty($_SESSION['app_flash_bad']);
    unset($_SESSION['app_flash'], $_SESSION['app_flash_bad']);
}

$query = "SELECT * FROM applications ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Applications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin-dashboard-style.css">
    <?php echo appStatusCss(); ?>
</head>
<body>

    <!-- Sidebar Menu -->
    <div class="sidebar">
        <h2>JobConnect Admin</h2>
        <ul>
            <li><a href="admin-dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="admin-applications.php" class="active"><i class="fa-solid fa-file-invoice"></i> Manage Applications</a></li>
            <li><a href="admin-manage-jobs.php"><i class="fa-solid fa-briefcase"></i> Manage Jobs</a></li>
            <li><a href="admin-manage-users.php"><i class="fa-solid fa-users"></i> Manage Users</a></li>
            <li><a href="admin-manage-companies.php"><i class="fa-solid fa-building"></i> Manage Companies</a></li>
            <li><a href="admin-contact-messages.php"><i class="fa-solid fa-envelope"></i> Contact Messages</a></li>
            <li><a href="admin-manage-articles.php"><i class="fa-solid fa-newspaper"></i> Career Advice</a></li>
            <li><a href="admin-manage-plans.php"><i class="fa-solid fa-credit-card"></i> Manage Plans</a></li>
             <li><a href="admin-user-plans.php"><i class="fa-solid fa-user-tag"></i> User Plans</a></li>
			<li><a href="admin-logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header">
            <h1>Job Applications List</h1>
            <p>View and manage all candidate applications and resumes</p>
        </div>

        <?php if ($flash !== ''): ?>
            <div class="st-flash<?php echo $flashBad ? ' bad' : ''; ?>"><i class="fa-solid <?php echo $flashBad ? 'fa-triangle-exclamation' : 'fa-circle-check'; ?>"></i> <?php echo htmlspecialchars($flash); ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Job Title</th>
                        <th>Applicant Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Applied At</th>
                        <th>Degree / Resume</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <?php $cur = in_array($row['status'], appStatuses(), true) ? $row['status'] : 'Pending'; ?>
                        <tr>
                            <td><?php echo (int)$row['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['job_title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['user_email']); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><?php echo htmlspecialchars($row['applied_at']); ?></td>
                            <td>
                                <?php if(!empty($row['resume'])): ?>
                                    <a href="uploads/<?php echo htmlspecialchars($row['resume']); ?>" target="_blank" class="btn-view">
                                        <i class="fa-solid fa-eye"></i> View File
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);">No File</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="st-badge <?php echo appStatusClass($cur); ?>"><?php echo $cur; ?></span>
                                <form method="POST" class="st-form" style="margin-top:8px;">
                                    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['app_csrf']); ?>">
                                    <input type="hidden" name="app_id" value="<?php echo (int)$row['id']; ?>">
                                    <select name="status">
                                        <?php foreach (appStatuses() as $opt): ?>
                                            <option value="<?php echo $opt; ?>" <?php echo $opt === $cur ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit">Update</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="no-data">No applications found in database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>
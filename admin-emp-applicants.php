<?php
require_once 'admin-emp-common.php';

/* Optional filter: one job of the chosen company */
$jobFilter = (int)($_GET['job'] ?? 0);
$jobTitle = '';
if ($jobFilter > 0 && $companyName !== '') {
    $st = $conn->prepare("SELECT title FROM jobs WHERE id = ? AND $scopeP = ? LIMIT 1");
    $st->bind_param('is', $jobFilter, $scopeVal);
    $st->execute();
    $jr = $st->get_result()->fetch_assoc();
    if ($jr) { $jobTitle = (string)$jr['title']; } else { $jobFilter = 0; }
}

/* Update status (only for applicants of the chosen company) + email */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $companyName !== '') {
    $appId = (int)($_POST['app_id'] ?? 0);
    $newSt = (string)($_POST['status'] ?? '');
    if (aeCsrfOk()) {
        $st = $conn->prepare('SELECT a.id FROM applications a WHERE a.id = ? AND ' . aeOwnSql($hasJobId) . ' LIMIT 1');
        $st->bind_param('is', $appId, $scopeVal);
        $st->execute();
        if (!$st->get_result()->fetch_assoc()) {
            aeFlashSet('That applicant does not belong to the chosen company.', true);
        } elseif (setApplicationStatus($conn, $appId, $newSt)) {
            $sent = false;
            $extra = notifyApplicant($conn, $appId, $newSt, $sent);
            aeFlashSet('Status updated to ' . $newSt . '.' . $extra, ($extra !== '' && !$sent && strpos($extra, 'NOT') !== false));
        }
    }
    header('Location: admin-emp-applicants.php' . ($jobFilter > 0 ? '?job=' . $jobFilter : ''));
    exit();
}

$apps = [];
if ($companyName !== '') {
    if ($jobFilter > 0) {
        $st = $conn->prepare('SELECT a.* FROM applications a WHERE ' . aeOwnSql($hasJobId, ' AND j.id = ?') . ' ORDER BY a.id DESC');
        $st->bind_param('si', $scopeVal, $jobFilter);
    } else {
        $st = $conn->prepare('SELECT a.* FROM applications a WHERE ' . aeOwnSql($hasJobId) . ' ORDER BY a.id DESC');
        $st->bind_param('s', $scopeVal);
    }
    $st->execute();
    $apps = $st->get_result()->fetch_all(MYSQLI_ASSOC);
}

aeStart('Manage Applicants', $jobTitle !== '' ? 'Applicants for "' . $jobTitle . '"' : 'People who applied to this company\'s jobs', 'emp-applicants');
aeNeedCompany();
?>
        <?php if ($jobFilter > 0): ?><p class="ae-note"><a href="admin-emp-applicants.php" style="color:#7dd3fc;">Show all applicants of <?php echo aeEsc($companyName); ?></a></p><?php endif; ?>

        <div class="table-container">
            <table>
                <thead><tr><th>Job</th><th>Applicant</th><th>Email / Phone</th><th>Applied</th><th>Resume</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (!$apps): ?>
                    <tr><td colspan="6" class="no-data">No one has applied yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($apps as $a): $cur = in_array($a['status'], appStatuses(), true) ? $a['status'] : 'Pending'; ?>
                    <tr>
                        <td><strong><?php echo aeEsc($a['job_title']); ?></strong></td>
                        <td><?php echo aeEsc($a['user_name']); ?></td>
                        <td><?php echo aeEsc($a['user_email']); ?><br><span style="opacity:.7"><?php echo aeEsc($a['phone']); ?></span></td>
                        <td><?php echo aeEsc(date('d M Y', strtotime($a['applied_at']))); ?></td>
                        <td>
                            <?php if (!empty($a['resume'])): ?>
                                <a href="uploads/<?php echo aeEsc($a['resume']); ?>" target="_blank" class="btn-view"><i class="fa-solid fa-eye"></i> View</a>
                            <?php else: ?><span style="color: var(--text-secondary);">No File</span><?php endif; ?>
                        </td>
                        <td>
                            <span class="st-badge <?php echo appStatusClass($cur); ?>"><?php echo $cur; ?></span>
                            <form method="POST" class="st-form" style="margin-top:8px;">
                                <input type="hidden" name="csrf" value="<?php echo aeEsc($_SESSION['app_csrf']); ?>">
                                <input type="hidden" name="app_id" value="<?php echo (int)$a['id']; ?>">
                                <select name="status">
                                    <?php foreach (appStatuses() as $opt): ?>
                                        <option value="<?php echo $opt; ?>" <?php echo $opt === $cur ? 'selected' : ''; ?>><?php echo $opt; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
<?php aeEnd(); ?>

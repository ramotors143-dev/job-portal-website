<?php
require_once 'admin-emp-common.php';

/* Numbers for the chosen company */
$st = $conn->prepare("SELECT COUNT(*) AS total, SUM(status = 'active') AS open_jobs FROM jobs WHERE $scopeP = ?");
$st->bind_param('s', $scopeVal);
$st->execute();
$jobNums = $st->get_result()->fetch_assoc();

$counts = array_fill_keys(appStatuses(), 0);
$st = $conn->prepare('SELECT a.status, COUNT(*) AS c FROM applications a WHERE ' . aeOwnSql($hasJobId) . ' GROUP BY a.status');
$st->bind_param('s', $scopeVal);
$st->execute();
$totalApps = 0;
foreach ($st->get_result()->fetch_all(MYSQLI_ASSOC) as $r) {
    $k = in_array($r['status'], appStatuses(), true) ? $r['status'] : 'Pending';
    $counts[$k] += (int)$r['c'];
    $totalApps += (int)$r['c'];
}

$st = $conn->prepare('SELECT a.* FROM applications a WHERE ' . aeOwnSql($hasJobId) . ' ORDER BY a.id DESC LIMIT 5');
$st->bind_param('s', $scopeVal);
$st->execute();
$recent = $st->get_result()->fetch_all(MYSQLI_ASSOC);

aeStart('Employer Dashboard', 'Jobs, applicants and hiring of one company', 'emp-dashboard');
aeNeedCompany();
?>
        <div class="ae-cards">
            <div class="ae-card"><b><?php echo (int)$jobNums['total']; ?></b><span>Jobs Posted</span></div>
            <div class="ae-card"><b><?php echo (int)$jobNums['open_jobs']; ?></b><span>Open Jobs</span></div>
            <div class="ae-card"><b><?php echo $totalApps; ?></b><span>Applicants</span></div>
            <div class="ae-card"><b><?php echo (int)$counts['Hired']; ?></b><span>Hired</span></div>
        </div>
        <div class="ae-cards">
            <div class="ae-card"><b><?php echo (int)$counts['Pending']; ?></b><span>Pending</span></div>
            <div class="ae-card"><b><?php echo (int)$counts['Shortlisted']; ?></b><span>Shortlisted</span></div>
            <div class="ae-card"><b><?php echo (int)$counts['Selected']; ?></b><span>Selected</span></div>
            <div class="ae-card"><b><?php echo (int)$counts['Rejected']; ?></b><span>Rejected</span></div>
        </div>

        <p style="margin-bottom:18px;">
            <a class="ae-btn" href="admin-emp-post-job.php"><i class="fa-solid fa-plus"></i> Post a Job</a>
            <a class="ae-btn gray" href="admin-emp-applicants.php">Manage Applicants</a>
            <a class="ae-btn gray" href="admin-hire-employees.php">Hire Employees</a>
        </p>

        <h2 style="color:#fff; font-size:18px; margin-bottom:10px;">Latest Applicants of <?php echo aeEsc($companyName); ?></h2>
        <div class="table-container">
            <table>
                <thead><tr><th>Job</th><th>Applicant</th><th>Email</th><th>Applied</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (!$recent): ?>
                    <tr><td colspan="5" class="no-data">No one has applied to this company's jobs yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($recent as $a): $cur = in_array($a['status'], appStatuses(), true) ? $a['status'] : 'Pending'; ?>
                    <tr>
                        <td><strong><?php echo aeEsc($a['job_title']); ?></strong></td>
                        <td><?php echo aeEsc($a['user_name']); ?></td>
                        <td><?php echo aeEsc($a['user_email']); ?></td>
                        <td><?php echo aeEsc(date('d M Y', strtotime($a['applied_at']))); ?></td>
                        <td><span class="st-badge <?php echo appStatusClass($cur); ?>"><?php echo $cur; ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
<?php aeEnd(); ?>

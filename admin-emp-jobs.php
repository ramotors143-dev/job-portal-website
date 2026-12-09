<?php
require_once 'admin-emp-common.php';

/* Close / reopen one job of the chosen company */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && aeCsrfOk() && $companyName !== '') {
    $jid = (int)($_POST['id'] ?? 0);
    $st = $conn->prepare("UPDATE jobs SET status = IF(status = 'active', 'closed', 'active') WHERE id = ? AND $scopeP = ?");
    $st->bind_param('is', $jid, $scopeVal);
    $st->execute();
    aeFlashSet($st->affected_rows > 0 ? 'Job status updated.' : 'Job not found for this company.', $st->affected_rows <= 0);
    header('Location: admin-emp-jobs.php');
    exit();
}

$cnt = $hasJobId
    ? '(a.job_id = j.id OR ((a.job_id IS NULL OR a.job_id = 0) AND a.job_title = j.title))'
    : 'a.job_title = j.title';
$st = $conn->prepare("SELECT j.id, j.title, j.location, j.job_type, j.salary, j.status, j.created_at,
                             (SELECT COUNT(*) FROM applications a WHERE $cnt) AS app_count
                      FROM jobs j WHERE $scopeJ = ? ORDER BY j.id DESC");
$st->bind_param('s', $scopeVal);
$st->execute();
$jobs = $st->get_result()->fetch_all(MYSQLI_ASSOC);

aeStart('Manage My Jobs', 'Edit, close or reopen the jobs of this company', 'emp-jobs');
aeNeedCompany();
?>
        <p style="margin-bottom:14px;"><a class="ae-btn" href="admin-emp-post-job.php"><i class="fa-solid fa-plus"></i> Post a New Job</a></p>

        <div class="table-container">
            <table>
                <thead><tr><th>Job</th><th>Location</th><th>Type</th><th>Salary</th><th>Posted</th><th>Status</th><th>Applicants</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (!$jobs): ?>
                    <tr><td colspan="8" class="no-data">No jobs for <?php echo aeEsc($companyName); ?> yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($jobs as $j): $open = ($j['status'] === 'active'); ?>
                    <tr>
                        <td><strong><?php echo aeEsc($j['title']); ?></strong></td>
                        <td><?php echo aeEsc($j['location']); ?></td>
                        <td><?php echo aeEsc($j['job_type']); ?></td>
                        <td><?php echo aeEsc($j['salary']); ?></td>
                        <td><?php echo $j['created_at'] ? aeEsc(date('d M Y', strtotime($j['created_at']))) : '-'; ?></td>
                        <td><span class="st-badge <?php echo $open ? 'ae-open' : 'ae-closed'; ?>"><?php echo $open ? 'Open' : 'Closed'; ?></span></td>
                        <td><a href="admin-emp-applicants.php?job=<?php echo (int)$j['id']; ?>" style="color:#7dd3fc;"><strong><?php echo (int)$j['app_count']; ?></strong> view</a></td>
                        <td>
                            <a class="ae-btn sm gray ae-inline" href="admin-emp-post-job.php?edit=<?php echo (int)$j['id']; ?>">Edit</a>
                            <form method="POST" class="ae-inline">
                                <input type="hidden" name="csrf" value="<?php echo aeEsc($_SESSION['app_csrf']); ?>">
                                <input type="hidden" name="id" value="<?php echo (int)$j['id']; ?>">
                                <button class="ae-btn sm amber" type="submit"><?php echo $open ? 'Close' : 'Reopen'; ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
<?php aeEnd(); ?>

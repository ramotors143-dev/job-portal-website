<?php
require_once 'admin-emp-common.php';

$views = [
    'ready' => ['Ready to Hire', ['Shortlisted', 'Selected']],
    'hired' => ['Hired Employees', ['Hired']],
    'all'   => ['All Candidates', ['Pending', 'Shortlisted', 'Selected', 'Hired', 'Rejected']],
];
$view = (string)($_GET['view'] ?? $_POST['view'] ?? 'ready');
if (!isset($views[$view])) {
    $view = 'ready';
}

/* Buttons: Shortlist / Select / Hire / Reject (only for this company's applicants) */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $companyName !== '') {
    $appId = (int)($_POST['app_id'] ?? 0);
    $newSt = (string)($_POST['status'] ?? '');
    if (aeCsrfOk() && in_array($newSt, ['Shortlisted', 'Selected', 'Hired', 'Rejected'], true)) {
        $st = $conn->prepare('SELECT a.id FROM applications a WHERE a.id = ? AND ' . aeOwnSql($hasJobId) . ' LIMIT 1');
        $st->bind_param('is', $appId, $scopeVal);
        $st->execute();
        if (!$st->get_result()->fetch_assoc()) {
            aeFlashSet('That candidate does not belong to the chosen company.', true);
        } elseif (setApplicationStatus($conn, $appId, $newSt)) {
            $sent = false;
            $extra = notifyApplicant($conn, $appId, $newSt, $sent);
            aeFlashSet('Status updated to ' . $newSt . '.' . $extra, ($extra !== '' && !$sent && strpos($extra, 'NOT') !== false));
        }
    }
    header('Location: admin-hire-employees.php?view=' . urlencode($view));
    exit();
}

$count = array_fill_keys(appStatuses(), 0);
$rows = [];
if ($companyName !== '') {
    $st = $conn->prepare('SELECT a.status, COUNT(*) AS c FROM applications a WHERE ' . aeOwnSql($hasJobId) . ' GROUP BY a.status');
    $st->bind_param('s', $scopeVal);
    $st->execute();
    foreach ($st->get_result()->fetch_all(MYSQLI_ASSOC) as $r) {
        $k = in_array($r['status'], appStatuses(), true) ? $r['status'] : 'Pending';
        $count[$k] += (int)$r['c'];
    }

    $wanted = $views[$view][1];
    $marks = implode(',', array_fill(0, count($wanted), '?'));
    $st = $conn->prepare("SELECT a.* FROM applications a WHERE " . aeOwnSql($hasJobId) . " AND COALESCE(NULLIF(a.status, ''), 'Pending') IN ($marks) ORDER BY a.status_updated_at DESC, a.id DESC");
    $st->bind_param('s' . str_repeat('s', count($wanted)), $scopeVal, ...$wanted);
    $st->execute();
    $rows = $st->get_result()->fetch_all(MYSQLI_ASSOC);
}
$tabCount = ['ready' => $count['Shortlisted'] + $count['Selected'], 'hired' => $count['Hired'], 'all' => array_sum($count)];

function hireBtn(int $id, string $status, string $label, string $cls, string $view, string $confirm = ''): string
{
    $c = $confirm !== '' ? ' onsubmit="return confirm(' . htmlspecialchars(json_encode($confirm), ENT_QUOTES) . ');"' : '';
    return '<form method="POST" class="ae-inline"' . $c . '>'
         . '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['app_csrf']) . '">'
         . '<input type="hidden" name="app_id" value="' . $id . '">'
         . '<input type="hidden" name="status" value="' . $status . '">'
         . '<input type="hidden" name="view" value="' . htmlspecialchars($view) . '">'
         . '<button type="submit" class="hb ' . $cls . '">' . $label . '</button></form>';
}

aeStart('Hire Employees', 'Select the best candidates, hire them, and they get an email automatically', 'emp-hire');
aeNeedCompany();
?>
    <style>
        .hire-tabs { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
        .hire-tabs a { padding: 9px 18px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 700; color: #cbd5e1; background: rgba(15,31,61,.8); border: 1px solid rgba(59,130,246,.4); }
        .hire-tabs a.on { background: #1e90ff; color: #fff; border-color: #1e90ff; }
        .hire-tabs span { background: rgba(255,255,255,.18); border-radius: 20px; padding: 1px 8px; margin-left: 6px; font-size: 12px; }
        .hb { border: none; border-radius: 6px; padding: 7px 12px; font-size: 12px; font-weight: 700; cursor: pointer; color: #fff; }
        .hb.hire { background: #9333ea; } .hb.sel { background: #16a34a; } .hb.rej { background: #dc2626; } .hb.back { background: #475569; }
        .hb:hover { filter: brightness(1.15); }
    </style>

        <div class="hire-tabs">
            <?php foreach ($views as $key => $v): ?>
                <a href="admin-hire-employees.php?view=<?php echo $key; ?>" class="<?php echo $key === $view ? 'on' : ''; ?>"><?php echo $v[0]; ?><span><?php echo (int)$tabCount[$key]; ?></span></a>
            <?php endforeach; ?>
        </div>
        <?php if ($view === 'ready'): ?><p class="ae-note">Candidates you shortlisted or selected. Click <b>Hire</b> to hire them, or <b>Reject</b> if they are not a fit.</p><?php endif; ?>

        <div class="table-container">
            <table>
                <thead><tr><th>Candidate</th><th>Job Title</th><th>Email / Phone</th><th>Resume</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php if (!$rows): ?>
                    <tr><td colspan="6" class="no-data">No candidates here yet. Shortlist or select people in Manage Applicants first.</td></tr>
                <?php endif; ?>
                <?php foreach ($rows as $row):
                    $cur = in_array($row['status'], appStatuses(), true) ? $row['status'] : 'Pending';
                    $id = (int)$row['id'];
                    $rejConfirm = 'Reject this candidate? An email will be sent.';
                ?>
                    <tr>
                        <td><strong><?php echo aeEsc($row['user_name']); ?></strong></td>
                        <td><?php echo aeEsc($row['job_title']); ?></td>
                        <td><?php echo aeEsc($row['user_email']); ?><br><span style="opacity:.7"><?php echo aeEsc($row['phone']); ?></span></td>
                        <td>
                            <?php if (!empty($row['resume'])): ?>
                                <a href="uploads/<?php echo aeEsc($row['resume']); ?>" target="_blank" class="btn-view"><i class="fa-solid fa-eye"></i> View</a>
                            <?php else: ?><span style="color: var(--text-secondary);">No File</span><?php endif; ?>
                        </td>
                        <td>
                            <span class="st-badge <?php echo appStatusClass($cur); ?>"><?php echo $cur; ?></span>
                            <?php if ($cur === 'Hired' && !empty($row['status_updated_at'])): ?>
                                <div style="font-size:11px;opacity:.7;margin-top:4px;">on <?php echo aeEsc(date('d M Y', strtotime($row['status_updated_at']))); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            if ($cur === 'Pending')          { echo hireBtn($id, 'Shortlisted', 'Shortlist', 'sel', $view) . hireBtn($id, 'Rejected', 'Reject', 'rej', $view, $rejConfirm); }
                            elseif ($cur === 'Shortlisted')  { echo hireBtn($id, 'Selected', 'Select', 'sel', $view) . hireBtn($id, 'Hired', 'Hire', 'hire', $view) . hireBtn($id, 'Rejected', 'Reject', 'rej', $view, $rejConfirm); }
                            elseif ($cur === 'Selected')     { echo hireBtn($id, 'Hired', 'Hire', 'hire', $view) . hireBtn($id, 'Rejected', 'Reject', 'rej', $view, $rejConfirm); }
                            elseif ($cur === 'Hired')        { echo hireBtn($id, 'Selected', 'Back to Selected', 'back', $view, 'Remove the hire and move back to Selected?'); }
                            else                             { echo hireBtn($id, 'Shortlisted', 'Shortlist again', 'back', $view); }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
<?php aeEnd(); ?>

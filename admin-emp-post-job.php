<?php
require_once 'admin-emp-common.php';

$types = ['Full-time', 'Part-time', 'Contract', 'Internship', 'Remote'];

$cats = [];
try {
    $r = $conn->query('SELECT * FROM job_categories');
    while ($row = $r->fetch_assoc()) {
        $cats[(int)$row['id']] = (string)($row['name'] ?? $row['category_name'] ?? $row['title'] ?? ('Category ' . $row['id']));
    }
} catch (Throwable $e) {
    $cats = [];
}

$editId = (int)($_GET['edit'] ?? $_POST['id'] ?? 0);
$f = ['title' => '', 'location' => '', 'category_id' => (int)(array_key_first($cats) ?? 1), 'job_type' => 'Full-time',
      'salary' => '', 'skills' => '', 'description' => ''];

if ($editId > 0 && $companyName !== '') {
    $st = $conn->prepare("SELECT title, location, category_id, job_type, salary, skills, description FROM jobs WHERE id = ? AND $scopeP = ? LIMIT 1");
    $st->bind_param('is', $editId, $scopeVal);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    if (!$row) {
        aeFlashSet('That job does not belong to the chosen company.', true);
        header('Location: admin-emp-jobs.php');
        exit();
    }
    $f = array_merge($f, $row);
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $companyName !== '') {
    foreach (['title', 'location', 'salary', 'skills', 'description'] as $k) {
        $f[$k] = trim((string)($_POST[$k] ?? ''));
    }
    $f['job_type'] = (string)($_POST['job_type'] ?? '');
    $f['category_id'] = (int)($_POST['category_id'] ?? 0);

    if (!aeCsrfOk()) { $errors[] = 'Session expired. Please try again.'; }
    if (mb_strlen($f['title']) < 3 || mb_strlen($f['title']) > 120) { $errors[] = 'Job title must be 3 to 120 characters.'; }
    if (mb_strlen($f['location']) < 2 || mb_strlen($f['location']) > 100) { $errors[] = 'Please enter the job location.'; }
    if (!in_array($f['job_type'], $types, true)) { $errors[] = 'Please choose a job type.'; }
    if ($cats && !isset($cats[$f['category_id']])) { $errors[] = 'Please choose a category.'; }
    if ($f['salary'] === '' || mb_strlen($f['salary']) > 60) { $errors[] = 'Please enter the salary (up to 60 characters).'; }
    if (mb_strlen($f['skills']) > 400) { $errors[] = 'Required skills can be up to 400 characters.'; }
    if (mb_strlen($f['description']) < 20 || mb_strlen($f['description']) > 5000) { $errors[] = 'Job description must be 20 to 5000 characters.'; }

    if (!$errors) {
        if ($editId > 0) {
            $st = $conn->prepare("UPDATE jobs SET title = ?, location = ?, category_id = ?, job_type = ?, salary = ?, description = ?, skills = ? WHERE id = ? AND $scopeP = ?");
            $st->bind_param('ssissssis', $f['title'], $f['location'], $f['category_id'], $f['job_type'], $f['salary'], $f['description'], $f['skills'], $editId, $scopeVal);
            $st->execute();
            aeFlashSet('Job updated.');
        } else {
            $employerRef = $isEmployer ? $empUserId : 1;   // company account = its own id; admin = same value your existing jobs use
            $st = $conn->prepare("INSERT INTO jobs (employer_id, title, company_name, location, category_id, job_type, salary, description, skills, status, created_at)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())");
            $st->bind_param('isssissss', $employerRef, $f['title'], $companyName, $f['location'], $f['category_id'], $f['job_type'], $f['salary'], $f['description'], $f['skills']);
            $st->execute();
            aeFlashSet('Job posted for ' . $companyName . '. Users can apply now.');
        }
        header('Location: admin-emp-jobs.php');
        exit();
    }
}

aeStart($editId > 0 ? 'Edit Job' : 'Post a Job', 'The job will be posted for the company chosen above', 'emp-post');
aeNeedCompany();
?>
        <?php if ($errors): ?><div class="ae-err"><?php echo implode('<br>', array_map('aeEsc', $errors)); ?></div><?php endif; ?>

        <form method="POST" class="ae-form">
            <input type="hidden" name="csrf" value="<?php echo aeEsc($_SESSION['app_csrf']); ?>">
            <input type="hidden" name="id" value="<?php echo (int)$editId; ?>">

            <label>Company</label>
            <input type="text" value="<?php echo aeEsc($companyName); ?>" disabled>

            <label>Job Title *</label>
            <input type="text" name="title" maxlength="120" value="<?php echo aeEsc($f['title']); ?>" placeholder="e.g. Senior PHP Developer" required>

            <div class="ae-row">
                <div>
                    <label>Location *</label>
                    <input type="text" name="location" maxlength="100" value="<?php echo aeEsc($f['location']); ?>" placeholder="e.g. Ahmedabad, India" required>
                </div>
                <div>
                    <label>Salary *</label>
                    <input type="text" name="salary" maxlength="60" value="<?php echo aeEsc($f['salary']); ?>" placeholder="e.g. 30k - 45k" required>
                </div>
            </div>

            <div class="ae-row">
                <div>
                    <label>Category *</label>
                    <select name="category_id">
                        <?php foreach ($cats as $cid => $cn): ?>
                            <option value="<?php echo (int)$cid; ?>" <?php echo (int)$f['category_id'] === $cid ? 'selected' : ''; ?>><?php echo aeEsc($cn); ?></option>
                        <?php endforeach; ?>
                        <?php if (!$cats): ?><option value="<?php echo (int)$f['category_id']; ?>">General</option><?php endif; ?>
                    </select>
                </div>
                <div>
                    <label>Job Type *</label>
                    <select name="job_type">
                        <?php foreach ($types as $t): ?>
                            <option <?php echo $f['job_type'] === $t ? 'selected' : ''; ?>><?php echo aeEsc($t); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label>Required Skills</label>
            <input type="text" name="skills" maxlength="400" value="<?php echo aeEsc($f['skills']); ?>" placeholder="e.g. PHP, MySQL, JavaScript">
            <div class="ae-hint">Separate skills with commas.</div>

            <label>Job Description *</label>
            <textarea name="description" maxlength="5000" required><?php echo aeEsc($f['description']); ?></textarea>

            <div style="margin-top:20px; display:flex; gap:10px;">
                <button class="ae-btn" type="submit"><?php echo $editId > 0 ? 'Save Changes' : 'Post Job'; ?></button>
                <a class="ae-btn gray" href="admin-emp-jobs.php">Cancel</a>
            </div>
        </form>
<?php aeEnd(); ?>

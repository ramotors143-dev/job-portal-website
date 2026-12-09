<?php
require_once 'admin-emp-common.php';

if ($isEmployer) {
    // A company account edits its own company profile (name + details shown on the Companies page).
    $labels = ['industry' => 'Industry', 'location' => 'Location', 'hq' => 'Head Office', 'employees' => 'Employees (e.g. 500+ employees)',
               'founded' => 'Founded (year)', 'website' => 'Website', 'description' => 'About the company'];
    $have = [];
    $rs = $conn->query('SHOW COLUMNS FROM companies');
    while ($rs && ($c = $rs->fetch_assoc())) {
        if (isset($labels[$c['Field']])) {
            $have[] = $c['Field'];
        }
    }

    // current row of this company (by its name)
    $st = $conn->prepare('SELECT * FROM companies WHERE LOWER(TRIM(company_name)) = LOWER(TRIM(?)) LIMIT 1');
    $st->bind_param('s', $companyName);
    $st->execute();
    $row = $st->get_result()->fetch_assoc() ?: [];

    $errors = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newName = trim((string)($_POST['name'] ?? ''));
        if (!aeCsrfOk()) {
            $errors[] = 'Session expired. Please try again.';
        } elseif ($newName === '' || mb_strlen($newName) > 100) {
            $errors[] = 'Company name is required (up to 100 characters).';
        } else {
            // the new name must not belong to another company
            $st = $conn->prepare('SELECT COUNT(*) AS c FROM jobs WHERE LOWER(TRIM(company_name)) = LOWER(TRIM(?)) AND LOWER(TRIM(company_name)) <> LOWER(TRIM(?))');
            $st->bind_param('ss', $newName, $companyName);
            $st->execute();
            $usedByJobs = (int)($st->get_result()->fetch_assoc()['c'] ?? 0) > 0;
            $usedByCompany = false;
            if (strcasecmp($newName, $companyName) !== 0) {
                $st = $conn->prepare('SELECT COUNT(*) AS c FROM companies WHERE LOWER(TRIM(company_name)) = LOWER(TRIM(?))');
                $st->bind_param('s', $newName);
                $st->execute();
                $usedByCompany = (int)($st->get_result()->fetch_assoc()['c'] ?? 0) > 0;
            }
            if ($usedByJobs || $usedByCompany) {
                $errors[] = 'Another company already uses this name. Please choose a different company name.';
            } else {
                $vals = [];
                foreach ($have as $f) {
                    $vals[$f] = trim((string)($_POST[$f] ?? ''));
                }

                if ($row) {
                    $set = 'company_name = ?';
                    $types = 's';
                    $params = [$newName];
                    foreach ($vals as $f => $v) {
                        $set .= ", `$f` = ?";
                        $types .= 's';
                        $params[] = $v;
                    }
                    $types .= 'i';
                    $params[] = (int)$row['id'];
                    $st = $conn->prepare("UPDATE companies SET $set WHERE id = ?");
                    $st->bind_param($types, ...$params);
                    $st->execute();
                } else {
                    $cols = 'company_name';
                    $marks = '?';
                    $types = 's';
                    $params = [$newName];
                    foreach ($vals as $f => $v) {
                        $cols .= ", `$f`";
                        $marks .= ', ?';
                        $types .= 's';
                        $params[] = $v;
                    }
                    $st = $conn->prepare("INSERT INTO companies ($cols) VALUES ($marks)");
                    $st->bind_param($types, ...$params);
                    $st->execute();
                }

                $st = $conn->prepare('UPDATE users SET name = ? WHERE id = ?');
                $st->bind_param('si', $newName, $empUserId);
                $st->execute();
                $up = $conn->prepare('UPDATE jobs SET company_name = ? WHERE company_name = ?');
                $up->bind_param('ss', $newName, $companyName);
                $up->execute();
                $_SESSION['user_name'] = $newName;
                aeFlashSet('Company profile saved.');
                header('Location: admin-emp-company.php');
                exit();
            }
        }
    }

    aeStart('Company Profile', 'Your company details (shown on the Companies page)', 'emp-company', false);
    $v = function (string $f) use ($row) {
        return aeEsc($_POST[$f] ?? ($row[$f] ?? ''));
    };
    ?>
        <?php if ($errors): ?><div class="ae-err"><?php echo implode('<br>', array_map('aeEsc', $errors)); ?></div><?php endif; ?>
        <form method="POST" class="ae-form">
            <input type="hidden" name="csrf" value="<?php echo aeEsc($_SESSION['app_csrf']); ?>">
            <label>Company Name *</label>
            <input type="text" name="name" maxlength="100" value="<?php echo aeEsc($_POST['name'] ?? $companyName); ?>" required>
            <?php foreach ($have as $f): ?>
                <label><?php echo aeEsc($labels[$f]); ?></label>
                <?php if ($f === 'description'): ?>
                    <textarea name="<?php echo $f; ?>"><?php echo $v($f); ?></textarea>
                <?php else: ?>
                    <input type="text" name="<?php echo $f; ?>" value="<?php echo $v($f); ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <p style="margin-top:18px;"><button class="ae-btn" type="submit">Save Profile</button></p>
        </form>
    <?php
    aeEnd();
    exit();
}

/*
 * Company Profile: shows the text fields of the chosen row in the "companies" table
 * and lets you edit them. It reads the table's own columns, so it works with
 * whatever columns your companies table has.
 */
$cols = [];
$r = $conn->query('SHOW COLUMNS FROM companies');
while ($row = $r->fetch_assoc()) {
    $type = strtolower($row['Type']);
    $name = $row['Field'];
    $editable = (strpos($type, 'varchar') !== false || strpos($type, 'text') !== false)
        && !preg_match('/(password|token|_at$|^id$)/i', $name);
    if ($editable) {
        $cols[$name] = ['long' => (strpos($type, 'text') !== false), 'max' => (preg_match('/varchar\((\d+)\)/', $type, $m) ? (int)$m[1] : 0)];
    }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $companyId > 0) {
    if (!aeCsrfOk()) {
        $errors[] = 'Session expired. Please try again.';
    } else {
        $sets = [];
        $vals = [];
        foreach ($cols as $name => $meta) {
            if (!isset($_POST['f_' . $name])) {
                continue;
            }
            $v = trim((string)$_POST['f_' . $name]);
            if ($meta['max'] > 0 && mb_strlen($v) > $meta['max']) {
                $errors[] = $name . ' can be up to ' . $meta['max'] . ' characters.';
            }
            $sets[] = "`$name` = ?";
            $vals[] = $v;
        }
        if (!$errors && $sets) {
            $oldName = $companyName;
            $st = $conn->prepare('UPDATE companies SET ' . implode(', ', $sets) . ' WHERE id = ?');
            $vals[] = $companyId;
            $st->bind_param(str_repeat('s', count($vals) - 1) . 'i', ...$vals);
            $st->execute();

            // if the company name changed, keep its jobs connected
            $nameCol = aeCompanyNameCol($conn);
            if (isset($_POST['f_' . $nameCol])) {
                $newName = trim((string)$_POST['f_' . $nameCol]);
                if ($newName !== '' && $newName !== $oldName) {
                    $up = $conn->prepare('UPDATE jobs SET company_name = ? WHERE company_name = ?');
                    $up->bind_param('ss', $newName, $oldName);
                    $up->execute();
                }
            }
            aeFlashSet('Company profile saved.');
            header('Location: admin-emp-company.php');
            exit();
        }
    }
}

$data = [];
if ($companyId > 0) {
    $st = $conn->prepare('SELECT * FROM companies WHERE id = ? LIMIT 1');
    $st->bind_param('i', $companyId);
    $st->execute();
    $data = $st->get_result()->fetch_assoc() ?: [];
}

aeStart('Company Profile', 'Details of the company chosen above', 'emp-company');
aeNeedCompany();
?>
        <?php if ($errors): ?><div class="ae-err"><?php echo implode('<br>', array_map('aeEsc', $errors)); ?></div><?php endif; ?>

        <form method="POST" class="ae-form">
            <input type="hidden" name="csrf" value="<?php echo aeEsc($_SESSION['app_csrf']); ?>">
            <?php foreach ($cols as $name => $meta):
                $label = ucwords(str_replace('_', ' ', $name));
                $val = $_POST['f_' . $name] ?? ($data[$name] ?? '');
            ?>
                <label><?php echo aeEsc($label); ?></label>
                <?php if ($meta['long']): ?>
                    <textarea name="f_<?php echo aeEsc($name); ?>"><?php echo aeEsc($val); ?></textarea>
                <?php else: ?>
                    <input type="text" name="f_<?php echo aeEsc($name); ?>" value="<?php echo aeEsc($val); ?>" <?php echo $meta['max'] ? 'maxlength="' . (int)$meta['max'] . '"' : ''; ?>>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (!$cols): ?><p class="ae-note">No editable text fields were found in the companies table.</p><?php endif; ?>

            <?php if ($cols): ?>
                <div style="margin-top:20px;"><button class="ae-btn" type="submit">Save Profile</button></div>
            <?php endif; ?>
        </form>
<?php aeEnd(); ?>

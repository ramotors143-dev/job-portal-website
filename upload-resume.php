<?php
require_once 'config.php';

if (empty($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['resume'])) {
    $uid = (int)$_SESSION['user_id'];
    $file = $_FILES['resume'];
    $targetDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $err = 'Please select a valid resume file.';
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $err = 'Resume must be smaller than 5 MB.';
    } else {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'docx'];
        $mime = '';
        if (class_exists('finfo')) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']) ?: '';
        }
        $validMime = ($extension === 'pdf' && $mime === 'application/pdf') ||
                     ($extension === 'docx' && in_array($mime, ['application/zip', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'], true));

        if (!in_array($extension, $allowed, true) || !$validMime) {
            $err = 'Only valid PDF and DOCX files are allowed.';
        } elseif (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
            $err = 'Could not create the upload folder.';
        } else {
            $fileName = 'resume_' . $uid . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
            $absolutePath = $targetDir . DIRECTORY_SEPARATOR . $fileName;
            $databasePath = 'uploads/' . $fileName;

            if (move_uploaded_file($file['tmp_name'], $absolutePath)) {
                $stmt = $conn->prepare('UPDATE users SET resume = ? WHERE id = ?');
                if ($stmt) {
                    $stmt->bind_param('si', $databasePath, $uid);
                    if ($stmt->execute()) {
                        $msg = 'Resume uploaded successfully!';
                    } else {
                        @unlink($absolutePath);
                        $err = 'Could not save the resume details. Please try again.';
                    }
                    $stmt->close();
                } else {
                    @unlink($absolutePath);
                    $err = 'Could not save the resume details. Please try again.';
                }
            } else {
                $err = 'Failed to upload file. Check that the uploads folder is writable.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Resume - JobConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0d1b2a; display: flex; justify-content: center; padding: 20px 0; }
        .app-container { width: 92%; max-width: 1280px; background-color: #f4f7fe; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        header { background: #ffffff; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .logo { font-size: 22px; font-weight: 700; color: #0b2545; text-decoration: none; }
        .main-layout { padding: 30px; }
        .hero-section { background: linear-gradient(rgba(15, 23, 42, 0.78), rgba(15, 23, 42, 0.78)), url('https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80') center/cover; border-radius: 16px; padding: 65px 40px; color: #fff; margin-bottom: 30px; }
        .form-card { background: #ffffff; padding: 35px; border-radius: 12px; box-shadow: 0 2px 6px rgba(0,0,0,0.03); max-width: 600px; margin: 0 auto; text-align: center; border: 1px solid #e2e8f0; }
        .file-drop { border: 2px dashed #cbd5e1; padding: 40px; border-radius: 10px; background: #f8fafc; margin-bottom: 20px; }
        .btn { padding: 12px 25px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 15px; }
        .alert { background: #dcfce7; color: #166534; padding: 12px 15px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
<div class="app-container">
    <header><a href="index.php" class="logo">JobConnect</a><a href="dashboard.php" style="color:#2563eb; font-weight:600; text-decoration:none;">Dashboard</a></header>
    <div class="main-layout">
        <div class="hero-section">
            <h1 style="font-size:36px; margin-bottom:10px; font-weight:700;">Upload Your Professional Resume</h1>
            <p style="color:#cbd5e1; font-size:16px;">Let top-rated employers and multinational recruiters discover your portfolio.</p>
        </div>
        <?php if(!empty($msg)): ?><div class="alert"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <?php if(!empty($err)): ?><div style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:8px; margin-bottom:20px;"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <div class="form-card">
            <form method="POST" enctype="multipart/form-data">
                <div class="file-drop">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size:40px; color:#2563eb; margin-bottom:15px;"></i>
                    <p style="font-size:14px; color:#475569; margin-bottom:15px;">Drag & drop your resume file here or browse below (PDF, DOCX)</p>
                    <input type="file" name="resume" accept=".pdf,.docx" required style="font-size:14px;">
                </div>
                <button type="submit" class="btn">Upload Resume File</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
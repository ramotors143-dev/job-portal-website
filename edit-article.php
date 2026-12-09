<?php
require_once 'config.php';
if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}

$id = max(0, (int)($_GET['id'] ?? 0));
$stmt = $conn->prepare('SELECT * FROM articles WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result ? $result->fetch_assoc() : null;
$stmt->close();
if (!$article) { http_response_code(404); exit('Article not found. <a href="admin-manage-articles.php">Back</a>'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $meta = trim($_POST['meta'] ?? '');
    $image = trim($_POST['image_url'] ?? '');
    $status = trim($_POST['status'] ?? 'draft');
    if ($title === '' || $content === '' || !in_array($category, ['resume-building', 'interview-prep', 'career-growth'], true) || !in_array($status, ['published', 'draft'], true)) {
        $error = 'Please complete all required fields and select valid options.';
    } else {
        $update = $conn->prepare('UPDATE articles SET title = ?, category = ?, content = ?, meta = ?, image_url = ?, status = ? WHERE id = ?');
        if ($update) {
            $update->bind_param('ssssssi', $title, $category, $content, $meta, $image, $status, $id);
            if ($update->execute()) {
                $update->close();
                header('Location: admin-manage-articles.php?updated=1');
                exit();
            }
            $update->close();
        }
        $error = 'Could not update article. Please try again.';
    }
    $article = array_merge($article, compact('title', 'category', 'content', 'meta', 'status'));
    $article['image_url'] = $image;
}
function articleEditEscape($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Article - JobConnect</title><link rel="stylesheet" href="admin-career-advice.css"></head><body>
<div class="admin-container"><h1>Edit Career Advice Article</h1><p><a href="admin-manage-articles.php">Back to articles</a></p><?php if ($error !== ''): ?><p class="alert-error"><?php echo articleEditEscape($error); ?></p><?php endif; ?>
<form method="POST"><div class="form-group"><label>Article Title *</label><input type="text" name="title" value="<?php echo articleEditEscape($article['title']); ?>" required></div>
<div class="form-group"><label>Category *</label><select name="category" required><?php foreach (['resume-building'=>'Resume Building','interview-prep'=>'Interview Prep','career-growth'=>'Career Growth'] as $key=>$label): ?><option value="<?php echo $key; ?>" <?php echo $article['category']===$key?'selected':''; ?>><?php echo $label; ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label>Meta Details</label><input type="text" name="meta" value="<?php echo articleEditEscape($article['meta'] ?? ''); ?>"></div>
<div class="form-group"><label>Image URL</label><input type="text" name="image_url" value="<?php echo articleEditEscape($article['image_url'] ?? ''); ?>"></div>
<div class="form-group"><label>Status</label><select name="status"><option value="published" <?php echo $article['status']==='published'?'selected':''; ?>>Published</option><option value="draft" <?php echo $article['status']==='draft'?'selected':''; ?>>Draft</option></select></div>
<div class="form-group"><label>Article Content *</label><textarea name="content" rows="10" required><?php echo articleEditEscape($article['content']); ?></textarea></div><button type="submit" class="btn-primary">Save Changes</button></form></div></body></html>

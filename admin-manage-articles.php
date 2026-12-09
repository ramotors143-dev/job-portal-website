<?php
session_start();

// ADMIN LOGIN CHECK
if (!isset($_SESSION['admin_logged_in']) ||
    $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-dashboard.php');
    exit();
}

require_once 'config.php';

$db = isset($conn) ? $conn : (isset($pdo) ? $pdo : null);

if (!$db) {
    die("Database connection failed!");
}

$success_msg = "";
$error_msg = "";

// HTML OUTPUT SECURITY
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


// ======================================
// ADD NEW ARTICLE
// ======================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['add_article'])) {

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $meta = trim($_POST['meta'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');
    $status = trim($_POST['status'] ?? 'draft');

    if ($title === '' || $content === '') {

        $error_msg = "Article Title and Content are required!";

    } elseif (!in_array($category, [
        'resume-building',
        'interview-prep',
        'career-growth'
    ], true)) {

        $error_msg = "Please select a valid category!";

    } elseif (!in_array($status, ['published', 'draft'], true)) {

        $error_msg = "Invalid article status!";

    } else {

        $sql = "INSERT INTO articles
        (title, category, content, meta, image_url, status)
        VALUES (?, ?, ?, ?, ?, ?)";

        if ($db instanceof mysqli) {

            $stmt = $db->prepare($sql);

            if ($stmt) {

                $stmt->bind_param(
                    "ssssss",
                    $title,
                    $category,
                    $content,
                    $meta,
                    $image_url,
                    $status
                );

                if ($stmt->execute()) {
                    $success_msg = "Career Advice Article Added Successfully!";
                } else {
                    $error_msg = "Unable to add article.";
                }

                $stmt->close();

            } else {
                $error_msg = "Database query error.";
            }

        } elseif ($db instanceof PDO) {

            $stmt = $db->prepare($sql);

            if ($stmt->execute([
                $title,
                $category,
                $content,
                $meta,
                $image_url,
                $status
            ])) {

                $success_msg = "Career Advice Article Added Successfully!";

            } else {

                $error_msg = "Unable to add article.";

            }
        }
    }
}


// ======================================
// FETCH ARTICLE STATISTICS
// ======================================

$total_articles = 0;
$published_articles = 0;
$draft_articles = 0;
$articles_list = [];

if ($db instanceof mysqli) {

    $result = $db->query("
        SELECT
        COUNT(*) AS total,
        SUM(status = 'published') AS published,
        SUM(status = 'draft') AS draft
        FROM articles
    ");

    if ($result) {
        $counts = $result->fetch_assoc();

        $total_articles = (int)$counts['total'];
        $published_articles = (int)$counts['published'];
        $draft_articles = (int)$counts['draft'];
    }

    $result = $db->query("
        SELECT * FROM articles
        ORDER BY id DESC
    ");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $articles_list[] = $row;
        }
    }

} elseif ($db instanceof PDO) {

    $counts = $db->query("
        SELECT
        COUNT(*) AS total,
        SUM(status = 'published') AS published,
        SUM(status = 'draft') AS draft
        FROM articles
    ")->fetch(PDO::FETCH_ASSOC);

    $total_articles = (int)$counts['total'];
    $published_articles = (int)$counts['published'];
    $draft_articles = (int)$counts['draft'];

    $articles_list = $db->query("
        SELECT * FROM articles
        ORDER BY id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Career Advice Management | JobConnect Admin</title>

    <link rel="stylesheet" href="admin-career-advice.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<div class="admin-container">


    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="admin-logo">
            <h2>JobConnect Admin</h2>
        </div>

        <ul class="nav-links">

            <li>
                <a href="admin-dashboard.php">
                    <i class="fa-solid fa-chart-pie"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="admin-applications.php">
                    <i class="fa-solid fa-file-invoice"></i>
                    Manage Applications
                </a>
            </li>

            <li>
                <a href="admin-manage-jobs.php">
                    <i class="fa-solid fa-briefcase"></i>
                    Manage Jobs
                </a>
            </li>

            <li>
                <a href="admin-manage-users.php">
                    <i class="fa-solid fa-users"></i>
                    Manage Users
                </a>
            </li>

            <li>
                <a href="admin-manage-companies.php">
                    <i class="fa-solid fa-building"></i>
                    Manage Companies
                </a>
            </li>

            <li>
                <a href="admin-contact-messages.php">
                    <i class="fa-solid fa-envelope"></i>
                    Contact Messages
                </a>
            </li>

            <li>
                <a href="admin-manage-articles.php" class="active">
                    <i class="fa-solid fa-newspaper"></i>
                    Career Advice
                </a>
            </li>
			
			<li>
                <a href="admin-manage-plans.php">
                   <i class="fa-solid fa-credit-card"></i>
                   Manage Plans
               </a>
           </li>
		   
		    <li>
        <a href="admin-user-plans.php"><i class="fa-solid fa-user-tag"></i> User Plans</a>
    </li>
		   

            <li>
                <a href="admin-logout.php" class="logout-link">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </li>

        </ul>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main-content">


        <!-- PAGE HEADER -->

        <header class="top-header">

            <div class="header-title">

                <h1>Career Advice Management</h1>

                <p>
                    Manage and publish career advice articles for JobConnect users.
                </p>

            </div>

        </header>


        <!-- SUCCESS MESSAGE -->

        <?php if ($success_msg !== ''): ?>

            <div class="alert alert-success">

                <i class="fa-solid fa-circle-check"></i>

                <?php echo e($success_msg); ?>

            </div>

        <?php endif; ?>


        <!-- ERROR MESSAGE -->

        <?php if ($error_msg !== ''): ?>

            <div class="alert alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                <?php echo e($error_msg); ?>

            </div>

        <?php endif; ?>


        <!-- ARTICLE STATISTICS -->

        <section class="stats-grid">

            <div class="stat-card total-card">

                <i class="fa-solid fa-newspaper"></i>

                <h3>TOTAL ARTICLES</h3>

                <p><?php echo $total_articles; ?></p>

            </div>


            <div class="stat-card published-card">

                <i class="fa-solid fa-circle-check"></i>

                <h3>PUBLISHED ARTICLES</h3>

                <p><?php echo $published_articles; ?></p>

            </div>


            <div class="stat-card draft-card">

                <i class="fa-solid fa-file-pen"></i>

                <h3>DRAFT ARTICLES</h3>

                <p><?php echo $draft_articles; ?></p>

            </div>

        </section>


        <!-- ADD ARTICLE SECTION -->

        <section class="form-section">

            <h2>
                <i class="fa-solid fa-plus-circle"></i>
                Add New Career Advice Article
            </h2>


            <form action="admin-manage-articles.php" method="POST">


                <div class="form-grid">


                    <!-- ARTICLE TITLE -->

                    <div class="form-group">

                        <label for="title">Article Title *</label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            placeholder="Enter article title"
                            required
                        >

                    </div>


                    <!-- CATEGORY -->

                    <div class="form-group">

                        <label for="category">Article Category *</label>

                        <select id="category" name="category" required>

                            <option value="">Select Category</option>

                            <option value="resume-building">
                                Resume Building
                            </option>

                            <option value="interview-prep">
                                Interview Prep
                            </option>

                            <option value="career-growth">
                                Career Growth
                            </option>

                        </select>

                    </div>


                    <!-- META -->

                    <div class="form-group">

                        <label for="meta">Meta Details</label>

                        <input
                            type="text"
                            id="meta"
                            name="meta"
                            placeholder="5 min read | November 2026"
                        >

                    </div>


                    <!-- IMAGE -->

                    <div class="form-group">

                        <label for="image_url">Article Image URL</label>

                        <input
                            type="text"
                            id="image_url"
                            name="image_url"
                            placeholder="images/article.jpg"
                        >

                    </div>


                    <!-- STATUS -->

                    <div class="form-group full-width">

                        <label for="status">Article Status</label>

                        <select id="status" name="status">

                            <option value="published">
                                Publish Article
                            </option>

                            <option value="draft">
                                Save as Draft
                            </option>

                        </select>

                    </div>


                    <!-- ARTICLE CONTENT -->

                    <div class="form-group full-width">

                        <label for="content">Article Content *</label>

                        <textarea
                            id="content"
                            name="content"
                            rows="8"
                            placeholder="Write your career advice article here..."
                            required
                        ></textarea>

                    </div>


                </div>


                <!-- SUBMIT BUTTON -->

                <button
                    type="submit"
                    name="add_article"
                    class="btn-submit"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add Article

                </button>


            </form>

        </section>


        <!-- ALL ARTICLES LIST -->

        <section class="table-section">


            <h2>

                <i class="fa-solid fa-list"></i>

                All Career Advice Articles

                (<?php echo count($articles_list); ?>)

            </h2>


            <div class="table-wrapper">


                <table class="data-table">


                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Article Title</th>

                            <th>Category</th>

                            <th>Meta Details</th>

                            <th>Status</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php if (!empty($articles_list)): ?>


                            <?php foreach ($articles_list as $article): ?>


                                <tr>


                                    <td>
                                        <?php echo (int)$article['id']; ?>
                                    </td>


                                    <td>
                                        <?php echo e($article['title']); ?>
                                    </td>


                                    <td>

                                        <?php

                                        $categoryNames = [
                                            'resume-building' => 'Resume Building',
                                            'interview-prep' => 'Interview Prep',
                                            'career-growth' => 'Career Growth'
                                        ];

                                        $cat = $article['category'] ?? '';

                                        echo e($categoryNames[$cat] ?? $cat);

                                        ?>

                                    </td>


                                    <td>
                                        <?php echo e($article['meta'] ?? 'N/A'); ?>
                                    </td>


                                    <td>

                                        <span class="badge <?php
                                            echo ($article['status'] ?? '') === 'published'
                                            ? 'published'
                                            : 'draft';
                                        ?>">

                                            <?php
                                            echo e(ucfirst($article['status'] ?? 'draft'));
                                            ?>

                                        </span>

                                    </td>


                                    <td>


                                        <a
                                            href="edit-article.php?id=<?php echo (int)$article['id']; ?>"
                                            class="btn-action edit"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                            Edit

                                        </a>


                                        <a
                                            href="delete-article.php?id=<?php echo (int)$article['id']; ?>"
                                            class="btn-action delete"
                                            onclick="return confirm('Are you sure you want to delete this article?');"
                                        >

                                            <i class="fa-solid fa-trash"></i>

                                            Delete

                                        </a>


                                    </td>


                                </tr>


                            <?php endforeach; ?>


                        <?php else: ?>


                            <tr>

                                <td colspan="6" class="no-data">

                                    No Career Advice Articles Found.

                                </td>

                            </tr>


                        <?php endif; ?>


                    </tbody>


                </table>


            </div>


        </section>


    </main>

</div>


</body>
</html>
<?php
/*
 * COMPANY (Employer) accounts must only use the Employer Panel.
 * If a company account opens any normal website page (home, jobs, companies, career advice ...)
 * it is sent straight back to the Employer Dashboard.
 * Job seekers and the main Admin are NOT affected.
 */
if (PHP_SAPI !== 'cli') {
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    $isCompanyUser = !empty($_SESSION['user_logged_in'])
        && ($_SESSION['user_role'] ?? '') === 'employer'
        && empty($_SESSION['admin_logged_in']);

    if ($isCompanyUser) {
        $page = strtolower(basename((string)($_SERVER['SCRIPT_NAME'] ?? '')));
        $allowed = (strpos($page, 'admin-emp-') === 0)           // Employer Panel pages
                || $page === 'admin-hire-employees.php'
                || $page === 'logout.php'
                || $page === 'mail-helper.php';
        if (!$allowed && !headers_sent()) {
            header('Location: admin-emp-dashboard.php');
            exit();
        }
    }
}

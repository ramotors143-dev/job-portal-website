<?php
/*
 * Admin check for admin-manage-plans.php.
 *
 * IMPORTANT: this must match how YOUR admin-login.php remembers a logged-in admin.
 * Open admin-login.php, find the line like  $_SESSION['admin_logged_in'] = true;
 * and make sure that same name is in the list below.
 *
 * If none of the names match, nobody can open the page (it stays locked, which is safe).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$ADMIN_SESSION_KEYS = ['admin_logged_in', 'admin_loggedin', 'admin_id', 'admin', 'is_admin', 'admin_name', 'admin_email', 'admin_username'];

$isAdmin = false;
foreach ($ADMIN_SESSION_KEYS as $k) {
    if (!empty($_SESSION[$k])) {
        $isAdmin = true;
        break;
    }
}
if (!$isAdmin && (($_SESSION['user_role'] ?? '') === 'admin')) {
    $isAdmin = true;
}

if (!$isAdmin) {
    header('Location: admin-login.php');
    exit();
}

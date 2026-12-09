<?php
/**
 * JobConnect database and session configuration.
 * XAMPP defaults: MySQL user=root, blank password, database=jobconnect_db.
 * You can override these values with environment variables if needed.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!extension_loaded('mysqli')) {
    http_response_code(500);
    exit('PHP MySQLi extension is not enabled. In XAMPP, open php.ini, enable extension=mysqli, then restart Apache.');
}

mysqli_report(MYSQLI_REPORT_OFF);

define('DB_SERVER', getenv('JOBCONNECT_DB_HOST') ?: '127.0.0.1');
define('DB_USERNAME', getenv('JOBCONNECT_DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('JOBCONNECT_DB_PASSWORD') ?: '');
define('DB_NAME', getenv('JOBCONNECT_DB_NAME') ?: 'jobconnect_db');
define('DB_PORT', (int)(getenv('JOBCONNECT_DB_PORT') ?: 3306));

$conn = @new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME, DB_PORT);

if ($conn->connect_errno) {
    error_log('JobConnect MySQL connection error: ' . $conn->connect_error);
    http_response_code(500);
    exit(
        '<h2>JobConnect database connection failed</h2>' .
        '<p>Make sure MySQL is running in XAMPP and import <strong>database.sql</strong> in phpMyAdmin.</p>' .
        '<p>Default XAMPP settings: host 127.0.0.1, user root, blank password, database jobconnect_db.</p>'
    );
}

if (!$conn->set_charset('utf8mb4')) {
    error_log('JobConnect could not set utf8mb4: ' . $conn->error);
}

// Older pages use $conn; article pages also support $db.
$db = $conn;
require_once __DIR__ . '/employer-guard.php';
?>

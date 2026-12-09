<?php
/*
 * Shared helpers for application status (Pending / Shortlisted / Selected / Rejected).
 * Used by admin-applications.php and my-applications.php.
 * The needed columns are added to the `applications` table automatically.
 */

if (!function_exists('appStatuses')) {

    function appStatuses(): array
    {
        return ['Pending', 'Shortlisted', 'Selected', 'Hired', 'Rejected'];
    }

    function appStatusClass(string $s): string
    {
        return 'st-' . strtolower($s);
    }

    function ensureApplicationStatusColumns(mysqli $conn): void
    {
        $have = [];
        $r = $conn->query("SHOW COLUMNS FROM applications");
        while ($row = $r->fetch_assoc()) {
            $have[$row['Field']] = true;
        }
        if (!isset($have['status'])) {
            $conn->query("ALTER TABLE applications ADD COLUMN status VARCHAR(20) NOT NULL DEFAULT 'Pending'");
        }
        if (!isset($have['notified_status'])) {
            $conn->query("ALTER TABLE applications ADD COLUMN notified_status VARCHAR(20) NULL");
        }
        if (!isset($have['status_updated_at'])) {
            $conn->query("ALTER TABLE applications ADD COLUMN status_updated_at DATETIME NULL");
        }
    }

    /* Returns true when the status was saved */
    function setApplicationStatus(mysqli $conn, int $appId, string $status): bool
    {
        if ($appId <= 0 || !in_array($status, appStatuses(), true)) {
            return false;
        }
        $st = $conn->prepare('UPDATE applications SET status = ?, status_updated_at = NOW() WHERE id = ?');
        $st->bind_param('si', $status, $appId);
        $st->execute();
        return $st->affected_rows >= 0;
    }


    /* Small CSS for the coloured badges (same on admin and user pages) */
    function appStatusCss(): string
    {
        return '<style>
            .st-badge{display:inline-block;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:700}
            .st-pending{background:rgba(245,158,11,.2);color:#fcd34d}
            .st-shortlisted{background:rgba(59,130,246,.25);color:#93c5fd}
            .st-selected{background:rgba(34,197,94,.2);color:#86efac}
            .st-hired{background:rgba(168,85,247,.25);color:#d8b4fe}
            .st-rejected{background:rgba(239,68,68,.2);color:#fca5a5}
            .st-form{display:flex;gap:6px;align-items:center;flex-wrap:wrap}
            .table-container{overflow-x:auto}
            .table-container table{font-size:13px;width:100%}
            .table-container th,.table-container td{padding:10px 8px !important;word-break:break-word}
            .table-container th{font-size:11px}
            .st-form select{max-width:120px}
            .st-form select{background:#0a1429;color:#fff;border:1px solid rgba(96,165,250,.5);border-radius:6px;padding:6px 8px;font-size:13px}
            .st-form button{background:#1e90ff;color:#fff;border:none;border-radius:6px;padding:7px 12px;font-size:12px;font-weight:700;cursor:pointer}
            .st-flash.bad{background:rgba(245,158,11,.15);border-color:rgba(245,158,11,.5);color:#fcd34d}
            .st-flash{padding:12px 16px;border-radius:10px;margin-bottom:16px;font-size:14px;background:rgba(34,197,94,.15);border:1px solid rgba(34,197,94,.5);color:#86efac}
        </style>';
    }
}

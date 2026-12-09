<?php
/*
 * ONE sidebar for the whole Admin area, with 2 panels:
 *   1) ADMIN PANEL     - Admin manages the whole website
 *   2) EMPLOYER PANEL  - jobs, applicants and hiring of one company
 *
 * Use it in any admin page instead of the old <div class="sidebar"> ... </div>:
 *     <?php include 'admin-sidebar.php'; adminSidebar('jobs'); ?>
 */
if (!function_exists('adminSidebar')) {
    function adminSidebar(string $active = '', string $mode = 'admin'): void
    {
        $adminPanel = [
            'dashboard'    => ['admin-dashboard.php', 'fa-chart-pie', 'Dashboard'],
            'applications' => ['admin-applications.php', 'fa-file-invoice', 'Manage Applications'],
            'jobs'         => ['admin-manage-jobs.php', 'fa-briefcase', 'Manage Jobs'],
            'users'        => ['admin-manage-users.php', 'fa-users', 'Manage Users'],
            'companies'    => ['admin-manage-companies.php', 'fa-building', 'Manage Companies'],
            'messages'     => ['admin-contact-messages.php', 'fa-envelope', 'Contact Messages'],
            'articles'     => ['admin-manage-articles.php', 'fa-newspaper', 'Career Advice'],
            'plans'        => ['admin-manage-plans.php', 'fa-credit-card', 'Manage Plans'],
        ];
        $employerPanel = [
            'emp-dashboard'  => ['admin-emp-dashboard.php', 'fa-gauge-high', 'Employer Dashboard'],
            'emp-post'       => ['admin-emp-post-job.php', 'fa-square-plus', 'Post a Job'],
            'emp-jobs'       => ['admin-emp-jobs.php', 'fa-list-check', 'Manage My Jobs'],
            'emp-applicants' => ['admin-emp-applicants.php', 'fa-user-group', 'Manage Applicants'],
            'emp-hire'       => ['admin-hire-employees.php', 'fa-user-check', 'Hire Employees'],
            'emp-company'    => ['admin-emp-company.php', 'fa-id-card', 'Company Profile'],
        ];
        if ($mode !== 'admin') {
        }
        ?>
    <style>
        .side-title { font-size: 20px; font-weight: 800; letter-spacing: 1.5px; color: #7dd3fc; padding: 16px 16px 10px; text-transform: uppercase; }
        .side-title.second { margin-top: 10px; border-top: 1px solid rgba(147,197,253,.25); }
    </style>
    <div class="sidebar">
        <?php if ($mode === 'admin'): ?>
        <h2>JobConnect Admin</h2>
        <?php endif; ?>

        <?php if ($mode === 'admin'): ?>
        <div class="side-title">Admin Panel</div>
        <ul>
            <?php foreach ($adminPanel as $key => $m): ?>
                <li><a href="<?php echo $m[0]; ?>" class="<?php echo $key === $active ? 'active' : ''; ?>"><i class="fa-solid <?php echo $m[1]; ?>"></i> <?php echo $m[2]; ?></a></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <div class="side-title<?php echo $mode === 'admin' ? ' second' : ''; ?>">Employer Panel</div>
        <ul>
            <?php foreach ($employerPanel as $key => $m): ?>
                <li><a href="<?php echo $m[0]; ?>" class="<?php echo $key === $active ? 'active' : ''; ?>"><i class="fa-solid <?php echo $m[1]; ?>"></i> <?php echo $m[2]; ?></a></li>
            <?php endforeach; ?>
            <li><a href="<?php echo $mode === 'admin' ? 'admin-logout.php' : 'logout.php'; ?>" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </div>
<?php
    }
}

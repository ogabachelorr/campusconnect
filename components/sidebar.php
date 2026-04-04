<?php
$role = $_SESSION['role'] ?? 'student';
$current_page = basename($_SERVER['PHP_SELF']);

// Unread notification count for sidebar badge
$sidebar_unread = 0;
if (isset($_SESSION['user_id']) && isset($pdo)) {
    $sq = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $sq->execute([$_SESSION['user_id']]);
    $sidebar_unread = (int) $sq->fetchColumn();
}

function sidebarLink($href, $icon, $label, $current, $target, $badge = 0) {
    $active = ($current === $target) ? 'active' : '';
    $badgeHtml = $badge > 0
        ? '<span style="margin-left:auto;background:#ef4444;color:#fff;font-size:11px;font-weight:700;padding:2px 7px;border-radius:10px;min-width:20px;text-align:center;">' . ($badge > 99 ? '99+' : $badge) . '</span>'
        : '';
    return "<a href=\"$href\" class=\"sidebar-link $active\"><i class=\"fas $icon\"></i> <span>$label</span>$badgeHtml</a>";
}
?>

<!-- Hamburger Button -->
<button id="mobile-hamburger" class="hamburger-btn" aria-label="Toggle sidebar" aria-expanded="false"
    style="display:none; position:fixed; top:18px; left:18px; z-index:200; width:44px; height:44px;
           background:rgba(15,23,42,0.9); border:1px solid rgba(255,255,255,0.15); border-radius:12px;
           color:white; font-size:18px; cursor:pointer; align-items:center; justify-content:center;
           backdrop-filter:blur(10px); box-shadow:0 4px 15px rgba(0,0,0,0.3); transition:all 0.3s;">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar-overlay"></div>

<aside id="main-sidebar" class="sidebar fade-in">

    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="../dashboard/<?= $role ?>.php" style="text-decoration:none;">
            <h2>
                <i class="fas fa-university"></i>
                <span>CampusConnect</span>
            </h2>
        </a>
    </div>

    <nav class="sidebar-nav">

        <!-- ── MAIN ── -->
        <div class="sidebar-section-label">Main</div>
        <?= sidebarLink("../dashboard/{$role}.php", "fa-home", "Dashboard", $current_page, "{$role}.php") ?>

        <?php if ($role === 'admin'): ?>

            <!-- ── MANAGEMENT ── -->
            <div class="sidebar-section-label">Management</div>
            <?= sidebarLink("../admin/departments.php", "fa-building",    "Departments", $current_page, "departments.php") ?>
            <?= sidebarLink("../admin/courses.php",     "fa-book",        "Courses",     $current_page, "courses.php") ?>
            <?= sidebarLink("../admin/users.php",       "fa-users",       "Users",       $current_page, "users.php") ?>

            <!-- ── NOTICES ── -->
            <div class="sidebar-section-label">Notices</div>
            <?= sidebarLink("../notices/create.php", "fa-plus-circle", "Create Notice", $current_page, "create.php") ?>
            <?= sidebarLink("../notices/view.php",   "fa-bullhorn",    "View Notices",  $current_page, "view.php") ?>

        <?php elseif ($role === 'lecturer'): ?>

            <!-- ── NOTICES ── -->
            <div class="sidebar-section-label">Notices</div>
            <?= sidebarLink("../notices/create_ai.php", "fa-robot",      "AI Notice Creator", $current_page, "create_ai.php") ?>
            <?= sidebarLink("../notices/create.php",    "fa-plus-circle","Post Notice",        $current_page, "create.php") ?>
            <?= sidebarLink("../notices/view.php",      "fa-eye",        "View Notices",       $current_page, "view.php") ?>

            <!-- ── ALERTS ── -->
            <div class="sidebar-section-label">Alerts</div>
            <?= sidebarLink("../dashboard/lecturer.php", "fa-bell", "Notifications", $current_page, "lecturer.php", $sidebar_unread) ?>

        <?php else: /* student */ ?>

            <!-- ── NOTICES ── -->
            <div class="sidebar-section-label">Notices</div>
            <?= sidebarLink("../notices/view.php", "fa-bullhorn", "Campus Notices", $current_page, "view.php") ?>

            <!-- ── ALERTS ── -->
            <div class="sidebar-section-label">Alerts</div>
            <?= sidebarLink("../dashboard/student.php", "fa-bell", "Notifications", $current_page, "student.php", $sidebar_unread) ?>

        <?php endif; ?>

    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <?= sidebarLink("../dashboard/settings.php", "fa-cog", "Settings", $current_page, "settings.php") ?>
        <a href="../campusconnect/logout.php" class="sidebar-link" style="color: var(--danger);">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>

</aside>

<style>
.sidebar-section-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.25);
    padding: 14px 20px 6px;
    margin-left: -20px;
    margin-right: -20px;
}

@media (max-width: 768px) {
    #mobile-hamburger { display: flex !important; }
}
</style>

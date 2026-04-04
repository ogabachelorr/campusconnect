<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../campusconnect/login.php");
    exit;
}

// Fetch student profile
$stmt = $pdo->prepare("SELECT full_name, avatar, department_id, course_id FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Unread notifications
$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$_SESSION['user_id']]);
$unread = (int) $stmt->fetchColumn();

// Total notices count
$stmt = $pdo->query("SELECT COUNT(*) FROM notices");
$total_notices = (int) $stmt->fetchColumn();

// Upcoming events (safe — only runs if table exists)
$upcoming_events = [];
try {
    $estmt = $pdo->prepare("
        SELECT e.event_title, e.event_date, n.title AS notice_title
        FROM notice_events e
        JOIN notices n ON e.notice_id = n.notice_id
        WHERE e.event_date >= CURDATE()
          AND (e.department_id IS NULL OR e.department_id = ?)
          AND (e.course_id    IS NULL OR e.course_id    = ?)
        ORDER BY e.event_date ASC
        LIMIT 4
    ");
    $estmt->execute([$user['department_id'], $user['course_id']]);
    $upcoming_events = $estmt->fetchAll();
} catch (Exception $e) { /* table may not exist yet */ }

$avatar_url = !empty($user['avatar']) && file_exists(__DIR__ . '/../' . $user['avatar'])
    ? '../' . htmlspecialchars($user['avatar'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['full_name'] ?? 'Student') . '&background=random&color=fff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="../js/dashboard.js" defer></script>
</head>
<body>

    <!-- Background Glow Orbs -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="app-container">

        <!-- Sidebar -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="main-content">
            <div class="dashboard fade-in" style="margin-top: 0;">

                <!-- Topbar -->
                <div class="topbar">
                    <h2><i class="fas fa-user-graduate"></i> Student Dashboard</h2>
                    <div class="user-info">

                        <!-- Profile Dropdown -->
                        <div class="profile-dropdown-wrapper" style="cursor:pointer; display:inline-flex; align-items:center; gap:8px; position:relative;">
                            <img src="<?= $avatar_url ?>" alt="Avatar" class="avatar-img"
                                 style="width:32px; height:32px; border-radius:50%; object-fit:cover; border:2px solid rgba(255,255,255,0.2);">
                            <span>
                                <?= htmlspecialchars($user['full_name'] ?? 'Student') ?>
                                <i class="fas fa-chevron-down" style="font-size:11px; margin-left:4px; color:var(--text-muted);"></i>
                            </span>
                            <div id="profileDropdown" class="profile-dropdown">
                                <div class="dropdown-header">
                                    <strong><?= htmlspecialchars($user['full_name'] ?? 'Student') ?></strong>
                                    <span>Student</span>
                                </div>
                                <hr>
                                <a href="settings.php"><i class="fas fa-cog" style="color:var(--primary);"></i> Settings</a>
                                <a href="../campusconnect/logout.php" style="color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>

                        <!-- Notification Bell -->
                        <div class="notification" style="position:relative; display:flex; align-items:center; justify-content:center;
                             width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.1); transition:all 0.3s ease; cursor:pointer;">
                            <i class="fas fa-bell" style="color:#e2e8f0; font-size:1.1rem;"></i>
                            <?php if ($unread > 0): ?>
                            <span class="badge" style="position:absolute; top:-5px; right:-5px; background:#ef4444; color:white;
                                  font-size:0.7rem; font-weight:bold; height:20px; min-width:20px; border-radius:10px;
                                  display:flex; align-items:center; justify-content:center; padding:0 5px; border:2px solid #1e293b;">
                                <?= $unread > 99 ? '99+' : $unread ?>
                            </span>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

                <!-- Stat Cards -->
                <div class="nav-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">

                    <div class="nav-card" style="padding:30px 20px; text-align:center; cursor:default;">
                        <i class="fas fa-user-check" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:22px; margin:0;">Active Student</h3>
                        <p style="font-size:14px; margin-top:8px;">Account Status</p>
                    </div>

                    <a href="../notices/view.php" style="text-decoration:none;">
                        <div class="nav-card" style="padding:30px 20px; text-align:center;">
                            <i class="fas fa-bullhorn" style="font-size:38px; margin-bottom:20px;"></i>
                            <h3 style="font-size:22px; margin:0;"><?= $total_notices ?></h3>
                            <p style="font-size:14px; margin-top:8px;">Campus Notices</p>
                        </div>
                    </a>

                    <div class="nav-card" style="padding:30px 20px; text-align:center; cursor:default;">
                        <i class="fas fa-bell" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:22px; margin:0;"><?= $unread ?></h3>
                        <p style="font-size:14px; margin-top:8px;">Unread Alerts</p>
                    </div>

                </div>

                <!-- Upcoming Events -->
                <div style="margin-top:40px;">
                    <h3 style="margin-bottom:25px; font-size:20px; color:#fff;">
                        <i class="fas fa-calendar-alt" style="color:#f59e0b; margin-right:10px;"></i>
                        Upcoming Campus Events
                    </h3>

                    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
                        <?php if (count($upcoming_events) > 0): ?>
                            <?php foreach ($upcoming_events as $event):
                                $dateObj = new DateTime($event['event_date']);
                            ?>
                            <div class="nav-card" style="padding:20px; display:flex; align-items:center; gap:20px; cursor:pointer;"
                                 onclick="window.location='../notices/view.php'">
                                <div style="background:linear-gradient(135deg,#f59e0b,#d97706); color:white; border-radius:12px;
                                            min-width:60px; height:60px; display:flex; flex-direction:column;
                                            justify-content:center; align-items:center; box-shadow:0 4px 15px rgba(245,158,11,0.3); flex-shrink:0;">
                                    <span style="font-size:11px; text-transform:uppercase; font-weight:700;"><?= $dateObj->format('M') ?></span>
                                    <span style="font-size:22px; font-weight:800; line-height:1;"><?= $dateObj->format('d') ?></span>
                                </div>
                                <div>
                                    <h4 style="margin:0; font-size:15px; color:#fff; font-weight:600;"><?= htmlspecialchars($event['event_title']) ?></h4>
                                    <p style="margin:5px 0 0; font-size:12px; color:var(--text-muted);">
                                        <i class="fas fa-link" style="color:var(--primary);"></i>
                                        <?= htmlspecialchars($event['notice_title']) ?>
                                    </p>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="background:rgba(15,23,42,0.4); border:1px dashed rgba(255,255,255,0.1);
                                        padding:30px; border-radius:16px; text-align:center; grid-column:1/-1;">
                                <i class="fas fa-calendar-times" style="font-size:32px; color:var(--text-muted); margin-bottom:12px; display:block;"></i>
                                <span style="color:var(--text-muted); font-size:14px;">No upcoming events right now. Check back when new notices are posted.</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <?php include __DIR__ . '/../components/ai_chat.php'; ?>

</body>
</html>

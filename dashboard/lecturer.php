<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'lecturer') {
    header("Location: ../campusconnect/login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT full_name, avatar FROM users WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$_SESSION['user_id']]);
$unread = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM notices WHERE posted_by = ?");
$stmt->execute([$_SESSION['user_id']]);
$my_notices = (int) $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(DISTINCT nt.user_id)
    FROM notifications nt
    JOIN notices n ON nt.notice_id = n.notice_id
    WHERE n.posted_by = ?
");
$stmt->execute([$_SESSION['user_id']]);
$students_reached = (int) $stmt->fetchColumn();

$avatar_url = !empty($user['avatar']) && file_exists(__DIR__ . '/../' . $user['avatar'])
    ? '../' . htmlspecialchars($user['avatar'])
    : 'https://ui-avatars.com/api/?name=' . urlencode($user['full_name'] ?? 'Lecturer') . '&background=random&color=fff';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="../js/dashboard.js" defer></script>
</head>
<body>

    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="app-container">

        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <main class="main-content">
            <div class="dashboard fade-in" style="margin-top: 0;">

                <!-- Topbar -->
                <div class="topbar">
                    <h2><i class="fas fa-chalkboard-teacher"></i> Lecturer Dashboard</h2>
                    <div class="user-info">

                        <div class="profile-dropdown-wrapper" onclick="toggleProfileDropdown(event)"
                             style="cursor:pointer; display:inline-flex; align-items:center; gap:8px; position:relative;">
                            <img src="<?= $avatar_url ?>" alt="Avatar" class="avatar-img"
                                 style="width:32px; height:32px; border-radius:50%; object-fit:cover; border:2px solid rgba(255,255,255,0.2);">
                            <span>
                                <?= htmlspecialchars($user['full_name'] ?? 'Lecturer') ?>
                                <i class="fas fa-chevron-down" style="font-size:11px; margin-left:4px; color:var(--text-muted);"></i>
                            </span>
                            <div id="profileDropdown" class="profile-dropdown">
                                <div class="dropdown-header">
                                    <strong><?= htmlspecialchars($user['full_name'] ?? 'Lecturer') ?></strong>
                                    <span>Lecturer</span>
                                </div>
                                <hr>
                                <a href="settings.php"><i class="fas fa-cog" style="color:var(--primary);"></i> Settings</a>
                                <a href="../campusconnect/logout.php" style="color:#ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>

                        <div class="notification" style="position:relative; display:flex; align-items:center; justify-content:center;
                             width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.1); transition:all 0.3s ease;">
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

                    <div class="nav-card" style="padding:30px 20px; text-align:center;">
                        <i class="fas fa-chalkboard-teacher" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:24px; margin:0;">Active Lecturer</h3>
                        <p style="font-size:14px; margin-top:8px;">Account Status</p>
                    </div>

                    <div class="nav-card" style="padding:30px 20px; text-align:center; cursor:pointer;"
                         onclick="window.location='../notices/view.php'">
                        <i class="fas fa-bullhorn" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:24px; margin:0;"><?= $my_notices ?></h3>
                        <p style="font-size:14px; margin-top:8px;">Notices Posted</p>
                    </div>

                    <div class="nav-card" style="padding:30px 20px; text-align:center;">
                        <i class="fas fa-users" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:24px; margin:0;"><?= $students_reached ?></h3>
                        <p style="font-size:14px; margin-top:8px;">Students Reached</p>
                    </div>

                </div>

                <!-- Quick Actions -->
                <div class="nav-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); margin-top:10px;">

                    <div class="nav-card" style="padding:30px 20px; text-align:center; cursor:pointer; border:1px solid rgba(139,92,246,0.35);"
                         onclick="window.location='../notices/create_ai.php'">
                        <i class="fas fa-robot" style="font-size:38px; margin-bottom:20px; -webkit-text-fill-color:#8b5cf6;"></i>
                        <h3 style="font-size:24px; margin:0;">AI Creator</h3>
                        <p style="font-size:14px; margin-top:8px;">Draft notices with AI</p>
                    </div>

                    <div class="nav-card" style="padding:30px 20px; text-align:center; cursor:pointer;"
                         onclick="window.location='../notices/create.php'">
                        <i class="fas fa-plus-circle" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:24px; margin:0;">Post Notice</h3>
                        <p style="font-size:14px; margin-top:8px;">Create and publish</p>
                    </div>

                    <div class="nav-card" style="padding:30px 20px; text-align:center; cursor:pointer;"
                         onclick="window.location='../notices/view.php'">
                        <i class="fas fa-eye" style="font-size:38px; margin-bottom:20px;"></i>
                        <h3 style="font-size:24px; margin:0;">View Notices</h3>
                        <p style="font-size:14px; margin-top:8px;">Browse all notices</p>
                    </div>

                </div>

            </div>
        </main>
    </div>

</body>
</html>

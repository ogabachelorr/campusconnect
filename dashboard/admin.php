<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../campusconnect/login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$_SESSION['user_id']]);
$count = $stmt->fetchColumn();

// Fetch Admin Profile
$ustmt = $pdo->prepare("SELECT full_name, avatar FROM users WHERE user_id = ?");
$ustmt->execute([$_SESSION['user_id']]);
$user = $ustmt->fetch();

?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <!-- Background Glow Orbs -->
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="app-container">
        <!-- Sidebar Navigation -->
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <!-- Main Workspace -->
        <main class="main-content">
            <div class="dashboard fade-in" style="margin-top: 0;">
                <div class="topbar">
                    <h2><i class="fas fa-user-shield"></i> Admin Overview</h2>
                    <div class="user-info">
                        <?php 
                            $avatar_url = !empty($user['avatar']) && file_exists(__DIR__ . '/../' . $user['avatar']) 
                                ? '../' . htmlspecialchars($user['avatar']) 
                                : 'https://ui-avatars.com/api/?name=' . urlencode($user['full_name'] ?? 'Admin') . '&background=random&color=fff';
                        ?>
                        <div class="profile-dropdown-wrapper" onclick="toggleProfileDropdown(event)" style="cursor: pointer; display: inline-flex; align-items: center; gap: 8px; position: relative;">
                            <img src="<?= $avatar_url ?>" alt="Avatar" class="avatar-img" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,0.2);">
                            <span><?= htmlspecialchars($user['full_name'] ?? 'Admin') ?> <i class="fas fa-chevron-down" style="font-size: 11px; margin-left: 4px; color: var(--text-muted);"></i></span>
                            
                            <!-- Dropdown Menu -->
                            <div id="profileDropdown" class="profile-dropdown">
                                <div class="dropdown-header">
                                    <strong><?= htmlspecialchars($user['full_name'] ?? 'Admin') ?></strong>
                                    <span>Administrator</span>
                                </div>
                                <hr>
                                <a href="settings.php"><i class="fas fa-cog" style="color: var(--primary);"></i> Settings</a>
                                <a href="../campusconnect/logout.php" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>
                        
                        <!-- Notification Bell -->
                        <div class="notification" style="position: relative; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); transition: all 0.3s ease;">
                            <i class="fas fa-bell" style="color: #e2e8f0; font-size: 1.1rem;"></i>
                            <?php if($count > 0): ?>
                            <span class="badge" style="position: absolute; top: -5px; right: -5px; background: #ef4444; color: white; font-size: 0.7rem; font-weight: bold; height: 20px; min-width: 20px; border-radius: 10px; display: flex; align-items: center; justify-content: center; padding: 0 5px; border: 2px solid #1e293b;"><?php echo $count > 99 ? '99+' : $count; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Metrics replacement for old nav buttons -->
                <div class="nav-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                    <div class="nav-card" style="padding: 30px 20px; text-align: center;">
                        <i class="fas fa-users" style="font-size: 38px; margin-bottom: 20px;"></i>
                        <h3 style="font-size: 24px; margin: 0;">Total Users</h3>
                        <p style="font-size: 14px; margin-top: 8px;">Active Accounts</p>
                    </div>
                    
                    <div class="nav-card" style="padding: 30px 20px; text-align: center;">
                        <i class="fas fa-building" style="font-size: 38px; margin-bottom: 20px;"></i>
                        <h3 style="font-size: 24px; margin: 0;">Departments</h3>
                        <p style="font-size: 14px; margin-top: 8px;">System Faculties</p>
                    </div>
                    
                    <div class="nav-card" style="padding: 30px 20px; text-align: center;">
                        <i class="fas fa-bullhorn" style="font-size: 38px; margin-bottom: 20px;"></i>
                        <h3 style="font-size: 24px; margin: 0;">Notices</h3>
                        <p style="font-size: 14px; margin-top: 8px;">Campus Updates</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

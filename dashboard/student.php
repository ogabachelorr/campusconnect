<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../campusconnect/login.php");
    exit;
}

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$_SESSION['user_id']]);
$count = $stmt->fetchColumn();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="dashboard fade-in">
        <div class="topbar">
            <h2><i class="fas fa-user-graduate"></i> Student Dashboard</h2>
            <div class="user-info">
                <div class="notification">
                    <i class="fa fa-bell"></i>
                    <?php if($count > 0): ?>
                    <span class="badge"><?php echo $count; ?></span>
                    <?php endif; ?>
                </div>
                <span>User ID: <?php echo $_SESSION['user_id']; ?></span>
                <a href="../campusconnect/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="nav-cards">
            <a href="../notices/view.php" class="nav-card">
                <i class="fas fa-bullhorn"></i>
                <h3>View Notices</h3>
                <p>Check all campus announcements and updates</p>
            </a>
            
            <a href="../test_notifications.php" class="nav-card">
                <i class="fas fa-bell"></i>
                <h3>Notifications</h3>
                <p>View your unread notifications</p>
            </a>
        </div>

        <section style="background: white; padding: 30px; border-radius: 12px; box-shadow: var(--shadow);">
            <h3 style="color: var(--primary); margin-bottom: 15px;"><i class="fas fa-info-circle"></i> Welcome</h3>
            <p style="color: #6b7280; line-height: 1.6;">Stay updated with campus announcements, events, and important notices from your lecturers.</p>
        </section>
    </div>
</body>
</html>

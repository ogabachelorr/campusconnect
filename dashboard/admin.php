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

?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="dashboard fade-in">
        <div class="topbar">
            <h2><i class="fas fa-user-shield"></i> Admin Dashboard</h2>
            <div class="user-info">
                <div class="notification">
                    <i class="fa fa-bell"></i>
                    <?php if($count > 0): ?>
                    <span class="badge"><?php echo $count; ?></span>
                    <?php endif; ?>
                </div>
                <span>Admin</span>
                <a href="../campusconnect/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="nav-cards">
            <a href="departments.php" class="nav-card">
                <i class="fas fa-building"></i>
                <h3>Departments</h3>
                <p>Manage system departments</p>
            </a>
            
            <a href="courses.php" class="nav-card">
                <i class="fas fa-book"></i>
                <h3>Courses</h3>
                <p>Manage courses</p>
            </a>
            
            <a href="users.php" class="nav-card">
                <i class="fas fa-users"></i>
                <h3>Users</h3>
                <p>Manage student and lecturer accounts</p>
            </a>
            
            <a href="../notices/create.php" class="nav-card">
                <i class="fas fa-plus-circle"></i>
                <h3>Create Notice</h3>
                <p>Post system-wide notice</p>
            </a>
            
            <a href="../notices/view.php" class="nav-card">
                <i class="fas fa-bullhorn"></i>
                <h3>View Notices</h3>
                <p>View all system notices</p>
            </a>
        </div>
    </div>
</body>
</html>

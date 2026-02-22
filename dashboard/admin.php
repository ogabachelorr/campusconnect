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
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <h2>Admin Dashboard</h2>
    <p>Logged in as: <?php echo $_SESSION['user_id']; ?> | <a href="../campusconnect/logout.php">Logout</a></p>

<ul>
    <li><a href="departments.php">Manage Departments</a></li>
    <li><a href="courses.php">Manage Courses</a></li>
    <li><a href="users.php">Manage Users</a></li>
</ul>
    <div class="notification">
        <i class="fa fa-bell"></i>
        <span class="badge"><?php echo $count; ?></span>
    </div>

<h2>Administrator Dashboard</h2>

<nav>
    <a href="../notices/create.html">Create Notice</a>
    <a href="../notices/view.html">View Notices</a>
    <a href="#">Manage Users</a>
</nav>

<section>
    <p>Welcome, Administrator. You have full system control.</p>
</section>

</body>
</html>

<?php
require_once __DIR__ . "/config/db.php";
session_start();

// Get all users
$users = $pdo->query("SELECT user_id, full_name, role FROM users")->fetchAll();

// Create test notifications if none exist
$count = $pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn();

if ($count == 0 && count($users) > 0) {
    foreach ($users as $user) {
        $pdo->prepare("INSERT INTO notifications (user_id, notice_id, is_read) VALUES (?, 1, 0)")
            ->execute([$user['user_id']]);
        $pdo->prepare("INSERT INTO notifications (user_id, notice_id, is_read) VALUES (?, 2, 0)")
            ->execute([$user['user_id']]);
    }
    echo "<p style='color:green'>✅ Created test notifications for all users</p>";
}

echo "<h2>🔔 Notification Testing</h2>";

// Show current user's notifications
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $myNotifs = $stmt->fetchAll();
    
    $unread = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $unread->execute([$_SESSION['user_id']]);
    $unreadCount = $unread->fetchColumn();
    
    echo "<h3>Your Notifications (User ID: {$_SESSION['user_id']})</h3>";
    echo "<p><strong>Unread: $unreadCount</strong></p>";
    
    if (count($myNotifs) > 0) {
        echo "<table border='1' style='width:100%'>";
        echo "<tr><th>ID</th><th>Notice ID</th><th>Status</th><th>Created</th><th>Action</th></tr>";
        foreach ($myNotifs as $n) {
            $status = $n['is_read'] ? '✅ Read' : '🔴 Unread';
            echo "<tr>";
            echo "<td>{$n['notification_id']}</td>";
            echo "<td>{$n['notice_id']}</td>";
            echo "<td>$status</td>";
            echo "<td>{$n['created_at']}</td>";
            echo "<td><a href='notification/mark_read.php?id={$n['notification_id']}'>Mark Read</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No notifications</p>";
    }
} else {
    echo "<p style='color:red'>Not logged in. <a href='campusconnect/login.php'>Login</a></p>";
}

echo "<hr>";
echo "<h3>All Notifications (All Users)</h3>";
$all = $pdo->query("SELECT n.*, u.full_name FROM notifications n JOIN users u ON n.user_id = u.user_id ORDER BY n.created_at DESC LIMIT 10")->fetchAll();

echo "<table border='1' style='width:100%'>";
echo "<tr><th>ID</th><th>User</th><th>Notice ID</th><th>Status</th><th>Created</th></tr>";
foreach ($all as $n) {
    $status = $n['is_read'] ? 'Read' : 'Unread';
    echo "<tr>";
    echo "<td>{$n['notification_id']}</td>";
    echo "<td>{$n['full_name']}</td>";
    echo "<td>{$n['notice_id']}</td>";
    echo "<td>$status</td>";
    echo "<td>{$n['created_at']}</td>";
    echo "</tr>";
}
echo "</table>";

echo "<hr>";
echo "<p><a href='dashboard/student.php'>Student Dashboard</a> | ";
echo "<a href='dashboard/lecturer.php'>Lecturer Dashboard</a> | ";
echo "<a href='dashboard/admin.php'>Admin Dashboard</a></p>";
?>

<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit;
}

$user_id = $_SESSION['user_id'];

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$countStmt->execute([$user_id]);
$unread = $countStmt->fetchColumn();

$listStmt = $pdo->prepare("
    SELECT n.notification_id, n.notice_id, n.is_read, n.created_at,
           COALESCE(no.title, 'New Notice') AS title,
           COALESCE(no.category, 'General') AS category
    FROM notifications n
    LEFT JOIN notices no ON n.notice_id = no.notice_id
    WHERE n.user_id = ?
    ORDER BY n.created_at DESC
    LIMIT 15
");
$listStmt->execute([$user_id]);
$notifications = $listStmt->fetchAll();

header('Content-Type: application/json');
echo json_encode([
    'unread' => $unread,
    'notifications' => $notifications
]);
?>

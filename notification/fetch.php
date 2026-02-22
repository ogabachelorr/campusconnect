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
    SELECT notification_id, notice_id, is_read, created_at
    FROM notifications
    WHERE user_id = ?
    ORDER BY created_at DESC
    LIMIT 10
");
$listStmt->execute([$user_id]);
$notifications = $listStmt->fetchAll();

header('Content-Type: application/json');
echo json_encode([
    'unread' => $unread,
    'notifications' => $notifications
]);
?>

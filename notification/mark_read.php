<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false]);
    exit;
}

header('Content-Type: application/json');
$user_id = $_SESSION['user_id'];

// Mark all as read
if (isset($_GET['all'])) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $stmt->execute([$user_id]);
    echo json_encode(['success' => true]);
    exit;
}

// Mark single as read
$notif_id = $_GET['id'] ?? 0;
if ($notif_id) {
    $stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?");
    $stmt->execute([$notif_id, $user_id]);
}

echo json_encode(['success' => true]);

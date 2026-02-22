<?php
session_start();
require_once __DIR__ . "/../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../campusconnect/login.php");
    exit;
}

$notif_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ? AND user_id = ?");
$stmt->execute([$notif_id, $_SESSION['user_id']]);

header("Location: ../test_notifications.php");
exit;
?>

<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Search and filter
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 5;
$offset = ($page - 1) * $perPage;

// Build query
$sql = "SELECT no.*, u.full_name FROM notices no JOIN users u ON no.posted_by = u.user_id WHERE 1=1";
$params = [];

if ($search) {
    $sql .= " AND (no.title LIKE ? OR no.content LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $sql .= " AND no.category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY no.created_at DESC LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$notices = $stmt->fetchAll();

// Total count
$countSql = "SELECT COUNT(*) FROM notices no WHERE 1=1";
$countParams = [];
if ($search) {
    $countSql .= " AND (no.title LIKE ? OR no.content LIKE ?)";
    $countParams[] = "%$search%";
    $countParams[] = "%$search%";
}
if ($category) {
    $countSql .= " AND no.category = ?";
    $countParams[] = $category;
}
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($countParams);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

// Unread count
$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
$stmt->execute([$user_id]);
$unreadCount = (int) $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Notices</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard fade-in">
    <div class="topbar">
        <h2><i class="fas fa-bullhorn"></i> Campus Notices</h2>
        <div class="user-info">
            <div class="notification" onclick="window.location.href='../test_notifications.php'">
                <i class="fas fa-bell"></i>
                <?php if ($unreadCount > 0): ?>
                <span class="badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </div>
            <a href="../campusconnect/logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: var(--shadow); margin-bottom: 20px;">
        <form method="GET" style="display: flex; gap: 10px; align-items: end;">
            <div style="flex: 1;">
                <label><i class="fas fa-search"></i> Search</label>
                <input type="text" name="search" placeholder="Search notices..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div style="width: 200px;">
                <label><i class="fas fa-filter"></i> Category</label>
                <select name="category">
                    <option value="">All Categories</option>
                    <option value="Academic" <?= $category == 'Academic' ? 'selected' : '' ?>>Academic</option>
                    <option value="Events" <?= $category == 'Events' ? 'selected' : '' ?>>Events</option>
                    <option value="Examinations" <?= $category == 'Examinations' ? 'selected' : '' ?>>Examinations</option>
                    <option value="General" <?= $category == 'General' ? 'selected' : '' ?>>General</option>
                </select>
            </div>
            <button type="submit" style="margin-bottom: 20px;"><i class="fas fa-search"></i> Search</button>
            <a href="view.php" class="btn" style="margin-bottom: 20px; background: #6b7280;"><i class="fas fa-redo"></i> Reset</a>
        </form>
    </div>

    <div class="notices-grid">
        <?php if (count($notices) > 0): ?>
            <?php foreach ($notices as $row): ?>
            <div class="notice">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                <div class="notice-meta">
                    <span class="notice-badge"><i class="fas fa-tag"></i> <?= htmlspecialchars($row['category']) ?></span>
                    <span class="notice-badge"><i class="fas fa-user"></i> <?= htmlspecialchars($row['full_name']) ?></span>
                    <span class="notice-badge"><i class="fas fa-calendar"></i> <?= htmlspecialchars($row['created_at']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="background: white; padding: 40px; text-align: center; border-radius: 12px;">
                <i class="fas fa-inbox" style="font-size: 48px; color: #ccc;"></i>
                <p style="color: #6b7280; margin-top: 15px;">No notices found</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: var(--shadow); margin-top: 20px; text-align: center;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>" 
               class="btn <?= $i == $page ? 'btn-primary' : '' ?>" 
               style="margin: 5px; <?= $i == $page ? '' : 'background: #6b7280;' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>
</body>
</html>

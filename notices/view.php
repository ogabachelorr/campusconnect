<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user profile for targeting
$stmt = $pdo->prepare("SELECT role, department_id, course_id FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$user_role   = $user['role'] ?? 'student';
$user_dept   = $user['department_id'] ?? null;
$user_course = $user['course_id'] ?? null;

// Search and filter
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$page = max(1, isset($_GET['page']) ? (int)$_GET['page'] : 1);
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

if ($user_role === 'student') {
    $sql .= " AND (no.department_id IS NULL OR no.department_id = ?)";
    $params[] = $user_dept;
    
    $sql .= " AND (no.course_id IS NULL OR no.course_id = ?)";
    $params[] = $user_course;
}

$tab = $_GET['tab'] ?? 'foryou';

if ($tab === 'foryou' && $user_role === 'student') {
    $sql .= " ORDER BY (CASE 
                WHEN no.department_id = ? AND no.course_id = ? THEN 3
                WHEN no.department_id = ? THEN 2
                ELSE 1 END) DESC, no.created_at DESC";
    $params[] = $user_dept; 
    $params[] = $user_course; 
    $params[] = $user_dept;
} else {
    $sql .= " ORDER BY no.created_at DESC";
}
$sql .= " LIMIT $perPage OFFSET $offset";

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

if ($user_role === 'student') {
    $countSql .= " AND (no.department_id IS NULL OR no.department_id = ?)";
    $countParams[] = $user_dept;
    
    $countSql .= " AND (no.course_id IS NULL OR no.course_id = ?)";
    $countParams[] = $user_course;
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Notices</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="../js/dashboard.js" defer></script>
</head>
<body>
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
    <div class="glow-orb orb-3"></div>

    <div class="app-container">
        <?php include __DIR__ . '/../components/sidebar.php'; ?>

        <main class="main-content">
            <div class="dashboard fade-in" style="margin-top: 0;">
                <div class="topbar">
                    <h2><i class="fas fa-bullhorn"></i> Campus Notices</h2>
                    <div class="user-info">
                        <div class="notification" style="position:relative; display:flex; align-items:center; justify-content:center;
                             width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.1); cursor:pointer;">
                            <i class="fas fa-bell" style="color:#e2e8f0; font-size:1.1rem;"></i>
                            <?php if ($unreadCount > 0): ?>
                            <span class="badge" style="position:absolute; top:-5px; right:-5px; background:#ef4444; color:white;
                                  font-size:0.7rem; font-weight:bold; height:20px; min-width:20px; border-radius:10px;
                                  display:flex; align-items:center; justify-content:center; padding:0 5px; border:2px solid #1e293b;">
                                <?= $unreadCount ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <a href="../dashboard/<?= $user_role ?>.php" class="btn" style="padding:8px 18px; font-size:14px;">
                            <i class="fas fa-arrow-left"></i> Dashboard
                        </a>
                    </div>
                </div>

                <!-- Tabs -->
                <div class="tabs" style="margin-bottom: 20px; display: flex; gap: 15px;">
                    <a href="?tab=foryou" class="btn" style="background: <?= ($tab == 'foryou') ? 'linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%)' : 'rgba(255,255,255,0.1)' ?>;"><i class="fas fa-magic"></i> For You ✨</a>
                    <a href="?tab=latest" class="btn" style="background: <?= ($tab == 'latest') ? 'linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%)' : 'rgba(255,255,255,0.1)' ?>;"><i class="fas fa-clock"></i> Latest</a>
                </div>

                <div class="glass-panel" style="padding: 20px; margin-bottom: 30px;">
        <form method="GET" style="display: flex; gap: 10px; align-items: end; margin: 0; box-shadow: none; background: transparent; padding: 0; border: none; max-width: none;">
            <div style="flex: 1;">
                <label><i class="fas fa-search"></i> Search</label>
                <input type="text" name="search" placeholder="Search notices..." value="<?= htmlspecialchars($search) ?>" style="margin-bottom: 0;">
            </div>
            <div style="width: 200px;">
                <label><i class="fas fa-filter"></i> Category</label>
                <select name="category" style="margin-bottom: 0;">
                    <option value="">All Categories</option>
                    <option value="Exams" <?= $category == 'Exams' ? 'selected' : '' ?>>📝 Exams</option>
                    <option value="Events" <?= $category == 'Events' ? 'selected' : '' ?>>🎉 Events</option>
                    <option value="Fees" <?= $category == 'Fees' ? 'selected' : '' ?>>💰 Fees</option>
                    <option value="Timetable" <?= $category == 'Timetable' ? 'selected' : '' ?>>📅 Timetable</option>
                    <option value="General" <?= $category == 'General' ? 'selected' : '' ?>>📢 General</option>
                </select>
            </div>
            <button type="submit"><i class="fas fa-search"></i> Search</button>
            <a href="view.php" class="btn" style="background: #6b7280;"><i class="fas fa-redo"></i> Reset</a>
        </form>
    </div>

    <div class="notices-grid">
        <?php if (count($notices) > 0): ?>
            <?php foreach ($notices as $row): ?>
            <?php
                $catColors = [
                    'Exams'     => '#ef4444',
                    'Events'    => '#8b5cf6',
                    'Fees'      => '#f59e0b',
                    'Timetable' => '#3b82f6',
                    'General'   => '#10b981'
                ];
                $catIcons = [
                    'Exams'     => 'fa-pencil-alt',
                    'Events'    => 'fa-calendar-star',
                    'Fees'      => 'fa-dollar-sign',
                    'Timetable' => 'fa-calendar-alt',
                    'General'   => 'fa-bullhorn'
                ];
                $color = $catColors[$row['category']] ?? '#6b7280';
                $icon  = $catIcons[$row['category']] ?? 'fa-tag';
                
                $relevanceBadge = '';
                if ($tab === 'foryou' && $user_role === 'student' && ($row['department_id'] == $user_dept || $row['course_id'] == $user_course)) {
                    $relevanceBadge = '<span style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 3px 8px; border-radius: 12px; font-size: 11px; margin-left: 10px; font-weight: bold; box-shadow: 0 0 10px rgba(245,158,11,0.5);"><i class="fas fa-star"></i> Top Pick</span>';
                }
            ?>
            <div class="notice" style="border-left: 4px solid <?= $color ?>; background: rgba(15,23,42,0.8); border-radius: 16px; padding: 25px; margin-bottom: 20px;">
                <h3 style="color: #ffffff; margin-bottom: 12px;"><?= htmlspecialchars($row['title']) ?> <?= $relevanceBadge ?></h3>
                <p style="color: #e2e8f0; line-height: 1.7; margin-bottom: 15px;"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
                <div class="notice-meta">
                    <span style="background: <?= $color ?>30; color: <?= $color ?>; padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">
                        <i class="fas <?= $icon ?>"></i> <?= htmlspecialchars($row['category']) ?>
                    </span>
                    <span style="background: rgba(255,255,255,0.1); color: #e2e8f0; padding: 5px 12px; border-radius: 20px; font-size: 13px;">
                        <i class="fas fa-user"></i> <?= htmlspecialchars($row['full_name']) ?>
                    </span>
                    <span style="background: rgba(255,255,255,0.1); color: #e2e8f0; padding: 5px 12px; border-radius: 20px; font-size: 13px;">
                        <i class="fas fa-calendar"></i> <?= htmlspecialchars($row['created_at']) ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="padding: 50px; text-align: center; background: rgba(15,23,42,0.8); border-radius: 16px;">
                <i class="fas fa-inbox" style="font-size: 48px; color: #94a3b8;"></i>
                <p style="color: #e2e8f0; margin-top: 15px;">No notices found</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="glass-panel" style="padding: 20px; margin-top: 30px; text-align: center;">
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
        </main>
    </div>
<?php include __DIR__ . '/../components/ai_chat.php'; ?>
</body>
</html>

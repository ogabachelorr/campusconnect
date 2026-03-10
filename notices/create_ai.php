<?php
session_start();
require "../config/db.php";
require "../config/email_config.php";
require "../config/ai_config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$aiResponse = '';
$improvedTitle = '';
$improvedContent = '';
$suggestedCategory = '';

// Handle AI Improve Request
if (isset($_POST['ai_improve'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    $result = aiImproveNotice($title, $content);
    
    if ($result['success']) {
        $improved = $result['content'];
        
        if (preg_match('/Title:\s*(.+?)\n/i', $improved, $titleMatch)) {
            $improvedTitle = trim($titleMatch[1]);
        }
        if (preg_match('/Content:\s*(.+)/is', $improved, $contentMatch)) {
            $improvedContent = trim($contentMatch[1]);
        }
        
        $aiResponse = "<div style='background: #d1fae5; padding: 15px; border-radius: 8px; margin: 15px 0;'>
            <strong>✨ AI Improved Your Notice!</strong>
        </div>";
    } else {
        $aiResponse = "<div style='background: #fef2f2; padding: 15px; border-radius: 8px; margin: 15px 0;'>
            <strong>⚠️ AI Error:</strong> " . $result['error'] . "
        </div>";
    }
}

// Handle AI Categorize Request
if (isset($_POST['ai_categorize'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    $result = aiCategorizeNotice($title, $content);
    
    if ($result['success']) {
        $suggestedCategory = trim($result['content']);
        $aiResponse = "<div style='background: #dbeafe; padding: 15px; border-radius: 8px; margin: 15px 0;'>
            <strong>🤖 AI Suggests Category:</strong> $suggestedCategory
        </div>";
    }
}

// Handle Notice Creation
if (isset($_POST['publish'])) {
    $title = trim($_POST['title']);
    $category = $_POST['category'];
    $department = $_POST['department'];
    $course = $_POST['course'];
    $content = trim($_POST['content']);
    $posted_by = $_SESSION['user_id'];

    if ($content === "" || $title === "") {
        die("Title and content cannot be empty");
    }

    $stmt = $pdo->prepare("INSERT INTO notices (title, content, category, target_department, target_course, posted_by) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $content, $category, $department, $course, $posted_by]);
    $notice_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("SELECT user_id, email FROM users WHERE role = 'student' AND (? = 'ALL' OR department = ?) AND (? = 'ALL' OR course = ?)");
    $stmt->execute([$department, $department, $course, $course]);
    $students = $stmt->fetchAll();

    $notifyStmt = $pdo->prepare("INSERT INTO notifications (user_id, notice_id, is_read) VALUES (?, ?, 0)");

    foreach ($students as $student) {
        $notifyStmt->execute([$student['user_id'], $notice_id]);
        
        $emailContent = "<p>A new notice has been posted:</p><h3>$title</h3><p>" . nl2br(htmlspecialchars($content)) . "</p><p><strong>Category:</strong> $category</p>";
        $actionUrl = "http://localhost/CAMPUSCONNECT_PROJECT/notices/view.php";
        $emailHtml = getEmailTemplate("New Notice: $title", $emailContent, $actionUrl, "View Notice");
        sendEmail($student['email'], "New Notice: $title", $emailHtml);
    }

    header("Location: view.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Notice with AI</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard fade-in">
    <div class="topbar">
        <h2><i class="fas fa-robot"></i> AI-Powered Notice Creator</h2>
        <a href="view.php" class="btn"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <?= $aiResponse ?>

    <form method="POST" style="max-width: 800px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label><i class="fas fa-heading"></i> Title</label>
                <input type="text" name="title" value="<?= htmlspecialchars($improvedTitle ?: ($_POST['title'] ?? '')) ?>" required>
            </div>
            
            <div>
                <label><i class="fas fa-tag"></i> Category</label>
                <select name="category">
                    <option value="Academic" <?= $suggestedCategory == 'Academic' ? 'selected' : '' ?>>Academic</option>
                    <option value="Events" <?= $suggestedCategory == 'Events' ? 'selected' : '' ?>>Events</option>
                    <option value="Examinations" <?= $suggestedCategory == 'Examinations' ? 'selected' : '' ?>>Examinations</option>
                    <option value="General" <?= $suggestedCategory == 'General' ? 'selected' : '' ?>>General</option>
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label><i class="fas fa-building"></i> Target Department</label>
                <select name="department">
                    <option value="ALL">All Departments</option>
                    <option value="Computer Science">Computer Science</option>
                    <option value="Business">Business</option>
                </select>
            </div>

            <div>
                <label><i class="fas fa-book"></i> Target Course</label>
                <select name="course">
                    <option value="ALL">All Courses</option>
                    <option value="BSc IT">BSc IT</option>
                    <option value="BBIT">BBIT</option>
                </select>
            </div>
        </div>

        <label><i class="fas fa-align-left"></i> Notice Content</label>
        <textarea name="content" rows="8" required><?= htmlspecialchars($improvedContent ?: ($_POST['content'] ?? '')) ?></textarea>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button type="submit" name="publish" class="btn btn-success">
                <i class="fas fa-paper-plane"></i> Publish Notice
            </button>
            
            <button type="submit" name="ai_improve" class="btn" style="background: #8b5cf6;">
                <i class="fas fa-magic"></i> AI Improve
            </button>
            
            <button type="submit" name="ai_categorize" class="btn" style="background: #06b6d4;">
                <i class="fas fa-robot"></i> AI Categorize
            </button>
        </div>
    </form>

    <div class="glass-panel" style="padding: 30px; margin-top: 40px;">
        <h3 style="margin-bottom: 15px; color: var(--dark);"><i class="fas fa-lightbulb" style="color: var(--primary);"></i> AI Features</h3>
        <ul style="color: var(--text-muted); line-height: 1.8; padding-left: 20px;">
            <li><strong>AI Improve:</strong> Enhances your notice for clarity and professionalism</li>
            <li><strong>AI Categorize:</strong> Automatically suggests the best category</li>
            <li><strong>Smart Targeting:</strong> AI can suggest relevant departments/courses</li>
        </ul>
    </div>
</div>
</body>
</html>

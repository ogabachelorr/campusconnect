<?php
session_start();
require "../config/db.php";
require "../config/email_config.php";
require "../config/ai_config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['publish'])) {

    $title      = trim($_POST['title']);
    $category   = $_POST['category'];
    $department = $_POST['department'];
    $course     = $_POST['course'];
    $content    = trim($_POST['content']);
    $posted_by  = $_SESSION['user_id'];

    if ($content === "" || $title === "") {
        die("Title and content cannot be empty");
    }

    $dept_val = ($department === 'ALL') ? null : $department;
    $course_val = ($course === 'course') ? null : $course;
    if ($course_val === 'ALL') $course_val = null;

    $stmt = $pdo->prepare("
        INSERT INTO notices (title, content, category, department_id, course_id, posted_by)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([$title, $content, $category, $dept_val, $course_val, $posted_by]);

    $notice_id = $pdo->lastInsertId();

    // AI Notification Event Extraction
    $prompt = "Extract any specific scheduled events and their future dates from this notice text. Return ONLY a valid JSON array of objects with keys 'title' (string) and 'date' (YYYY-MM-DD format). If no clear future dates are found, return empty array []. Notice text: " . $content;
    $ai_extract = callAI($prompt, "You are a JSON date extraction bot. Output ONLY valid JSON.");
    if ($ai_extract['success']) {
        $json = preg_replace('/```json|```/', '', $ai_extract['content']);
        $events = json_decode(trim($json), true);
        if (is_array($events)) {
            $estmt = $pdo->prepare("INSERT INTO notice_events (notice_id, event_title, event_date, department_id, course_id) VALUES (?, ?, ?, ?, ?)");
            foreach ($events as $e) {
                if (!empty($e['title']) && !empty($e['date'])) {
                    try { $estmt->execute([$notice_id, $e['title'], $e['date'], $dept_val, $course_val]); } catch (Exception $ex) {}
                }
            }
        }
    }

    $stmt = $pdo->prepare("
        SELECT user_id, email FROM users
        WHERE role = 'student'
          AND (? = 'ALL' OR department_id = ?)
          AND (? = 'ALL' OR course_id = ?)
    ");

    $stmt->execute([$department, $department, $course, $course]);
    $students = $stmt->fetchAll();

    $notifyStmt = $pdo->prepare("INSERT INTO notifications (user_id, notice_id, is_read) VALUES (?, ?, 0)");

    foreach ($students as $student) {
        $notifyStmt->execute([$student['user_id'], $notice_id]);
        
        // Send email notification
        $emailContent = "<p>A new notice has been posted:</p>
                        <h3>$title</h3>
                        <p>" . nl2br(htmlspecialchars($content)) . "</p>
                        <p><strong>Category:</strong> $category</p>";
        
        $actionUrl = "http://localhost/CAMPUSCONNECT_PROJECT/notices/view.php";
        $emailHtml = getEmailTemplate("New Notice: $title", $emailContent, $actionUrl, "View Notice");
        
        sendEmail($student['email'], "New Notice: $title", $emailHtml);
    }

    header("Location: view.php?success=1");
    exit;
}

// Get departments and courses for the dropdowns
$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
$courses = $pdo->query("SELECT * FROM courses ORDER BY course_name")->fetchAll();
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Notice</title>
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
                    <h2><i class="fas fa-plus-circle"></i> Create New Notice</h2>
                    <a href="view.php" class="btn" style="padding:8px 18px; font-size:14px;">
                        <i class="fas fa-arrow-left"></i> Back to Notices
                    </a>
                </div>

<form method="POST">
    <label>Title</label>
    <input type="text" name="title" required>

    <label>Category</label>
    <select name="category">
        <option value="Exams">📝 Exams</option>
        <option value="Events">🎉 Events</option>
        <option value="Fees">💰 Fees</option>
        <option value="Timetable">📅 Timetable</option>
        <option value="General">📢 General</option>
    </select>

    <label>Target Department</label>
<select name="department">
    <option value="ALL">All Departments</option>
    <?php foreach ($departments as $d): ?>
        <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
    <?php endforeach; ?>
</select>

<label>Target Course</label>
<select name="course">
    <option value="ALL">All Courses</option>
    <?php foreach ($courses as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
    <?php endforeach; ?>
</select>


    <label>Notice Content</label>
    <textarea name="content" rows="6" required></textarea>

    <button type="submit" name="publish"><i class="fas fa-paper-plane"></i> Publish Notice</button>
    </form>
            </div>
        </main>
    </div>
</body>
</html>



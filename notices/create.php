<?php
session_start();
require "../config/db.php";
require "../config/email_config.php";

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

    $stmt = $pdo->prepare("
        INSERT INTO notices (title, content, category, target_department, target_course, posted_by)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([$title, $content, $category, $department, $course, $posted_by]);

    $notice_id = $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        SELECT user_id, email FROM users
        WHERE role = 'student'
          AND (? = 'ALL' OR department = ?)
          AND (? = 'ALL' OR course = ?)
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
?>




<!DOCTYPE html>
<html>
<head>
    <title>Create Notice</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="dashboard fade-in">
    <div class="topbar">
        <h2><i class="fas fa-plus-circle"></i> Create New Notice</h2>
        <a href="view.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Notices</a>
    </div>

<form method="POST">
    <label>Title</label>
    <input type="text" name="title" required>

    <label>Category</label>
    <select name="category">
        <option>Academic</option>
        <option>Events</option>
        <option>Examinations</option>
        <option>General</option>
    </select>

    <label>Target Department</label>
<select name="department">
    <option value="ALL">All Departments</option>
    <option value="Computer Science">Computer Science</option>
    <option value="Business">Business</option>
</select>

<label>Target Course</label>
<select name="course">
    <option value="ALL">All Courses</option>
    <option value="BSc IT">BSc IT</option>
    <option value="BBIT">BBIT</option>
</select>


    <label>Notice Content</label>
    <textarea name="content" rows="6" required></textarea>

    <button type="submit" name="publish"><i class="fas fa-paper-plane"></i> Publish Notice</button>
</form>
</div>

</body>
</html>



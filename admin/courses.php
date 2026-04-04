<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../campusconnect/login.php");
    exit;
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();

if (isset($_POST['add_course'])) {
    $dept = $_POST['department_id'];
    $name = trim($_POST['course_name']);
    $code = trim($_POST['course_code']);
    if ($dept && $name && $code) {
        $pdo->prepare("INSERT INTO courses (department_id, course_name, course_code) VALUES (?, ?, ?)")->execute([$dept, $name, $code]);
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: courses.php");
    exit;
}

$courses = $pdo->query("
    SELECT c.*, d.name AS department
    FROM courses c
    JOIN departments d ON c.department_id = d.id
    ORDER BY d.name, c.course_name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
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
                    <h2><i class="fas fa-book"></i> Manage Courses</h2>
                    <a href="../dashboard/admin.php" class="btn" style="padding:8px 18px; font-size:14px;">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                </div>

                <!-- Add Form -->
                <div class="glass-panel" style="padding:30px; margin-bottom:30px;">
                    <h3 style="margin-bottom:20px; font-size:18px;">
                        <i class="fas fa-plus-circle" style="color:var(--primary); margin-right:8px;"></i>
                        Add New Course
                    </h3>
                    <form method="POST" style="display:grid; grid-template-columns:1fr 1fr 1fr auto; gap:15px; align-items:flex-end; background:none; border:none; box-shadow:none; padding:0; margin:0; max-width:none;">
                        <div>
                            <label><i class="fas fa-building"></i> Department</label>
                            <select name="department_id" required style="margin-bottom:0;">
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label><i class="fas fa-book"></i> Course Name</label>
                            <input type="text" name="course_name" placeholder="e.g. Software Engineering" required style="margin-bottom:0;">
                        </div>
                        <div>
                            <label><i class="fas fa-hashtag"></i> Course Code</label>
                            <input type="text" name="course_code" placeholder="e.g. SE301" required style="margin-bottom:0;">
                        </div>
                        <button type="submit" name="add_course" style="height:50px; padding:0 24px; white-space:nowrap;">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="glass-panel" style="padding:30px;">
                    <h3 style="margin-bottom:20px; font-size:18px;">
                        <i class="fas fa-list" style="color:var(--primary); margin-right:8px;"></i>
                        All Courses
                        <span style="background:rgba(129,140,248,0.2); color:var(--primary); font-size:13px; padding:3px 10px; border-radius:10px; margin-left:10px;"><?= count($courses) ?></span>
                    </h3>

                    <?php if (empty($courses)): ?>
                        <div style="text-align:center; padding:40px; color:var(--text-muted);">
                            <i class="fas fa-book" style="font-size:36px; margin-bottom:12px; display:block;"></i>
                            No courses yet. Add one above.
                        </div>
                    <?php else: ?>
                        <table style="width:100%; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid rgba(255,255,255,0.1);">
                                    <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">#</th>
                                    <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Course</th>
                                    <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Code</th>
                                    <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Department</th>
                                    <th style="padding:12px 16px; text-align:right; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $i => $course): ?>
                                <tr style="border-bottom:1px solid rgba(255,255,255,0.05); transition:background 0.2s;"
                                    onmouseover="this.style.background='rgba(255,255,255,0.03)'"
                                    onmouseout="this.style.background='transparent'">
                                    <td style="padding:14px 16px; color:var(--text-muted); font-size:14px;"><?= $i + 1 ?></td>
                                    <td style="padding:14px 16px; color:#fff; font-size:15px; font-weight:500;">
                                        <i class="fas fa-book" style="color:var(--primary); margin-right:10px;"></i>
                                        <?= htmlspecialchars($course['course_name']) ?>
                                    </td>
                                    <td style="padding:14px 16px;">
                                        <span style="background:rgba(129,140,248,0.15); color:var(--primary); padding:4px 10px; border-radius:8px; font-size:13px; font-weight:600;">
                                            <?= htmlspecialchars($course['course_code']) ?>
                                        </span>
                                    </td>
                                    <td style="padding:14px 16px; color:var(--text-muted); font-size:14px;"><?= htmlspecialchars($course['department']) ?></td>
                                    <td style="padding:14px 16px; text-align:right;">
                                        <a href="?delete=<?= $course['id'] ?>" onclick="return confirm('Delete this course?')"
                                           style="background:rgba(248,113,113,0.15); color:#f87171; padding:6px 14px; border-radius:8px;
                                                  text-decoration:none; font-size:13px; font-weight:600;"
                                           onmouseover="this.style.background='rgba(248,113,113,0.3)'"
                                           onmouseout="this.style.background='rgba(248,113,113,0.15)'">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>
</body>
</html>

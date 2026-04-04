<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../campusconnect/login.php");
    exit;
}

if (isset($_POST['add_department'])) {
    $name = trim($_POST['department_name']);
    if ($name !== "") {
        $pdo->prepare("INSERT INTO departments (name) VALUES (?)")->execute([$name]);
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM departments WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: departments.php");
    exit;
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Departments</title>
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
                    <h2><i class="fas fa-building"></i> Manage Departments</h2>
                    <a href="../dashboard/admin.php" class="btn" style="padding:8px 18px; font-size:14px;">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                </div>

                <!-- Add Form -->
                <div class="glass-panel" style="padding:30px; margin-bottom:30px;">
                    <h3 style="margin-bottom:20px; font-size:18px;">
                        <i class="fas fa-plus-circle" style="color:var(--primary); margin-right:8px;"></i>
                        Add New Department
                    </h3>
                    <form method="POST" style="display:flex; gap:15px; align-items:flex-end; background:none; border:none; box-shadow:none; padding:0; margin:0; max-width:none;">
                        <div style="flex:1;">
                            <label><i class="fas fa-building"></i> Department Name</label>
                            <input type="text" name="department_name" placeholder="e.g. Computer Science" required style="margin-bottom:0;">
                        </div>
                        <button type="submit" name="add_department" style="height:50px; padding:0 24px; white-space:nowrap;">
                            <i class="fas fa-plus"></i> Add Department
                        </button>
                    </form>
                </div>

                <!-- Table -->
                <div class="glass-panel" style="padding:30px;">
                    <h3 style="margin-bottom:20px; font-size:18px;">
                        <i class="fas fa-list" style="color:var(--primary); margin-right:8px;"></i>
                        All Departments
                        <span style="background:rgba(129,140,248,0.2); color:var(--primary); font-size:13px; padding:3px 10px; border-radius:10px; margin-left:10px;"><?= count($departments) ?></span>
                    </h3>

                    <?php if (empty($departments)): ?>
                        <div style="text-align:center; padding:40px; color:var(--text-muted);">
                            <i class="fas fa-building" style="font-size:36px; margin-bottom:12px; display:block;"></i>
                            No departments yet. Add one above.
                        </div>
                    <?php else: ?>
                        <table style="width:100%; border-collapse:collapse;">
                            <thead>
                                <tr style="border-bottom:1px solid rgba(255,255,255,0.1);">
                                    <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">#</th>
                                    <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Department Name</th>
                                    <th style="padding:12px 16px; text-align:right; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($departments as $i => $dept): ?>
                                <tr style="border-bottom:1px solid rgba(255,255,255,0.05); transition:background 0.2s;"
                                    onmouseover="this.style.background='rgba(255,255,255,0.03)'"
                                    onmouseout="this.style.background='transparent'">
                                    <td style="padding:14px 16px; color:var(--text-muted); font-size:14px;"><?= $i + 1 ?></td>
                                    <td style="padding:14px 16px; color:#fff; font-size:15px; font-weight:500;">
                                        <i class="fas fa-building" style="color:var(--primary); margin-right:10px;"></i>
                                        <?= htmlspecialchars($dept['name']) ?>
                                    </td>
                                    <td style="padding:14px 16px; text-align:right;">
                                        <a href="?delete=<?= $dept['id'] ?>" onclick="return confirm('Delete this department?')"
                                           style="background:rgba(248,113,113,0.15); color:#f87171; padding:6px 14px; border-radius:8px;
                                                  text-decoration:none; font-size:13px; font-weight:600; transition:all 0.2s;"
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

                    <div style="margin-top:25px; text-align:right;">
                        <a href="courses.php" class="btn" style="padding:10px 24px;">
                            Proceed to Courses <i class="fas fa-arrow-right" style="margin-left:6px;"></i>
                        </a>
                    </div>
                </div>

            </div>
        </main>
    </div>
</body>
</html>

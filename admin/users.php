<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../campusconnect/login.php");
    exit;
}

$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
$courses     = $pdo->query("SELECT * FROM courses ORDER BY course_name")->fetchAll();

$success = $error = '';

if (isset($_POST['create_user'])) {
    $name   = trim($_POST['full_name']);
    $email  = trim($_POST['email']);
    $role   = $_POST['role'];
    $dept   = $_POST['department_id'] ?: null;
    $course = $_POST['course_id'] ?: null;
    $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->rowCount() > 0) {
        $error = "A user with that email already exists.";
    } else {
        $pdo->prepare("INSERT INTO users (full_name, email, password, role, department_id, course_id) VALUES (?, ?, ?, ?, ?, ?)")
            ->execute([$name, $email, $hashed, $role, $dept, $course]);
        $success = "User created successfully.";
    }
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM users WHERE user_id = ? AND role != 'admin'")->execute([$_GET['delete']]);
    header("Location: users.php");
    exit;
}

$users = $pdo->query("
    SELECT u.*, d.name AS dept_name, c.course_name
    FROM users u
    LEFT JOIN departments d ON u.department_id = d.id
    LEFT JOIN courses c ON u.course_id = c.id
    ORDER BY u.role, u.full_name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
                    <h2><i class="fas fa-users"></i> Manage Users</h2>
                    <a href="../dashboard/admin.php" class="btn" style="padding:8px 18px; font-size:14px;">
                        <i class="fas fa-arrow-left"></i> Dashboard
                    </a>
                </div>

                <?php if ($success): ?>
                    <div style="background:rgba(52,211,153,0.15); border:1px solid #34d399; color:#34d399; padding:14px 20px; border-radius:12px; margin-bottom:25px; display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-check-circle"></i> <?= $success ?>
                    </div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div style="background:rgba(248,113,113,0.15); border:1px solid #f87171; color:#f87171; padding:14px 20px; border-radius:12px; margin-bottom:25px; display:flex; align-items:center; gap:10px;">
                        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Create User Form -->
                <div class="glass-panel" style="padding:30px; margin-bottom:30px;">
                    <h3 style="margin-bottom:20px; font-size:18px;">
                        <i class="fas fa-user-plus" style="color:var(--primary); margin-right:8px;"></i>
                        Create New User
                    </h3>
                    <form method="POST" style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px; background:none; border:none; box-shadow:none; padding:0; margin:0; max-width:none;">
                        <div>
                            <label><i class="fas fa-user"></i> Full Name</label>
                            <input type="text" name="full_name" placeholder="Full Name" required style="margin-bottom:0;">
                        </div>
                        <div>
                            <label><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" placeholder="Email Address" required style="margin-bottom:0;">
                        </div>
                        <div>
                            <label><i class="fas fa-lock"></i> Password</label>
                            <input type="password" name="password" placeholder="Temporary Password" required style="margin-bottom:0;">
                        </div>
                        <div>
                            <label><i class="fas fa-id-badge"></i> Role</label>
                            <select name="role" required style="margin-bottom:0;">
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="lecturer">Lecturer</option>
                                <option value="student">Student</option>
                            </select>
                        </div>
                        <div>
                            <label><i class="fas fa-building"></i> Department</label>
                            <select name="department_id" style="margin-bottom:0;">
                                <option value="">No Department</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label><i class="fas fa-book"></i> Course</label>
                            <select name="course_id" style="margin-bottom:0;">
                                <option value="">No Course</option>
                                <?php foreach ($courses as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['course_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="grid-column:1/-1; margin-top:5px;">
                            <button type="submit" name="create_user" style="padding:12px 28px;">
                                <i class="fas fa-user-plus"></i> Create User
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Users Table -->
                <div class="glass-panel" style="padding:30px;">
                    <h3 style="margin-bottom:20px; font-size:18px;">
                        <i class="fas fa-list" style="color:var(--primary); margin-right:8px;"></i>
                        All Users
                        <span style="background:rgba(129,140,248,0.2); color:var(--primary); font-size:13px; padding:3px 10px; border-radius:10px; margin-left:10px;"><?= count($users) ?></span>
                    </h3>

                    <?php
                    $roleColors = ['admin' => '#f87171', 'lecturer' => '#fbbf24', 'student' => '#34d399'];
                    $roleIcons  = ['admin' => 'fa-user-shield', 'lecturer' => 'fa-chalkboard-teacher', 'student' => 'fa-user-graduate'];
                    ?>

                    <table style="width:100%; border-collapse:collapse;">
                        <thead>
                            <tr style="border-bottom:1px solid rgba(255,255,255,0.1);">
                                <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">#</th>
                                <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Name</th>
                                <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Email</th>
                                <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Role</th>
                                <th style="padding:12px 16px; text-align:left; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Department</th>
                                <th style="padding:12px 16px; text-align:right; color:var(--text-muted); font-size:13px; font-weight:600; text-transform:uppercase;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $i => $u):
                                $rc = $roleColors[$u['role']] ?? '#94a3b8';
                                $ri = $roleIcons[$u['role']] ?? 'fa-user';
                            ?>
                            <tr style="border-bottom:1px solid rgba(255,255,255,0.05); transition:background 0.2s;"
                                onmouseover="this.style.background='rgba(255,255,255,0.03)'"
                                onmouseout="this.style.background='transparent'">
                                <td style="padding:14px 16px; color:var(--text-muted); font-size:14px;"><?= $i + 1 ?></td>
                                <td style="padding:14px 16px; color:#fff; font-size:15px; font-weight:500;">
                                    <i class="fas <?= $ri ?>" style="color:<?= $rc ?>; margin-right:10px;"></i>
                                    <?= htmlspecialchars($u['full_name']) ?>
                                </td>
                                <td style="padding:14px 16px; color:var(--text-muted); font-size:14px;"><?= htmlspecialchars($u['email']) ?></td>
                                <td style="padding:14px 16px;">
                                    <span style="background:<?= $rc ?>22; color:<?= $rc ?>; padding:4px 12px; border-radius:8px; font-size:12px; font-weight:700; text-transform:uppercase;">
                                        <?= $u['role'] ?>
                                    </span>
                                </td>
                                <td style="padding:14px 16px; color:var(--text-muted); font-size:14px;">
                                    <?= $u['dept_name'] ? htmlspecialchars($u['dept_name']) : '<span style="color:rgba(255,255,255,0.2);">—</span>' ?>
                                </td>
                                <td style="padding:14px 16px; text-align:right;">
                                    <?php if ($u['role'] !== 'admin'): ?>
                                    <a href="?delete=<?= $u['user_id'] ?>" onclick="return confirm('Delete this user?')"
                                       style="background:rgba(248,113,113,0.15); color:#f87171; padding:6px 14px; border-radius:8px;
                                              text-decoration:none; font-size:13px; font-weight:600;"
                                       onmouseover="this.style.background='rgba(248,113,113,0.3)'"
                                       onmouseout="this.style.background='rgba(248,113,113,0.15)'">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <?php else: ?>
                                        <span style="color:rgba(255,255,255,0.2); font-size:13px;">Protected</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>
</body>
</html>

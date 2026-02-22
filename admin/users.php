<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
require "../config/db.php";
require "../includes/auth.php";

$departments = $pdo->query("SELECT * FROM departments")->fetchAll();
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
if (isset($_POST['create_user'])) {

    $name   = trim($_POST['full_name']);
    $email  = trim($_POST['email']);
    $role   = $_POST['role'];
    $dept   = $_POST['department_id'] ?: null;
    $course = $_POST['course_id'] ?: null;

    $hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Prevent duplicate email
    $check = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        die("Email already exists");
    }

    $stmt = $pdo->prepare("
        INSERT INTO users (full_name, email, password, role, department_id, course_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $email,
        $hashed,
        $role,
        $dept,
        $course
    ]);

    echo "<p>User created successfully</p>";
}

?>

<h2>Create User</h2>

<form method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="admin">Admin</option>
        <option value="lecturer">Lecturer</option>
        <option value="student">Student</option>
    </select>

    <select name="department_id">
        <option value="">Select Department</option>
        <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id'] ?>"><?= $d['name'] ?></option>
        <?php endforeach; ?>
    </select>

    <select name="course_id">
        <option value="">Select Course</option>
        <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>"><?= $c['course_name'] ?></option>
        <?php endforeach; ?>
    </select>

    <input type="password" name="password" placeholder="Temporary Password" required>

    <button type="submit" name="create_user">Create User</button>
</form>

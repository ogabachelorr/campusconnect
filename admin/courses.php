<?php
require "../includes/auth_admin.php";
require "../config/db.php";
$departments = $pdo->query("SELECT * FROM departments")->fetchAll();

if (isset($_POST['add_course'])) {
    $dept  = $_POST['department_id'];
    $name  = trim($_POST['course_name']);
    $code  = trim($_POST['course_code']);

    $stmt = $pdo->prepare("
        INSERT INTO courses (department_id, course_name, course_code)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$dept, $name, $code]);
}

/* Delete course */
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}
/* Fetch courses */
$courses = $pdo->query("
    SELECT c.*, d.name AS department
    FROM courses c
    JOIN departments d ON c.department_id = d.id
    ORDER BY d.name, c.course_name
")->fetchAll();
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dept_id = $_POST["department_id"];
    $name    = $_POST["course_name"];
    $code    = $_POST["course_code"];

    $stmt = $pdo->prepare("
        INSERT INTO courses (department_id, course_name, course_code)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$dept_id, $name, $code]);

    echo "<p>Course added successfully</p>";
}
?>
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<h2>Add Course</h2>

<form method="POST">
    <select name="department_id" required>
        <option value="">Select Department</option>
        <?php foreach ($departments as $dept): ?>
            <option value="<?= $dept['id'] ?>">
                <?= htmlspecialchars($dept['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="text" name="course_name" placeholder="Course Name" required>
    <input type="text" name="course_code" placeholder="Course Code" required>

    <button type="submit">Add Course</button>
</form>
<h2>Manage Courses</h2>

<form method="POST">
    <select name="department_id" required>
        <option value="">Select Department</option>
        <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id'] ?>">
                <?= htmlspecialchars($d['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <input type="text" name="course_name" placeholder="Course Name" required>
    <input type="text" name="course_code" placeholder="Course Code" required>

    <button type="submit" name="add_course">Add Course</button>
</form>

<table border="1" cellpadding="6">
    <tr>
        <th>#</th>
        <th>Course</th>
        <th>Code</th>
        <th>Department</th>
        <th>Action</th>
    </tr>

    <?php foreach ($courses as $i => $course): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($course['course_name']) ?></td>
        <td><?= htmlspecialchars($course['course_code']) ?></td>
        <td><?= htmlspecialchars($course['department']) ?></td>
        <td>
            <a href="?delete=<?= $course['id'] ?>"
               onclick="return confirm('Delete course?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>




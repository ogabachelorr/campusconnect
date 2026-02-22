<?php
require "../config/db.php";
require "../includes/auth_admin.php";

/* Add department */
if (isset($_POST['add_department'])) {
    $name = trim($_POST['name']);

    if ($name !== "") {
        $stmt = $pdo->prepare("INSERT INTO departments (name) VALUES (?)");
        $stmt->execute([$name]);
    }
}

/* Delete department */
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM departments WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
}

/* Fetch departments */
$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["department_name"]);

    $stmt = $pdo->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->execute([$name]);

    echo "<p>Department added successfully</p>";
}
?>

<?php
$stmt = $pdo->query("SELECT * FROM departments ORDER BY name ASC");
$departments = $stmt->fetchAll();
?>
<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
?>

<ul>
<?php foreach ($departments as $dept): ?>
    <li><?= htmlspecialchars($dept['name']) ?></li>
<?php endforeach; ?>
</ul>


<h2>Manage Departments</h2>

<form method="POST">
    <input type="text" name="department_name" placeholder="Department Name" required>
    <button type="submit">Add Department</button>
</form>
<table border="1" cellpadding="6">
    <tr>
        <th>#</th>
        <th>Department Name</th>
        <th>Action</th>
    </tr>

    <?php foreach ($departments as $i => $dept): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($dept['name']) ?></td>
        <td>
            <a href="?delete=<?= $dept['id'] ?>"
               onclick="return confirm('Delete department?')">
               Delete
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<select name="department_id">
    <option value="">All Departments</option>
</select>

<select name="course_id">
    <option value="">All Courses</option>
</select>


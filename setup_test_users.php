<?php
require_once __DIR__ . "/config/db.php";

// Check existing users
$users = $pdo->query("SELECT user_id, full_name, email, role FROM users WHERE role IN ('lecturer', 'student')")->fetchAll();

echo "<h2>Existing Lecturer & Student Users:</h2>";
if (count($users) > 0) {
    foreach ($users as $u) {
        echo "<p>✅ {$u['role']}: {$u['email']} (password: password)</p>";
    }
} else {
    echo "<p>❌ No lecturer or student users found!</p>";
    
    // Create them
    $hash = password_hash('password', PASSWORD_DEFAULT);
    
    $pdo->exec("INSERT INTO users (full_name, email, password, role, status) VALUES 
        ('John Lecturer', 'lecturer@test.com', '$hash', 'lecturer', 'active'),
        ('Jane Student', 'student@test.com', '$hash', 'student', 'active')
    ");
    
    echo "<p>✅ Created lecturer@test.com and student@test.com (password: password)</p>";
}

echo "<hr>";
echo "<h2>Test Now:</h2>";
echo "<p>1. <a href='campusconnect/login.php'>Login as Lecturer</a> - lecturer@test.com / password</p>";
echo "<p>2. <a href='campusconnect/login.php'>Login as Student</a> - student@test.com / password</p>";
?>

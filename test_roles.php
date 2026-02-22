<?php
require_once __DIR__ . "/config/db.php";
session_start();

echo "<style>
    body { font-family: Arial; margin: 20px; }
    .test-box { border: 2px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
    .success { background: #d4edda; border-color: #28a745; }
    .error { background: #f8d7da; border-color: #dc3545; }
    .info { background: #d1ecf1; border-color: #17a2b8; }
    h2 { color: #333; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #007bff; color: white; }
    .btn { padding: 8px 15px; margin: 5px; text-decoration: none; color: white; border-radius: 3px; display: inline-block; }
    .btn-primary { background: #007bff; }
    .btn-success { background: #28a745; }
    .btn-danger { background: #dc3545; }
</style>";

echo "<h1>🧪 CampusConnect Role Testing</h1>";

// Current Session Info
echo "<div class='test-box info'>";
echo "<h2>📋 Current Session</h2>";
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT full_name, email, role FROM users WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    echo "<p><strong>Logged in as:</strong> {$user['full_name']}</p>";
    echo "<p><strong>Email:</strong> {$user['email']}</p>";
    echo "<p><strong>Role:</strong> " . strtoupper($user['role']) . "</p>";
    echo "<a href='campusconnect/logout.php' class='btn btn-danger'>Logout</a>";
} else {
    echo "<p>❌ No active session</p>";
    echo "<a href='campusconnect/login.php' class='btn btn-primary'>Go to Login</a>";
}
echo "</div>";

// All Users
echo "<div class='test-box'>";
echo "<h2>👥 All Test Users</h2>";
$users = $pdo->query("SELECT user_id, full_name, email, role, status FROM users ORDER BY role")->fetchAll();

if (count($users) > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Test Login</th></tr>";
    
    foreach ($users as $u) {
        $statusColor = $u['status'] === 'active' ? 'green' : 'red';
        echo "<tr>";
        echo "<td>{$u['user_id']}</td>";
        echo "<td>{$u['full_name']}</td>";
        echo "<td>{$u['email']}</td>";
        echo "<td><strong>" . strtoupper($u['role']) . "</strong></td>";
        echo "<td style='color: $statusColor'>{$u['status']}</td>";
        echo "<td><em>Use password: <strong>password</strong></em></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p class='error'>No users found!</p>";
}
echo "</div>";

// Role Access Test
echo "<div class='test-box'>";
echo "<h2>🔐 Role Access Test</h2>";

$dashboards = [
    'admin' => 'dashboard/admin.php',
    'lecturer' => 'dashboard/lecturer.php',
    'student' => 'dashboard/student.php'
];

echo "<table>";
echo "<tr><th>Dashboard</th><th>Access Status</th><th>Action</th></tr>";

foreach ($dashboards as $role => $path) {
    $fullPath = __DIR__ . "/" . $path;
    $exists = file_exists($fullPath);
    
    echo "<tr>";
    echo "<td><strong>" . ucfirst($role) . " Dashboard</strong></td>";
    
    if ($exists) {
        if (isset($_SESSION['role']) && $_SESSION['role'] === $role) {
            echo "<td style='color: green'>✅ You have access</td>";
            echo "<td><a href='$path' class='btn btn-success'>Open Dashboard</a></td>";
        } else {
            echo "<td style='color: orange'>⚠️ Login as $role to access</td>";
            echo "<td><a href='campusconnect/login.php' class='btn btn-primary'>Login</a></td>";
        }
    } else {
        echo "<td style='color: red'>❌ File not found</td>";
        echo "<td>-</td>";
    }
    echo "</tr>";
}
echo "</table>";
echo "</div>";

// Test Instructions
echo "<div class='test-box info'>";
echo "<h2>📝 Testing Instructions</h2>";
echo "<ol>";
echo "<li><strong>Logout</strong> if currently logged in</li>";
echo "<li><strong>Login</strong> with each role using credentials above</li>";
echo "<li><strong>Verify</strong> you're redirected to the correct dashboard</li>";
echo "<li><strong>Try accessing</strong> other role dashboards (should be blocked)</li>";
echo "<li><strong>Check</strong> that notifications display correctly</li>";
echo "</ol>";
echo "</div>";

// Quick Test Results
if (isset($_SESSION['user_id'])) {
    echo "<div class='test-box'>";
    echo "<h2>🎯 Quick Access Tests</h2>";
    
    foreach ($dashboards as $role => $path) {
        echo "<p>";
        echo "<strong>" . ucfirst($role) . ":</strong> ";
        
        if ($_SESSION['role'] === $role) {
            echo "<span style='color: green'>✅ Accessible</span> ";
            echo "<a href='$path' class='btn btn-success'>Visit</a>";
        } else {
            echo "<span style='color: red'>🚫 Blocked (requires $role role)</span>";
        }
        echo "</p>";
    }
    echo "</div>";
}
?>

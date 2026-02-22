<?php
require_once __DIR__ . "/config/db.php";

echo "<h2>CampusConnect - User List</h2>";
echo "<style>
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #4CAF50; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
</style>";

$stmt = $pdo->query("SELECT user_id, full_name, email, role, status FROM users ORDER BY role, full_name");
$users = $stmt->fetchAll();

if (count($users) > 0) {
    echo "<table>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>";
    
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>{$user['user_id']}</td>";
        echo "<td>{$user['full_name']}</td>";
        echo "<td>{$user['email']}</td>";
        echo "<td>{$user['role']}</td>";
        echo "<td>{$user['status']}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    echo "<p><strong>Total Users: " . count($users) . "</strong></p>";
} else {
    echo "<p style='color: red;'>No users found in database!</p>";
}
?>

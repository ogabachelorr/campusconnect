<?php
require_once __DIR__ . "/config/db.php";

echo "<h2>Database Structure Check</h2>";
echo "<style>
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #007bff; color: white; }
</style>";

// Check users table structure
echo "<h3>Users Table Columns:</h3>";
$columns = $pdo->query("DESCRIBE users")->fetchAll();

echo "<table>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
foreach ($columns as $col) {
    echo "<tr>";
    echo "<td>{$col['Field']}</td>";
    echo "<td>{$col['Type']}</td>";
    echo "<td>{$col['Null']}</td>";
    echo "<td>{$col['Key']}</td>";
    echo "<td>{$col['Default']}</td>";
    echo "</tr>";
}
echo "</table>";

// Show sample data
echo "<h3>Sample User Data:</h3>";
$users = $pdo->query("SELECT * FROM users LIMIT 3")->fetchAll();
if (count($users) > 0) {
    echo "<table>";
    $first = true;
    foreach ($users as $user) {
        if ($first) {
            echo "<tr>";
            foreach (array_keys($user) as $key) {
                if (!is_numeric($key)) {
                    echo "<th>$key</th>";
                }
            }
            echo "</tr>";
            $first = false;
        }
        echo "<tr>";
        foreach ($user as $key => $value) {
            if (!is_numeric($key)) {
                echo "<td>$value</td>";
            }
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found</p>";
}
?>

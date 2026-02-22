<?php
require_once __DIR__ . "/config/db.php";

echo "<h2>Notifications Table Structure:</h2>";

// Check if table exists
try {
    $columns = $pdo->query("DESCRIBE notifications")->fetchAll();
    
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td></tr>";
    }
    echo "</table>";
    
    // Check existing notifications
    $count = $pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn();
    echo "<p>Total notifications: $count</p>";
    
    if ($count > 0) {
        $notifs = $pdo->query("SELECT * FROM notifications LIMIT 5")->fetchAll();
        echo "<h3>Sample Notifications:</h3>";
        echo "<pre>" . print_r($notifs, true) . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Table might not exist. Need to create it?</p>";
}
?>

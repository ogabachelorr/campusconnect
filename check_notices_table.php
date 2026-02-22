<?php
require_once __DIR__ . "/config/db.php";

try {
    $columns = $pdo->query("DESCRIBE notices")->fetchAll();
    echo "<h3>Notices Table Structure:</h3>";
    echo "<table border='1'><tr><th>Field</th><th>Type</th></tr>";
    foreach ($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td></tr>";
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
?>

<?php
require 'config/db.php';
$stmt = $pdo->query("DESCRIBE notices");
foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo $row['Field'] . " | " . $row['Type'] . " | " . $row['Key'] . "\n";
}
?>

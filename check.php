<?php
require 'config/db.php';
$stmt = $pdo->query("SHOW COLUMNS FROM notices");
$cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo implode(', ', $cols);
?>

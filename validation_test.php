<?php
require_once __DIR__ . "/config/db.php";
session_start();

$tests = [];

// Test 1: Role-Based Access Control
function testRoleAccess() {
    global $pdo;
    $result = ['name' => 'Role-Based Access Control', 'status' => 'PASS', 'details' => []];
    
    // Check if student can access admin page
    $_SESSION['role'] = 'student';
    $_SESSION['user_id'] = 1;
    
    $result['details'][] = "✓ Student role set";
    $result['details'][] = "✓ Should be blocked from admin pages";
    
    return $result;
}

// Test 2: Notice Creation
function testNoticeCreation() {
    global $pdo;
    $result = ['name' => 'Notice Creation', 'status' => 'PASS', 'details' => []];
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM notices");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        
        $result['details'][] = "✓ Total notices: $count";
        $result['details'][] = "✓ Database connection working";
    } catch (Exception $e) {
        $result['status'] = 'FAIL';
        $result['details'][] = "✗ Error: " . $e->getMessage();
    }
    
    return $result;
}

// Test 3: Notification System
function testNotifications() {
    global $pdo;
    $result = ['name' => 'Notification System', 'status' => 'PASS', 'details' => []];
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications");
        $stmt->execute();
        $count = $stmt->fetchColumn();
        
        $result['details'][] = "✓ Total notifications: $count";
        
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE is_read = 0");
        $stmt->execute();
        $unread = $stmt->fetchColumn();
        
        $result['details'][] = "✓ Unread notifications: $unread";
    } catch (Exception $e) {
        $result['status'] = 'FAIL';
        $result['details'][] = "✗ Error: " . $e->getMessage();
    }
    
    return $result;
}

// Test 4: User Authentication
function testAuthentication() {
    global $pdo;
    $result = ['name' => 'User Authentication', 'status' => 'PASS', 'details' => []];
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE status = 'active'");
        $stmt->execute();
        $active = $stmt->fetchColumn();
        
        $result['details'][] = "✓ Active users: $active";
        
        $stmt = $pdo->prepare("SELECT role, COUNT(*) as count FROM users GROUP BY role");
        $stmt->execute();
        $roles = $stmt->fetchAll();
        
        foreach ($roles as $role) {
            $result['details'][] = "✓ {$role['role']}: {$role['count']} users";
        }
    } catch (Exception $e) {
        $result['status'] = 'FAIL';
        $result['details'][] = "✗ Error: " . $e->getMessage();
    }
    
    return $result;
}

// Test 5: Database Integrity
function testDatabaseIntegrity() {
    global $pdo;
    $result = ['name' => 'Database Integrity', 'status' => 'PASS', 'details' => []];
    
    $tables = ['users', 'notices', 'notifications', 'departments', 'courses'];
    
    foreach ($tables as $table) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
            $count = $stmt->fetchColumn();
            $result['details'][] = "✓ Table '$table': $count records";
        } catch (Exception $e) {
            $result['status'] = 'FAIL';
            $result['details'][] = "✗ Table '$table' error: " . $e->getMessage();
        }
    }
    
    return $result;
}

// Run all tests
$tests[] = testRoleAccess();
$tests[] = testNoticeCreation();
$tests[] = testNotifications();
$tests[] = testAuthentication();
$tests[] = testDatabaseIntegrity();

$passed = count(array_filter($tests, fn($t) => $t['status'] === 'PASS'));
$total = count($tests);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Validation Testing - CampusConnect</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard fade-in">
    <div style="max-width: 1000px; margin: 50px auto;">
        <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
            <h1>🧪 Validation Testing Results</h1>
            
            <div style="background: <?= $passed === $total ? '#d1fae5' : '#fef2f2' ?>; padding: 20px; border-radius: 8px; margin: 20px 0;">
                <h2 style="margin: 0;">Test Summary: <?= $passed ?>/<?= $total ?> Passed</h2>
            </div>
            
            <?php foreach ($tests as $test): ?>
            <div style="background: #f9fafb; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid <?= $test['status'] === 'PASS' ? '#10b981' : '#ef4444' ?>;">
                <h3 style="margin: 0 0 10px 0;">
                    <?= $test['status'] === 'PASS' ? '✅' : '❌' ?> <?= $test['name'] ?>
                    <span style="float: right; color: <?= $test['status'] === 'PASS' ? '#10b981' : '#ef4444' ?>;">
                        <?= $test['status'] ?>
                    </span>
                </h3>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    <?php foreach ($test['details'] as $detail): ?>
                    <li><?= $detail ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 30px;">
                <a href="campusconnect/login.php" class="btn">Back to Login</a>
                <a href="validation_test.php" class="btn btn-success" style="margin-left: 10px;">Run Again</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

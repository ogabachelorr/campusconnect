<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$results = [];

// Check 1: Database Connection
function checkDatabase() {
    try {
        $host = "localhost";
        $db   = "campusconnect";
        $user = "root";
        $pass = "";
        
        $pdo = new PDO(
            "mysql:host=$host;dbname=$db;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false
            ]
        );
        $stmt = $pdo->query("SELECT 1");
        return ['status' => 'OK', 'message' => 'Database connected'];
    } catch (Exception $e) {
        return ['status' => 'ERROR', 'message' => $e->getMessage()];
    }
}

// Check 2: Required Tables
function checkTables() {
    try {
        $host = "localhost";
        $db   = "campusconnect";
        $user = "root";
        $pass = "";
        
        $pdo = new PDO(
            "mysql:host=$host;dbname=$db;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false
            ]
        );
        
        $tables = ['users', 'notices', 'notifications', 'departments', 'courses'];
        $missing = [];
        
        foreach ($tables as $table) {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() == 0) {
                $missing[] = $table;
            }
        }
        
        if (empty($missing)) {
            return ['status' => 'OK', 'message' => 'All tables exist'];
        } else {
            return ['status' => 'ERROR', 'message' => 'Missing tables: ' . implode(', ', $missing)];
        }
    } catch (Exception $e) {
        return ['status' => 'ERROR', 'message' => $e->getMessage()];
    }
}

// Check 3: Config Files
function checkConfigFiles() {
    $files = [
        'config/db.php',
        'config/email_config.php',
        'config/ai_config.php'
    ];
    
    $missing = [];
    foreach ($files as $file) {
        if (!file_exists(__DIR__ . "/$file")) {
            $missing[] = $file;
        }
    }
    
    if (empty($missing)) {
        return ['status' => 'OK', 'message' => 'All config files exist'];
    } else {
        return ['status' => 'ERROR', 'message' => 'Missing: ' . implode(', ', $missing)];
    }
}

// Check 4: PHP Extensions
function checkExtensions() {
    $required = ['pdo', 'pdo_mysql', 'curl', 'mbstring'];
    $missing = [];
    
    foreach ($required as $ext) {
        if (!extension_loaded($ext)) {
            $missing[] = $ext;
        }
    }
    
    if (empty($missing)) {
        return ['status' => 'OK', 'message' => 'All extensions loaded'];
    } else {
        return ['status' => 'ERROR', 'message' => 'Missing: ' . implode(', ', $missing)];
    }
}

// Check 5: File Permissions
function checkPermissions() {
    $dirs = ['config', 'dashboard', 'notices', 'notification'];
    $issues = [];
    
    foreach ($dirs as $dir) {
        if (!is_readable(__DIR__ . "/$dir")) {
            $issues[] = "$dir not readable";
        }
    }
    
    if (empty($issues)) {
        return ['status' => 'OK', 'message' => 'All directories accessible'];
    } else {
        return ['status' => 'WARNING', 'message' => implode(', ', $issues)];
    }
}

// Check 6: Email Configuration
function checkEmail() {
    require_once __DIR__ . "/config/email_config.php";
    
    if (SMTP_USERNAME === 'your-email@gmail.com') {
        return ['status' => 'WARNING', 'message' => 'Email not configured'];
    }
    
    if (!EMAIL_ENABLED) {
        return ['status' => 'WARNING', 'message' => 'Email disabled'];
    }
    
    return ['status' => 'OK', 'message' => 'Email configured'];
}

// Check 7: AI Configuration
function checkAI() {
    require_once __DIR__ . "/config/ai_config.php";
    
    if (!AI_ENABLED) {
        return ['status' => 'WARNING', 'message' => 'AI disabled'];
    }
    
    if (AI_MODE === 'ollama') {
        $ch = curl_init(OLLAMA_HOST);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return ['status' => 'OK', 'message' => 'Ollama running'];
        } else {
            return ['status' => 'ERROR', 'message' => 'Ollama not running'];
        }
    }
    
    return ['status' => 'OK', 'message' => 'AI configured'];
}

// Check 8: Session
function checkSession() {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return ['status' => 'OK', 'message' => 'Session active'];
    } else {
        return ['status' => 'WARNING', 'message' => 'No session'];
    }
}

// Run all checks
$checks = [
    'Database Connection' => checkDatabase(),
    'Database Tables' => checkTables(),
    'Config Files' => checkConfigFiles(),
    'PHP Extensions' => checkExtensions(),
    'File Permissions' => checkPermissions(),
    'Email Config' => checkEmail(),
    'AI Config' => checkAI(),
    'Session' => checkSession()
];

$errors = count(array_filter($checks, fn($c) => $c['status'] === 'ERROR'));
$warnings = count(array_filter($checks, fn($c) => $c['status'] === 'WARNING'));
$ok = count(array_filter($checks, fn($c) => $c['status'] === 'OK'));
?>
<!DOCTYPE html>
<html>
<head>
    <title>System Debug - CampusConnect</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="dashboard fade-in">
    <div style="max-width: 1000px; margin: 50px auto;">
        <div style="background: white; padding: 40px; border-radius: 12px; box-shadow: var(--shadow);">
            <h1>🔧 System Debug Report</h1>
            
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin: 30px 0;">
                <div style="background: #d1fae5; padding: 20px; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; color: #10b981;"><?= $ok ?></h2>
                    <p style="margin: 5px 0 0 0;">Passed</p>
                </div>
                <div style="background: #fef3c7; padding: 20px; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; color: #f59e0b;"><?= $warnings ?></h2>
                    <p style="margin: 5px 0 0 0;">Warnings</p>
                </div>
                <div style="background: #fee2e2; padding: 20px; border-radius: 8px; text-align: center;">
                    <h2 style="margin: 0; color: #ef4444;"><?= $errors ?></h2>
                    <p style="margin: 5px 0 0 0;">Errors</p>
                </div>
            </div>
            
            <?php foreach ($checks as $name => $result): ?>
            <div style="background: #f9fafb; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid <?= $result['status'] === 'OK' ? '#10b981' : ($result['status'] === 'WARNING' ? '#f59e0b' : '#ef4444') ?>;">
                <h3 style="margin: 0 0 10px 0;">
                    <?php if ($result['status'] === 'OK'): ?>
                        <i class="fas fa-check-circle" style="color: #10b981;"></i>
                    <?php elseif ($result['status'] === 'WARNING'): ?>
                        <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                    <?php else: ?>
                        <i class="fas fa-times-circle" style="color: #ef4444;"></i>
                    <?php endif; ?>
                    <?= $name ?>
                    <span style="float: right; font-size: 14px; color: <?= $result['status'] === 'OK' ? '#10b981' : ($result['status'] === 'WARNING' ? '#f59e0b' : '#ef4444') ?>;">
                        <?= $result['status'] ?>
                    </span>
                </h3>
                <p style="margin: 0; color: #6b7280;"><?= $result['message'] ?></p>
            </div>
            <?php endforeach; ?>
            
            <div style="margin-top: 30px; padding-top: 30px; border-top: 2px solid #e5e7eb;">
                <h3>System Information</h3>
                <ul style="color: #6b7280;">
                    <li><strong>PHP Version:</strong> <?= phpversion() ?></li>
                    <li><strong>Server:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></li>
                    <li><strong>Document Root:</strong> <?= $_SERVER['DOCUMENT_ROOT'] ?></li>
                    <li><strong>Current Time:</strong> <?= date('Y-m-d H:i:s') ?></li>
                </ul>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="campusconnect/login.php" class="btn">Go to Login</a>
                <a href="debug.php" class="btn btn-success" style="margin-left: 10px;">Refresh</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>

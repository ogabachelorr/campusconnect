<?php
require_once __DIR__ . "/config/email_config.php";
require_once __DIR__ . "/config/db.php";

$message = '';
$isConfigured = (SMTP_USERNAME !== 'your-email@gmail.com' && SMTP_PASSWORD !== 'your-app-password');

if (isset($_POST['send_test'])) {
    $testEmail = $_POST['test_email'];
    
    $emailContent = "<p>This is a test email from CampusConnect.</p>
                     <p>If you received this, your email system is working correctly!</p>";
    
    $emailHtml = getEmailTemplate(
        "Test Email - CampusConnect", 
        $emailContent,
        "http://localhost/CAMPUSCONNECT_PROJECT/campusconnect/login.php",
        "Go to CampusConnect"
    );
    
    if (sendEmail($testEmail, "Test Email - CampusConnect", $emailHtml)) {
        $message = "<p style='color: green;'>✅ Test email sent successfully to $testEmail</p>";
    } else {
        $message = "<p style='color: red;'>❌ Failed to send email. Check your PHP mail configuration.</p>";
    }
}

// Get sample user emails
$users = $pdo->query("SELECT email, role FROM users LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Test - CampusConnect</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="dashboard fade-in">
    <div style="max-width: 600px; margin: 50px auto;">
        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: var(--shadow);">
            <h2>📧 Email System Test</h2>
            
            <?php if (!$isConfigured): ?>
            <div style="background: #fef2f2; border-left: 4px solid #ef4444; padding: 15px; margin-bottom: 20px;">
                <strong>⚠️ Email Not Configured</strong>
                <p>Please update <code>config/email_config.php</code> with your Gmail credentials.</p>
            </div>
            <?php elseif (!EMAIL_ENABLED): ?>
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin-bottom: 20px;">
                <strong>⚠️ Email Disabled</strong>
                <p>Set <code>EMAIL_ENABLED = true</code> in <code>config/email_config.php</code></p>
            </div>
            <?php else: ?>
            <div style="background: #d1fae5; border-left: 4px solid #10b981; padding: 15px; margin-bottom: 20px;">
                <strong>✅ Email Configured</strong>
                <p>Ready to send emails!</p>
            </div>
            <?php endif; ?>
            
            <?= $message ?>
            
            <form method="POST">
                <label>Test Email Address</label>
                <input type="email" name="test_email" required placeholder="Enter email to test">
                <button type="submit" name="send_test">Send Test Email</button>
            </form>
            
            <hr style="margin: 30px 0;">
            
            <h3>User Emails in Database:</h3>
            <ul>
                <?php foreach ($users as $user): ?>
                <li><?= htmlspecialchars($user['email']) ?> (<?= $user['role'] ?>)</li>
                <?php endforeach; ?>
            </ul>
            
            <hr style="margin: 30px 0;">
            
            <h3>Email Configuration Notes:</h3>
            <ul style="color: #6b7280; line-height: 1.8;">
                <li>XAMPP uses sendmail by default (Windows)</li>
                <li>For testing, use a service like <a href="https://mailtrap.io" target="_blank">Mailtrap</a></li>
                <li>Or configure SMTP in php.ini</li>
                <li>Emails will be sent when notices are created</li>
            </ul>
            
            <a href="campusconnect/login.php" class="btn">Back to Login</a>
        </div>
    </div>
</div>
</body>
</html>

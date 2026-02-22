<?php
// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'promisechiebuka4@gmail.com'); // CHANGE THIS
define('SMTP_PASSWORD', 'sbdlcwgzukvocbzk');     // CHANGE THIS
define('SMTP_FROM_EMAIL', 'promisechiebuka4@gmail.com');
define('SMTP_FROM_NAME', 'CampusConnect');
define('EMAIL_ENABLED', true); // Set to false to disable emails

function sendSimpleEmail($to, $subject, $htmlMessage) {
    if (!EMAIL_ENABLED) {
        error_log("Email disabled: $to - $subject");
        return true;
    }
    
    try {
        $socket = fsockopen('ssl://' . SMTP_HOST, 465, $errno, $errstr, 30);
        if (!$socket) {
            error_log("SMTP connection failed: $errstr ($errno)");
            return false;
        }
        
        $response = fgets($socket, 515);
        
        fputs($socket, "EHLO " . SMTP_HOST . "\r\n");
        $response = fgets($socket, 515);
        
        fputs($socket, "AUTH LOGIN\r\n");
        $response = fgets($socket, 515);
        
        fputs($socket, base64_encode(SMTP_USERNAME) . "\r\n");
        $response = fgets($socket, 515);
        
        fputs($socket, base64_encode(SMTP_PASSWORD) . "\r\n");
        $response = fgets($socket, 515);
        
        if (strpos($response, '235') === false) {
            error_log("SMTP auth failed: $response");
            fclose($socket);
            return false;
        }
        
        fputs($socket, "MAIL FROM: <" . SMTP_FROM_EMAIL . ">\r\n");
        $response = fgets($socket, 515);
        
        fputs($socket, "RCPT TO: <$to>\r\n");
        $response = fgets($socket, 515);
        
        fputs($socket, "DATA\r\n");
        $response = fgets($socket, 515);
        
        $headers = "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "Subject: $subject\r\n";
        
        fputs($socket, $headers . "\r\n" . $htmlMessage . "\r\n.\r\n");
        $response = fgets($socket, 515);
        
        fputs($socket, "QUIT\r\n");
        fclose($socket);
        
        return true;
    } catch (Exception $e) {
        error_log("Email error: " . $e->getMessage());
        return false;
    }
}

function getEmailTemplate($title, $content, $actionUrl = null, $actionText = null) {
    $action = '';
    if ($actionUrl && $actionText) {
        $action = "<div style='text-align: center; margin-top: 30px;'>
                    <a href='$actionUrl' style='display: inline-block; padding: 14px 32px; background: #2563eb; color: white; text-decoration: none; border-radius: 8px; font-weight: 600;'>$actionText</a>
                   </div>";
    }
    
    return "<!DOCTYPE html>
<html>
<head><meta charset='UTF-8'></head>
<body style='margin: 0; padding: 0; font-family: Arial, sans-serif; background: #f9fafb;'>
    <table width='100%' cellpadding='0' cellspacing='0' style='background: #f9fafb; padding: 40px 0;'>
        <tr>
            <td align='center'>
                <table width='600' cellpadding='0' cellspacing='0' style='background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>
                    <tr>
                        <td style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px; text-align: center;'>
                            <h1 style='margin: 0; color: white; font-size: 32px;'>🎓 CampusConnect</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style='padding: 40px; color: #1f2937;'>
                            <h2 style='color: #2563eb; margin-top: 0; font-size: 24px;'>$title</h2>
                            <div style='line-height: 1.6; font-size: 16px;'>$content</div>
                            $action
                        </td>
                    </tr>
                    <tr>
                        <td style='background: #f3f4f6; padding: 30px; text-align: center; color: #6b7280; font-size: 14px;'>
                            <p style='margin: 0 0 10px 0;'>© 2024 CampusConnect. All rights reserved.</p>
                            <p style='margin: 0;'>This is an automated message, please do not reply.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>";
}

function sendEmail($to, $subject, $htmlMessage) {
    return sendSimpleEmail($to, $subject, $htmlMessage);
}
?>

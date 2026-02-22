<?php
require_once __DIR__ . "/../config/email_config.php";

function sendEmail($to, $subject, $message) {
    return sendSimpleEmail($to, $subject, $message);
}
?>

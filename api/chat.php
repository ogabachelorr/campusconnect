<?php
session_start();
require "../config/db.php";
require "../config/ai_config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$message = $input['message'] ?? '';

if (empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Empty message']);
    exit;
}

$user_id = $_SESSION['user_id'];

// Get user profile for contextual notices filtering
$stmt = $pdo->prepare("SELECT department_id, course_id FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$user_dept = $user['department_id'] ?? null;
$user_course = $user['course_id'] ?? null;

// Fetch recent active notices for contextual awareness (RAG constraint)
$sql = "SELECT title, content, created_at, category FROM notices 
        WHERE (department_id IS NULL OR department_id = ?) 
        AND (course_id IS NULL OR course_id = ?) 
        ORDER BY created_at DESC LIMIT 10";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_dept, $user_course]);
$notices = $stmt->fetchAll();

$context = "Recent Campus Notices:\n";
foreach ($notices as $n) {
    $context .= "- [{$n['category']}] {$n['title']} (Posted: {$n['created_at']}): {$n['content']}\n";
}

$systemMessage = "You are CampusBot, the official 2026 AI Assistant for CampusConnect. Your role is to help students by answering questions about campus updates. 
Use a friendly, modern tone. Rely heavily on the following context when answering. If the user asks about something not in the context, politely state that you can only answer based on latest campus notices.\n\n" . $context;

$response = callAI($message, $systemMessage);

// Convert plain text to simple HTML (bolding, newlines)
if ($response['success']) {
    $formatted = nl2br(htmlspecialchars($response['content']));
    // Bold text `**text**` to `<strong>text</strong>`
    $formatted = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $formatted);
    $response['content'] = $formatted;
}

echo json_encode($response);
?>

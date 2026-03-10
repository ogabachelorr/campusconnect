<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');

require_once __DIR__ . '/../config/ai_config.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (!isset($input['prompt'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing prompt']);
    exit;
}

$prompt = $input['prompt'];
$systemMessage = $input['system'] ?? "You are a helpful assistant for CampusConnect.";

if (!AI_ENABLED) {
    http_response_code(503);
    echo json_encode(['success' => false, 'error' => 'AI features are currently disabled']);
    exit;
}

$response = callAI($prompt, $systemMessage);

if ($response['success']) {
    echo json_encode([
        'success' => true,
        'content' => $response['content'],
        'model' => AI_MODE === 'ollama' ? OLLAMA_MODEL : OPENAI_MODEL
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $response['error'] ?? 'Unknown error occurred'
    ]);
}
?>

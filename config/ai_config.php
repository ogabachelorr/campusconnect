<?php
// Local AI Configuration with Ollama
define('AI_ENABLED', true);
define('AI_MODE', 'ollama'); // 'ollama' or 'openai'
define('OLLAMA_HOST', 'http://localhost:11434');
define('OLLAMA_MODEL', 'llama3.2:3b'); // or 'mistral', 'codellama'

// OpenAI fallback (optional)
define('OPENAI_API_KEY', 'your-openai-api-key-here');
define('OPENAI_MODEL', 'gpt-3.5-turbo');

function callOllama($prompt, $systemMessage = "You are a helpful assistant.") {
    $data = [
        'model' => OLLAMA_MODEL,
        'prompt' => $systemMessage . "\n\n" . $prompt,
        'stream' => false
    ];
    
    $ch = curl_init(OLLAMA_HOST . '/api/generate');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 120); // Increased timeout for local AI models
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $errorMsg = curl_error($ch);
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return ['success' => false, 'error' => 'Ollama error (HTTP ' . $httpCode . '): ' . $errorMsg];
    }
    
    $result = json_decode($response, true);
    
    if (isset($result['response'])) {
        return ['success' => true, 'content' => trim($result['response'])];
    }
    
    return ['success' => false, 'error' => 'Invalid response'];
}

function callAI($prompt, $systemMessage = "You are a helpful assistant.") {
    if (AI_MODE === 'ollama') {
        return callOllama($prompt, $systemMessage);
    }
    
    // Fallback to OpenAI if configured
    if (OPENAI_API_KEY !== 'your-openai-api-key-here') {
        $data = [
            'model' => OPENAI_MODEL,
            'messages' => [
                ['role' => 'system', 'content' => $systemMessage],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.7,
            'max_tokens' => 500
        ];
        
        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . OPENAI_API_KEY
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        if (isset($result['choices'][0]['message']['content'])) {
            return ['success' => true, 'content' => trim($result['choices'][0]['message']['content'])];
        }
    }
    
    return ['success' => false, 'error' => 'AI not configured'];
}

// AI Feature: Improve Notice
function aiImproveNotice($title, $content) {
    $prompt = "Improve this campus notice to be clear and professional:\n\nTitle: $title\n\nContent: $content\n\nProvide improved version in format:\nTitle: [improved title]\nContent: [improved content]";
    
    $systemMessage = "You are an expert at writing clear campus notices. Be concise and student-friendly.";
    
    return callAI($prompt, $systemMessage);
}

// AI Feature: Categorize Notice
function aiCategorizeNotice($title, $content) {
    $prompt = "Categorize this notice into ONE category: Academic, Events, Examinations, or General\n\nTitle: $title\nContent: $content\n\nRespond with ONLY the category name.";
    
    $systemMessage = "You categorize notices. Respond with only one word.";
    
    return callAI($prompt, $systemMessage);
}

// AI Feature: Summarize Notice
function aiSummarizeNotice($content) {
    $prompt = "Create a 1-sentence summary:\n\n$content";
    
    return callAI($prompt, "You create concise summaries under 20 words.");
}
?>

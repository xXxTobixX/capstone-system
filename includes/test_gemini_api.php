<?php
// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use GeminiAPI\Client;
use GeminiAPI\Enums\ModelName;
use GeminiAPI\Requests\GenerateContentRequest;
use GeminiAPI\Resources\Content;
use GeminiAPI\Resources\Parts\TextPart;
use GeminiAPI\Enums\Role;

// Suppress all PHP errors/warnings to prevent HTML output
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Buffer output to prevent any accidental output
ob_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['api_key'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$apiKey = trim($_POST['api_key']);

if (empty($apiKey)) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'API key is required']);
    exit;
}

$errorMessage = '';

try {
    // Initialize Gemini client with official SDK
    $client = new Client($apiKey);
    
    // Create simple test content
    $content = new Content([new TextPart('Hello, this is a test message to verify the API key is working.')], Role::User);
    
    // Create request with correct parameters
    $request = new GenerateContentRequest(
        ModelName::GeminiPro,
        [$content],  // Array of Content objects
        []           // Safety settings (empty array)
    );
    
    // Generate content using Gemini Pro model with official SDK
    $response = $client->generateContent($request);
    
    if (isset($response->candidates[0]->content->parts[0]->text)) {
        ob_clean();
        echo json_encode([
            'success' => true, 
            'message' => 'API key is valid and working!',
            'sdk_used' => 'official_gemini_sdk_v1.7.2'
        ]);
        exit;
    } else {
        $errorMessage = 'No response received from API';
    }
} catch (Exception $e) {
    error_log("Gemini API Test Error: " . $e->getMessage());
    $errorMessage = $e->getMessage();
    
    // Check if this is a network error
    if (strpos($errorMessage, 'cURL error') !== false || 
        strpos($errorMessage, 'Connection refused') !== false ||
        strpos($errorMessage, 'timed out') !== false ||
        strpos($errorMessage, 'Could not resolve') !== false ||
        strpos($errorMessage, 'Network is unreachable') !== false) {
        ob_clean();
        echo json_encode([
            'success' => false, 
            'message' => 'Network connectivity issue: ' . $errorMessage,
            'is_network_error' => true,
            'sdk_used' => 'official_gemini_sdk_v1.7.2'
        ]);
        exit;
    }
}

ob_clean();
echo json_encode([
    'success' => false, 
    'message' => 'API connection failed: ' . $errorMessage
]);
?>
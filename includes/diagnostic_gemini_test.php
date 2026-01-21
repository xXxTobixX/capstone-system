<?php
// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use GeminiAPI\Client;
use GeminiAPI\Enums\ModelName;
use GeminiAPI\Requests\GenerateContentRequest;
use GeminiAPI\Resources\Content;
use GeminiAPI\Resources\Parts\TextPart;
use GeminiAPI\Enums\Role;

// Diagnostic script to test Gemini API connection
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Buffer all output
ob_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['api_key'])) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'API key required for testing']);
    exit;
}

$apiKey = trim($_POST['api_key']);
$responseData = [];

// Collect debug info
$responseData['debug_info'] = [
    'php_version' => PHP_VERSION,
    'curl_enabled' => extension_loaded('curl'),
    'openssl_enabled' => extension_loaded('openssl'),
    'allow_url_fopen' => ini_get('allow_url_fopen'),
    'api_key_length' => strlen($apiKey),
    'api_key_starts_with' => substr($apiKey, 0, 10) . '...',
    'sdk_available' => class_exists('GeminiAPI\\Client')
];

$success = false;
$workingModel = '';
$errors = [];

try {
    // Initialize Gemini client with official SDK
    $client = new Client($apiKey);
    
    // Create simple test content
    $content = new Content([new TextPart('Hello')], Role::User);
    
    // Create request with correct parameters
    $request = new GenerateContentRequest(
        ModelName::GeminiPro,
        [$content],  // Array of Content objects
        []           // Safety settings (empty array)
    );
    
    // Generate content using Gemini Pro model with official SDK
    $response = $client->generateContent($request);
    
    if (isset($response->candidates[0]->content->parts[0]->text)) {
        $success = true;
        $workingModel = 'gemini-pro';
    }
} catch (Exception $e) {
    error_log("Gemini Diagnostic Error: " . $e->getMessage());
    $errorMessage = $e->getMessage();
    
    // Check if this is a network error
    if (strpos($errorMessage, 'cURL error') !== false || 
        strpos($errorMessage, 'Connection refused') !== false ||
        strpos($errorMessage, 'timed out') !== false ||
        strpos($errorMessage, 'Could not resolve') !== false ||
        strpos($errorMessage, 'Network is unreachable') !== false) {
        $errors[] = 'Network Error: ' . $errorMessage;
    } else {
        $errors[] = 'SDK Error: ' . $errorMessage;
        $errors[] = 'Error Type: ' . get_class($e);
        $errors[] = 'Line: ' . $e->getLine();
    }
}

if ($success) {
    $responseData['success'] = true;
    $responseData['message'] = 'API key is valid and working!';
    $responseData['working_model'] = $workingModel;
    $responseData['sdk_used'] = 'official_gemini_sdk_v1.7.2';
} else {
    $responseData['success'] = false;
    $responseData['message'] = 'API connection failed';
    $responseData['errors'] = $errors;
    
    // Test basic connectivity
    $testUrl = 'https://www.google.com';
    $testResult = @file_get_contents($testUrl, false, stream_context_create(['http' => ['timeout' => 10]]));
    
    $responseData['connectivity_test'] = [
        'google_access' => $testResult !== FALSE ? 'SUCCESS' : 'FAILED',
        'network_status' => $testResult !== FALSE ? 'Network OK' : 'Network Issue Detected'
    ];
}

ob_clean();
echo json_encode($responseData);
?>
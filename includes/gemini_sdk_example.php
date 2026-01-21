<?php
/**
 * Gemini API SDK Integration Example (Simplified Correct Version)
 * 
 * This file demonstrates the correct usage of the official Google Gemini PHP SDK.
 * 
 * Requirements:
 * - PHP 8.1+ (you have PHP 8.2)
 * - Composer packages installed:
 *   - gemini-api-php/client
 *   - symfony/http-client
 *   - nyholm/psr7
 */

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use GeminiAPI\Client;
use GeminiAPI\Enums\ModelName;
use GeminiAPI\Requests\GenerateContentRequest;
use GeminiAPI\Resources\Content;
use GeminiAPI\Resources\Parts\TextPart;
use GeminiAPI\GenerationConfig;
use GeminiAPI\Enums\Role;

/**
 * Class GeminiAPIWrapper
 * 
 * A simplified wrapper class showing correct SDK usage
 */
class GeminiAPIWrapper {
    private Client $client;
    private string $apiKey;
    
    public function __construct(string $apiKey) {
        $this->apiKey = $apiKey;
        $this->client = new Client($this->apiKey);
    }
    
    /**
     * Test API connection with correct SDK usage
     */
    public function testConnection(): bool {
        try {
            // Create content with proper role
            $content = new Content([new TextPart('Hello, this is a test.')], Role::User);
            
            // Create generation config
            $generationConfig = new GenerationConfig(
                temperature: 0.7,
                maxOutputTokens: 1000
            );
            
            // Create request with correct parameters including generation config
            $request = new GenerateContentRequest(
                ModelName::GeminiPro,
                [$content],  // Array of Content objects
                [],          // Safety settings (empty array)
                $generationConfig
            );
            
            $response = $this->client->generateContent($request);
            
            return isset($response->candidates[0]->content->parts[0]->text);
        } catch (Exception $e) {
            error_log("Gemini API Test Failed: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Simple text generation example
     */
    public function generateText(string $prompt): ?string {
        try {
            $content = new Content([new TextPart($prompt)], Role::User);
            
            $request = new GenerateContentRequest(
                ModelName::GeminiPro,
                [$content]
            );
            
            $response = $this->client->generateContent($request);
            
            if (isset($response->candidates[0]->content->parts[0]->text)) {
                return $response->candidates[0]->content->parts[0]->text;
            }
            
            return null;
        } catch (Exception $e) {
            error_log("Text Generation Failed: " . $e->getMessage());
            return null;
        }
    }
}

// Example usage:
/*
try {
    $apiKey = 'your-api-key-here';
    $gemini = new GeminiAPIWrapper($apiKey);
    
    if ($gemini->testConnection()) {
        echo "✅ Connection successful!\n";
        
        $result = $gemini->generateText("What are the benefits of using the Gemini API?");
        if ($result) {
            echo "Response: " . $result . "\n";
        }
    } else {
        echo "❌ Connection failed\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
*/
?>
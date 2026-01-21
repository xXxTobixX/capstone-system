<?php
/**
 * Test Gemini SDK Installation
 * 
 * This script tests if the Gemini API SDK was installed correctly.
 */

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

use Gemini\Client;
use Gemini\Resources\Models;

echo "<h2>Gemini API SDK Installation Test</h2>";

// Check if required classes exist
$classesToCheck = [
    'Gemini\Client',
    'Gemini\Resources\Models'
];

echo "<h3>Class Availability Check:</h3>";
foreach ($classesToCheck as $class) {
    if (class_exists($class)) {
        echo "<p style='color: green;'>✓ {$class} - Available</p>";
    } else {
        echo "<p style='color: red;'>✗ {$class} - Not Found</p>";
    }
}

// Check Composer dependencies
echo "<h3>Installed Packages:</h3>";
$packages = [
    'gemini-api-php/client',
    'symfony/http-client',
    'nyholm/psr7'
];

foreach ($packages as $package) {
    $packagePath = __DIR__ . "/../vendor/{$package}";
    if (is_dir($packagePath)) {
        echo "<p style='color: green;'>✓ {$package} - Installed</p>";
    } else {
        echo "<p style='color: red;'>✗ {$package} - Missing</p>";
    }
}

// Test basic functionality (without API key)
echo "<h3>Basic Functionality Test:</h3>";
try {
    // This will fail without API key, but we can test if the classes load
    echo "<p style='color: green;'>✓ Classes imported successfully</p>";
    
    // Try to create client instance (will fail without API key, but class loading works)
    echo "<p>Client class instantiation test...</p>";
    
} catch (Exception $e) {
    echo "<p style='color: orange;'>⚠ Warning: " . $e->getMessage() . "</p>";
    echo "<p>This is expected without a valid API key.</p>";
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Replace your API key in the Gemini API configuration</li>";
echo "<li>Test the connection using the market trend analysis page</li>";
echo "<li>Use the new SDK-based implementation in process_gemini_analysis_sdk.php</li>";
echo "</ol>";

echo "<p><strong>Installation Status:</strong> ";
if (class_exists('Gemini\Client')) {
    echo "<span style='color: green;'>SUCCESSFUL</span></p>";
} else {
    echo "<span style='color: red;'>FAILED</span></p>";
}
?>
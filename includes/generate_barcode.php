<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['code'])) {
    $code = $_POST['code'];
    $format = $_POST['format'] ?? 'CODE128';
} elseif (isset($_GET['code'])) {
    $code = $_GET['code'];
    $format = $_GET['format'] ?? 'CODE128';
} else {
    // Return error if no code provided
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // AJAX request
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => 'No code provided'
        ]);
    } else {
        // Direct request
        header('Content-Type: image/png');
        // Generate an error image or return a default image
        $im = imagecreate(200, 50);
        $bg = imagecolorallocate($im, 255, 0, 0); // Red background
        $textcolor = imagecolorallocate($im, 255, 255, 255); // White text
        imagestring($im, 5, 10, 20, 'Invalid code', $textcolor);
        imagepng($im);
        imagedestroy($im);
    }
    exit;
}

try {
    $generator = new BarcodeGeneratorPNG();
    
    // Map format names to appropriate constants
    $formatConstant = $generator::TYPE_CODE_128; // Default
    if (strtoupper($format) === 'CODE128') {
        $formatConstant = $generator::TYPE_CODE_128;
    } elseif (strtoupper($format) === 'CODE39') {
        $formatConstant = $generator::TYPE_CODE_39;
    } elseif (strtoupper($format) === 'EAN13') {
        $formatConstant = $generator::TYPE_EAN_13;
    }
    
    $barcodeData = $generator->getBarcode($code, $formatConstant, 2, 30);
    
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // AJAX request - return JSON
        header('Content-Type: application/json');
        $base64Barcode = base64_encode($barcodeData);
        $dataUrl = 'data:image/png;base64,' . $base64Barcode;
        
        echo json_encode([
            'success' => true,
            'barcode_data_url' => $dataUrl,
            'code' => $code
        ]);
    } else {
        // Direct request - return image
        header('Content-Type: image/png');
        echo $barcodeData;
    }
} catch (Exception $e) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // AJAX request
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    } else {
        // Direct request
        header('Content-Type: image/png');
        // Generate an error image
        $im = imagecreate(200, 50);
        $bg = imagecolorallocate($im, 255, 0, 0); // Red background
        $textcolor = imagecolorallocate($im, 255, 255, 255); // White text
        imagestring($im, 5, 10, 20, 'Error: ' . substr($e->getMessage(), 0, 20), $textcolor);
        imagepng($im);
        imagedestroy($im);
    }
}
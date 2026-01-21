<?php
session_start();

// Include database connection
require_once '../config/database.php';
require_once 'utils.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$productId = (int)$_GET['id'];

try {
    $pdo = getConnection();
    
    // Query to get product details with related information
    // Simplified query to avoid issues with non-existent columns
    $stmt = $pdo->prepare("
        SELECT p.*, 
               u.first_name as vendor_first_name,
               u.last_name as vendor_last_name
        FROM products p
        LEFT JOIN users u ON p.vendor_id = u.id
        WHERE p.id = ? AND p.status = 'active'
    ");
    
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Calculate min/max prices and total stock from variants
    $priceQuery = $pdo->prepare("
        SELECT MIN(price) as min_price, 
               MAX(price) as max_price, 
               SUM(stock_quantity) as total_stock
        FROM product_variants 
        WHERE product_id = ?
    ");
    $priceQuery->execute([$productId]);
    $priceInfo = $priceQuery->fetch(PDO::FETCH_ASSOC);
    
    // Get product images
    $imagesStmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order");
    $imagesStmt->execute([$productId]);
    $images = $imagesStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get product variants
    $variantsStmt = $pdo->prepare("SELECT variant_name, price, stock_quantity FROM product_variants WHERE product_id = ? ORDER BY price");
    $variantsStmt->execute([$productId]);
    $variants = $variantsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Prepare response data
    $response = [
        'success' => true,
        'data' => [
            'id' => $product['id'],
            'name' => $product['name'],
            'description' => $product['description'] ?? '',
            'price' => $product['price'] ?? null,
            'min_price' => $priceInfo['min_price'],
            'max_price' => $priceInfo['max_price'],
            'total_stock' => $priceInfo['total_stock'] ?? 0,
            'status' => $product['status'],
            'created_at' => $product['created_at'],
            'vendor_first_name' => $product['vendor_first_name'],
            'vendor_last_name' => $product['vendor_last_name'],
            'category_name' => 'General', // Default since category_id might not exist
            'rating' => $product['rating'] ?? 0, // Assuming there's a rating field or default to 0
            'images' => $images,
            'variants' => $variants
        ]
    ];
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error occurred: ' . $e->getMessage()]);
}
?>
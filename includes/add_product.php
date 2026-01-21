<?php
session_start();

// Check if user is logged in and is a vendor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
    header("Location: ../index.php");
    exit();
}

// Database connection
require_once '../config/database.php';
require_once 'utils.php';

// Function to generate a unique SKU
function generateSKU($vendor_id, $product_name) {
    // Generate shorter timestamp (YYMMDD)
    $timestamp = date('ymd');
    
    // Generate shorter random component (4 chars)
    $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 4));
    
    // Create product name component (first 3 letters, uppercase)
    $name_component = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $product_name), 0, 3));
    
    // Create vendor component (last 3 digits of vendor_id)
    $vendor_component = str_pad($vendor_id % 1000, 3, '0', STR_PAD_LEFT);
    
    // Combine components: {name}-{YYMMDD}-{random}-{vendor}
    return $name_component . '-' . $timestamp . '-' . $random . '-' . $vendor_component;
}

// Check if vendor is approved
$vendor_id = $_SESSION['user_id'];
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check vendor approval status
$stmt = $conn->prepare("SELECT status FROM vendor_applications WHERE vendor_id = ? ORDER BY created_at DESC LIMIT 1");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row || strtolower($row['status']) !== 'approved') {
    $_SESSION['error_message'] = 'You must be approved as a vendor to add products.';
    header("Location: ../vendors/dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $product_name = $_POST['product_name'] ?? '';
    $product_description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $sku = $_POST['sku'] ?? '';
    
    // If no SKU is provided, generate one
    if (empty($sku)) {
        $sku = generateSKU($vendor_id, $product_name);
    }
    
    // Ensure SKU is unique
    $check_sku_stmt = $conn->prepare("SELECT id FROM products WHERE sku = ?");
    $check_sku_stmt->bind_param("s", $sku);
    $check_sku_stmt->execute();
    $check_result = $check_sku_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        // If SKU exists, generate a new one with a suffix
        $counter = 1;
        $original_sku = $sku;
        while ($check_result->num_rows > 0) {
            $sku = $original_sku . '_' . $counter;
            $check_sku_stmt = $conn->prepare("SELECT id FROM products WHERE sku = ?");
            $check_sku_stmt->bind_param("s", $sku);
            $check_sku_stmt->execute();
            $check_result = $check_sku_stmt->get_result();
            $counter++;
        }
    }

    // Validate inputs
    if (empty($product_name) || empty($category) || empty($sku)) {
        $_SESSION['error_message'] = 'Product name, category, and SKU are required.';
        header("Location: ../vendors/add-product.php");
        exit();
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Insert main product
        $stmt = $conn->prepare("INSERT INTO products (vendor_id, name, description, category, sku, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("issss", $vendor_id, $product_name, $product_description, $category, $sku);
        
        if (!$stmt->execute()) {
            throw new Exception("Error adding product: " . $conn->error);
        }

        $product_id = $conn->insert_id;

        // Handle video upload if provided
        $video_path = '';
        if (isset($_FILES['product_video']) && $_FILES['product_video']['error'] == 0) {
            $allowed_types = ['video/mp4', 'video/mov', 'video/avi', 'video/wmv', 'video/flv', 'video/mkv'];
            $file_type = $_FILES['product_video']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $upload_dir = '../uploads/products/videos/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_extension = pathinfo($_FILES['product_video']['name'], PATHINFO_EXTENSION);
                $filename = time() . '_' . uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['product_video']['tmp_name'], $target_path)) {
                    $video_path = $target_path;
                    
                    // Update product with video path
                    $update_stmt = $conn->prepare("UPDATE products SET video_path = ? WHERE id = ?");
                    $update_stmt->bind_param("si", $video_path, $product_id);
                    $update_stmt->execute();
                }
            }
        }

        // Handle multiple image uploads
        if (isset($_FILES['product_images']) && count($_FILES['product_images']['name']) > 0) {
            $total_images = count($_FILES['product_images']['name']);
            for ($i = 0; $i < $total_images; $i++) {
                if ($_FILES['product_images']['error'][$i] == 0) {
                    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    $file_type = $_FILES['product_images']['type'][$i];
                    
                    if (in_array($file_type, $allowed_types)) {
                        $upload_dir = '../uploads/products/images/';
                        if (!file_exists($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        $file_extension = pathinfo($_FILES['product_images']['name'][$i], PATHINFO_EXTENSION);
                        $filename = time() . '_' . uniqid() . '_' . $i . '.' . $file_extension;
                        $target_path = $upload_dir . $filename;
                        
                        if (move_uploaded_file($_FILES['product_images']['tmp_name'][$i], $target_path)) {
                            // Insert image record
                            $image_stmt = $conn->prepare("INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, 0, ?)");
                            $image_stmt->bind_param("isi", $product_id, $target_path, $i);
                            $image_stmt->execute();
                        }
                    }
                }
            }
        }

        // Handle product variants
        $prices = $_POST['price'] ?? [];
        $stock_quantities = $_POST['stock_quantity'] ?? [];
        $variant_images = $_POST['variant_image'] ?? [];

        if (!empty($prices)) {
            $total_variants = count($prices);
            for ($i = 0; $i < $total_variants; $i++) {
                $price = floatval($prices[$i]);
                $stock_qty = intval($stock_quantities[$i]);
                
                if ($price > 0 && $stock_qty >= 0) {
                    $image_id = null;
                    
                    // Find image_id by matching image name if provided
                    if (!empty($variant_images[$i])) {
                        $image_name = $variant_images[$i];
                        $find_image_stmt = $conn->prepare("SELECT id FROM product_images WHERE product_id = ? AND image_path LIKE ?");
                        $image_pattern = "%$image_name";
                        $find_image_stmt->bind_param("is", $product_id, $image_pattern);
                        $find_image_stmt->execute();
                        $image_result = $find_image_stmt->get_result();
                        $image_row = $image_result->fetch_assoc();
                        
                        if ($image_row) {
                            $image_id = $image_row['id'];
                        }
                    }
                    
                    $variant_stmt = $conn->prepare("INSERT INTO product_variants (product_id, price, stock_quantity, image_id) VALUES (?, ?, ?, ?)");
                    $variant_stmt->bind_param("iidi", $product_id, $price, $stock_qty, $image_id);
                    $variant_stmt->execute();
                }
            }
        }

        // Commit transaction
        $conn->commit();
        $_SESSION['success_message'] = 'Product added successfully!';
        header("Location: ../vendors/products-listed.php");
        exit();

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: ../vendors/add-product.php");
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    // If not POST request, redirect back to form
    header("Location: ../vendors/add-product.php");
    exit();
}
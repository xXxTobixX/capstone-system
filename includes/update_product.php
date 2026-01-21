<?php
session_start();

// Check if user is logged in and is a vendor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'vendor') {
    error_log("Unauthorized access attempt. Session user_id: " . ($_SESSION['user_id'] ?? 'not set') . ", Role: " . ($_SESSION['user_role'] ?? 'not set'));
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // AJAX request
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
        exit();
    } else {
        header("Location: ../index.php");
        exit();
    }
}

error_log("Authorized vendor access. User ID: " . $_SESSION['user_id']);

// Database connection
require_once '../config/database.php';
require_once 'utils.php';

$vendor_id = $_SESSION['user_id'];
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn->connect_error);
}

error_log("Database connected successfully. Vendor ID: $vendor_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    error_log("POST request received");
    $product_id = $_POST['product_id'] ?? '';
    
    // Debug logging
    error_log("Update product request received. Product ID: " . $product_id);
    error_log("POST data keys: " . print_r(array_keys($_POST), true));
    error_log("FILES data keys: " . print_r(array_keys($_FILES), true));
    
    // Verify product belongs to this vendor
    $verify_stmt = $conn->prepare("SELECT id FROM products WHERE id = ? AND vendor_id = ?");
    $verify_stmt->bind_param("ii", $product_id, $vendor_id);
    $verify_stmt->execute();
    $result = $verify_stmt->get_result();
    
    if ($result->num_rows === 0) {
        error_log("Product not found or unauthorized access. Product ID: $product_id, Vendor ID: $vendor_id");
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Product not found or unauthorized access.']);
            exit();
        } else {
            $_SESSION['error_message'] = 'Product not found or unauthorized access.';
            header("Location: ../vendors/products-listed.php");
            exit();
        }
    }
    
    // Get form data
    $product_name = $_POST['name'] ?? '';
    $product_description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $sku = $_POST['sku'] ?? '';
    $status = $_POST['status'] ?? 'active';

    error_log("Product data - Name: '$product_name', Category: '$category', SKU: '$sku', Status: '$status'");

    // If no SKU is provided, generate one
    if (empty($sku)) {
        $sku = generateSKU($vendor_id, $product_name);
    }
    
    // Validate inputs
    if (empty($product_name) || empty($category) || empty($sku)) {
        $error_msg = 'Product name, category, and SKU are required. Name: ' . (!empty($product_name) ? 'SET' : 'EMPTY') . 
                     ', Category: ' . (!empty($category) ? 'SET' : 'EMPTY') . 
                     ', SKU: ' . (!empty($sku) ? 'SET' : 'EMPTY');
        error_log($error_msg);
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Product name, category, and SKU are required.']);
            exit();
        } else {
            $_SESSION['error_message'] = 'Product name, category, and SKU are required.';
            header("Location: ../vendors/edit-product.php?id=$product_id");
            exit();
        }
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Ensure SKU is unique
        $check_sku_stmt = $conn->prepare("SELECT id FROM products WHERE sku = ? AND id != ?");
        $check_sku_stmt->bind_param("si", $sku, $product_id);
        $check_sku_stmt->execute();
        $check_result = $check_sku_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            // If SKU exists, generate a new one with a suffix
            $counter = 1;
            $original_sku = $sku;
            while ($check_result->num_rows > 0) {
                $sku = $original_sku . '_' . $counter;
                $check_sku_stmt = $conn->prepare("SELECT id FROM products WHERE sku = ? AND id != ?");
                $check_sku_stmt->bind_param("si", $sku, $product_id);
                $check_sku_stmt->execute();
                $check_result = $check_sku_stmt->get_result();
                $counter++;
            }
        }
        
        // Update main product
        $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, category = ?, sku = ?, status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssssi", $product_name, $product_description, $category, $sku, $status, $product_id);
        
        error_log("Executing update query with params: '$product_name', '$product_description', '$category', '$sku', '$status', '$product_id'");
        
        if (!$stmt->execute()) {
            throw new Exception("Error updating product: " . $conn->error);
        }
        
        error_log("Product updated successfully in main table. Rows affected: " . $stmt->affected_rows);

        // Handle video upload if provided
        if (isset($_FILES['product_video']) && $_FILES['product_video']['error'] == 0) {
            error_log("Processing video upload");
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
                    // Update product with new video path
                    $update_stmt = $conn->prepare("UPDATE products SET video_path = ? WHERE id = ?");
                    $update_stmt->bind_param("si", $target_path, $product_id);
                    $update_stmt->execute();
                    error_log("Video updated successfully: $target_path");
                } else {
                    error_log("Failed to move uploaded video file");
                }
            } else {
                error_log("Invalid video file type: $file_type");
            }
        }

        // Handle image removal if specified
        $images_to_remove_input = $_POST['images_to_remove'] ?? '';
        if (!empty($images_to_remove_input)) {
            // Convert the comma-separated string to an array
            $images_to_remove = explode(',', $images_to_remove_input);
            
            foreach ($images_to_remove as $image_id) {
                $image_id = intval(trim($image_id));
                
                // Verify the image belongs to this product and vendor
                $verify_image_stmt = $conn->prepare("SELECT pi.image_path FROM product_images pi INNER JOIN products p ON pi.product_id = p.id WHERE pi.id = ? AND p.id = ? AND p.vendor_id = ?");
                $verify_image_stmt->bind_param("iii", $image_id, $product_id, $vendor_id);
                $verify_image_stmt->execute();
                $result = $verify_image_stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $image_record = $result->fetch_assoc();
                    $image_path = $image_record['image_path'];
                    
                    // Delete the image file from the server
                    if (file_exists($image_path)) {
                        unlink($image_path);
                    }
                    
                    // Delete the image record from the database
                    $delete_image_stmt = $conn->prepare("DELETE FROM product_images WHERE id = ?");
                    $delete_image_stmt->bind_param("i", $image_id);
                    $delete_image_stmt->execute();
                    
                    // Also remove this image from any variants that might be using it
                    $update_variant_stmt = $conn->prepare("UPDATE product_variants SET image_id = NULL WHERE image_id = ?");
                    $update_variant_stmt->bind_param("i", $image_id);
                    $update_variant_stmt->execute();
                    
                    error_log("Image removed successfully: $image_id");
                }
            }
        }
        
        // Handle multiple image uploads
        if (isset($_FILES['product_images']) && count($_FILES['product_images']['name']) > 0) {
            error_log("Processing image uploads: " . count($_FILES['product_images']['name']) . " files");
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
                            error_log("Image inserted successfully: $target_path");
                        } else {
                            error_log("Failed to move uploaded image file: " . $_FILES['product_images']['name'][$i]);
                        }
                    } else {
                        error_log("Invalid image file type: $file_type");
                    }
                } else {
                    error_log("Error uploading image " . $i . ": " . $_FILES['product_images']['error'][$i]);
                }
            }
        }

        // Handle product variants if provided in the form
        $prices = $_POST['price'] ?? [];
        $stock_quantities = $_POST['stock_quantity'] ?? [];
        $variant_images = $_POST['variant_image'] ?? [];

        // Only update variants if the price array is set and not empty (user wants to update variants)
        if (isset($_POST['price']) && !empty($_POST['price'])) {
            error_log("Processing variants: " . count($prices) . " variants");
            // First, delete all existing variants for this product (user is updating/replacing them)
            $delete_variants_stmt = $conn->prepare("DELETE FROM product_variants WHERE product_id = ?");
            $delete_variants_stmt->bind_param("i", $product_id);
            $delete_variants_stmt->execute();

            // Then insert new variants
            $total_variants = count($prices);
            for ($i = 0; $i < $total_variants; $i++) {
                $price = floatval($prices[$i]);
                $stock_qty = intval($stock_quantities[$i]);
                
                if ($price > 0 && $stock_qty >= 0) {
                    $image_id = !empty($variant_images[$i]) ? intval($variant_images[$i]) : null;
                    
                    $variant_stmt = $conn->prepare("INSERT INTO product_variants (product_id, price, stock_quantity, image_id) VALUES (?, ?, ?, ?)");
                    $variant_stmt->bind_param("iidi", $product_id, $price, $stock_qty, $image_id);
                    $variant_stmt->execute();
                    error_log("Variant inserted: price=$price, stock=$stock_qty, image_id=$image_id");
                } else {
                    error_log("Skipping variant $i - invalid price ($price) or stock quantity ($stock_qty)");
                }
            }
        } else {
            error_log("No new variants to process");
        }

        // Commit transaction
        $conn->commit();
        error_log("Transaction committed successfully");
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            // AJAX request
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Product updated successfully!']);
            exit();
        } else {
            $_SESSION['success_message'] = 'Product updated successfully!';
            header("Location: ../vendors/products-listed.php");
            exit();
        }

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        error_log("Transaction rolled back due to error: " . $e->getMessage());
        
        if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            // AJAX request
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            exit();
        } else {
            $_SESSION['error_message'] = $e->getMessage();
            header("Location: ../vendors/edit-product.php?id=$product_id");
            exit();
        }
    }

    $stmt->close();
    $conn->close();
} else {
    error_log("Non-POST request attempted: " . $_SERVER['REQUEST_METHOD']);
    // If not POST request, redirect back
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        exit();
    } else {
        header("Location: ../vendors/products-listed.php");
        exit();
    }
}
<?php
// Process form submission first, before any output
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Database connection
    require_once '../config/database.php';
    require_once '../includes/utils.php';
    
    $pdo = getConnection();
    
    // Get product ID from POST or URL parameter
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
    $vendor_id = $_SESSION['user_id'];
    
    $variant_id = isset($_POST['variant_id']) ? (int)$_POST['variant_id'] : 0;
    $stock_to_add = isset($_POST['stock_to_add']) ? (int)$_POST['stock_to_add'] : 0;
    $success = false;
    $error = '';

    if ($variant_id <= 0) {
        $error = 'Please select a variant.';
    } elseif ($stock_to_add <= 0) {
        $error = 'Please enter a valid stock quantity to add.';
    } else {
        // Update the stock for the selected variant
        $update_stmt = $pdo->prepare("UPDATE product_variants SET stock_quantity = stock_quantity + ? WHERE id = ? AND product_id = ?");
        $result = $update_stmt->execute([$stock_to_add, $variant_id, $product_id]);
        
        if ($result) {
            $success = true;
            // Set success message
            $_SESSION['success_message'] = 'Stock added successfully to the selected variant.';
        } else {
            $error = 'Failed to update stock. Please try again.';
        }
    }

    if ($success) {
        // Redirect to prevent resubmission
        header("Location: add-product-stock.php?id=$product_id");
        exit();
    }
}

include 'vendors-header.php';
include 'vendors-sidebar.php';

// Database connection
require_once '../config/database.php';
require_once '../includes/utils.php';

$pdo = getConnection();

// Get product ID from URL parameter
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: products-inventory.php');
    exit();
}

// Get vendor ID from session
$vendor_id = $_SESSION['user_id'];

// Fetch product details
$stmt = $pdo->prepare("
    SELECT p.*, 
           COUNT(pi.id) as image_count,
           COUNT(pv.id) as variant_count,
           MIN(pv.price) as min_price,
           MAX(pv.price) as max_price,
           SUM(pv.stock_quantity) as total_stock
    FROM products p
    LEFT JOIN product_images pi ON p.id = pi.product_id
    LEFT JOIN product_variants pv ON p.id = pv.product_id
    WHERE p.id = ? AND p.vendor_id = ?
    GROUP BY p.id
");
$stmt->execute([$product_id, $vendor_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: products-inventory.php');
    exit();
}

// Fetch product variants
$variant_stmt = $pdo->prepare("
    SELECT pv.*
    FROM product_variants pv
    WHERE pv.product_id = ?
    ORDER BY pv.id
");
$variant_stmt->execute([$product_id]);
$product_variants = $variant_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch primary image
$primary_image_stmt = $pdo->prepare("
    SELECT image_path 
    FROM product_images 
    WHERE product_id = ? 
    ORDER BY is_primary DESC, sort_order ASC 
    LIMIT 1
");
$primary_image_stmt->execute([$product_id]);
$primary_image = $primary_image_stmt->fetchColumn();
?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php 
                include 'vendors-topbar.php'; 
                ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Add Stock to Product</h1>
                        <a href="products-inventory.php" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Inventory
                        </a>
                    </div>

                    <div class="row">
                        <!-- Product Information Card -->
                        <div class="col-xl-8 col-lg-8">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Product Details</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><strong>Product Name:</strong></label>
                                                <p class="form-control-static"><?php echo htmlspecialchars($product['name']); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><strong>Category:</strong></label>
                                                <p class="form-control-static"><?php echo htmlspecialchars($product['category']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><strong>SKU:</strong></label>
                                                <p class="form-control-static"><?php echo !empty($product['sku']) ? htmlspecialchars($product['sku']) : '<span class="text-muted">Not provided</span>'; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label><strong>Total Stock:</strong></label>
                                                <p class="form-control-static"><?php echo $product['total_stock']; ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label><strong>Description:</strong></label>
                                                <p class="form-control-static"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Stock Form -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Add Stock</h6>
                                </div>
                                <div class="card-body">
                                    <form method="post" action="">
                                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                        <div class="form-group">
                                            <label for="variant_id"><strong>Select Variant:</strong></label>
                                            <select name="variant_id" id="variant_id" class="form-control" required>
                                                <option value="">-- Select a Variant --</option>
                                                <?php foreach ($product_variants as $variant): ?>
                                                    <option value="<?php echo $variant['id']; ?>">
                                                        <?php echo "Variant ID: " . $variant['id'] . " | Price: ₱" . number_format($variant['price'], 2) . " | Current Stock: " . $variant['stock_quantity']; ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="stock_to_add"><strong>Stock to Add:</strong></label>
                                            <input type="number" name="stock_to_add" id="stock_to_add" class="form-control" min="1" required>
                                            <small class="form-text text-muted">Enter the number of units to add to the selected variant.</small>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-success">Add Stock</button>
                                        <a href="products-inventory.php" class="btn btn-secondary">Cancel</a>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Product Summary Card -->
                        <div class="col-xl-4 col-lg-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Product Summary</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center mb-3">
                                        <?php if ($primary_image): ?>
                                            <img src="<?php echo $primary_image; ?>" alt="Product Image" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded p-4">
                                                <i class="fas fa-image fa-3x text-gray-400"></i>
                                                <p class="text-muted mt-2">No Primary Image</p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><strong>Price Range</strong></span>
                                            <span class="font-weight-bold">
                                                ₱<?php 
                                                if ($product['min_price'] == $product['max_price']) {
                                                    echo number_format($product['min_price'], 2);
                                                } else {
                                                    echo number_format($product['min_price'], 2) . ' - ₱' . number_format($product['max_price'], 2);
                                                }
                                                ?>
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><strong>Total Stock</strong></span>
                                            <span class="font-weight-bold"><?php echo $product['total_stock']; ?></span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><strong>Variants</strong></span>
                                            <span class="font-weight-bold"><?php echo $product['variant_count']; ?></span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><strong>Images</strong></span>
                                            <span class="font-weight-bold"><?php echo $product['image_count']; ?></span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span><strong>Date Added</strong></span>
                                            <span><?php echo date('M j, Y g:i A', strtotime($product['created_at'])); ?></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'vendors-footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
</body>

</html>
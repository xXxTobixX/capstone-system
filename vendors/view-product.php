<?php 
include 'vendors-header.php';
include 'vendors-sidebar.php';

// Database connection
require_once '../config/database.php';
require_once '../includes/utils.php';

$pdo = getConnection();

// Get product ID from URL parameter
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: products-listed.php');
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
    header('Location: products-listed.php');
    exit();
}

// Fetch product images
$image_stmt = $pdo->prepare("
    SELECT * 
    FROM product_images 
    WHERE product_id = ? 
    ORDER BY is_primary DESC, sort_order ASC
");
$image_stmt->execute([$product_id]);
$product_images = $image_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch product variants
$variant_stmt = $pdo->prepare("
    SELECT pv.*, pi.image_path as variant_image_path
    FROM product_variants pv
    LEFT JOIN product_images pi ON pv.image_id = pi.id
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
                        <h1 class="h3 mb-0 text-gray-800">Product Details</h1>
                        <div>
                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm mr-2">
                                <i class="fas fa-edit"></i> Edit Product
                            </a>
                            <a href="products-listed.php" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Products
                            </a>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Product Information Card -->
                        <div class="col-xl-7 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-gray-800"><strong>Product Name:</strong></label>
                                                <p class="form-control-static bg-light p-2 rounded border"><?php echo htmlspecialchars($product['name']); ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-gray-800"><strong>Category:</strong></label>
                                                <p class="form-control-static bg-light p-2 rounded border"><?php echo htmlspecialchars($product['category']); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-gray-800"><strong>SKU:</strong></label>
                                                <p class="form-control-static bg-light p-2 rounded border"><?php echo !empty($product['sku']) ? htmlspecialchars($product['sku']) : '<span class="text-muted">Not provided</span>'; ?></p>
                                                <?php if (!empty($product['sku'])): ?>
                                                <div class="text-center mt-2">
                                                    <img src="../includes/generate_barcode.php?code=<?php echo urlencode($product['sku']); ?>" alt="Barcode: <?php echo htmlspecialchars($product['sku']); ?>" width="150" height="40" style="display:block; margin:5px auto;">
                                                    <small class="text-muted">Scan to identify product</small>
                                                </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="text-gray-800"><strong>Stock Status:</strong></label>
                                                <p class="form-control-static">
                                                    <?php 
                                                    // Determine stock status based on stock quantity
                                                    $stock_qty = $product['total_stock'];
                                                    $stockStatus = '';
                                                    $stockStatusClass = '';
                                                    $stockStatusIcon = '';
                                                    
                                                    if ($stock_qty <= 0) {
                                                        $stockStatus = 'Out of Stock';
                                                        $stockStatusClass = 'danger';
                                                        $stockStatusIcon = 'fa-exclamation-triangle';
                                                    } elseif ($stock_qty <= 10) {
                                                        $stockStatus = 'Low Stock';
                                                        $stockStatusClass = 'warning';
                                                        $stockStatusIcon = 'fa-exclamation-circle';
                                                    } else {
                                                        $stockStatus = 'In Stock';
                                                        $stockStatusClass = 'success';
                                                        $stockStatusIcon = 'fa-check-circle';
                                                    }
                                                    ?>
                                                    <span class="badge badge-<?php echo $stockStatusClass; ?> px-3 py-2">
                                                        <i class="fas <?php echo $stockStatusIcon; ?> mr-1"></i> <?php echo $stockStatus; ?>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="text-gray-800"><strong>Description:</strong></label>
                                                <div class="bg-light p-3 rounded border" style="min-height: 100px; max-height: 200px; overflow-y: auto;">
                                                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if (!empty($product['video_path'])): ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="text-gray-800"><strong>Product Video:</strong></label>
                                                <div class="mt-2 border rounded p-2 bg-light">
                                                    <video width="100%" controls class="rounded">
                                                        <source src="<?php echo htmlspecialchars($product['video_path']); ?>" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Product Summary Card - Landscape Orientation -->
                        <div class="col-xl-5 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Product Summary</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Image Column -->
                                        <div class="col-md-5 mb-3 mb-md-0">
                                            <div class="text-center">
                                                <?php if ($primary_image): ?>
                                                    <img src="<?php echo $primary_image; ?>" alt="Product Image" class="img-fluid rounded" style="max-height: 180px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-light rounded p-3">
                                                        <i class="fas fa-image fa-2x text-gray-400"></i>
                                                        <p class="text-muted mt-2 small">No Primary Image</p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        
                                        <!-- Stats Column -->
                                        <div class="col-md-7">
                                            <div class="d-flex flex-column h-100">
                                                <!-- Price and Stock Row -->
                                                <div class="row mb-2">
                                                    <div class="col-6">
                                                        <div class="border rounded p-2 text-center bg-light">
                                                            <i class="fas fa-tag text-primary mb-1"></i>
                                                            <p class="mb-0 small font-weight-bold">₱<?php 
                                                            if ($product['min_price'] == $product['max_price']) {
                                                                echo number_format($product['min_price'], 2);
                                                            } else {
                                                                echo number_format($product['min_price'], 2);
                                                            }
                                                            ?></p>
                                                            <small class="text-muted">Price</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="border rounded p-2 text-center bg-light">
                                                            <i class="fas fa-boxes text-info mb-1"></i>
                                                            <p class="mb-0 small font-weight-bold"><?php echo $product['total_stock']; ?></p>
                                                            <small class="text-muted">Stock</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Variants and Images Row -->
                                                <div class="row mb-2">
                                                    <div class="col-6">
                                                        <div class="border rounded p-2 text-center bg-light">
                                                            <i class="fas fa-layer-group text-success mb-1"></i>
                                                            <p class="mb-0 small font-weight-bold"><?php echo $product['variant_count']; ?></p>
                                                            <small class="text-muted">Variants</small>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="border rounded p-2 text-center bg-light">
                                                            <i class="fas fa-images text-warning mb-1"></i>
                                                            <p class="mb-0 small font-weight-bold"><?php echo $product['image_count']; ?></p>
                                                            <small class="text-muted">Images</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Date Added -->
                                                <div class="mt-auto pt-2">
                                                    <div class="text-center">
                                                        <small class="text-muted">
                                                            <i class="fas fa-calendar-alt"></i> Added: <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Images Section -->
                    <?php if (count($product_images) > 0): ?>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Product Images (<?php echo count($product_images); ?>)</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <?php foreach ($product_images as $index => $image): ?>
                                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                                    <div class="card h-100 border-left-primary shadow-sm">
                                        <img src="<?php echo htmlspecialchars($image['image_path']); ?>" alt="Product Image" class="card-img-top" style="height: 200px; object-fit: cover;">
                                        <div class="card-body d-flex flex-column">
                                            <?php if ($index === 0 && count($product_images) > 0): ?>
                                                <span class="badge badge-primary mb-2">Primary Image</span>
                                            <?php endif; ?>
                                            <small class="text-truncate text-muted" title="<?php echo basename($image['image_path']); ?>">
                                                <i class="fas fa-file-image mr-1"></i>
                                                <?php echo basename($image['image_path']); ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Product Variants Section -->
                    <?php if (count($product_variants) > 0): ?>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Product Variants (<?php echo count($product_variants); ?>)</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Image</th>
                                            <th>Price (PHP)</th>
                                            <th>Stock Quantity</th>
                                            <th>Stock Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($product_variants as $variant): 
                                        // Determine variant stock status
                                        $var_stock_qty = $variant['stock_quantity'];
                                        $var_stockStatus = '';
                                        $var_stockStatusClass = '';
                                        $var_stockStatusIcon = '';
                                        
                                        if ($var_stock_qty <= 0) {
                                            $var_stockStatus = 'Out of Stock';
                                            $var_stockStatusClass = 'danger';
                                            $var_stockStatusIcon = 'fa-exclamation-triangle';
                                        } elseif ($var_stock_qty <= 10) {
                                            $var_stockStatus = 'Low Stock';
                                            $var_stockStatusClass = 'warning';
                                            $var_stockStatusIcon = 'fa-exclamation-circle';
                                        } else {
                                            $var_stockStatus = 'In Stock';
                                            $var_stockStatusClass = 'success';
                                            $var_stockStatusIcon = 'fa-check-circle';
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <?php if ($variant['variant_image_path']): ?>
                                                    <img src="<?php echo htmlspecialchars($variant['variant_image_path']); ?>" alt="Variant Image" width="50" height="50" class="img-thumbnail rounded">
                                                <?php else: ?>
                                                    <span class="text-muted">No Image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><strong>₱<?php echo number_format($variant['price'], 2); ?></strong></td>
                                            <td><?php echo $variant['stock_quantity']; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $var_stockStatusClass; ?> px-2 py-1">
                                                    <i class="fas <?php echo $var_stockStatusIcon; ?> mr-1"></i> <?php echo $var_stockStatus; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Page level custom scripts -->
            <script src="../js/demo/datatables-demo.js"></script>

            <?php include 'vendors-footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->
</body>

</html>
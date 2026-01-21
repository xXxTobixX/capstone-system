<?php 
include 'vendors-header.php';
include 'vendors-sidebar.php';

// Database connection
require_once '../config/database.php';
require_once '../includes/utils.php';

$pdo = getConnection();

// Get vendor ID from session
$vendor_id = $_SESSION['user_id'];

// Fetch products for this vendor with variant count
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
    WHERE p.vendor_id = ?
    GROUP BY p.id
    ORDER BY p.created_at DESC
");
$stmt->execute([$vendor_id]);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                        <h1 class="h3 mb-0 text-gray-800">My Products</h1>
                        <a href="add-product.php" class="btn btn-success btn-lg">Add New Product</a>
                    </div>

                    <!-- Products Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Products List</h6>
                                </div>
                                <div class="card-body">
                                    <?php if (count($products) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Product Name</th>
                                                    <th>Description</th>
                                                    <th>SKU/Barcode</th>
                                                    <th>Price Range</th>
                                                    <th>Total Stock</th>
                                                    <th>Variants</th>
                                                    <th>Category</th>
                                                    <th>Status</th>
                                                    <th>Date Added</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($products as $product): ?>
                                                <tr>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo htmlspecialchars($product['id']); ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo htmlspecialchars($product['name']); ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . (strlen($product['description']) > 50 ? '...' : ''); ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;">
                                                        <?php if (!empty($product['sku'])): ?>
                                                            <img src="../includes/generate_barcode.php?code=<?php echo urlencode($product['sku']); ?>" alt="Barcode: <?php echo htmlspecialchars($product['sku']); ?>" width="100" height="30" style="display:block; margin:0 auto;">
                                                            <div style="text-align: center; margin-top: 5px;"><?php echo htmlspecialchars($product['sku']); ?></div>
                                                        <?php else: ?>
                                                            <span class="text-muted">No SKU</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td style="padding: 0.5rem 0.75rem;">
                                                        ₱<?php 
                                                        if ($product['min_price'] == $product['max_price']) {
                                                            echo number_format($product['min_price'], 2);
                                                        } else {
                                                            echo number_format($product['min_price'], 2) . ' - ₱' . number_format($product['max_price'], 2);
                                                        }
                                                        ?>
                                                    </td>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo $product['total_stock']; ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo $product['variant_count']; ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo htmlspecialchars($product['category']); ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;">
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
                                                        <span class="badge badge-<?php echo $stockStatusClass; ?>">
                                                            <i class="fas <?php echo $stockStatusIcon; ?>"></i> <?php echo $stockStatus; ?>
                                                        </span>
                                                    </td>
                                                    <td style="padding: 0.5rem 0.75rem;"><?php echo date('M j, Y g:i A', strtotime($product['created_at'])); ?></td>
                                                    <td style="padding: 0.5rem 0.75rem;">
                                                        <div class="d-flex justify-content-center">
                                                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-sm mr-1" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <a href="view-product.php?id=<?php echo $product['id']; ?>" class="btn btn-info btn-sm mr-1" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="delete-product.php?id=<?php echo $product['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product? This will also delete all associated images and variants.')" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php else: ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-gray-400 mb-3"></i>
                                        <h4 class="text-gray-500">No products found</h4>
                                        <p class="text-gray-500">You haven't added any products yet. Click the button below to add your first product.</p>
                                        <a href="add-product.php" class="btn btn-success btn-lg mt-3">Add New Product</a>
                                    </div>
                                    <?php endif; ?>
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

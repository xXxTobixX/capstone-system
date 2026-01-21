<?php include 'vendors-header.php'; ?>

        <?php include 'vendors-sidebar.php'; ?>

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
                        <h1 class="h3 mb-0 text-gray-800">Products Inventory</h1>
                    </div>

                    <!-- Products Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Inventory List</h6>
                                    <a href="products-listed.php" class="btn btn-primary btn-sm">Manage Listed Products</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Primary Image</th>
                                                    <th>Product Name</th>
                                                    <th>Price</th>
                                                    <th>Stock</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Database connection
                                                require_once '../config/database.php';
                                                require_once '../includes/utils.php';

                                                $pdo = getConnection();

                                                // Get vendor ID from session
                                                $vendor_id = $_SESSION['user_id'];

                                                // Fetch products for this vendor with aggregated stock information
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

                                                foreach ($products as $product) {
                                                    echo "<tr>";
                                                    echo "<td>" . htmlspecialchars($product['id']) . "</td>";
                                                    
                                                    // Get primary image for the product
                                                    $image_stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order LIMIT 1");
                                                    $image_stmt->execute([$product['id']]);
                                                    $primary_image = $image_stmt->fetchColumn();
                                                    
                                                    echo "<td>";
                                                    if ($primary_image) {
                                                        echo "<img src='" . htmlspecialchars($primary_image) . "' alt='Product Image' class='img-thumbnail' style='width: 30px; height: 30px; object-fit: cover;'>";
                                                    } else {
                                                        echo "No Image";
                                                    }
                                                    echo "</td>";
                                                    
                                                    echo "<td>" . htmlspecialchars($product['name']) . "</td>";
                                                    
                                                    // Display price range if multiple variants exist, otherwise single price
                                                    if ($product['min_price'] == $product['max_price']) {
                                                        echo "<td>₱" . number_format($product['min_price'], 2) . "</td>";
                                                    } else {
                                                        echo "<td>₱" . number_format($product['min_price'], 2) . " - ₱" . number_format($product['max_price'], 2) . "</td>";
                                                    }
                                                    
                                                    echo "<td>" . htmlspecialchars($product['total_stock']) . "</td>";
                                                    
                                                    // Determine stock status based on stock quantity
                                                    $stock_qty = $product['total_stock'];
                                                    $stockStatus = '';
                                                    $stockStatusClass = '';
                                                    $stockStatusIcon = '';
                                                    
                                                    if ($stock_qty <= 0) {
                                                        $stockStatus = 'Out of Stock';
                                                        $stockStatusClass = 'badge-danger';
                                                        $stockStatusIcon = 'fa-exclamation-triangle';
                                                    } elseif ($stock_qty <= 10) {
                                                        $stockStatus = 'Low Stock';
                                                        $stockStatusClass = 'badge-warning';
                                                        $stockStatusIcon = 'fa-exclamation-circle';
                                                    } else {
                                                        $stockStatus = 'In Stock';
                                                        $stockStatusClass = 'badge-success';
                                                        $stockStatusIcon = 'fa-check-circle';
                                                    }
                                                    
                                                    echo "<td><span class='badge " . $stockStatusClass . "'><i class='fas " . $stockStatusIcon . "'></i> " . $stockStatus . "</span></td>";
                                                    
                                                    echo "<td class='d-flex justify-content-center'>";
                                                    echo "<a href='add-product-stock.php?id=" . $product['id'] . "' class='btn btn-info btn-sm' title='Add Stock'><i class='fas fa-plus'></i></a>";
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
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
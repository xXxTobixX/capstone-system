<?php 
include 'admin-header.php'; ?>

        <?php include 'admin-sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'admin-topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">View Product</h1>
                        <a href="all-products-list.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Products
                        </a>
                    </div>

                    <?php
                    require_once '../config/database.php';
                    require_once '../includes/utils.php';
                    
                    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
                        header('Location: all-products-list.php');
                        exit;
                    }
                    
                    $pdo = getConnection();
                    $product_id = $_GET['id'];
                    
                    // Fetch product with vendor information and media
                    $stmt = $pdo->prepare("
                        SELECT p.*, u.first_name, u.last_name, u.email,
                               (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image,
                               p.video_path as video_path
                        FROM products p
                        INNER JOIN users u ON p.vendor_id = u.id
                        WHERE p.id = ?
                    ");
                    $stmt->execute([$product_id]);
                    $product = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if (!$product) {
                        header('Location: all-products-list.php');
                        exit;
                    }

                    // Fetch product variants
                    $variant_stmt = $pdo->prepare("SELECT * FROM product_variants WHERE product_id = ? ORDER BY price ASC");
                    $variant_stmt->execute([$product_id]);
                    $variants = $variant_stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    // Calculate min/max prices and total stock
                    $prices = array_column($variants, 'price');
                    $min_price = !empty($prices) ? min($prices) : 0;
                    $max_price = !empty($prices) ? max($prices) : 0;
                    $total_stock = array_sum(array_column($variants, 'stock_quantity'));
                    ?>

                    <!-- Product Details Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="text-muted"><?php echo htmlspecialchars($product['description']); ?></p>
                                    
                                    <div class="mt-3">
                                        <p><strong>Category:</strong> <?php echo htmlspecialchars($product['category']); ?></p>
                                        <?php if (!empty($variants)): ?>
                                            <?php if ($min_price == $max_price): ?>
                                                <p><strong>Price:</strong> ₱<?php echo number_format($min_price, 2); ?></p>
                                            <?php else: ?>
                                                <p><strong>Price Range:</strong> ₱<?php echo number_format($min_price, 2); ?> - ₱<?php echo number_format($max_price, 2); ?></p>
                                            <?php endif; ?>
                                            <p><strong>Total Stock:</strong> <?php echo $total_stock; ?></p>
                                        <?php else: ?>
                                            <p><strong>Price:</strong> Not set</p>
                                            <p><strong>Stock:</strong> Not set</p>
                                        <?php endif; ?>
                                        <p><strong>Vendor:</strong> <?php echo htmlspecialchars($product['first_name'] . ' ' . $product['last_name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($product['email']); ?></p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <?php if (!empty($product['primary_image'])): ?>
                                        <img src="../<?php echo $product['primary_image']; ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                             class="img-fluid rounded" 
                                             style="max-width: 300px; height: auto;">
                                    <?php else: ?>
                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                             style="width: 300px; height: 200px; border: 1px solid #ddd;">
                                            <span class="text-muted">No Image Available</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($product['video_path'])): ?>
                                        <div class="mt-3">
                                            <video width="300" controls>
                                                <source src="../<?php echo $product['video_path']; ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <a href="edit-product.php?id=<?php echo $product['id']; ?>" 
                                   class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Product
                                </a>
                                <a href="all-products-list.php" class="btn btn-secondary ml-2">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

<?php include 'admin-footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="../logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

</body>

</html>
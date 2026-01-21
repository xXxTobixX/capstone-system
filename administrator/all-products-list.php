<?php include 'admin-header.php'; ?>

<style>
/* Compact table styles */
.table-sm th,
.table-sm td {
    padding: 0.3rem;
    font-size: 0.85rem;
}

.table-sm thead th {
    font-size: 0.8rem;
    font-weight: 600;
    background-color: #f8f9fc;
}

/* Filter section styling */
.form-control-sm {
    font-size: 0.8rem;
    height: calc(1.5em + 0.5rem + 2px);
}

.text-xs {
    font-size: 0.75rem;
}

/* Badge enhancements */
.badge {
    font-size: 0.75rem;
}

.badge-pill {
    border-radius: 10rem;
}

/* Button sizing */
.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.fa-sm {
    font-size: 0.8rem;
}

/* Hover effects */
#productsTable tbody tr:hover {
    transition: background-color 0.2s ease;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .btn-sm {
        padding: 0.15rem 0.3rem;
        font-size: 0.7rem;
    }
}
</style>

        <?php include 'admin-sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'admin-topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Products Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">All Products List</h6>
                                </div>
                                <div class="card-body">
                                    <!-- Filters Section -->
                                    <div class="row mb-3">
                                        <div class="col-md-3 mb-2">
                                            <label class="font-weight-bold text-xs">Search Products:</label>
                                            <input type="text" id="productSearch" class="form-control form-control-sm" placeholder="Search by name or vendor...">
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label class="font-weight-bold text-xs">Category Filter:</label>
                                            <select id="categoryFilter" class="form-control form-control-sm">
                                                <option value="">All Categories</option>
                                                <option value="Electronics">Electronics</option>
                                                <option value="Clothing">Clothing</option>
                                                <option value="Home & Garden">Home & Garden</option>
                                                <option value="Books">Books</option>
                                                <option value="Sports">Sports</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <label class="font-weight-bold text-xs">Stock Status:</label>
                                            <select id="stockFilter" class="form-control form-control-sm">
                                                <option value="">All Status</option>
                                                <option value="in_stock">In Stock</option>
                                                <option value="low_stock">Low Stock</option>
                                                <option value="out_of_stock">Out of Stock</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mb-2 d-flex align-items-end">
                                            <button id="resetFilters" class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-sync-alt"></i> Reset
                                            </button>
                                        </div>
                                    </div>

                                    <?php
                                    require_once '../config/database.php';

                                    $pdo = getConnection();

                                    // Fetch products with vendor information, media and aggregated stock information from variants
                                    $stmt = $pdo->prepare("
                                        SELECT p.*, u.first_name, u.last_name, u.email,
                                               COALESCE(SUM(pv.stock_quantity), 0) as total_stock,
                                               (SELECT pi.image_path FROM product_images pi WHERE pi.product_id = p.id AND pi.is_primary = 1 LIMIT 1) as primary_image,
                                               p.video_path as video_path
                                        FROM products p
                                        INNER JOIN users u ON p.vendor_id = u.id
                                        LEFT JOIN product_variants pv ON p.id = pv.product_id
                                        GROUP BY p.id, u.first_name, u.last_name, u.email, p.video_path
                                        ORDER BY p.created_at DESC
                                    ");
                                    $stmt->execute();
                                    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    
                                    if (count($products) > 0):
                                    ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="productsTable" width="100%" cellspacing="0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th class="text-center" style="width: 5%">ID</th>
                                                    <th style="width: 8%">Media</th>
                                                    <th style="width: 22%">Product Name</th>
                                                    <th style="width: 18%">Vendor</th>
                                                    <th style="width: 18%">Email</th>
                                                    <th style="width: 12%">Category</th>
                                                    <th style="width: 12%">Stock Status</th>
                                                    <th style="width: 9%">Date Added</th>
                                                    <th class="text-center" style="width: 10%">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($products as $product): 
                                                    // Determine stock status based on total stock quantity
                                                    $stock_qty = $product['total_stock'];
                                                    $stockStatus = '';
                                                    $stockStatusClass = '';
                                                    $stockStatusIcon = '';
                                                    $stockFilterValue = '';
                                                    
                                                    if ($stock_qty <= 0) {
                                                        $stockStatus = 'Out of Stock';
                                                        $stockStatusClass = 'badge-danger';
                                                        $stockStatusIcon = 'fa-exclamation-triangle';
                                                        $stockFilterValue = 'out_of_stock';
                                                    } elseif ($stock_qty <= 10) {
                                                        $stockStatus = 'Low Stock';
                                                        $stockStatusClass = 'badge-warning';
                                                        $stockStatusIcon = 'fa-exclamation-circle';
                                                        $stockFilterValue = 'low_stock';
                                                    } else {
                                                        $stockStatus = 'In Stock';
                                                        $stockStatusClass = 'badge-success';
                                                        $stockStatusIcon = 'fa-check-circle';
                                                        $stockFilterValue = 'in_stock';
                                                    }
                                                ?>
                                                <tr data-category="<?php echo strtolower(htmlspecialchars($product['category'])); ?>" 
                                                    data-stock-status="<?php echo $stockFilterValue; ?>">
                                                    <td class="text-center align-middle small"><?php echo htmlspecialchars($product['id']); ?></td>
                                                    <td class="align-middle text-center">
                                                        <?php 
                                                        $hasMedia = false;
                                                        $mediaHtml = '';
                                                        
                                                        if (!empty($product['primary_image'])): 
                                                            $hasMedia = true;
                                                            // Ensure image path points to the uploads folder
                                                            $imagePath = strpos($product['primary_image'], 'uploads/') === 0 ? '../' . $product['primary_image'] : '../' . $product['primary_image'];
                                                            $mediaHtml .= '<img src="' . $imagePath . '" 
                                                                     alt="' . htmlspecialchars($product['name']) . '" 
                                                                     class="img-thumbnail" 
                                                                     style="width: 30px; height: 30px; object-fit: cover;" 
                                                                     title="Primary Product Image">';
                                                        endif;
                                                        
                                                        if (!empty($product['video_path'])): 
                                                            $hasMedia = true;
                                                            // Ensure video path points to the uploads folder
                                                            $videoPath = strpos($product['video_path'], 'uploads/') === 0 ? '../' . $product['video_path'] : '../' . $product['video_path'];
                                                            $mediaHtml .= '<video width="30" height="30" style="display:block; margin:2px auto;" title="Product Video" muted>' .
                                                                         '<source src="' . $videoPath . '" type="video/mp4">' .
                                                                         '<i class="fas fa-video text-muted" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;"></i></video>';
                                                        endif;
                                                        
                                                        // If no primary image or video, show placeholder
                                                        if (!$hasMedia): 
                                                            $mediaHtml .= '<img src="../img/no-media.png" 
                                                                     alt="No Media" 
                                                                     class="img-thumbnail" 
                                                                     style="width: 30px; height: 30px; object-fit: cover;" 
                                                                     title="No Media">';
                                                        endif;
                                                        
                                                        echo $mediaHtml;
                                                        ?>
                                                    </td>
                                                    <td class="align-middle small">
                                                        <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                                    </td>
                                                    <td class="align-middle small">
                                                        <?php echo htmlspecialchars($product['first_name'] . ' ' . $product['last_name']); ?>
                                                    </td>
                                                    <td class="align-middle small">
                                                        <?php echo htmlspecialchars($product['email']); ?>
                                                    </td>
                                                    <td class="align-middle small">
                                                        <span class="badge badge-secondary">
                                                            <?php echo htmlspecialchars($product['category']); ?>
                                                        </span>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="badge <?php echo $stockStatusClass; ?> badge-pill px-2 py-1">
                                                            <i class="fas <?php echo $stockStatusIcon; ?> mr-1"></i>
                                                            <?php echo $stockStatus; ?>
                                                            <span class="ml-1 badge badge-light"><?php echo $stock_qty; ?></span>
                                                        </span>
                                                    </td>
                                                    <td class="align-middle small">
                                                        <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                                                        <br>
                                                        <small class="text-muted"><?php echo date('g:i A', strtotime($product['created_at'])); ?></small>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <div class="d-flex justify-content-center">
                                                            <a href="edit-product.php?id=<?php echo $product['id']; ?>" 
                                                               class="btn btn-primary btn-sm mr-1" 
                                                               title="Edit Product">
                                                                <i class="fas fa-edit fa-sm"></i>
                                                            </a>
                                                            <a href="view-product.php?id=<?php echo $product['id']; ?>" 
                                                               class="btn btn-info btn-sm" 
                                                               title="View Details">
                                                                <i class="fas fa-eye fa-sm"></i>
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
                                        <p class="text-gray-500">There are currently no products in the system.</p>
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
                    <a class="btn btn-primary" href="../login.html">Logout</a>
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
    
    <!-- Page level plugins -->
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>
    
    <!-- Page level custom scripts -->
    <script src="../js/demo/datatables-demo.js"></script>

    <!-- Custom filtering and search functionality -->
    <script>
        $(document).ready(function() {
            // Search functionality
            $('#productSearch').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                $('#productsTable tbody tr').each(function() {
                    var productName = $(this).find('td:eq(2)').text().toLowerCase();
                    var vendorName = $(this).find('td:eq(3)').text().toLowerCase();
                    
                    if (productName.includes(searchTerm) || vendorName.includes(searchTerm)) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });

            // Category filter
            $('#categoryFilter').on('change', function() {
                var selectedCategory = $(this).val().toLowerCase();
                filterTable();
            });

            // Stock status filter
            $('#stockFilter').on('change', function() {
                var selectedStock = $(this).val();
                filterTable();
            });

            // Reset filters
            $('#resetFilters').on('click', function() {
                $('#productSearch').val('');
                $('#categoryFilter').val('');
                $('#stockFilter').val('');
                $('#productsTable tbody tr').show();
            });

            // Combined filter function
            function filterTable() {
                var selectedCategory = $('#categoryFilter').val().toLowerCase();
                var selectedStock = $('#stockFilter').val();
                
                $('#productsTable tbody tr').each(function() {
                    var rowCategory = $(this).data('category') || '';
                    var rowStock = $(this).data('stock-status') || '';
                    
                    var categoryMatch = !selectedCategory || rowCategory.includes(selectedCategory);
                    var stockMatch = !selectedStock || rowStock === selectedStock;
                    
                    if (categoryMatch && stockMatch) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }

            // Add hover effect to table rows
            $('#productsTable tbody tr').hover(
                function() { $(this).addClass('bg-light'); },
                function() { $(this).removeClass('bg-light'); }
            );
        });
    </script>

</body>

</html>
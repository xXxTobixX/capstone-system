<?php include 'vendors-header.php'; ?>

        <?php include 'vendors-sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php 
                include 'vendors-topbar.php'; 
                
                // Get vendor information from session
                if(session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $vendor_id = $_SESSION['vendor_id'] ?? null;
                
                // Connect to database and fetch vendor information
                require_once '../config/database.php';
                require_once '../includes/utils.php';
                
                // Initialize vendor data
                $vendor_data = [
                    'business_logo' => 'https://via.placeholder.com/120x120/4e73df/ffffff?text=Logo',
                    'business_name' => 'Your Business Name',
                    'location' => 'City, Province',
                    'joined_date' => 'N/A',
                    'total_products' => 0,
                    'rating' => 0,
                    'followers' => 0,
                    'status' => 'Not Applied'
                ];
                
                if($vendor_id) {
                    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                    if(!$conn->connect_error) {
                        // Get vendor application data
                        $stmt = $conn->prepare("SELECT business_store_name, house_street, barangay, municipality_city, province, created_at, status FROM vendor_applications WHERE vendor_id = ? ORDER BY created_at DESC LIMIT 1");
                        if ($stmt) {
                            $stmt->bind_param("i", $vendor_id);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            if($row = $result->fetch_assoc()) {
                                $vendor_data['business_name'] = !empty($row['business_store_name']) ? htmlspecialchars($row['business_store_name']) : 'Your Business Name';
                                $vendor_data['location'] = htmlspecialchars($row['municipality_city'] . ', ' . $row['province']);
                                $vendor_data['joined_date'] = date('M j, Y', strtotime($row['created_at']));
                                $vendor_data['status'] = ucfirst($row['status']);
                            }
                            $stmt->close();
                        }
                        
                        // Get total products count
                        $prod_stmt = $conn->prepare("SELECT COUNT(*) as product_count FROM products WHERE vendor_id = ?");
                        if ($prod_stmt) {
                            $prod_stmt->bind_param("i", $vendor_id);
                            $prod_stmt->execute();
                            $prod_result = $prod_stmt->get_result();
                            if($prod_row = $prod_result->fetch_assoc()) {
                                $vendor_data['total_products'] = $prod_row['product_count'];
                            }
                            $prod_stmt->close();
                        }
                        
                        // Get average rating (placeholder)
                        $vendor_data['rating'] = 4.5; // This would come from reviews table
                        $vendor_data['followers'] = 128; // This would come from followers table
                        
                        $conn->close();
                    }
                }
                ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Shop Profile</h1>
                    </div>

                    <!-- Shop Profile Section -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shop-profile-card mb-4">
                                <div class="card-body p-4">
                                    <div class="row align-items-center">
                                        <!-- Business Logo -->
                                        <div class="col-lg-2 col-md-3 text-center mb-4 mb-md-0">
                                            <div class="position-relative d-inline-block">
                                                <img src="<?php echo $vendor_data['business_logo']; ?>" 
                                                     alt="Business Logo" 
                                                     class="business-logo rounded-circle img-fluid">
                                                <div class="position-absolute" style="bottom: 0; right: 0;">
                                                    <button class="btn btn-sm btn-light rounded-circle shadow" 
                                                            style="width: 40px; height: 40px; padding: 0;"
                                                            title="Change Logo">
                                                        <i class="fas fa-camera text-primary"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Business Information -->
                                        <div class="col-lg-7 col-md-6">
                                            <h1 class="business-name mb-3"><?php echo $vendor_data['business_name']; ?></h1>
                                            
                                            <div class="business-details">
                                                <div class="business-detail">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    <span><?php echo $vendor_data['location']; ?></span>
                                                </div>
                                                <div class="business-detail">
                                                    <i class="fas fa-calendar-plus"></i>
                                                    <span>Joined: <?php echo $vendor_data['joined_date']; ?></span>
                                                </div>
                                                <div class="business-detail">
                                                    <i class="fas fa-box"></i>
                                                    <span><?php echo $vendor_data['total_products']; ?> Products Listed</span>
                                                </div>
                                            </div>
                                            
                                            <!-- Rating -->
                                            <div class="rating-display">
                                                <div class="d-flex align-items-center">
                                                    <span class="mr-3 font-weight-semibold" style="color: var(--dark-color);">Rating:</span>
                                                    <div class="rating-stars">
                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                            <i class="fas fa-star <?php echo $i <= $vendor_data['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                                        <?php endfor; ?>
                                                    </div>
                                                    <span class="rating-value"><?php echo $vendor_data['rating']; ?>/5</span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Follow Section -->
                                        <div class="col-lg-3 col-md-3">
                                            <div class="follow-section">
                                                <button class="follow-btn mb-3">
                                                    <i class="fas fa-user-plus mr-2"></i>Follow
                                                </button>
                                                <div class="follower-count">
                                                    <i class="fas fa-users mr-2"></i>
                                                    <?php echo number_format($vendor_data['followers']); ?> Followers
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Actions Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shop-profile-card">
                                <div class="card-body py-3">
                                    <div class="action-buttons text-center">
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-primary mx-2 active" id="salesProductsBtn">
                                                <i class="fas fa-shopping-cart mr-2"></i>Sales Products
                                            </button>
                                            <button class="btn btn-info mx-2" id="ratingBtn">
                                                <i class="fas fa-star mr-2"></i>Rating
                                            </button>
                                            <button class="btn btn-success mx-2" id="feedbackBtn">
                                                <i class="fas fa-comment-dots mr-2"></i>Feedback
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Section -->
                    <div class="row" id="productsSection">
                        <div class="col-12">
                            <div class="card shop-profile-card mb-4">
                                <div class="section-header d-flex flex-row align-items-center justify-content-between">
                                    <h2 class="section-title">My Products</h2>
                                    
                                    <!-- Search and Sort Controls -->
                                    <div class="controls-container">
                                        <!-- Search -->
                                        <div class="search-box">
                                            <i class="fas fa-search search-icon"></i>
                                            <input type="text" class="form-control" placeholder="Search products..." id="productSearch">
                                        </div>
                                        
                                        <!-- Sort Dropdown -->
                                        <div class="sort-dropdown dropdown">
                                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="sortDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-sort mr-2"></i>Sort By
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="sortDropdown">
                                                <a class="dropdown-item" href="#" data-sort="newest">
                                                    <i class="fas fa-clock mr-2"></i>Newest First
                                                </a>
                                                <a class="dropdown-item" href="#" data-sort="oldest">
                                                    <i class="fas fa-history mr-2"></i>Oldest First
                                                </a>
                                                <a class="dropdown-item" href="#" data-sort="name">
                                                    <i class="fas fa-font mr-2"></i>Name A-Z
                                                </a>
                                                <a class="dropdown-item" href="#" data-sort="price-low">
                                                    <i class="fas fa-arrow-down-wide-short mr-2"></i>Price: Low to High
                                                </a>
                                                <a class="dropdown-item" href="#" data-sort="price-high">
                                                    <i class="fas fa-arrow-up-wide-short mr-2"></i>Price: High to Low
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-body">
                                    <div class="row" id="productsContainer">
                                        <!-- Product items will be loaded here dynamically -->
                                        <?php
                                        // Load products from database
                                        if($vendor_id) {
                                            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                                            if(!$conn->connect_error) {
                                                $prod_stmt = $conn->prepare("SELECT p.*, COUNT(pv.id) as variant_count, MIN(pv.price) as min_price, MAX(pv.price) as max_price FROM products p LEFT JOIN product_variants pv ON p.id = pv.product_id WHERE p.vendor_id = ? GROUP BY p.id ORDER BY p.created_at DESC");
                                                if ($prod_stmt) {
                                                    $prod_stmt->bind_param("i", $vendor_id);
                                                    $prod_stmt->execute();
                                                    $prod_result = $prod_stmt->get_result();
                                                    
                                                    if($prod_result->num_rows > 0) {
                                                        while($product = $prod_result->fetch_assoc()) {
                                                            echo '<div class="col-xl-3 col-md-6 mb-4 product-item" data-name="' . strtolower(htmlspecialchars($product['name'])) . '" data-price="' . $product['min_price'] . '">';
                                                            echo '    <div class="card product-card h-100">';
                                                            echo '        <img src="https://via.placeholder.com/300x200/e9ecef/6c757d?text=Product+Image" class="card-img-top product-image" alt="' . htmlspecialchars($product['name']) . '">';
                                                            echo '        <div class="card-body d-flex flex-column">';
                                                            echo '            <h5 class="product-title">' . htmlspecialchars($product['name']) . '</h5>';
                                                            echo '            <p class="product-description flex-grow-1">' . (strlen($product['description']) > 100 ? substr(htmlspecialchars($product['description']), 0, 100) . '...' : htmlspecialchars($product['description'])) . '</p>';
                                                            echo '            <div class="mt-auto">';
                                                            echo '                <div class="d-flex justify-content-between align-items-center mb-3">';
                                                            echo '                    <span class="product-price">₱' . number_format($product['min_price'], 2) . '</span>';
                                                            if($product['min_price'] != $product['max_price']) {
                                                                echo '                    <span class="price-range">to ₱' . number_format($product['max_price'], 2) . '</span>';
                                                            }
                                                            echo '                </div>';
                                                            echo '                <div class="d-flex justify-content-between align-items-center">';
                                                            echo '                    <button class="btn btn-outline-primary view-details-btn">View Details</button>';
                                                            echo '                    <span class="badge variant-badge badge-info">' . $product['variant_count'] . ' variants</span>';
                                                            echo '                </div>';
                                                            echo '            </div>';
                                                            echo '        </div>';
                                                            echo '    </div>';
                                                            echo '</div>';
                                                        }
                                                    } else {
                                                        echo '<div class="col-12 empty-state">';
                                                        echo '    <div class="empty-icon">';
                                                        echo '        <i class="fas fa-box-open"></i>';
                                                        echo '    </div>';
                                                        echo '    <h3 class="empty-title">No products added yet</h3>';
                                                        echo '    <p class="empty-text">Start adding products to showcase your business and attract customers</p>';
                                                        echo '    <a href="add-product.php" class="btn add-product-btn">';
                                                        echo '        <i class="fas fa-plus mr-2"></i>Add Your First Product';
                                                        echo '    </a>';
                                                        echo '</div>';
                                                    }
                                                    $prod_stmt->close();
                                                }
                                                $conn->close();
                                            }
                                        }
                                        ?>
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
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>
    
    <!-- Custom CSS for professional shop profile -->
    <style>
        /* Professional color palette */
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --light-color: #f8f9fc;
            --dark-color: #5a5c69;
        }
        
        /* Enhanced shop profile styling */
        .shop-profile-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            transition: all 0.3s ease;
        }
        
        .shop-profile-card:hover {
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.2);
            transform: translateY(-2px);
        }
        
        /* Business logo styling */
        .business-logo {
            width: 140px;
            height: 140px;
            border: 4px solid #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            transition: all 0.3s ease;
        }
        
        .business-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.25);
        }
        
        /* Business info styling */
        .business-name {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }
        
        .business-detail {
            font-size: 1rem;
            color: var(--secondary-color);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }
        
        .business-detail i {
            width: 20px;
            margin-right: 0.75rem;
            color: var(--primary-color);
        }
        
        /* Rating stars */
        .rating-display {
            margin: 1rem 0;
        }
        
        .rating-stars i {
            font-size: 1.25rem;
            margin-right: 0.25rem;
            transition: all 0.2s ease;
        }
        
        .rating-value {
            font-weight: 600;
            color: var(--dark-color);
            margin-left: 0.5rem;
        }
        
        /* Action buttons */
        .action-buttons .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 0.125rem 0.25rem 0 rgba(58, 59, 69, 0.2);
        }
        
        .action-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 0.5rem 0 rgba(58, 59, 69, 0.3);
        }
        
        .action-buttons .btn.active {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        /* Follow section */
        .follow-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2e59d9 100%);
            border-radius: 10px;
            padding: 1.5rem;
            color: white;
            text-align: center;
        }
        
        .follow-btn {
            background: white;
            color: var(--primary-color);
            border: none;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 0.25rem 0.5rem 0 rgba(0, 0, 0, 0.2);
        }
        
        .follow-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.35rem 0.75rem 0 rgba(0, 0, 0, 0.3);
        }
        
        .follower-count {
            margin-top: 1rem;
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        /* Product section styling */
        .section-header {
            background: linear-gradient(90deg, var(--light-color) 0%, #eef2f9 100%);
            border-bottom: 1px solid #e3e6f0;
            padding: 1.25rem 1.5rem;
            border-radius: 12px 12px 0 0;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-color);
            margin: 0;
        }
        
        /* Search and sort controls */
        .controls-container {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .search-box {
            position: relative;
            flex: 1;
            max-width: 300px;
        }
        
        .search-box input {
            border-radius: 50px;
            padding: 0.75rem 1.5rem 0.75rem 3rem;
            border: 1px solid #d1d3e2;
            transition: all 0.3s ease;
        }
        
        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
        }
        
        .sort-dropdown .btn {
            border-radius: 50px;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
        }
        
        /* Product cards */
        .product-card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.25rem 2rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .product-image {
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
            line-height: 1.4;
        }
        
        .product-description {
            color: var(--secondary-color);
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 1rem;
        }
        
        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .price-range {
            font-size: 0.85rem;
            color: var(--secondary-color);
        }
        
        .view-details-btn {
            border-radius: 50px;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            transition: all 0.3s ease;
        }
        
        .variant-badge {
            border-radius: 50px;
            font-weight: 600;
            padding: 0.35rem 0.85rem;
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
        }
        
        .empty-icon {
            font-size: 4rem;
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
        }
        
        .empty-text {
            color: var(--secondary-color);
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .add-product-btn {
            background: linear-gradient(90deg, var(--primary-color) 0%, #2e59d9 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 0.875rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 0.25rem 0.5rem 0 rgba(78, 115, 223, 0.4);
        }
        
        .add-product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.35rem 0.75rem 0 rgba(78, 115, 223, 0.6);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .business-name {
                font-size: 1.5rem;
            }
            
            .controls-container {
                flex-direction: column;
                align-items: stretch;
                gap: 0.75rem;
            }
            
            .search-box {
                max-width: none;
            }
        }
    </style>
    
    <!-- Custom scripts for shop profile -->
    <script>
        $(document).ready(function() {
            // Toggle sections based on button clicks
            $('#salesProductsBtn').click(function() {
                $('#productsSection').show();
                $(this).addClass('active');
                $('#ratingBtn, #feedbackBtn').removeClass('active');
            });
            
            $('#ratingBtn').click(function() {
                $('#productsSection').hide();
                $(this).addClass('active');
                $('#salesProductsBtn, #feedbackBtn').removeClass('active');
                // Show rating section here
                alert('Rating section would be displayed here');
            });
            
            $('#feedbackBtn').click(function() {
                $('#productsSection').hide();
                $(this).addClass('active');
                $('#salesProductsBtn, #ratingBtn').removeClass('active');
                // Show feedback section here
                alert('Feedback section would be displayed here');
            });
            
            // Search functionality
            $('#productSearch').on('keyup', function() {
                var searchTerm = $(this).val().toLowerCase();
                $('.product-item').each(function() {
                    var productName = $(this).data('name');
                    if (productName.indexOf(searchTerm) > -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
            
            // Sort functionality
            $('.dropdown-item[data-sort]').click(function(e) {
                e.preventDefault();
                var sortBy = $(this).data('sort');
                var $container = $('#productsContainer');
                var $items = $('.product-item').detach();
                
                if (sortBy === 'newest') {
                    $items.sort(function(a, b) {
                        return $(b).data('date-added') - $(a).data('date-added');
                    });
                } else if (sortBy === 'oldest') {
                    $items.sort(function(a, b) {
                        return $(a).data('date-added') - $(b).data('date-added');
                    });
                } else if (sortBy === 'name') {
                    $items.sort(function(a, b) {
                        return $(a).data('name').localeCompare($(b).data('name'));
                    });
                } else if (sortBy === 'price-low') {
                    $items.sort(function(a, b) {
                        return parseFloat($(a).data('price')) - parseFloat($(b).data('price'));
                    });
                } else if (sortBy === 'price-high') {
                    $items.sort(function(a, b) {
                        return parseFloat($(b).data('price')) - parseFloat($(a).data('price'));
                    });
                }
                
                $container.append($items);
                
                // Update dropdown button text
                $('#sortDropdown').html('<i class="fas fa-sort mr-1"></i>' + $(this).text());
            });
        });
    </script>

</body>

</html>
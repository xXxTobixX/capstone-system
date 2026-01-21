<?php 
include 'customer-header.php'; 
include 'customer-sidebar.php'; 

// Database connection
require_once '../config/database.php';
require_once '../includes/utils.php';

$pdo = getConnection();

// Get search term and category filter from GET parameters
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$categoryId = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Fetch categories
$category_stmt = $pdo->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY name ASC");
$category_stmt->execute();
$categories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);

// Build the query based on search and category filters
$query = "
    SELECT p.*, 
           u.first_name as vendor_first_name,
           u.last_name as vendor_last_name,
           COUNT(pi.id) as image_count,
           COUNT(pv.id) as variant_count,
           MIN(pv.price) as min_price,
           MAX(pv.price) as max_price,
           SUM(pv.stock_quantity) as total_stock
    FROM products p
    LEFT JOIN users u ON p.vendor_id = u.id
    LEFT JOIN product_images pi ON p.id = pi.product_id
    LEFT JOIN product_variants pv ON p.id = pv.product_id";

// Add WHERE clause based on filters
$whereConditions = ["p.status = 'active'"];

if (!empty($searchTerm)) {
    $whereConditions[] = "(p.name LIKE :search OR p.description LIKE :search)";
}

$query .= " WHERE " . implode(" AND ", $whereConditions);

$query .= " GROUP BY p.id ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($query);

// Bind parameters if search term exists
if (!empty($searchTerm)) {
    $stmt->bindValue(':search', '%' . $searchTerm . '%');
}

$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <?php include 'customer-topbar.php'; ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">
            
            <!-- Search and Filter Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8 mb-3 mb-md-0">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control form-control-sm" id="searchInput" value="<?php echo htmlspecialchars($searchTerm); ?>" placeholder="Search products..." aria-label="Search products">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary btn-sm" type="button" id="searchButton">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-control form-control-sm" id="categoryFilter">
                                        <option value="">All Categories</option>
                                        <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" <?php echo ($categoryId == $category['id'] ? 'selected' : ''); ?>><?php echo htmlspecialchars($category['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Row -->
            <div class="row">
                <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                <div class="col-xl-3 col-md-4 mb-4">
                    <div class="card h-100 position-relative card-hover-effect" style="cursor: pointer;" onclick="openProductModal(<?php echo $product['id']; ?>)">
                        <!-- Stock badge at top right of card -->
                        <div class="position-absolute top-0 end-0 m-2" style="z-index: 10;">
                            <?php 
                            if ($product['total_stock'] <= 0) {
                                echo '<span class="badge bg-danger">Out of Stock</span>';
                            } elseif ($product['total_stock'] <= 10) {
                                echo '<span class="badge bg-warning text-dark">Low Stock: ' . $product['total_stock'] . '</span>';
                            } else {
                                echo '<span class="badge bg-success text-white">In Stock: ' . $product['total_stock'] . '</span>';
                            }
                            ?>
                        </div>
                        <?php
                        // Get primary image for the product
                        $image_stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order LIMIT 1");
                        $image_stmt->execute([$product['id']]);
                        $primary_image = $image_stmt->fetchColumn();
                        ?>
                        <img class="card-img-top" src="<?php echo $primary_image ? htmlspecialchars($primary_image) : 'https://placehold.co/250x180'; ?>" alt="Product Image" style="height: 150px; object-fit: cover;">
                        <div class="card-body p-3">
                            <h5 class="card-title" style="font-size: 0.7rem; height: 2.5em; overflow: hidden;"><?php echo htmlspecialchars($product['name']); ?></h5>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <p class="card-text m-0" style="font-size: 0.9rem;">
                                    <strong>₱<?php 
                                    if ($product['min_price'] == $product['max_price']) {
                                        echo number_format($product['min_price'], 2);
                                    } else {
                                        echo number_format($product['min_price'], 2) . ' - ₱' . number_format($product['max_price'], 2);
                                    }
                                    ?></strong>
                                </p>
                                <div class="rating">
                                    <?php 
                                    // Set default rating since reviews table doesn't exist
                                    $avgRating = 0;
                                    // If there's a rating column in products table, use that instead
                                    if(isset($product['rating'])) {
                                        $avgRating = $product['rating'];
                                    }
                                    // Display a single star with the rating points
                                    ?>
                                    <i class="fas fa-star text-warning"></i>
                                    <small><?php echo number_format($avgRating, 1); ?>/5.0</small>
                                </div>
                            </div>
                            
                            <div class="row g-1">
                                <div class="col">
                                    <a href="shopping-cart.php" class="btn btn-primary btn-sm w-100" style="font-size: 0.85rem; padding: 0.35rem 0.5rem;" title="Add to Cart">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                </div>
                                <div class="col">
                                    <a href="shopping-cart.php" class="btn btn-success btn-sm w-100" style="font-size: 0.85rem; padding: 0.35rem 0.5rem;" title="Buy Now">
                                        <i class="fas fa-shopping-bag"></i>
                                    </a>
                                </div>
                                <div class="col">
                                    <a href="wishlist.php" class="btn btn-outline-danger btn-sm w-100" style="font-size: 0.85rem; padding: 0.35rem 0.5rem;" title="Add to Wishlist">
                                        <i class="fas fa-heart"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-boxes fa-3x text-gray-400 mb-3"></i>
                        <h5>No products found</h5>
                        <p>There are currently no products matching your search criteria.</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Pagination -->
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include 'customer-footer.php'; ?>
    
    <style>
        .card-hover-effect {
            transition: all 0.3s ease;
            background: #ffffff;
            border: 1px solid #e3e6f0;
            border-radius: 8px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .card-hover-effect:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.25rem 1.75rem 0 rgba(58, 59, 69, 0.25);
        }
    </style>
    
    <!-- Product Detail Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productModalLabel">Product Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="productModalBody">
                    <!-- Product details will be loaded here dynamically -->
                    <div class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Add to Cart</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Function to filter by category
        function filterByCategory(categoryId) {
            // Redirect to same page with category parameter
            let url = new URL(window.location.href);
            if(categoryId > 0) {
                url.searchParams.set('category', categoryId);
            } else {
                url.searchParams.delete('category');
            }
            url.searchParams.delete('search'); // Clear search when changing category
            
            window.location.href = url.toString();
        }
        
        // Add event listener for search functionality
        document.getElementById('searchButton').addEventListener('click', function() {
            const searchTerm = document.getElementById('searchInput').value.trim();
            
            // Redirect to same page with search parameter
            let url = new URL(window.location.href);
            if(searchTerm) {
                url.searchParams.set('search', searchTerm);
            } else {
                url.searchParams.delete('search');
            }
            url.searchParams.delete('category'); // Clear category when searching
            
            window.location.href = url.toString();
        });
        
        // Allow pressing Enter in search input
        document.getElementById('searchInput').addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                const searchTerm = this.value.trim();
                
                // Redirect to same page with search parameter
                let url = new URL(window.location.href);
                if(searchTerm) {
                    url.searchParams.set('search', searchTerm);
                } else {
                    url.searchParams.delete('search');
                }
                url.searchParams.delete('category'); // Clear category when searching
                
                window.location.href = url.toString();
            }
        });
        
        // Add event listener for category filter dropdown
        document.getElementById('categoryFilter').addEventListener('change', function() {
            const categoryId = this.value;
            
            // Redirect to same page with category parameter
            let url = new URL(window.location.href);
            if(categoryId) {
                url.searchParams.set('category', categoryId);
            } else {
                url.searchParams.delete('category');
            }
            url.searchParams.delete('search'); // Clear search when changing category
            
            window.location.href = url.toString();
        });
        
        // Function to open product modal
        function openProductModal(productId) {
            // Show loading state
            document.getElementById('productModalBody').innerHTML = `
                <div class="text-center py-4">
                    <div class="d-flex justify-content-center align-items-center">
                        <i class="fas fa-sync-alt text-primary" style="font-size: 2rem; animation: spin 1s linear infinite;"></i>
                    </div>
                    <p class="mt-3 mb-0">Loading product details...</p>
                </div>
            `;
            
            // Show the modal using jQuery (compatible with older Bootstrap versions)
            $('#productModal').modal('show');
            
            // Fetch actual product data via AJAX
            $.ajax({
                url: '../includes/get_product_details.php',
                type: 'GET',
                data: {id: productId},
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        const product = response.data;
                        let productImages = '';
                        
                        // Build image carousel if images exist
                        if(product.images && product.images.length > 0) {
                            productImages = `
                                <div id="productImageCarousel" class="carousel slide mb-3" data-ride="carousel">
                                    <div class="carousel-inner">
                            `;
                            product.images.forEach((image, index) => {
                                const activeClass = index === 0 ? 'active' : '';
                                productImages += `
                                    <div class="carousel-item ${activeClass}">
                                        <img src="${image.image_path}" class="d-block w-100" style="height: 300px; object-fit: cover;" alt="Product Image">
                                    </div>
                                `;
                            });
                            productImages += `
                                    </div>
                                    <a class="carousel-control-prev" href="#productImageCarousel" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="carousel-control-next" href="#productImageCarousel" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </div>
                            `;
                        } else {
                            productImages = `<img src="https://placehold.co/400x300" class="d-block w-100" style="height: 300px; object-fit: cover;" alt="No Image Available">`;
                        }
                        
                        // Build variants table if variants exist
                        let variantsHtml = '';
                        if(product.variants && product.variants.length > 0) {
                            variantsHtml = `
                                <h5 class="mt-3">Available Variants</h5>
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Variant</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                            `;
                            product.variants.forEach(variant => {
                                variantsHtml += `
                                    <tr>
                                        <td>${variant.variant_name || 'Default'}</td>
                                        <td>₱${parseFloat(variant.price).toFixed(2)}</td>
                                        <td>${variant.stock_quantity}</td>
                                    </tr>
                                `;
                            });
                            variantsHtml += `
                                    </tbody>
                                </table>
                            `;
                        }
                        
                        // Build the modal content with real data
                        document.getElementById('productModalBody').innerHTML = `
                            <div class="row">
                                <div class="col-md-6">
                                    ${productImages}
                                </div>
                                <div class="col-md-6">
                                    <h4>${product.name}</h4>
                                    <p class="text-muted">Vendor: ${product.vendor_first_name} ${product.vendor_last_name}</p>
                                    <p class="lead">₱${product.min_price ? parseFloat(product.min_price).toFixed(2) : '0.00'}
                                    ${product.max_price && product.max_price != product.min_price ? ' - ₱' + parseFloat(product.max_price).toFixed(2) : ''}</p>
                                    <div class="rating mb-2">
                                        <i class="fas fa-star text-warning"></i>
                                        <small>${product.rating ? parseFloat(product.rating).toFixed(1) : '0.0'}/5.0</small>
                                    </div>
                                    <p class="mt-3">${product.description || 'No description available.'}</p>
                                    <div class="mb-3">
                                        <strong>Availability:</strong> 
                                        ${product.total_stock > 0 ? 
                                            (product.total_stock <= 10 ? 
                                                `<span class="badge bg-warning text-dark">Low Stock: ${product.total_stock}</span>` : 
                                                `<span class="badge bg-success text-white">In Stock: ${product.total_stock}</span>`
                                            ) : 
                                            `<span class="badge bg-danger text-white">Out of Stock</span>`
                                        }
                                    </div>
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-primary" onclick="addToCart(${product.id})">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                        <button class="btn btn-success" onclick="buyNow(${product.id})">
                                            <i class="fas fa-shopping-bag"></i> Buy Now
                                        </button>
                                    </div>
                                </div>
                            </div>
                            ${variantsHtml}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h5>Additional Information</h5>
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>Category</strong></td>
                                            <td>${product.category_name || 'General'}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status</strong></td>
                                            <td>${product.status}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Date Added</strong></td>
                                            <td>${new Date(product.created_at).toLocaleDateString()}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        `;
                    } else {
                        document.getElementById('productModalBody').innerHTML = `
                            <div class="text-center py-4">
                                <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                                <p class="mb-0">Failed to load product details. Please try again.</p>
                            </div>
                        `;
                    }
                },
                error: function(xhr, status, error) {
                    document.getElementById('productModalBody').innerHTML = `
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle text-warning fa-3x mb-3"></i>
                            <p class="mb-0">An error occurred while loading product details.</p>
                        </div>
                    `;
                }
            });
        }
        
        // Helper functions for add to cart and buy now
        function addToCart(productId) {
            // Placeholder function - would connect to actual cart functionality
            alert('Added to cart: ' + productId);
        }
        
        function buyNow(productId) {
            // Placeholder function - would connect to checkout process
            alert('Proceeding to buy: ' + productId);
        }
    </script>
    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.js"></script>
</body>

</html>
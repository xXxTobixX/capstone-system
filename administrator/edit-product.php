<?php 
include 'admin-header.php';
include 'admin-sidebar.php';

// Database connection
require_once '../config/database.php';
require_once '../includes/utils.php';



$pdo = getConnection();

// Get product ID from URL parameter
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: all-products-list.php');
    exit();
}

// Fetch product details
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: all-products-list.php');
    exit();
}

// Fetch product images
$image_stmt = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY is_primary DESC, sort_order ASC");
$image_stmt->execute([$product_id]);
$product_images = $image_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch product variants
$variant_stmt = $pdo->prepare("SELECT pv.*, pi.image_path FROM product_variants pv LEFT JOIN product_images pi ON pv.image_id = pi.id WHERE pv.product_id = ? ORDER BY pv.id");
$variant_stmt->execute([$product_id]);
$product_variants = $variant_stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        // Update product details
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $category = $_POST['category'] ?? '';
        $sku = $_POST['sku'] ?? '';
        $status = $_POST['status'] ?? 'active';
        
        if (empty($sku)) {
            $sku = generateSKU($product['vendor_id'], $name);
        }
        
        // Update main product
        $update_stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, category = ?, sku = ?, status = ?, updated_at = NOW() WHERE id = ?");
        $update_stmt->execute([$name, $description, $category, $sku, $status, $product_id]);
        
        // Handle video upload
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
                    $update_video_stmt = $pdo->prepare("UPDATE products SET video_path = ? WHERE id = ?");
                    $update_video_stmt->execute([$target_path, $product_id]);
                }
            }
        }
        
        // Handle image removal
        if (!empty($_POST['images_to_remove'])) {
            $images_to_remove = explode(',', $_POST['images_to_remove']);
            foreach ($images_to_remove as $image_id) {
                $image_id = intval(trim($image_id));
                
                // Get image path
                $get_image_stmt = $pdo->prepare("SELECT image_path FROM product_images WHERE id = ? AND product_id = ?");
                $get_image_stmt->execute([$image_id, $product_id]);
                $image_record = $get_image_stmt->fetch();
                
                if ($image_record) {
                    // Delete file
                    if (file_exists($image_record['image_path'])) {
                        unlink($image_record['image_path']);
                    }
                    
                    // Delete from database
                    $delete_image_stmt = $pdo->prepare("DELETE FROM product_images WHERE id = ?");
                    $delete_image_stmt->execute([$image_id]);
                }
            }
        }
        
        // Handle new image uploads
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
                            $is_primary = (count($product_images) == 0 && $i == 0) ? 1 : 0;
                            $image_stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, ?, ?)");
                            $image_stmt->execute([$product_id, $target_path, $is_primary, count($product_images) + $i]);
                        }
                    }
                }
            }
        }
        
        // Handle variants update
        if (isset($_POST['variants']) && is_array($_POST['variants'])) {
            // Delete existing variants
            $delete_variants_stmt = $pdo->prepare("DELETE FROM product_variants WHERE product_id = ?");
            $delete_variants_stmt->execute([$product_id]);
            
            // Insert new variants
            foreach ($_POST['variants'] as $variant_data) {
                $price = floatval($variant_data['price']);
                $stock = intval($variant_data['stock']);
                
                if ($price > 0 && $stock >= 0) {
                    $variant_stmt = $pdo->prepare("INSERT INTO product_variants (product_id, price, stock_quantity) VALUES (?, ?, ?)");
                    $variant_stmt->execute([$product_id, $price, $stock]);
                }
            }
        }
        
        $pdo->commit();
        $success_message = "Product updated successfully!";
        
        // Refresh product data
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch (Exception $e) {
        $pdo->rollback();
        $error_message = "Error updating product: " . $e->getMessage();
    }
}
?>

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
                        <h1 class="h3 mb-0 text-gray-800">Edit Product</h1>
                        <div>
                            <a href="view-product.php?id=<?php echo $product['id']; ?>" class="btn btn-info btn-sm mr-2">
                                <i class="fas fa-eye"></i> View Product
                            </a>
                            <a href="all-products-list.php" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Products
                            </a>
                        </div>
                    </div>

                    <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo $error_message; ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
                                </div>
                                <div class="card-body">
                                    <form method="POST" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Product Name *</label>
                                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="category">Category *</label>
                                                    <select class="form-control" id="category" name="category" required>
                                                        <option value="">Select Category</option>
                                                        <?php foreach ($categories as $category): ?>
                                                        <option value="<?php echo htmlspecialchars($category['name']); ?>" <?php echo $product['category'] === $category['name'] ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($category['name']); ?>
                                                        </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="sku">SKU</label>
                                                    <input type="text" class="form-control" id="sku" name="sku" value="<?php echo htmlspecialchars($product['sku'] ?? ''); ?>">
                                                    <small class="form-text text-muted">Leave blank to auto-generate</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="status">Status</label>
                                                    <select class="form-control" id="status" name="status">
                                                        <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                        <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                                        </div>
                                        
                                        <hr>
                                        
                                        <h5 class="mb-3">Media</h5>
                                        
                                        <div class="form-group">
                                            <label>Current Images</label>
                                            <div class="row">
                                                <?php foreach ($product_images as $index => $image): ?>
                                                <div class="col-md-3 mb-3">
                                                    <div class="card">
                                                        <img src="<?php echo '../' . ltrim($image['image_path'], '/'); ?>" class="card-img-top" style="height: 150px; object-fit: cover;">
                                                        <div class="card-body text-center p-2">
                                                            <?php if ($image['is_primary'] == 1): ?>
                                                            <span class="badge badge-primary mb-1">Primary</span>
                                                            <?php endif; ?>
                                                            <br>
                                                            <button type="button" class="btn btn-danger btn-sm remove-image" data-image-id="<?php echo $image['id']; ?>">
                                                                <i class="fas fa-trash"></i> Remove
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                            <input type="hidden" name="images_to_remove" id="images_to_remove" value="">
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="product_images">Add More Images</label>
                                            <input type="file" class="form-control-file" id="product_images" name="product_images[]" multiple accept="image/*">
                                            <small class="form-text text-muted">Hold Ctrl to select multiple images</small>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="product_video">Product Video</label>
                                            <input type="file" class="form-control-file" id="product_video" name="product_video" accept="video/*">
                                            <?php if (!empty($product['video_path'])): ?>
                                            <small class="form-text text-muted">Current video: <?php echo basename($product['video_path']); ?></small>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <hr>
                                        
                                        <h5 class="mb-3">Product Variants</h5>
                                        <div id="variants-container">
                                            <?php if (count($product_variants) > 0): ?>
                                                <?php foreach ($product_variants as $index => $variant): ?>
                                                <div class="variant-row row mb-3">
                                                    <div class="col-md-5">
                                                        <input type="number" class="form-control" name="variants[<?php echo $index; ?>][price]" placeholder="Price" step="0.01" min="0" value="<?php echo $variant['price']; ?>" required>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <input type="number" class="form-control" name="variants[<?php echo $index; ?>][stock]" placeholder="Stock Quantity" min="0" value="<?php echo $variant['stock_quantity']; ?>" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-danger btn-block remove-variant"><i class="fas fa-trash"></i></button>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                            <div class="variant-row row mb-3">
                                                <div class="col-md-5">
                                                    <input type="number" class="form-control" name="variants[0][price]" placeholder="Price" step="0.01" min="0" required>
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="number" class="form-control" name="variants[0][stock]" placeholder="Stock Quantity" min="0" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger btn-block remove-variant"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <button type="button" class="btn btn-success" id="add-variant">
                                            <i class="fas fa-plus"></i> Add Variant
                                        </button>
                                        
                                        <hr>
                                        
                                        <div class="form-group text-right">
                                            <a href="all-products-list.php" class="btn btn-secondary mr-2">Cancel</a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Update Product
                                            </button>
                                        </div>
                                    </form>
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

    <script>
        $(document).ready(function() {
            // Remove image functionality
            $('.remove-image').click(function() {
                var imageId = $(this).data('image-id');
                var currentRemoved = $('#images_to_remove').val();
                
                if (currentRemoved) {
                    $('#images_to_remove').val(currentRemoved + ',' + imageId);
                } else {
                    $('#images_to_remove').val(imageId);
                }
                
                $(this).closest('.col-md-3').remove();
            });
            
            // Add variant functionality
            var variantIndex = <?php echo count($product_variants); ?>;
            $('#add-variant').click(function() {
                var newRow = `
                    <div class="variant-row row mb-3">
                        <div class="col-md-5">
                            <input type="number" class="form-control" name="variants[${variantIndex}][price]" placeholder="Price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-5">
                            <input type="number" class="form-control" name="variants[${variantIndex}][stock]" placeholder="Stock Quantity" min="0" required>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-block remove-variant"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                `;
                $('#variants-container').append(newRow);
                variantIndex++;
            });
            
            // Remove variant functionality
            $(document).on('click', '.remove-variant', function() {
                $(this).closest('.variant-row').remove();
            });
        });
    </script>

</body>

</html>
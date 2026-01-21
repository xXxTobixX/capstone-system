<?php 
include 'vendors-header.php';
require_once __DIR__ . '/../vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorPNG;

// Function to generate barcode image
function generateBarcodeImage($code) {
    try {
        $generator = new BarcodeGeneratorPNG();
        $barcodeData = $generator->getBarcode($code, $generator::TYPE_CODE_128, 2, 30);
        
        // Encode to base64 for displaying in img tag
        $base64Barcode = base64_encode($barcodeData);
        return 'data:image/png;base64,' . $base64Barcode;
    } catch (Exception $e) {
        return null;
    }
}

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
    SELECT p.* 
    FROM products p
    WHERE p.id = ? AND p.vendor_id = ?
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

?>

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
                <h1 class="h3 mb-0 text-gray-800">Edit Product</h1>
            </div>

            <!-- Product Form -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
                        </div>
                        <div class="card-body">
                            <form id="productForm" enctype="multipart/form-data" method="POST" action="../includes/update_product.php">

                                <!-- Hidden fields for product ID and images to remove -->
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="images_to_remove" id="imagesToRemoveField" value="">

                                <!-- Basic Product Information Section -->
                                <div class="form-group">
                                    <h5 class="mb-3" style="color: #5a5c69;">Basic Product Information</h5>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <label for="productName">Product Name <span class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" id="productName" name="name" placeholder="Enter product name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label for="productCategory">Product Category <span class="required-asterisk">*</span></label>
                                            <select class="form-control" id="productCategory" name="category" required>
                                                <option value="">Select Category</option>
                                                <option value="Food & Beverages" <?php echo ($product['category'] == 'Food & Beverages') ? 'selected' : ''; ?>>Food & Beverages</option>
                                                <option value="Electronics" <?php echo ($product['category'] == 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                                                <option value="Clothing & Accessories" <?php echo ($product['category'] == 'Clothing & Accessories') ? 'selected' : ''; ?>>Clothing & Accessories</option>
                                                <option value="Home & Living" <?php echo ($product['category'] == 'Home & Living') ? 'selected' : ''; ?>>Home & Living</option>
                                                <option value="Health & Beauty" <?php echo ($product['category'] == 'Health & Beauty') ? 'selected' : ''; ?>>Health & Beauty</option>
                                                <option value="Sports & Outdoors" <?php echo ($product['category'] == 'Sports & Outdoors') ? 'selected' : ''; ?>>Sports & Outdoors</option>
                                                <option value="Toys & Games" <?php echo ($product['category'] == 'Toys & Games') ? 'selected' : ''; ?>>Toys & Games</option>
                                                <option value="Books & Stationery" <?php echo ($product['category'] == 'Books & Stationery') ? 'selected' : ''; ?>>Books & Stationery</option>
                                                <option value="Automotive" <?php echo ($product['category'] == 'Automotive') ? 'selected' : ''; ?>>Automotive</option>
                                                <option value="Other" <?php echo ($product['category'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="productStatus">Product Status</label>
                                            <select class="form-control" id="productStatus" name="status">
                                                <option value="active" <?php echo ($product['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                                <option value="inactive" <?php echo ($product['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group mt-3">
                                        <label for="productDescription">Product Description <span class="required-asterisk">*</span></label>
                                        <textarea class="form-control" id="productDescription" name="description" rows="4" placeholder="Enter product description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                                    </div>

                                    <label for="productSKU">Product SKU/Barcode <span class="required-asterisk">*</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="productSKU" name="sku" placeholder="Enter product SKU" value="<?php echo htmlspecialchars($product['sku']); ?>" required>
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button" id="generateSKU">Generate</button>
                                        </div>
                                    </div>
                                    <small class="sku-info">Current SKU format</small>

                                    <!-- Integrated Barcode Preview Section -->
                                    <div class="mt-3 barcode-integrated-container">
                                        <label>Barcode Preview</label>
                                        <div class="border rounded p-3 bg-light d-flex flex-column align-items-center" id="barcodeDisplay" style="min-height: 100px; display: flex; align-items: center; justify-content: center;">
                                            <?php if (!empty($product['sku'])): ?>
                                                <img src="../includes/generate_barcode.php?code=<?php echo urlencode($product['sku']); ?>" alt="Barcode: <?php echo htmlspecialchars($product['sku']); ?>" style="max-width: 200px; height: auto; margin-top: 10px; cursor: pointer; border: 1px solid #ddd; padding: 5px; border-radius: 4px;" class="clickable-barcode">
                                                <div id="barcodeValue" class="mt-2"><small class="text-muted">SKU: <?php echo htmlspecialchars($product['sku']); ?></small></div>
                                            <?php else: ?>
                                                <small class="text-muted">Enter an SKU to see the barcode preview</small>
                                                <div id="barcodeValue" class="mt-2"></div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Full-size Barcode Preview Modal-->
                                        <div id="fullBarcodeModal" class="full-barcode-modal" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8);">
                                            <div class="full-barcode-content" style="position: relative; margin: 5% auto; padding: 20px; width: 80%; text-align: center; background-color: white; border-radius: 8px;">
                                                <span id="closeFullBarcode" class="close-full-barcode" style="position: absolute; top: 10px; right: 15px; font-size: 28px; font-weight: bold; cursor: pointer;">&times;</span>
                                                <img id="fullBarcodeImage" src="" alt="Full Size Barcode" style="max-width: 100%; height: auto;">
                                                <div id="fullBarcodeText" class="mt-2" style="font-weight: bold; font-size: 16px;"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <!-- Product Images Section -->
                                <div class="form-group mt-4">
                                    <h5 class="mb-3" style="color: #5a5c69;">Product Images</h5>
                                    <label for="productImages">Upload Additional Product Images (Multiple Selection Allowed)</label>
                                    <div class="upload-area" id="imageUploadArea">
                                        <div class="upload-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <p class="upload-text">Drag & drop images here or <a href="#" id="browseImages">browse files</a></p>
                                        <p class="upload-hint">Supports JPG, PNG, GIF. Maximum 5MB each.</p>
                                        <input type="file" class="upload-input" id="productImages" name="product_images[]" multiple accept="image/*">
                                    </div>

                                    <!-- Existing Image Previews Container -->
                                    <?php if (count($product_images) > 0): ?>
                                    <div class="mt-3">
                                        <h6>Existing Images</h6>
                                        <div id="existingImagePreviews" class="row">
                                            <?php foreach ($product_images as $index => $image): ?>
                                            <div class="col-md-3 mb-3">
                                                <div class="image-preview-card border rounded p-2 h-100 d-flex flex-column">
                                                    <button type="button" class="preview-remove-btn" data-image-id="<?php echo $image['id']; ?>"><i class="fas fa-times"></i></button>
                                                    <img src="<?php echo htmlspecialchars($image['image_path']); ?>" class="img-thumbnail mb-2" style="height: 150px; object-fit: cover;">
                                                    <small class="text-truncate" style="color: #5a5c69;" title="<?php echo basename($image['image_path']); ?>"><?php echo basename($image['image_path']); ?></small>
                                                    <?php if ($index === 0 && count($product_images) > 0): ?>
                                                        <span class="badge badge-primary mt-1">Primary</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <!-- New Image Previews Container -->
                                    <div id="imagePreviews" class="mt-3 row"></div>
                                </div>

                                <!-- Product Video Section -->
                                <div class="form-group mt-4">
                                    <label for="productVideo">Upload Product Video (Optional)</label>
                                    <div class="upload-area" id="videoUploadArea">
                                        <div class="upload-icon">
                                            <i class="fas fa-video"></i>
                                        </div>
                                        <p class="upload-text">Drag & drop video here or <a href="#" id="browseVideo">browse files</a></p>
                                        <p class="upload-hint">Maximum 50MB. Supported: MP4, MOV, AVI.</p>
                                        <input type="file" class="upload-input" id="productVideo" name="product_video" accept="video/*">
                                    </div>
                                    
                                    <!-- Current Video Preview -->
                                    <?php if (!empty($product['video_path'])): ?>
                                    <div class="mt-3">
                                        <h6>Current Video</h6>
                                        <div class="border rounded p-2 bg-light">
                                            <video width="100%" controls class="rounded">
                                                <source src="<?php echo htmlspecialchars($product['video_path']); ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                            <small class="text-muted d-block mt-2"><?php echo basename($product['video_path']); ?></small>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>

                                <hr class="my-4">

                                <!-- Stock Quantity & Price Table Section -->
                                <div class="form-group mt-4">
                                    <h5 class="mb-3" style="color: #5a5c69;">Stock Quantity & Price</h5>
                                    <p style="color: #5a5c69;">Manage different variants of your product with their prices and stock quantities</p>

                                    <div class="table-responsive mt-3">
                                        <table class="table table-bordered" id="priceTable">
                                            <thead>
                                                <tr>
                                                    <th>Image</th>
                                                    <th>Price (PHP)</th>
                                                    <th>Stock Quantity</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody id="priceTableBody">
                                                <?php if (count($product_variants) > 0): ?>
                                                    <?php foreach ($product_variants as $index => $variant): ?>
                                                    <tr>
                                                        <td>
                                                            <select class="form-control image-select" name="variant_image[]">
                                                                <option value="">Select Image</option>
                                                                <?php foreach ($product_images as $image): ?>
                                                                    <option value="<?php echo $image['id']; ?>" <?php echo ($variant['image_id'] == $image['id']) ? 'selected' : ''; ?>><?php echo basename($image['image_path']); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control price-input" name="price[]" min="0" step="0.01" placeholder="0.00" value="<?php echo $variant['price']; ?>" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control stock-input" name="stock_quantity[]" min="0" placeholder="0" value="<?php echo $variant['stock_quantity']; ?>" required>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm remove-row" <?php echo (count($product_variants) == 1) ? 'disabled' : ''; ?>>Remove</button>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                                        <td>
                                                            <select class="form-control image-select" name="variant_image[]">
                                                                <option value="">Select Image</option>
                                                                <?php foreach ($product_images as $image): ?>
                                                                    <option value="<?php echo $image['id']; ?>"><?php echo basename($image['image_path']); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control price-input" name="price[]" min="0" step="0.01" placeholder="0.00" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control stock-input" name="stock_quantity[]" min="0" placeholder="0" required>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-danger btn-sm remove-row" disabled>Remove</button>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                        <button type="button" class="btn btn-primary btn-sm" id="addRowBtn">Add Another Variant</button>
                                    </div>
                                </div>

                                <div class="form-group mt-4 text-right">
                                    <button type="submit" class="btn btn-success btn-lg">Update Product</button>
                                    <a href="products-listed.php" class="btn btn-secondary btn-lg ml-2">Cancel</a>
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

    <?php include 'vendors-footer.php'; ?>

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<style>
    .upload-area {
        border: 2px dashed #ddd;
        border-radius: 8px;
        padding: 30px;
        text-align: center;
        background-color: #fafafa;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }

    .sku-info {
        font-size: 0.8em;
        color: #5a5c69;
        margin-top: 0.25rem;
    }

    .input-group-append .btn {
        height: calc(1.5em + .75rem + 2px);
    }

    .barcode-integrated-container {
        margin-top: 20px;
    }

    .barcode-integrated-container {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    #barcodeDisplay {
        min-width: 200px;
        margin-top: 10px;
    }

    .upload-area:hover {
        border-color: #4e73df;
        background-color: #f0f7ff;
    }

    .upload-area.drag-over {
        border-color: #4e73df;
        background-color: #e6f0ff;
        transform: scale(1.02);
    }

    .upload-icon {
        font-size: 48px;
        color: #5a5c69;
        margin-bottom: 15px;
    }

    .upload-area:hover .upload-icon {
        color: #4e73df;
    }

    .upload-text {
        font-size: 16px;
        color: #5a5c69;
        margin: 10px 0;
    }

    .upload-text a {
        color: #4e73df;
        text-decoration: none;
        font-weight: bold;
    }

    .upload-text a:hover {
        text-decoration: underline;
    }

    .upload-hint {
        color: #5a5c69;
        font-size: 14px;
        margin: 0;
    }

    .upload-input {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }

    .image-preview-card {
        position: relative;
        transition: transform 0.2s;
    }

    .image-preview-card:hover {
        transform: scale(1.05);
    }

    .preview-remove-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(255, 0, 0, 0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    label {
        color: #5a5c69;
    }

    .text-muted {
        color: #5a5c69 !important;
    }

    .required-asterisk {
        color: red;
    }
    
    .clickable-barcode {
        cursor: pointer;
    }
</style>

<!-- Page level plugins -->
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- Page level custom scripts -->
<script src="../js/demo/chart-area-demo.js"></script>
<script src="../js/demo/chart-pie-demo.js"></script>

<script>
    $(document).ready(function() {
        // Enhanced image upload handling with drag and drop
        const imageUploadArea = document.getElementById('imageUploadArea');
        const productImagesInput = document.getElementById('productImages');
        const browseImagesLink = document.getElementById('browseImages');

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
            imageUploadArea.addEventListener(evt, preventDefaults, false);
            document.body.addEventListener(evt, preventDefaults, false);
        });

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(evt => {
            imageUploadArea.addEventListener(evt, highlight, false);
        });

        ['dragleave', 'drop'].forEach(evt => {
            imageUploadArea.addEventListener(evt, unhighlight, false);
        });

        // Handle dropped files
        imageUploadArea.addEventListener('drop', handleDrop, false);

        // Handle browse link click
        browseImagesLink.addEventListener('click', function(e) {
            e.preventDefault();
            productImagesInput.click();
        });

        // Handle file input change
        $('#productImages').on('change', handleFiles);

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight() {
            imageUploadArea.classList.add('drag-over');
        }

        function unhighlight() {
            imageUploadArea.classList.remove('drag-over');
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles({
                target: {
                    files
                }
            });
        }

        function handleFiles(e) {
            const files = e.target.files;
            const imagePreviewsContainer = $('#imagePreviews');
            
            if (files.length > 0) {
                // Add new options to image selects for newly uploaded files
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        // Add option to all image selects
                        $('.image-select').each(function() {
                            // Only add if the option doesn't already exist
                            if ($(this).find('option[value="' + file.name + '"]').length === 0) {
                                $(this).append(`<option value="${file.name}">${file.name}</option>`);
                            }
                        });

                        // Add preview with remove functionality
                        const previewHtml = `
                                <div class="col-md-3 mb-3">
                                    <div class="image-preview-card border rounded p-2 h-100 d-flex flex-column">
                                        <button type="button" class="preview-remove-btn" data-filename="${file.name}"><i class="fas fa-times"></i></button>
                                        <img src="${e.target.result}" class="img-thumbnail mb-2" style="height: 150px; object-fit: cover;">
                                        <small class="text-truncate" style="color: #5a5c69;" title="${file.name}">${file.name}</small>
                                    </div>
                                </div>
                            `;
                        imagePreviewsContainer.append(previewHtml);
                    };

                    reader.readAsDataURL(file);
                }
            }
        }

        // Handle video upload area
        const videoUploadArea = document.getElementById('videoUploadArea');
        const productVideoInput = document.getElementById('productVideo');
        const browseVideoLink = document.getElementById('browseVideo');

        // Prevent default drag behaviors for video
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
            videoUploadArea.addEventListener(evt, preventDefaults, false);
        });

        // Highlight drop area when item is dragged over it
        ['dragenter', 'dragover'].forEach(evt => {
            videoUploadArea.addEventListener(evt, highlightVideo, false);
        });

        ['dragleave', 'drop'].forEach(evt => {
            videoUploadArea.addEventListener(evt, unhighlightVideo, false);
        });

        // Handle dropped video files
        videoUploadArea.addEventListener('drop', handleVideoDrop, false);

        // Handle video browse link click
        browseVideoLink.addEventListener('click', function(e) {
            e.preventDefault();
            productVideoInput.click();
        });

        // Handle video file input change
        $('#productVideo').on('change', handleVideoFile);

        function highlightVideo() {
            videoUploadArea.classList.add('drag-over');
        }

        function unhighlightVideo() {
            videoUploadArea.classList.remove('drag-over');
        }

        function handleVideoDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) {
                // Set the first file to the input
                const container = $('<div>')[0];
                container.appendChild(files[0]);
                productVideoInput.files = files;
                handleVideoFile({
                    target: {
                        files
                    }
                });
            }
        }

        function handleVideoFile(e) {
            const files = e.target.files;
            if (files.length > 0) {
                const file = files[0];
                videoUploadArea.querySelector('.upload-text').innerHTML = `<strong>${file.name}</strong> - ${formatFileSize(file.size)}`;
            } else {
                videoUploadArea.querySelector('.upload-text').innerHTML = `Drag & drop video here or <a href="#" id="browseVideo">browse files</a>`;
                // Reattach the event handler for the browse link
                document.getElementById('browseVideo').addEventListener('click', function(e) {
                    e.preventDefault();
                    productVideoInput.click();
                });
            }
        }

        // Format file size
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        // Handle preview image removal (for newly added images)
        $(document).on('click', '.preview-remove-btn[data-filename]', function() {
            const filename = $(this).data('filename');
            const imagePreviewsContainer = $('#imagePreviews');

            // Remove the preview card
            $(this).closest('.image-preview-card').parent().remove();

            // Remove the option from all selects
            $('.image-select option[value="' + filename + '"]').remove();

            // Update the file input to reflect the change
            const dt = new DataTransfer();
            const currentFiles = $('#productImages')[0].files;

            for (let i = 0; i < currentFiles.length; i++) {
                if (currentFiles[i].name !== filename) {
                    dt.items.add(currentFiles[i]);
                }
            }

            $('#productImages')[0].files = dt.files;
        });

        // Handle removal of existing images (with data-image-id)
        $(document).on('click', '.preview-remove-btn[data-image-id]', function() {
            const imageId = $(this).data('image-id');
            if (confirm('Are you sure you want to remove this image? This action cannot be undone.')) {
                // Add the image ID to the hidden input field for removal
                let imagesToRemove = $('#imagesToRemoveField').val();
                if (imagesToRemove) {
                    imagesToRemove += ',' + imageId;
                } else {
                    imagesToRemove = imageId;
                }
                $('#imagesToRemoveField').val(imagesToRemove);
                
                // Remove the preview card
                $(this).closest('.image-preview-card').parent().remove();
                
                // Remove the option from all selects
                $('.image-select option[value="' + imageId + '"]').remove();
            }
        });

        // Add new row to price table
        $('#addRowBtn').click(function() {
            const imageOptions = [];
            <?php foreach ($product_images as $image): ?>
                imageOptions.push(`<option value="<?php echo $image['id']; ?>"><?php echo basename($image['image_path']); ?></option>`);
            <?php endforeach; ?>
            
            const newRow = `
                    <tr>
                        <td>
                            <select class="form-control image-select" name="variant_image[]">
                                <option value="">Select Image</option>
                                ${imageOptions.join('')}
                            </select>
                        </td>
                        <td>
                            <input type="number" class="form-control price-input" name="price[]" min="0" step="0.01" placeholder="0.00" required>
                        </td>
                        <td>
                            <input type="number" class="form-control stock-input" name="stock_quantity[]" min="0" placeholder="0" required>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                        </td>
                    </tr>
                `;
            $('#priceTableBody').append(newRow);

            // Re-bind event handlers for new remove buttons
            bindRemoveEventHandlers();
        });

        // Bind event handlers for remove buttons
        function bindRemoveEventHandlers() {
            $('.remove-row').off('click').on('click', function() {
                if ($('#priceTableBody tr').length > 1) {
                    $(this).closest('tr').remove();
                } else {
                    alert('At least one variant is required.');
                }
            });
        }
        bindRemoveEventHandlers();

        // Function to generate a unique SKU
        function generateSKU() {
            // Get the current timestamp in YYMMDD format (shorter)
            const now = new Date();
            const timestamp = String(now.getFullYear()).slice(-2) +
                String(now.getMonth() + 1).padStart(2, '0') +
                String(now.getDate()).padStart(2, '0');

            // Generate a shorter random string (4 chars instead of 6)
            const randomStr = Math.random().toString(36).substring(2, 6).toUpperCase();

            // Get product name component (first 3 letters/numbers, uppercase)
            const productName = $('#productName').val();
            const nameComponent = productName.replace(/[^A-Za-z0-9]/g, '').substring(0, 3).toUpperCase();

            // Create a vendor component (last 3 digits of vendor ID)
            const vendorComponent = 'XXX'; // Will be replaced with actual vendor ID on server

            // Combine components: {name}-{YYMMDD}-{random}-{vendor}
            return nameComponent + '-' + timestamp + '-' + randomStr + '-' + vendorComponent;
        }

        // Function to generate and display barcode
        function displayBarcode(sku) {
            if (sku && sku.trim() !== '') {
                // Clear previous barcode
                $('#barcodeDisplay').html('<div id="barcodeValue" class="mt-2"></div>');

                // First, try to generate the barcode using the PHP backend
                $.ajax({
                    url: '../includes/generate_barcode.php',
                    method: 'POST',
                    data: { code: sku },
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            // Create image element for barcode
                            const barcodeImg = $('<img>', {
                                src: response.barcode_data_url,
                                alt: 'Barcode: ' + sku,
                                class: 'img-fluid clickable-barcode',
                                style: 'max-width: 200px; height: auto; margin-top: 10px; cursor: pointer; border: 1px solid #ddd; padding: 5px; border-radius: 4px;'
                            });
                            
                            // Update barcode display with the image
                            $('#barcodeDisplay').empty().append(barcodeImg);
                            
                            // Show the SKU value below the barcode
                            $('#barcodeValue').html('<small class="text-muted">SKU: ' + sku + '</small>');
                            
                            // Add click event to show full-size barcode
                            barcodeImg.on('click', function() {
                                $('#fullBarcodeImage').attr('src', response.barcode_data_url);
                                $('#fullBarcodeText').text('SKU: ' + sku);
                                $('#fullBarcodeModal').show();
                            });
                        } else {
                            // Fallback to client-side generation if server fails
                            generateBarcodeClientSide(sku);
                        }
                    },
                    error: function(xhr, status, error) {
                        // Fallback to client-side generation if server fails
                        generateBarcodeClientSide(sku);
                        console.warn('Server barcode generation failed, using fallback:', error);
                    }
                });
                
                // Fallback function for client-side barcode generation
                function generateBarcodeClientSide(sku) {
                    // Create canvas for barcode
                    const canvas = $('<canvas>').attr({
                        'id': 'barcodeCanvas',
                        'width': '200',
                        'height': '40'
                    }).prependTo('#barcodeDisplay');

                    // Check if JsBarcode is available before using it
                    if (typeof JsBarcode !== 'undefined') {
                        try {
                            // Generate barcode using JsBarcode as fallback
                            JsBarcode('#barcodeCanvas', sku, {
                                format: "CODE128",
                                width: 2,
                                height: 20,
                                displayValue: true, // Show the value below the barcode
                                fontOptions: "bold",
                                textAlign: "center",
                                fontSize: 12,
                                lineColor: "#000000",
                                background: "#ffffff"
                            });

                            // Show the SKU value below the barcode
                            $('#barcodeValue').html('<small class="text-muted">SKU: ' + sku + '</small>');
                            
                            // Add click event to show full-size barcode for canvas
                            const canvasElement = $('#barcodeCanvas');
                            canvasElement.addClass('clickable-barcode').css({'cursor': 'pointer', 'border': '1px solid #ddd', 'padding': '5px', 'border-radius': '4px'});
                            canvasElement.on('click', function() {
                                // Convert canvas to data URL for full-size display
                                const fullSizeCanvas = document.createElement('canvas');
                                fullSizeCanvas.width = 400;
                                fullSizeCanvas.height = 80;
                                const ctx = fullSizeCanvas.getContext('2d');
                                
                                // Regenerate the barcode at a larger size
                                JsBarcode(fullSizeCanvas, sku, {
                                    format: "CODE128",
                                    width: 4,
                                    height: 50,
                                    displayValue: true,
                                    fontOptions: "bold",
                                    textAlign: "center",
                                    fontSize: 16,
                                    lineColor: "#000000",
                                    background: "#ffffff"
                                });
                                
                                const fullSizeDataUrl = fullSizeCanvas.toDataURL('image/png');
                                $('#fullBarcodeImage').attr('src', fullSizeDataUrl);
                                $('#fullBarcodeText').text('SKU: ' + sku);
                                $('#fullBarcodeModal').show();
                            });
                        } catch (e) {
                            $('#barcodeDisplay').html('<small class="text-danger">Error generating barcode</small>');
                            console.error('Fallback barcode generation error:', e);
                        }
                    } else {
                        $('#barcodeDisplay').html('<small class="text-danger">Barcode library not loaded</small>');
                    }
                }
            } else {
                $('#barcodeDisplay').html('<small class="text-muted">Enter an SKU to see the barcode preview</small><div id="barcodeValue" class="mt-2"></div>');
            }
        }
        
        // Close full-size barcode modal
        $('#closeFullBarcode').on('click', function() {
            $('#fullBarcodeModal').hide();
        });
        
        // Close modal when clicking outside the content
        $(window).on('click', function(event) {
            if (event.target.id === 'fullBarcodeModal') {
                $('#fullBarcodeModal').hide();
            }
        });

        // Generate SKU button click handler
        $('#generateSKU').click(function() {
            const sku = generateSKU();
            $('#productSKU').val(sku);
            displayBarcode(sku); // Update barcode preview
        });

        // Update barcode when SKU field changes
        $('#productSKU').on('input', function() {
            const sku = $(this).val();
            displayBarcode(sku);
        });

        // Form validation
        $('#productForm').on('submit', function(e) {
            let isValid = true;
            const priceInputs = $('.price-input');
            const stockInputs = $('.stock-input');

            // Validate SKU is not empty and not just a placeholder
            const skuValue = $('#productSKU').val();
            if (skuValue === '' || skuValue.includes('XXXX')) {
                isValid = false;
                $('#productSKU').focus();
                alert('Please enter or generate a valid SKU before submitting.');
            }

            // Validate prices are positive
            priceInputs.each(function() {
                if ($(this).val() <= 0) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            // Validate stock quantities are non-negative
            stockInputs.each(function() {
                if ($(this).val() < 0) {
                    isValid = false;
                    $(this).addClass('is-invalid');
                } else {
                    $(this).removeClass('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                if ($('#productSKU').val() === '') {
                    // Error message already shown above
                } else {
                    alert('Please correct the errors in the form.');
                }
            }
        });
    });
</script>

</body>

</html>
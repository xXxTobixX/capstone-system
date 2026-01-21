<?php 
include 'admin-header.php'; 

// Get categories with counts
require_once '../config/database.php';
$pdo = getConnection();

// Get all categories with product and vendor counts
$stmt = $pdo->prepare("SELECT 
    c.id,
    c.name,
    c.description,
    c.icon,
    c.status,
    COUNT(DISTINCT p.id) as product_count,
    COUNT(DISTINCT p.vendor_id) as vendor_count
FROM categories c
LEFT JOIN products p ON c.name = p.category AND p.status = 'active'
GROUP BY c.id, c.name, c.description, c.icon, c.status
ORDER BY c.name");

$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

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
                        <h1 class="h3 mb-0 text-gray-800">Product Categories</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#addCategoryModal">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Add New Category
                        </a>
                    </div>

                    <!-- Categories Grid -->
                    <div class="row">
                        <?php foreach ($categories as $category): ?>
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card shadow h-100">
                                <!-- Card Header -->
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-gradient-<?php 
                                    $iconColors = [
                                        'Food & Beverages' => 'primary',
                                        'Electronics' => 'success',
                                        'Clothing & Accessories' => 'info',
                                        'Home & Living' => 'warning',
                                        'Health & Beauty' => 'danger',
                                        'Sports & Outdoors' => 'secondary',
                                        'Toys & Games' => 'light',
                                        'Books & Stationery' => 'dark',
                                        'Automotive' => 'primary'
                                    ];
                                    echo isset($iconColors[$category['name']]) ? $iconColors[$category['name']] : 'primary';
                                ?>">
                                    <h6 class="m-0 font-weight-bold text-white">
                                        <i class="fas <?php echo $category['icon']; ?> fa-lg mr-2"></i>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink<?php echo $category['id']; ?>" 
                                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-white"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" 
                                             aria-labelledby="dropdownMenuLink<?php echo $category['id']; ?>">
                                            <a class="dropdown-item" href="#" onclick="editCategory(<?php echo $category['id']; ?>)">
                                                <i class="fas fa-edit fa-fw mr-2 text-gray-400"></i>Edit Category
                                            </a>
                                            <a class="dropdown-item" href="all-products-list.php?category=<?php echo urlencode($category['name']); ?>">
                                                <i class="fas fa-eye fa-fw mr-2 text-gray-400"></i>View Products
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item text-danger" href="#" onclick="deleteCategory(<?php echo $category['id']; ?>)">
                                                <i class="fas fa-trash fa-fw mr-2 text-danger"></i>Delete Category
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Card Body -->
                                <div class="card-body">
                                    <p class="card-text text-gray-600 mb-4">
                                        <?php echo htmlspecialchars($category['description']); ?>
                                    </p>
                                    
                                    <!-- Stats Row -->
                                    <div class="row text-center mb-3">
                                        <div class="col-6 border-right">
                                            <div class="h5 mb-0 font-weight-bold text-primary"><?php echo $category['product_count']; ?></div>
                                            <div class="text-xs text-gray-500">Products</div>
                                        </div>
                                        <div class="col-6">
                                            <div class="h5 mb-0 font-weight-bold text-success"><?php echo $category['vendor_count']; ?></div>
                                            <div class="text-xs text-gray-500">Vendors</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="row">
                                        <div class="col-6 pr-1">
                                            <button class="btn btn-sm btn-primary btn-block" onclick="editCategory(<?php echo $category['id']; ?>)">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </button>
                                        </div>
                                        <div class="col-6 pl-1">
                                            <a href="all-products-list.php?category=<?php echo urlencode($category['name']); ?>" 
                                               class="btn btn-sm btn-outline-primary btn-block">
                                                <i class="fas fa-eye mr-1"></i> View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Card Footer -->
                                <div class="card-footer bg-light">
                                    <small class="text-muted">
                                        Status: <span class="badge badge-<?php echo $category['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                            <?php echo ucfirst($category['status']); ?>
                                        </span>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        
                        <!-- Empty State -->
                        <?php if (empty($categories)): ?>
                        <div class="col-12">
                            <div class="card shadow">
                                <div class="card-body text-center py-5">
                                    <i class="fas fa-tags fa-3x text-gray-300 mb-3"></i>
                                    <h4 class="text-gray-500">No Categories Found</h4>
                                    <p class="text-gray-400 mb-4">Get started by adding your first product category.</p>
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#addCategoryModal">
                                        <i class="fas fa-plus mr-2"></i>Add Category
                                    </button>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>





                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Add Category Modal -->
            <div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="addCategoryForm">
                                <div class="form-group">
                                    <label for="categoryName">Category Name *</label>
                                    <input type="text" class="form-control" id="categoryName" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="categoryDescription">Description *</label>
                                    <textarea class="form-control" id="categoryDescription" name="description" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="categoryIcon">Icon Class *</label>
                                    <input type="text" class="form-control" id="categoryIcon" name="icon" placeholder="e.g., fa-laptop" required>
                                    <small class="form-text text-muted">Use Font Awesome icon classes (e.g., fa-laptop, fa-tshirt, fa-home)</small>
                                </div>
                                <div class="form-group">
                                    <label for="categoryStatus">Status</label>
                                    <select class="form-control" id="categoryStatus" name="status">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="saveCategory()">Save Category</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Category Modal -->
            <div class="modal fade" id="editCategoryModal" tabindex="-1" role="dialog" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="editCategoryForm">
                                <input type="hidden" id="editCategoryId" name="id">
                                <div class="form-group">
                                    <label for="editCategoryName">Category Name *</label>
                                    <input type="text" class="form-control" id="editCategoryName" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label for="editCategoryDescription">Description *</label>
                                    <textarea class="form-control" id="editCategoryDescription" name="description" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="editCategoryIcon">Icon Class *</label>
                                    <input type="text" class="form-control" id="editCategoryIcon" name="icon" required>
                                </div>
                                <div class="form-group">
                                    <label for="editCategoryStatus">Status</label>
                                    <select class="form-control" id="editCategoryStatus" name="status">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary" onclick="updateCategory()">Update Category</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php include 'admin-footer.php'; ?>

            <!-- Custom JavaScript for Categories -->
            <script>
                // Save new category
                function saveCategory() {
                    const form = document.getElementById('addCategoryForm');
                    const formData = new FormData(form);
                    
                    fetch('../includes/add_category.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Category added successfully!');
                            $('#addCategoryModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while saving the category.');
                    });
                }

                // Edit category
                function editCategory(id) {
                    // Fetch category details
                    fetch(`../includes/get_category.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const category = data.category;
                            document.getElementById('editCategoryId').value = category.id;
                            document.getElementById('editCategoryName').value = category.name;
                            document.getElementById('editCategoryDescription').value = category.description;
                            document.getElementById('editCategoryIcon').value = category.icon;
                            document.getElementById('editCategoryStatus').value = category.status;
                            $('#editCategoryModal').modal('show');
                        } else {
                            alert('Error loading category details.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while loading category details.');
                    });
                }

                // Update category
                function updateCategory() {
                    const form = document.getElementById('editCategoryForm');
                    const formData = new FormData(form);
                    
                    fetch('../includes/update_category.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Category updated successfully!');
                            $('#editCategoryModal').modal('hide');
                            location.reload();
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while updating the category.');
                    });
                }

                // Delete category
                function deleteCategory(id) {
                    if (confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
                        const formData = new FormData();
                        formData.append('id', id);
                        
                        fetch('../includes/delete_category.php', {
                            method: 'POST',
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Category deleted successfully!');
                                location.reload();
                            } else {
                                alert('Error: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('An error occurred while deleting the category.');
                        });
                    }
                }
            </script>
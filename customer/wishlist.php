<?php include 'customer-header.php'; ?>

<?php include 'customer-sidebar.php'; ?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <?php include 'customer-topbar.php'; ?>

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Wishlist</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Your Wishlist Items</h6>
                            <div class="dropdown no-arrow">
                                <a class="dropdown-toggle" href="#" role="button" id="moreOptionsDropdown"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                    aria-labelledby="moreOptionsDropdown">
                                    <div class="dropdown-header">Wishlist Options:</div>
                                    <a class="dropdown-item" href="#">Export List</a>
                                    <a class="dropdown-item" href="#">Share Wishlist</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="#">Clear Wishlist</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (true): // Simulating wishlist has items ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Availability</th>
                                            <th>Date Added</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://placehold.co/60x60" class="mr-3" alt="Product Image">
                                                    <div>
                                                        <div>Wireless Headphones</div>
                                                        <small class="text-muted">Brand: TechCo</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>$89.99</td>
                                            <td><span class="badge badge-success">In Stock</span></td>
                                            <td>Jan 10, 2026</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary mr-2" title="Move to Cart">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" title="Remove from Wishlist">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://placehold.co/60x60" class="mr-3" alt="Product Image">
                                                    <div>
                                                        <div>Smart Watch</div>
                                                        <small class="text-muted">Brand: TimeTech</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>$199.99</td>
                                            <td><span class="badge badge-warning">Low Stock</span></td>
                                            <td>Jan 8, 2026</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary mr-2" title="Move to Cart">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" title="Remove from Wishlist">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="https://placehold.co/60x60" class="mr-3" alt="Product Image">
                                                    <div>
                                                        <div>Bluetooth Speaker</div>
                                                        <small class="text-muted">Brand: SoundMax</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>$59.99</td>
                                            <td><span class="badge badge-success">In Stock</span></td>
                                            <td>Jan 5, 2026</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary mr-2" title="Move to Cart">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" title="Remove from Wishlist">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div>
                                    Showing 3 of 3 items
                                </div>
                                <div>
                                    <button class="btn btn-primary">
                                        Move All to Cart
                                    </button>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-heart fa-3x text-gray-400 mb-3"></i>
                                <h5>Your wishlist is empty</h5>
                                <p>Add items to your wishlist by clicking the heart icon on product pages</p>
                                <a href="products.php" class="btn btn-primary">Browse Products</a>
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

    <?php include 'customer-footer.php'; ?>
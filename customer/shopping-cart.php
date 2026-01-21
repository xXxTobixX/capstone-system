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
                <h1 class="h3 mb-0 text-gray-800">Shopping Cart</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Your Cart Items</h6>
                        </div>
                        <div class="card-body">
                            <?php if (true): // Simulating cart has items ?>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Action</th>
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
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <button class="btn btn-sm btn-outline-secondary">-</button>
                                                    <input type="text" class="form-control form-control-sm text-center mx-2" value="1" style="width: 50px;">
                                                    <button class="btn btn-sm btn-outline-secondary">+</button>
                                                </div>
                                            </td>
                                            <td>$89.99</td>
                                            <td>
                                                <button class="btn btn-sm btn-danger">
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
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <button class="btn btn-sm btn-outline-secondary">-</button>
                                                    <input type="text" class="form-control form-control-sm text-center mx-2" value="1" style="width: 50px;">
                                                    <button class="btn btn-sm btn-outline-secondary">+</button>
                                                </div>
                                            </td>
                                            <td>$199.99</td>
                                            <td>
                                                <button class="btn btn-sm btn-danger">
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
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <button class="btn btn-sm btn-outline-secondary">-</button>
                                                    <input type="text" class="form-control form-control-sm text-center mx-2" value="2" style="width: 50px;">
                                                    <button class="btn btn-sm btn-outline-secondary">+</button>
                                                </div>
                                            </td>
                                            <td>$119.98</td>
                                            <td>
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-6 offset-lg-6">
                                    <div class="card border-left-primary shadow h-100 py-2">
                                        <div class="card-body">
                                            <div class="row no-gutters align-items-center">
                                                <div class="col mr-2">
                                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                        Subtotal</div>
                                                    <div class="h5 mb-0 font-weight-bold text-gray-800">$409.96</div>
                                                </div>
                                                <div class="col-auto">
                                                    <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 d-flex justify-content-end">
                                        <a href="checkout.php" class="btn btn-primary btn-lg">
                                            Proceed to Checkout
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-3x text-gray-400 mb-3"></i>
                                <h5>Your cart is empty</h5>
                                <p>Browse our products to add items to your cart</p>
                                <a href="products.php" class="btn btn-primary">Continue Shopping</a>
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
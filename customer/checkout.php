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
                <h1 class="h3 mb-0 text-gray-800">Checkout</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Shipping Information</h6>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <label for="firstName">First Name</label>
                                        <input type="text" class="form-control form-control-user" id="firstName" 
                                               value="<?php echo isset($_SESSION['user_first_name']) ? htmlspecialchars($_SESSION['user_first_name']) : 'John'; ?>">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="lastName">Last Name</label>
                                        <input type="text" class="form-control form-control-user" id="lastName" 
                                               value="<?php echo isset($_SESSION['user_last_name']) ? htmlspecialchars($_SESSION['user_last_name']) : 'Doe'; ?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" class="form-control form-control-user" id="email" 
                                           value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : 'johndoe@example.com'; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <input type="text" class="form-control form-control-user" id="address" 
                                           value="123 Main St">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <label for="city">City</label>
                                        <input type="text" class="form-control form-control-user" id="city" 
                                               value="Anytown">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="zipCode">ZIP Code</label>
                                        <input type="text" class="form-control form-control-user" id="zipCode" 
                                               value="12345">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <select class="form-control form-control-user" id="country">
                                        <option>United States</option>
                                        <option>Canada</option>
                                        <option>United Kingdom</option>
                                        <option>Australia</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Payment Method</h6>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <label for="cardNumber">Card Number</label>
                                    <input type="text" class="form-control form-control-user" id="cardNumber" 
                                           placeholder="1234 5678 9012 3456">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <label for="expiryDate">Expiration Date</label>
                                        <input type="text" class="form-control form-control-user" id="expiryDate" 
                                               placeholder="MM/YY">
                                    </div>
                                    <div class="col-sm-6">
                                        <label for="cvv">CVV</label>
                                        <input type="text" class="form-control form-control-user" id="cvv" 
                                               placeholder="123">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="cardName">Name on Card</label>
                                    <input type="text" class="form-control form-control-user" id="cardName" 
                                           value="<?php echo isset($_SESSION['user_first_name']) && isset($_SESSION['user_last_name']) ? htmlspecialchars($_SESSION['user_first_name'] . ' ' . $_SESSION['user_last_name']) : 'John Doe'; ?>">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Order Summary</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span>$409.96</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span>$15.99</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax</span>
                                <span>$32.80</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <strong>Total</strong>
                                <strong>$458.75</strong>
                            </div>
                            
                            <button class="btn btn-primary btn-block btn-lg">
                                Place Order
                            </button>
                            
                            <div class="mt-3">
                                <small class="text-muted">
                                    By placing your order, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include 'customer-footer.php'; ?>
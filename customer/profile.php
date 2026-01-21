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
                <h1 class="h3 mb-0 text-gray-800">Profile</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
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
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" class="form-control form-control-user" id="phone" 
                                           value="+1 (555) 123-4567">
                                </div>
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea class="form-control" id="address" rows="3">123 Main St, City, Country</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Update Profile
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Profile Picture</h6>
                        </div>
                        <div class="card-body text-center">
                            <img class="img-profile rounded-circle mb-4" src="../img/undraw_profile.svg" style="width: 150px; height: 150px;">
                            <div class="mb-3">
                                <input type="file" class="form-control" id="profilePicture">
                            </div>
                            <button class="btn btn-primary">Upload Image</button>
                        </div>
                    </div>
                    
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Account Security</h6>
                        </div>
                        <div class="card-body">
                            <a href="../change-password.php" class="btn btn-warning btn-block">Change Password</a>
                            <a href="#" class="btn btn-danger btn-block">Delete Account</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include 'customer-footer.php'; ?>
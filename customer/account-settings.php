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
                <h1 class="h3 mb-0 text-gray-800">Account Settings</h1>
            </div>

            <!-- Content Row -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Notification Settings</h6>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="orderNotifications" checked>
                                        <label class="custom-control-label" for="orderNotifications">Order Updates</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="promotionalEmails" checked>
                                        <label class="custom-control-label" for="promotionalEmails">Promotional Emails</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="productUpdates" checked>
                                        <label class="custom-control-label" for="productUpdates">Product Updates</label>
                                    </div>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="newsletter" checked>
                                        <label class="custom-control-label" for="newsletter">Weekly Newsletter</label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Settings</button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Privacy Settings</h6>
                        </div>
                        <div class="card-body">
                            <form>
                                <div class="form-group">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="publicProfile" name="profileVisibility" class="custom-control-input" checked>
                                        <label class="custom-control-label" for="publicProfile">Public Profile</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="privateProfile" name="profileVisibility" class="custom-control-input">
                                        <label class="custom-control-label" for="privateProfile">Private Profile</label>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Save Privacy Settings</button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Account Actions</h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <a href="profile.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-user mr-2"></i> Edit Profile
                                </a>
                                <a href="../change-password.php" class="list-group-item list-group-item-action">
                                    <i class="fas fa-key mr-2"></i> Change Password
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-bell mr-2"></i> Notification Preferences
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-shield-alt mr-2"></i> Security Settings
                                </a>
                                <a href="#" class="list-group-item list-group-item-action list-group-item-danger">
                                    <i class="fas fa-trash mr-2"></i> Delete Account
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Account Information</h6>
                        </div>
                        <div class="card-body">
                            <p><strong>Member Since:</strong> <?php echo date('F j, Y'); ?></p>
                            <p><strong>Last Login:</strong> Today, <?php echo date('g:i A'); ?></p>
                            <p><strong>Account Status:</strong> <span class="badge badge-success">Active</span></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <?php include 'customer-footer.php'; ?>
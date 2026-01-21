<?php
require_once '../includes/utils.php';
?>

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Customer <sup>Dashboard</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?php echo isActivePage('dashboard.php'); ?>">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

             <!-- Nav Item - Shopping -->
            <li class="nav-item <?php echo isActivePage('products.php') || isActivePage('categories.php') || isActivePage('shopping-cart.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseShopping"
                    aria-expanded="<?php echo isActivePage('products.php') || isActivePage('categories.php') || isActivePage('shopping-cart.php') ? 'true' : 'false'; ?>" aria-controls="collapseShopping">
                    <i class="fas fa-fw fa-shopping-bag"></i>
                    <span>Shopping</span>
                </a>
                <div id="collapseShopping" class="collapse <?php echo isActivePage('products.php') || isActivePage('categories.php') || isActivePage('shopping-cart.php') ? 'show' : ''; ?>" aria-labelledby="headingShopping" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Shopping Options:</h6>
                        <a class="collapse-item <?php echo isActivePage('products.php'); ?>" href="products.php">
                            <i class="fas fa-fw fa-box"></i>
                            Products
                        </a>
                        <a class="collapse-item <?php echo isActivePage('categories.php'); ?>" href="categories.php">
                            <i class="fas fa-fw fa-tags"></i>
                            Categories
                        </a>
                        <a class="collapse-item <?php echo isActivePage('shopping-cart.php'); ?>" href="shopping-cart.php">
                            <i class="fas fa-fw fa-shopping-cart"></i>
                            Cart
                        </a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - My Orders -->
            <li class="nav-item <?php echo isActivePage('my-orders.php') ? 'active' : ''; ?>">
                <a class="nav-link" href="my-orders.php">
                    <i class="fas fa-fw fa-shopping-cart"></i>
                    <span>My Orders</span></a>
            </li>

            <!-- Nav Item - Wishlist -->
            <li class="nav-item <?php echo isActivePage('wishlist.php') ? 'active' : ''; ?>">
                <a class="nav-link" href="wishlist.php">
                    <i class="fas fa-fw fa-heart"></i>
                    <span>Wishlist</span></a>
            </li>

            <!-- Nav Item - Account Settings -->
            <li class="nav-item <?php echo isActivePage('account-settings.php') || isActivePage('profile.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAccount"
                    aria-expanded="<?php echo isActivePage('account-settings.php') || isActivePage('profile.php') ? 'true' : 'false'; ?>" aria-controls="collapseAccount">
                    <i class="fas fa-fw fa-user-cog"></i>
                    <span>Account Settings</span>
                </a>
                <div id="collapseAccount" class="collapse <?php echo isActivePage('account-settings.php') || isActivePage('profile.php') ? 'show' : ''; ?>" aria-labelledby="headingAccount" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Account Options:</h6>
                        <a class="collapse-item <?php echo isActivePage('profile.php'); ?>" href="profile.php">
                            <i class="fas fa-fw fa-user"></i>
                            Profile
                        </a>
                        <a class="collapse-item <?php echo isActivePage('account-settings.php'); ?>" href="account-settings.php">
                            <i class="fas fa-fw fa-cog"></i>
                            Settings
                        </a>
                    </div>
                </div>
            </li>

           

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->
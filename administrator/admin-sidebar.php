<?php
require_once '../includes/utils.php';

$pendingVendorCount = getPendingVendorCount();
?>

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Admin <sup>Dashboard</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?php echo isActivePage('dashboard.php'); ?>">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

            

            <!-- Nav Item - Users Management Dropdown -->
            <li class="nav-item <?php echo isActivePage('admin-management.php') || isActivePage('all-users-management.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUsers"
                    aria-expanded="<?php echo isActivePage('admin-management.php') || isActivePage('all-users-management.php') ? 'true' : 'false'; ?>" aria-controls="collapseUsers">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Users Management</span>
                </a>
                <div id="collapseUsers" class="collapse <?php echo isActivePage('admin-management.php') || isActivePage('all-users-management.php') ? 'show' : ''; ?>" aria-labelledby="headingUsers" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        
                        <a class="collapse-item <?php echo isActivePage('admin-management.php'); ?>" href="admin-management.php">
                            <i class="fas fa-fw fa-user-cog"></i>
                            Admin Management
                        </a>
                        <a class="collapse-item <?php echo isActivePage('all-users-management.php'); ?>" href="all-users-management.php">
                            <i class="fas fa-fw fa-users"></i>
                            All Users Management
                        </a>
                    </div>
                </div>
            </li>

        

            <!-- Nav Item - Vendor Management Dropdown -->
            <li class="nav-item <?php echo isActivePage('vendor-approvals.php') || isActivePage('vendor-list.php') || isActivePage('vendor-performance.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseVendors"
                    aria-expanded="<?php echo isActivePage('vendor-approvals.php') || isActivePage('vendor-list.php') || isActivePage('vendor-performance.php') ? 'true' : 'false'; ?>" aria-controls="collapseVendors">
                    <i class="fas fa-fw fa-store"></i>
                    <span>Vendor Management <?php if($pendingVendorCount > 0): ?><span class="badge badge-danger badge-counter"><?php echo $pendingVendorCount; ?></span><?php endif; ?></span>
                </a>
                <div id="collapseVendors" class="collapse <?php echo isActivePage('vendor-approvals.php') || isActivePage('vendor-list.php') || isActivePage('vendor-performance.php') ? 'show' : ''; ?>" aria-labelledby="headingVendors" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        
                        <a class="collapse-item <?php echo isActivePage('vendor-approvals.php') ? 'active' : ''; ?>" href="vendor-approvals.php">
                            <i class="fas fa-fw fa-check-circle"></i>
                            Vendor Approvals <?php if($pendingVendorCount > 0): ?><span class="badge badge-danger badge-counter ml-2"><?php echo $pendingVendorCount; ?></span><?php endif; ?>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('vendor-list.php') ? 'active' : ''; ?>" href="vendor-list.php">
                            <i class="fas fa-fw fa-list"></i>
                            Vendor List
                        </a>
                        <a class="collapse-item <?php echo isActivePage('vendor-performance.php') ? 'active' : ''; ?>" href="vendor-performance.php">
                            <i class="fas fa-fw fa-chart-line"></i>
                            Vendor Performance
                        </a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Product Management Dropdown -->
            <li class="nav-item <?php echo isActivePage('product-approvals.php') || isActivePage('all-products-list.php') || isActivePage('categories.php') || isActivePage('inventory.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProducts"
                    aria-expanded="<?php echo isActivePage('product-approvals.php') || isActivePage('all-products-list.php') || isActivePage('categories.php') || isActivePage('inventory.php') ? 'true' : 'false'; ?>" aria-controls="collapseProducts">
                    <i class="fas fa-fw fa-boxes"></i>
                    <span>Product Management</span>
                </a>
                <div id="collapseProducts" class="collapse <?php echo isActivePage('product-approvals.php') || isActivePage('all-products-list.php') || isActivePage('categories.php') || isActivePage('inventory.php') ? 'show' : ''; ?>" aria-labelledby="headingProducts" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        
                        <a class="collapse-item <?php echo isActivePage('all-products-list.php') ? 'active' : ''; ?>" href="all-products-list.php">
                            <i class="fas fa-fw fa-box-open"></i>
                            All Products List
                        </a>
                        <a class="collapse-item <?php echo isActivePage('categories.php') ? 'active' : ''; ?>" href="categories.php">
                            <i class="fas fa-fw fa-tags"></i>
                            Categories
                        </a>
                        <a class="collapse-item <?php echo isActivePage('inventory.php') ? 'active' : ''; ?>" href="inventory.php">
                            <i class="fas fa-fw fa-warehouse"></i>
                            Inventory
                        </a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Export Management Dropdown -->
            <li class="nav-item <?php echo isActivePage('export-orders.php') || isActivePage('shipping.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseExport"
                    aria-expanded="<?php echo isActivePage('export-orders.php') || isActivePage('shipping.php') ? 'true' : 'false'; ?>" aria-controls="collapseExport">
                    <i class="fas fa-fw fa-file-export"></i>
                    <span>Export Management</span>
                </a>
                <div id="collapseExport" class="collapse <?php echo isActivePage('export-orders.php') || isActivePage('shipping.php') ? 'show' : ''; ?>" aria-labelledby="headingExport" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        
                        <a class="collapse-item <?php echo isActivePage('export-orders.php') ? 'active' : ''; ?>" href="export-orders.php">
                            <i class="fas fa-fw fa-file-invoice"></i>
                            Export Orders
                        </a>
                        <a class="collapse-item <?php echo isActivePage('documentation.php') ? 'active' : ''; ?>" href="documentation.php">
                            <i class="fas fa-fw fa-book"></i>
                            Documentation
                        </a>
                        <a class="collapse-item <?php echo isActivePage('compliance-registration.php') ? 'active' : ''; ?>" href="compliance-registration.php">
                            <i class="fas fa-fw fa-clipboard-list"></i>
                            <span class="text-xs">Compliance & Registration</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('logistic-tracking.php') ? 'active' : ''; ?>" href="logistic-tracking.php">
                            <i class="fas fa-fw fa-truck-loading"></i>
                            Logistic Tracking
                        </a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Report & Analysis Dropdown -->
            <li class="nav-item <?php echo isActivePage('sales-reports.php') || isActivePage('analytics.php') || isActivePage('market-trend-analysis.php') ? 'active' : ''; ?>">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseReports"
                    aria-expanded="<?php echo isActivePage('sales-reports.php') || isActivePage('analytics.php') || isActivePage('market-trend-analysis.php') ? 'true' : 'false'; ?>" aria-controls="collapseReports">
                    <i class="fas fa-fw fa-chart-bar"></i>
                    <span>Report & Analysis</span>
                </a>
                <div id="collapseReports" class="collapse <?php echo isActivePage('sales-reports.php') || isActivePage('analytics.php') || isActivePage('market-trend-analysis.php') ? 'show' : ''; ?>" aria-labelledby="headingReports" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        
                        <a class="collapse-item <?php echo isActivePage('sales-reports.php') ? 'active' : ''; ?>" href="sales-reports.php">
                            <i class="fas fa-fw fa-file-invoice"></i>
                            Sales Reports
                        </a>
                        <a class="collapse-item <?php echo isActivePage('export-reports.php') ? 'active' : ''; ?>" href="export-reports.php">
                            <i class="fas fa-fw fa-file-export"></i>
                            Export Reports
                        </a>
                        <a class="collapse-item <?php echo isActivePage('market-trend-analysis.php') ? 'active' : ''; ?>" href="market-trend-analysis.php">
                            <i class="fas fa-fw fa-brain"></i>
                            <span class="text-xs">AI Market Trend Analysis</span>
                        </a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle">
                    
                </button>
            </div>

        </ul>
        <!-- End of Sidebar -->
<?php
require_once '../includes/utils.php';

// Check vendor approval status (moved from header for sidebar access)
function isVendorApprovedSidebar() {
    require_once '../config/database.php';
    
    $vendor_id = $_SESSION['user_id'] ?? 0;
    if (!$vendor_id) return false;
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if($conn->connect_error) return false;
    
    $stmt = $conn->prepare("SELECT status FROM vendor_applications WHERE vendor_id = ? ORDER BY created_at DESC LIMIT 1");
    if ($stmt) {
        $stmt->bind_param("i", $vendor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($row = $result->fetch_assoc()) {
            $stmt->close();
            $conn->close();
            return strtolower($row['status']) === 'approved';
        }
        $stmt->close();
    }
    $conn->close();
    return false;
}

// Check if vendor is approved
$is_vendor_approved = isVendorApprovedSidebar();

// Function to check inventory status and get indicator
function getInventoryIndicator() {
    require_once '../config/database.php';
    
    try {
        $pdo = getConnection();
        $vendor_id = $_SESSION['user_id'] ?? 0;
        
        if (!$vendor_id) return '';
        
        // Count products that are out of stock (stock = 0)
        $outOfStockStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM (
                SELECT p.id FROM products p 
                LEFT JOIN product_variants pv ON p.id = pv.product_id 
                WHERE p.vendor_id = ? 
                GROUP BY p.id 
                HAVING COALESCE(SUM(pv.stock_quantity), 0) <= 0
            ) AS counted_out_of_stock"
        );
        $outOfStockStmt->execute([$vendor_id]);
        $outOfStockCount = $outOfStockStmt->fetchColumn();
        
        // Count products with low stock (stock <= 10)
        $lowStockStmt = $pdo->prepare(
            "SELECT COUNT(*) FROM (
                SELECT p.id FROM products p 
                LEFT JOIN product_variants pv ON p.id = pv.product_id 
                WHERE p.vendor_id = ? 
                GROUP BY p.id 
                HAVING COALESCE(SUM(pv.stock_quantity), 0) > 0 AND COALESCE(SUM(pv.stock_quantity), 0) <= 10
            ) AS counted_low_stock"
        );
        $lowStockStmt->execute([$vendor_id]);
        $lowStockCount = $lowStockStmt->fetchColumn();
        
        // Determine which indicator to show
        if ($outOfStockCount > 0) {
            return '<span class="badge badge-danger badge-circle ml-2" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);"><i class="fas fa-exclamation" style="font-size: 0.5em;"></i></span>';
        } elseif ($lowStockCount > 0) {
            return '<span class="badge badge-warning badge-circle ml-2" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);"><i class="fas fa-exclamation" style="font-size: 0.5em;"></i></span>';
        }
        
        return '';
    } catch (Exception $e) {
        // Return empty string if there's an error
        return '';
    }
}

$inventoryIndicator = getInventoryIndicator();

// Helper function to check if a dropdown should be active
function isDropdownActive($pages) {
    $currentPage = basename($_SERVER['PHP_SELF']);
    foreach ($pages as $page) {
        if ($currentPage === $page) {
            return true;
        }
    }
    return false;
}
?>

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="dashboard.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Vendor <sup>Dashboard</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?php echo isActivePage('dashboard.php'); ?>">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Nav Item - Vendor Application Form -->
            <li class="nav-item <?php echo isActivePage('vendor-application-form.php'); ?>">
                <a class="nav-link" href="vendor-application-form.php">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Vendor Application Form</span>
                </a>
            </li>

            <!-- Nav Item - My Shop (dynamic dropdown) -->
            <li class="nav-item">
                <a class="nav-link <?php echo (isDropdownActive(['shop-profile.php', 'my-products.php', 'sales.php', 'analytics.php'])) ? '' : 'collapsed'; ?> <?php echo !$is_vendor_approved ? 'disabled-link' : ''; ?>" href="<?php echo $is_vendor_approved ? '#' : 'javascript:void(0)'; ?>" data-toggle="<?php echo $is_vendor_approved ? 'collapse' : ''; ?>" data-target="<?php echo $is_vendor_approved ? '#collapseMyShop' : ''; ?>"
                    aria-expanded="<?php echo (isDropdownActive(['shop-profile.php', 'my-products.php', 'sales.php', 'analytics.php'])) ? 'true' : 'false'; ?>" aria-controls="collapseMyShop" <?php echo !$is_vendor_approved ? 'onclick="showRestrictedMessage()"' : ''; ?>>
                    <i class="fas fa-fw fa-store"></i>
                    <span>My Shop <?php echo !$is_vendor_approved ? '<i class="fas fa-lock text-warning ml-1" title="Requires vendor approval"></i>' : ''; ?></span>
                </a>
                <?php if ($is_vendor_approved): ?>
                <div id="collapseMyShop" class="collapse <?php echo (isDropdownActive(['shop-profile.php', 'my-products.php', 'sales.php', 'analytics.php'])) ? 'show' : ''; ?>" aria-labelledby="headingMyShop" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?php echo isActivePage('shop-profile.php'); ?>" href="shop-profile.php">
                            <i class="fas fa-fw fa-id-card"></i>
                            <span>Shop Profile</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('sales.php'); ?>" href="sales.php">
                            <i class="fas fa-fw fa-money-bill-wave"></i>
                            <span>Sales</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('analytics.php'); ?>" href="analytics.php">
                            <i class="fas fa-fw fa-chart-line"></i>
                            <span>Analytics</span>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </li>

            <!-- Nav Item - Product Management (restricted for unapproved vendors) -->
            <li class="nav-item">
                <a class="nav-link <?php echo (isActivePage('add-product.php') || isActivePage('products-listed.php') || isActivePage('products-inventory.php')) ? '' : 'collapsed'; ?> <?php echo !$is_vendor_approved ? 'disabled-link' : ''; ?>" href="<?php echo $is_vendor_approved ? '#' : 'javascript:void(0)'; ?>" data-toggle="<?php echo $is_vendor_approved ? 'collapse' : ''; ?>" data-target="<?php echo $is_vendor_approved ? '#collapseProductManagement' : ''; ?>" aria-expanded="<?php echo (isActivePage('add-product.php') || isActivePage('products-listed.php') || isActivePage('products-inventory.php')) ? 'true' : 'false'; ?>" aria-controls="collapseProductManagement" style="position: relative;" <?php echo !$is_vendor_approved ? 'onclick="showRestrictedMessage()"' : ''; ?>>
                    <i class="fas fa-boxes"></i>
                    <span style="position: relative;">Product Management <?php echo !$is_vendor_approved ? '<i class="fas fa-lock text-warning ml-1" title="Requires vendor approval"></i>' : ''; ?></span><?php echo $inventoryIndicator; ?>
                </a>
                <?php if ($is_vendor_approved): ?>
                <div id="collapseProductManagement" class="collapse <?php echo (isActivePage('add-product.php') || isActivePage('products-listed.php') || isActivePage('products-inventory.php')) ? 'show' : ''; ?>" aria-labelledby="headingProductManagement" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Nav Item - Add Product -->
                        <a class="collapse-item <?php echo isActivePage('add-product.php'); ?>" href="add-product.php">
                            <i class="fas fa-fw fa-plus"></i>
                            <span>Add Product</span>
                        </a>
                        <!-- Nav Item - Products Listed -->
                        <a class="collapse-item <?php echo isActivePage('products-listed.php'); ?>" href="products-listed.php">
                            <i class="fas fa-fw fa-list"></i>
                            <span>Products Listed</span>
                        </a>
                        <!-- Nav Item - Products Inventory -->
                        <a class="collapse-item <?php echo isActivePage('products-inventory.php'); ?>" href="products-inventory.php" style="position: relative;">
                            <i class="fas fa-fw fa-boxes"></i>
                            <span style="position: relative;">Products Inventory</span><?php echo $inventoryIndicator; ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </li>

            <!-- Nav Item - Export Management (restricted for unapproved vendors) -->
            <li class="nav-item">
                <a class="nav-link <?php echo (isDropdownActive(['export-orders.php', 'shipping.php', 'documentation.php', 'compliance.php'])) ? '' : 'collapsed'; ?> <?php echo !$is_vendor_approved ? 'disabled-link' : ''; ?>" href="<?php echo $is_vendor_approved ? '#' : 'javascript:void(0)'; ?>" data-toggle="<?php echo $is_vendor_approved ? 'collapse' : ''; ?>" data-target="<?php echo $is_vendor_approved ? '#collapseExportManagement' : ''; ?>"
                    aria-expanded="<?php echo (isDropdownActive(['export-orders.php', 'shipping.php', 'documentation.php', 'compliance.php'])) ? 'true' : 'false'; ?>" aria-controls="collapseExportManagement" <?php echo !$is_vendor_approved ? 'onclick="showRestrictedMessage()"' : ''; ?>>
                    <i class="fas fa-fw fa-ship"></i>
                    <span>Export Management <?php echo !$is_vendor_approved ? '<i class="fas fa-lock text-warning ml-1" title="Requires vendor approval"></i>' : ''; ?></span>
                </a>
                <?php if ($is_vendor_approved): ?>
                <div id="collapseExportManagement" class="collapse <?php echo (isDropdownActive(['export-orders.php', 'shipping.php', 'documentation.php', 'compliance.php'])) ? 'show' : ''; ?>" aria-labelledby="headingExportManagement" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?php echo isActivePage('export-orders.php'); ?>" href="export-orders.php">
                            <i class="fas fa-fw fa-file-invoice"></i>
                            <span>Export Orders</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('shipping.php'); ?>" href="shipping.php">
                            <i class="fas fa-fw fa-truck"></i>
                            <span>Shipping</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('documentation.php'); ?>" href="documentation.php">
                            <i class="fas fa-fw fa-file-alt"></i>
                            <span>Documentation</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('compliance.php'); ?>" href="compliance.php">
                            <i class="fas fa-fw fa-clipboard-check"></i>
                            <span>Compliance</span>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </li>   

            

            <!-- Nav Item - Reports and Analytics (restricted for unapproved vendors) -->
            <li class="nav-item">
                <a class="nav-link <?php echo (isDropdownActive(['sales-report.php', 'product-report.php', 'export-report.php', 'custom-report.php'])) ? '' : 'collapsed'; ?> <?php echo !$is_vendor_approved ? 'disabled-link' : ''; ?>" href="<?php echo $is_vendor_approved ? '#' : 'javascript:void(0)'; ?>" data-toggle="<?php echo $is_vendor_approved ? 'collapse' : ''; ?>" data-target="<?php echo $is_vendor_approved ? '#collapseReports' : ''; ?>"
                    aria-expanded="<?php echo (isDropdownActive(['sales-report.php', 'product-report.php', 'export-report.php', 'custom-report.php'])) ? 'true' : 'false'; ?>" aria-controls="collapseReports" <?php echo !$is_vendor_approved ? 'onclick="showRestrictedMessage()"' : ''; ?>>
                    <i class="fas fa-fw fa-chart-bar"></i>
                    <span>Reports and Analytics <?php echo !$is_vendor_approved ? '<i class="fas fa-lock text-warning ml-1" title="Requires vendor approval"></i>' : ''; ?></span>
                </a>
                <?php if ($is_vendor_approved): ?>
                <div id="collapseReports" class="collapse <?php echo (isDropdownActive(['sales-report.php', 'product-report.php', 'export-report.php', 'custom-report.php'])) ? 'show' : ''; ?>" aria-labelledby="headingReports" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item <?php echo isActivePage('sales-report.php'); ?>" href="sales-report.php">
                            <i class="fas fa-fw fa-file-invoice-dollar"></i>
                            <span>Sales Report</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('product-report.php'); ?>" href="product-report.php">
                            <i class="fas fa-fw fa-boxes"></i>
                            <span>Product Report</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('export-report.php'); ?>" href="export-report.php">
                            <i class="fas fa-fw fa-file-export"></i>
                            <span>Export Report</span>
                        </a>
                        <a class="collapse-item <?php echo isActivePage('custom-report.php'); ?>" href="custom-report.php">
                            <i class="fas fa-fw fa-sliders-h"></i>
                            <span>Custom Report</span>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->
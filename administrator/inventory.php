<?php 
include 'admin-header.php'; 

// Get inventory data
require_once '../config/database.php';
$pdo = getConnection();

// Get inventory summary counts
// Total items (distinct products)
$stmt = $pdo->query("SELECT COUNT(DISTINCT p.id) as count FROM products p WHERE p.status = 'active'");
$totalItems = $stmt->fetchColumn();

// In stock items (products with total stock > 0)
$stmt = $pdo->query("
    SELECT COUNT(DISTINCT p.id) as count 
    FROM products p 
    LEFT JOIN product_variants pv ON p.id = pv.product_id 
    WHERE p.status = 'active' 
    GROUP BY p.id 
    HAVING COALESCE(SUM(pv.stock_quantity), 0) > 0
");
$inStockItems = $stmt->rowCount();

// Low stock alerts (products with stock between 1-10)
$stmt = $pdo->query("
    SELECT COUNT(DISTINCT p.id) as count 
    FROM products p 
    LEFT JOIN product_variants pv ON p.id = pv.product_id 
    WHERE p.status = 'active' 
    GROUP BY p.id 
    HAVING COALESCE(SUM(pv.stock_quantity), 0) > 0 AND COALESCE(SUM(pv.stock_quantity), 0) <= 10
");
$lowStockAlerts = $stmt->rowCount();

// Total inventory value
$stmt = $pdo->query("
    SELECT COALESCE(SUM(pv.price * pv.stock_quantity), 0) as total_value
    FROM products p 
    LEFT JOIN product_variants pv ON p.id = pv.product_id 
    WHERE p.status = 'active'
");
$totalValue = $stmt->fetchColumn();

// Get all inventory data for table
$stmt = $pdo->query("
    SELECT p.id, p.name, p.sku, p.category,
           COALESCE(SUM(pv.stock_quantity), 0) as total_stock,
           COALESCE(MIN(pv.price), 0) as min_price,
           COALESCE(MAX(pv.price), 0) as max_price,
           p.status,
           CASE 
               WHEN COALESCE(SUM(pv.stock_quantity), 0) <= 0 THEN 'Out of Stock'
               WHEN COALESCE(SUM(pv.stock_quantity), 0) <= 10 THEN 'Low Stock'
               ELSE 'In Stock'
           END as stock_status
    FROM products p
    LEFT JOIN product_variants pv ON p.id = pv.product_id
    WHERE p.status = 'active'
    GROUP BY p.id, p.name, p.sku, p.category, p.status
    ORDER BY p.name
");
$inventoryData = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                        <h1 class="h3 mb-0 text-gray-800">Inventory Management</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" onclick="generateReport()">
                            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
                        </a>
                    </div>

                    <!-- Inventory Summary Cards -->
                    <div class="row">
                        <!-- Total Items Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Items</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalItems; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- In Stock Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                In Stock</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $inStockItems; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Low Stock Alerts Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Low Stock Alerts</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $lowStockAlerts; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Value Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Value</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₱<?php echo number_format($totalValue, 2); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shadow">
                                <div class="card-body">
                                    <div class="d-flex flex-wrap">
                                        <button class="btn btn-primary btn-sm filter-btn active mr-2 mb-2" data-filter="all">
                                            <i class="fas fa-boxes mr-1"></i>All Items
                                        </button>
                                        <button class="btn btn-success btn-sm filter-btn mr-2 mb-2" data-filter="in_stock">
                                            <i class="fas fa-check-circle mr-1"></i>In Stock
                                        </button>
                                        <button class="btn btn-warning btn-sm filter-btn mr-2 mb-2" data-filter="low_stock">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Low Stock
                                        </button>
                                        <button class="btn btn-danger btn-sm filter-btn mr-2 mb-2" data-filter="out_of_stock">
                                            <i class="fas fa-times-circle mr-1"></i>Out of Stock
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Inventory Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Inventory Items</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="inventoryDropdown"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="inventoryDropdown">
                                            <a class="dropdown-item" href="#" onclick="refreshTable()">
                                                <i class="fas fa-sync-alt fa-fw mr-2 text-gray-400"></i>Refresh Data
                                            </a>
                                            <a class="dropdown-item" href="#" onclick="exportInventory()">
                                                <i class="fas fa-file-export fa-fw mr-2 text-gray-400"></i>Export CSV
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="all-products-list.php">
                                                <i class="fas fa-box-open fa-fw mr-2 text-gray-400"></i>Manage Products
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="inventoryTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>
                                                    <th>SKU</th>
                                                    <th>Category</th>
                                                    <th>Stock Count</th>
                                                    <th>Location</th>
                                                    <th>Price</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($inventoryData as $item): ?>
                                                <tr data-status="<?php 
                                                    echo strtolower(str_replace(' ', '_', $item['stock_status'])); 
                                                ?>">
                                                    <td>
                                                        <div class="font-weight-bold text-gray-800">
                                                            <?php echo htmlspecialchars($item['name']); ?>
                                                        </div>
                                                        <div class="small text-gray-500">ID: <?php echo $item['id']; ?></div>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-secondary">
                                                            <?php echo htmlspecialchars($item['sku']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-light">
                                                            <?php echo htmlspecialchars($item['category']); ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="font-weight-bold">
                                                            <?php echo $item['total_stock']; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted">Warehouse A</span>
                                                    </td>
                                                    <td>
                                                        <?php if ($item['min_price'] == $item['max_price']): ?>
                                                            <span class="font-weight-bold text-success">
                                                                ₱<?php echo number_format($item['min_price'], 2); ?>
                                                            </span>
                                                        <?php else: ?>
                                                            <div>
                                                                <span class="font-weight-bold text-success">
                                                                    ₱<?php echo number_format($item['min_price'], 2); ?>
                                                                </span>
                                                                <br>
                                                                <small class="text-muted">to ₱<?php echo number_format($item['max_price'], 2); ?></small>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        $statusClass = '';
                                                        $statusIcon = '';
                                                        switch($item['stock_status']) {
                                                            case 'In Stock':
                                                                $statusClass = 'badge-success';
                                                                $statusIcon = 'fa-check-circle';
                                                                break;
                                                            case 'Low Stock':
                                                                $statusClass = 'badge-warning';
                                                                $statusIcon = 'fa-exclamation-triangle';
                                                                break;
                                                            case 'Out of Stock':
                                                                $statusClass = 'badge-danger';
                                                                $statusIcon = 'fa-times-circle';
                                                                break;
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $statusClass; ?> badge-pill px-3 py-2">
                                                            <i class="fas <?php echo $statusIcon; ?> mr-1"></i>
                                                            <?php echo $item['stock_status']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <a href="view-product.php?id=<?php echo $item['id']; ?>" 
                                                               class="btn btn-info" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="edit-product.php?id=<?php echo $item['id']; ?>" 
                                                               class="btn btn-primary" title="Edit Product">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <button class="btn btn-warning" 
                                                                    onclick="alert('Stock adjustment feature coming soon!')" 
                                                                    title="Adjust Stock">
                                                                <i class="fas fa-exclamation-triangle"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'admin-footer.php'; ?>

            <!-- Custom JavaScript for Inventory Management -->
            <script>
                // Filter functionality
                document.querySelectorAll('.filter-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        // Remove active class from all buttons
                        document.querySelectorAll('.filter-btn').forEach(btn => {
                            btn.classList.remove('active');
                        });
                        
                        // Add active class to clicked button
                        this.classList.add('active');
                        
                        const filter = this.getAttribute('data-filter');
                        const rows = document.querySelectorAll('#inventoryTable tbody tr');
                        
                        rows.forEach(row => {
                            if (filter === 'all') {
                                row.style.display = '';
                            } else {
                                const rowStatus = row.getAttribute('data-status');
                                if (rowStatus === filter) {
                                    row.style.display = '';
                                } else {
                                    row.style.display = 'none';
                                }
                            }
                        });
                    });
                });

                // Generate report function
                function generateReport() {
                    alert('Report generation feature coming soon!');
                }

                // Refresh table function
                function refreshTable() {
                    location.reload();
                }

                // Export inventory function
                function exportInventory() {
                    alert('CSV export feature coming soon!');
                }

                // Initialize DataTable if available
                $(document).ready(function() {
                    if ($.fn.DataTable) {
                        $('#inventoryTable').DataTable({
                            "pageLength": 25,
                            "order": [[ 0, "asc" ]],
                            "columnDefs": [
                                { "orderable": false, "targets": [7] }
                            ]
                        });
                    }
                });
            </script>
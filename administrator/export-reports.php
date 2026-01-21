<?php 
include 'admin-header.php'; 

// Get dashboard counts
require_once '../config/database.php';
$pdo = getConnection();

// Get vendor export data
try {
    // Get total exported products by vendor
    $stmt = $pdo->query("
        SELECT 
            u.fname, 
            u.lname, 
            COUNT(p.id) as total_products,
            SUM(p.stock_quantity) as total_stock,
            COUNT(CASE WHEN p.status = 'active' THEN 1 END) as active_products
        FROM users u
        LEFT JOIN products p ON u.user_id = p.vendor_id
        WHERE u.role = 'vendor'
        GROUP BY u.user_id, u.fname, u.lname
        ORDER BY total_products DESC
    ");
    $vendorExports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get export status trends
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(p.created_at, '%Y-%m') as month,
            COUNT(p.id) as products_added,
            SUM(CASE WHEN p.status = 'active' THEN 1 ELSE 0 END) as products_active
        FROM products p
        WHERE p.created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
        GROUP BY DATE_FORMAT(p.created_at, '%Y-%m')
        ORDER BY month DESC
    ");
    $exportTrends = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get top categories by export volume
    $stmt = $pdo->query("
        SELECT 
            p.category,
            COUNT(p.id) as product_count,
            SUM(p.stock_quantity) as total_stock
        FROM products p
        GROUP BY p.category
        ORDER BY product_count DESC
        LIMIT 10
    ");
    $categoryExports = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get export status summary
    $stmt = $pdo->query("
        SELECT 
            status,
            COUNT(id) as count
        FROM products
        GROUP BY status
    ");
    $statusSummary = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get vendor performance metrics
    $stmt = $pdo->query("
        SELECT 
            u.fname,
            u.lname,
            COUNT(p.id) as products_exported,
            AVG(p.price) as avg_price,
            SUM(p.stock_quantity) as total_inventory
        FROM users u
        LEFT JOIN products p ON u.user_id = p.vendor_id
        WHERE u.role = 'vendor'
        GROUP BY u.user_id, u.fname, u.lname
        ORDER BY products_exported DESC
    ");
    $vendorPerformance = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $vendorExports = [];
    $exportTrends = [];
    $categoryExports = [];
    $statusSummary = [];
    $vendorPerformance = [];
}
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
                        <h1 class="h3 mb-0 text-gray-800">Vendor Products Export Status</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" id="generateExportReportBtn">
                            <i class="fas fa-download fa-sm text-white-50"></i> Export Report
                        </a>
                    </div>

                    <!-- Export Status Summary Cards -->
                    <div class="row">
                        <!-- Total Vendors Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Vendors</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($vendorExports); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Products Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Products</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo array_sum(array_column($vendorExports, 'total_products')); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Active Products Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Active Products</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo array_sum(array_column($vendorExports, 'active_products')); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Stock Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Total Stock</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo array_sum(array_column($vendorExports, 'total_stock')); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-warehouse fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row">

                        <!-- Export Trend Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Product Export Trends</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Time Period:</div>
                                            <a class="dropdown-item" href="#" onclick="updateExportChartPeriod('monthly')">Monthly</a>
                                            <a class="dropdown-item" href="#" onclick="updateExportChartPeriod('quarterly')">Quarterly</a>
                                            <a class="dropdown-item" href="#" onclick="updateExportChartPeriod('yearly')">Yearly</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="exportTrendChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Export Status Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Export Status Distribution</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">View By:</div>
                                            <a class="dropdown-item" href="#" onclick="updateStatusChart('products')">By Products</a>
                                            <a class="dropdown-item" href="#" onclick="updateStatusChart('vendors')">By Vendors</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="exportStatusChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small" id="statusChartLegend">
                                        <!-- Legend will be populated by JavaScript -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Reports Section -->
                    <div class="row">
                        <!-- Vendor Export Status Table -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Vendor Export Status</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-filter fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Filter By:</div>
                                            <a class="dropdown-item" href="#" onclick="filterVendors('all')">All Vendors</a>
                                            <a class="dropdown-item" href="#" onclick="filterVendors('top')">Top Exporters</a>
                                            <a class="dropdown-item" href="#" onclick="filterVendors('inactive')">Inactive Products</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="vendorExportTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Vendor Name</th>
                                                    <th>Total Products</th>
                                                    <th>Active Products</th>
                                                    <th>Total Stock</th>
                                                    <th>Export Rate</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($vendorExports as $vendor): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($vendor['fname'] . ' ' . $vendor['lname']); ?></td>
                                                    <td><?php echo $vendor['total_products']; ?></td>
                                                    <td><?php echo $vendor['active_products']; ?></td>
                                                    <td><?php echo $vendor['total_stock']; ?></td>
                                                    <td>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php 
                                                                $exportRate = $vendor['total_products'] > 0 ? ($vendor['active_products'] / $vendor['total_products']) * 100 : 0;
                                                                echo $exportRate > 80 ? 'success' : ($exportRate > 50 ? 'warning' : 'danger');
                                                            ?>" role="progressbar" style="width: <?php echo $exportRate; ?>%"></div>
                                                        </div>
                                                        <small class="text-muted"><?php echo round($exportRate, 1); ?>%</small>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm" onclick="viewVendorExportDetails('<?php echo $vendor['fname'] . ' ' . $vendor['lname']; ?>')">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Export Insights Panel -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Export Insights</h6>
                                </div>
                                <div class="card-body">
                                    <div class="insights-container">
                                        <div class="insight-item mb-3">
                                            <h6 class="font-weight-bold text-success">
                                                <i class="fas fa-trending-up mr-2"></i>Top Exporter
                                            </h6>
                                            <p class="text-muted">
                                                <?php 
                                                if (!empty($vendorExports)) {
                                                    $topExporter = $vendorExports[0];
                                                    echo htmlspecialchars($topExporter['fname'] . ' ' . $topExporter['lname']) . 
                                                         " leads with " . $topExporter['total_products'] . " products exported";
                                                } else {
                                                    echo "No vendor data available";
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        
                                        <div class="insight-item mb-3">
                                            <h6 class="font-weight-bold text-info">
                                                <i class="fas fa-box-open mr-2"></i>Most Popular Category
                                            </h6>
                                            <p class="text-muted">
                                                <?php 
                                                if (!empty($categoryExports)) {
                                                    $topCategory = $categoryExports[0];
                                                    echo htmlspecialchars($topCategory['category']) . 
                                                         " category dominates with " . $topCategory['product_count'] . " products";
                                                } else {
                                                    echo "Category data unavailable";
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        
                                        <div class="insight-item mb-3">
                                            <h6 class="font-weight-bold text-warning">
                                                <i class="fas fa-chart-bar mr-2"></i>Export Activity
                                            </h6>
                                            <p class="text-muted">
                                                <?php 
                                                if (count($exportTrends) >= 2) {
                                                    $current = $exportTrends[0]['products_added'];
                                                    $previous = $exportTrends[1]['products_added'];
                                                    $growth = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;
                                                    $direction = $growth > 0 ? 'increase' : 'decrease';
                                                    echo abs(round($growth, 1)) . "% " . $direction . " in exports from last month";
                                                } else {
                                                    echo "Insufficient data for activity analysis";
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        
                                        <div class="insight-item">
                                            <h6 class="font-weight-bold text-primary">
                                                <i class="fas fa-bullseye mr-2"></i>Recommendation
                                            </h6>
                                            <p class="text-muted">
                                                Focus on <?php 
                                                if (!empty($categoryExports)) {
                                                    echo htmlspecialchars($categoryExports[0]['category']);
                                                } else {
                                                    echo "high-demand";
                                                }
                                                ?> categories and encourage top-performing vendors to increase export volumes.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Charts Row -->
                    <div class="row">
                        <!-- Category Export Distribution -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Category Export Distribution</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-bar">
                                        <canvas id="categoryExportChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vendor Performance Metrics -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Vendor Performance Metrics</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Vendor</th>
                                                    <th>Products Exported</th>
                                                    <th>Avg Price (₱)</th>
                                                    <th>Total Inventory</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($vendorPerformance as $perf): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($perf['fname'] . ' ' . $perf['lname']); ?></td>
                                                    <td><?php echo $perf['products_exported']; ?></td>
                                                    <td>₱<?php echo number_format($perf['avg_price'], 2); ?></td>
                                                    <td><?php echo $perf['total_inventory']; ?></td>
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

            <script>
                // Chart data preparation
                var exportTrendsData = <?php echo json_encode($exportTrends); ?>;
                var vendorExportsData = <?php echo json_encode($vendorExports); ?>;
                var categoryExportsData = <?php echo json_encode($categoryExports); ?>;
                var statusSummaryData = <?php echo json_encode($statusSummary); ?>;
                var vendorPerformanceData = <?php echo json_encode($vendorPerformance); ?>;

                // Initialize charts when document is ready
                $(document).ready(function() {
                    initializeExportCharts();
                });

                function initializeExportCharts() {
                    // Export Trend Chart
                    var ctx = document.getElementById('exportTrendChart').getContext('2d');
                    var exportTrendChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: exportTrendsData.map(item => item.month),
                            datasets: [{
                                label: 'Products Added',
                                data: exportTrendsData.map(item => item.products_added),
                                borderColor: '#4e73df',
                                backgroundColor: 'rgba(78, 115, 223, 0.1)',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: true
                            },
                            {
                                label: 'Active Products',
                                data: exportTrendsData.map(item => item.products_active),
                                borderColor: '#1cc88a',
                                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });

                    // Export Status Pie Chart
                    var pieCtx = document.getElementById('exportStatusChart').getContext('2d');
                    var statusLabels = statusSummaryData.map(status => status.status.charAt(0).toUpperCase() + status.status.slice(1));
                    var statusCounts = statusSummaryData.map(status => status.count);
                    
                    var statusChart = new Chart(pieCtx, {
                        type: 'pie',
                        data: {
                            labels: statusLabels,
                            datasets: [{
                                data: statusCounts,
                                backgroundColor: [
                                    '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'
                                ],
                                hoverBackgroundColor: [
                                    '#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617'
                                ],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            }
                        }
                    });

                    // Update legend
                    updateStatusChartLegend(statusLabels, statusCounts);

                    // Category Export Bar Chart
                    var barCtx = document.getElementById('categoryExportChart').getContext('2d');
                    var categoryNames = categoryExportsData.map(category => category.category.substring(0, 15) + '...');
                    var categoryCounts = categoryExportsData.map(category => category.product_count);
                    
                    var categoryChart = new Chart(barCtx, {
                        type: 'bar',
                        data: {
                            labels: categoryNames,
                            datasets: [{
                                label: 'Product Count',
                                data: categoryCounts,
                                backgroundColor: '#4e73df',
                                borderColor: '#4e73df',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                }

                function updateStatusChartLegend(labels, counts) {
                    var legendHtml = '';
                    labels.forEach((label, index) => {
                        legendHtml += `
                            <span class="mr-2">
                                <i class="fas fa-circle" style="color: ${['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'][index]}"></i> 
                                ${label} (${counts[index]})
                            </span>
                        `;
                    });
                    document.getElementById('statusChartLegend').innerHTML = legendHtml;
                }

                function updateExportChartPeriod(period) {
                    // Placeholder for future implementation
                    alert('Export chart period updated to: ' + period);
                }

                function updateStatusChart(type) {
                    // Placeholder for future implementation
                    alert('Status chart updated to show: ' + type);
                }

                function filterVendors(filterType) {
                    // Placeholder for future implementation
                    alert('Filtering vendors by: ' + filterType);
                }

                function viewVendorExportDetails(vendorName) {
                    // Placeholder for future implementation
                    alert('Viewing export details for: ' + vendorName);
                }

                // Generate Export Report functionality
                document.getElementById('generateExportReportBtn').addEventListener('click', function() {
                    alert('Export report generation feature coming soon!');
                });
            </script>
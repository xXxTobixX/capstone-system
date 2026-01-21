<?php 
include 'admin-header.php'; 

// Get dashboard counts
require_once '../config/database.php';
$pdo = getConnection();

// Get vendor sales data
try {
    // Get total sales by vendor
    $stmt = $pdo->query("
        SELECT 
            u.fname, 
            u.lname, 
            COUNT(o.id) as total_orders,
            SUM(o.total_amount) as total_sales,
            AVG(o.total_amount) as avg_order_value
        FROM users u
        LEFT JOIN orders o ON u.user_id = o.vendor_id
        WHERE u.role = 'vendor' AND o.status = 'delivered'
        GROUP BY u.user_id, u.fname, u.lname
        ORDER BY total_sales DESC
    ");
    $vendorSales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get monthly sales trends
    $stmt = $pdo->query("
        SELECT 
            DATE_FORMAT(o.created_at, '%Y-%m') as month,
            COUNT(o.id) as order_count,
            SUM(o.total_amount) as total_revenue
        FROM orders o
        WHERE o.status = 'delivered'
        GROUP BY DATE_FORMAT(o.created_at, '%Y-%m')
        ORDER BY month DESC
        LIMIT 12
    ");
    $monthlySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get top selling products
    $stmt = $pdo->query("
        SELECT 
            p.product_name,
            p.category,
            SUM(oi.quantity) as total_sold,
            SUM(oi.total_price) as revenue
        FROM products p
        JOIN order_items oi ON p.id = oi.product_id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.status = 'delivered'
        GROUP BY p.id, p.product_name, p.category
        ORDER BY revenue DESC
        LIMIT 10
    ");
    $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get vendor performance metrics
    $stmt = $pdo->query("
        SELECT 
            u.fname,
            u.lname,
            COUNT(DISTINCT o.id) as orders_processed,
            COUNT(DISTINCT CASE WHEN o.status = 'delivered' THEN o.id END) as orders_delivered,
            ROUND(
                COUNT(DISTINCT CASE WHEN o.status = 'delivered' THEN o.id END) * 100.0 / 
                NULLIF(COUNT(DISTINCT o.id), 0), 2
            ) as delivery_rate
        FROM users u
        LEFT JOIN orders o ON u.user_id = o.vendor_id
        WHERE u.role = 'vendor'
        GROUP BY u.user_id, u.fname, u.lname
        ORDER BY delivery_rate DESC
    ");
    $vendorPerformance = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $vendorSales = [];
    $monthlySales = [];
    $topProducts = [];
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
                        <h1 class="h3 mb-0 text-gray-800">Vendor Sales Reports</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" id="generateReportBtn">
                            <i class="fas fa-download fa-sm text-white-50"></i> Generate Report
                        </a>
                    </div>

                    <!-- Vendor Sales Summary Cards -->
                    <div class="row">
                        <!-- Total Vendors Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Vendors</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($vendorSales); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Sales Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Total Sales</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                ₱<?php echo number_format(array_sum(array_column($vendorSales, 'total_sales')), 2); ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Orders Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total Orders</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo array_sum(array_column($vendorSales, 'total_orders')); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Average Order Value Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Avg Order Value</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                ₱<?php 
                                                $avgValues = array_filter(array_column($vendorSales, 'avg_order_value'));
                                                echo $avgValues ? number_format(array_sum($avgValues) / count($avgValues), 2) : '0.00';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row">

                        <!-- Sales Trend Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Monthly Sales Trend</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Time Period:</div>
                                            <a class="dropdown-item" href="#" onclick="updateChartPeriod('monthly')">Monthly</a>
                                            <a class="dropdown-item" href="#" onclick="updateChartPeriod('quarterly')">Quarterly</a>
                                            <a class="dropdown-item" href="#" onclick="updateChartPeriod('yearly')">Yearly</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="salesTrendChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Top Vendors Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Top Performing Vendors</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">View By:</div>
                                            <a class="dropdown-item" href="#" onclick="updateVendorChart('sales')">By Sales</a>
                                            <a class="dropdown-item" href="#" onclick="updateVendorChart('orders')">By Orders</a>
                                            <a class="dropdown-item" href="#" onclick="updateVendorChart('performance')">By Performance</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="vendorPerformanceChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small" id="vendorChartLegend">
                                        <!-- Legend will be populated by JavaScript -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Reports Section -->
                    <div class="row">
                        <!-- Vendor Sales Table -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Vendor Sales Performance</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-filter fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Filter By:</div>
                                            <a class="dropdown-item" href="#" onclick="filterVendors('all')">All Vendors</a>
                                            <a class="dropdown-item" href="#" onclick="filterVendors('top')">Top 5 Vendors</a>
                                            <a class="dropdown-item" href="#" onclick="filterVendors('low')">Low Performers</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="vendorSalesTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Vendor Name</th>
                                                    <th>Total Orders</th>
                                                    <th>Total Sales (₱)</th>
                                                    <th>Avg Order Value</th>
                                                    <th>Performance</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($vendorSales as $vendor): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($vendor['fname'] . ' ' . $vendor['lname']); ?></td>
                                                    <td><?php echo $vendor['total_orders']; ?></td>
                                                    <td>₱<?php echo number_format($vendor['total_sales'], 2); ?></td>
                                                    <td>₱<?php echo number_format($vendor['avg_order_value'], 2); ?></td>
                                                    <td>
                                                        <div class="progress">
                                                            <div class="progress-bar bg-<?php 
                                                                $percentage = ($vendor['total_sales'] / max(array_column($vendorSales, 'total_sales'))) * 100;
                                                                echo $percentage > 80 ? 'success' : ($percentage > 50 ? 'warning' : 'danger');
                                                            ?>" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                                        </div>
                                                        <small class="text-muted"><?php echo round($percentage, 1); ?>%</small>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm" onclick="viewVendorDetails(<?php echo $vendor['user_id']; ?>)">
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

                        <!-- Insights Panel -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Sales Insights</h6>
                                </div>
                                <div class="card-body">
                                    <div class="insights-container">
                                        <div class="insight-item mb-3">
                                            <h6 class="font-weight-bold text-success">
                                                <i class="fas fa-trending-up mr-2"></i>Top Performer
                                            </h6>
                                            <p class="text-muted">
                                                <?php 
                                                if (!empty($vendorSales)) {
                                                    $topVendor = $vendorSales[0];
                                                    echo htmlspecialchars($topVendor['fname'] . ' ' . $topVendor['lname']) . 
                                                         " leads with ₱" . number_format($topVendor['total_sales'], 2) . " in sales";
                                                } else {
                                                    echo "No vendor data available";
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        
                                        <div class="insight-item mb-3">
                                            <h6 class="font-weight-bold text-info">
                                                <i class="fas fa-star mr-2"></i>Best Selling Category
                                            </h6>
                                            <p class="text-muted">
                                                <?php 
                                                if (!empty($topProducts)) {
                                                    $categories = array_count_values(array_column($topProducts, 'category'));
                                                    arsort($categories);
                                                    $topCategory = key($categories);
                                                    echo "$topCategory category dominates with " . $categories[$topCategory] . " top products";
                                                } else {
                                                    echo "Product data unavailable";
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        
                                        <div class="insight-item mb-3">
                                            <h6 class="font-weight-bold text-warning">
                                                <i class="fas fa-chart-bar mr-2"></i>Sales Growth
                                            </h6>
                                            <p class="text-muted">
                                                <?php 
                                                if (count($monthlySales) >= 2) {
                                                    $current = $monthlySales[0]['total_revenue'];
                                                    $previous = $monthlySales[1]['total_revenue'];
                                                    $growth = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;
                                                    $direction = $growth > 0 ? 'increase' : 'decrease';
                                                    echo abs(round($growth, 1)) . "% " . $direction . " from last month";
                                                } else {
                                                    echo "Insufficient data for growth analysis";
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
                                                if (!empty($topProducts)) {
                                                    echo htmlspecialchars($topProducts[0]['category']);
                                                } else {
                                                    echo "high-demand";
                                                }
                                                ?> products and reward top-performing vendors to boost overall sales.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Charts Row -->
                    <div class="row">
                        <!-- Top Products Bar Chart -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-bar">
                                        <canvas id="topProductsChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vendor Delivery Performance -->
                        <div class="col-xl-6 col-lg-6">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Vendor Delivery Performance</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Vendor</th>
                                                    <th>Orders</th>
                                                    <th>Delivered</th>
                                                    <th>Delivery Rate</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($vendorPerformance as $perf): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($perf['fname'] . ' ' . $perf['lname']); ?></td>
                                                    <td><?php echo $perf['orders_processed']; ?></td>
                                                    <td><?php echo $perf['orders_delivered']; ?></td>
                                                    <td>
                                                        <span class="badge badge-<?php 
                                                            echo $perf['delivery_rate'] >= 90 ? 'success' : 
                                                                 ($perf['delivery_rate'] >= 75 ? 'warning' : 'danger');
                                                        ?>">
                                                            <?php echo $perf['delivery_rate']; ?>%
                                                        </span>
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

            <script>
                // Chart data preparation
                var monthlySalesData = <?php echo json_encode($monthlySales); ?>;
                var vendorSalesData = <?php echo json_encode($vendorSales); ?>;
                var topProductsData = <?php echo json_encode($topProducts); ?>;
                var vendorPerformanceData = <?php echo json_encode($vendorPerformance); ?>;

                // Initialize charts when document is ready
                $(document).ready(function() {
                    initializeCharts();
                });

                function initializeCharts() {
                    // Sales Trend Chart
                    var ctx = document.getElementById('salesTrendChart').getContext('2d');
                    var salesTrendChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: monthlySalesData.map(item => item.month),
                            datasets: [{
                                label: 'Monthly Revenue (₱)',
                                data: monthlySalesData.map(item => item.total_revenue),
                                borderColor: '#4e73df',
                                backgroundColor: 'rgba(78, 115, 223, 0.1)',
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
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '₱' + value.toLocaleString();
                                        }
                                    }
                                }
                            }
                        }
                    });

                    // Vendor Performance Pie Chart
                    var pieCtx = document.getElementById('vendorPerformanceChart').getContext('2d');
                    var vendorNames = vendorSalesData.slice(0, 5).map(vendor => vendor.fname + ' ' + vendor.lname);
                    var vendorSales = vendorSalesData.slice(0, 5).map(vendor => vendor.total_sales);
                    
                    var vendorChart = new Chart(pieCtx, {
                        type: 'pie',
                        data: {
                            labels: vendorNames,
                            datasets: [{
                                data: vendorSales,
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
                    updateVendorChartLegend(vendorNames, vendorSales);

                    // Top Products Bar Chart
                    var barCtx = document.getElementById('topProductsChart').getContext('2d');
                    var productNames = topProductsData.map(product => product.product_name.substring(0, 20) + '...');
                    var productRevenue = topProductsData.map(product => product.revenue);
                    
                    var productsChart = new Chart(barCtx, {
                        type: 'bar',
                        data: {
                            labels: productNames,
                            datasets: [{
                                label: 'Revenue (₱)',
                                data: productRevenue,
                                backgroundColor: '#4e73df',
                                borderColor: '#4e73df',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '₱' + value.toLocaleString();
                                        }
                                    }
                                }
                            }
                        }
                    });
                }

                function updateVendorChartLegend(names, sales) {
                    var legendHtml = '';
                    names.forEach((name, index) => {
                        legendHtml += `
                            <span class="mr-2">
                                <i class="fas fa-circle" style="color: ${['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b'][index]}"></i> 
                                ${name}
                            </span>
                        `;
                    });
                    document.getElementById('vendorChartLegend').innerHTML = legendHtml;
                }

                function updateChartPeriod(period) {
                    // Placeholder for future implementation
                    alert('Chart period updated to: ' + period);
                }

                function updateVendorChart(type) {
                    // Placeholder for future implementation
                    alert('Vendor chart updated to show: ' + type);
                }

                function filterVendors(filterType) {
                    // Placeholder for future implementation
                    alert('Filtering vendors by: ' + filterType);
                }

                function viewVendorDetails(vendorId) {
                    // Placeholder for future implementation
                    alert('Viewing details for vendor ID: ' + vendorId);
                }

                // Generate Report functionality
                document.getElementById('generateReportBtn').addEventListener('click', function() {
                    alert('Report generation feature coming soon!');
                });
            </script>
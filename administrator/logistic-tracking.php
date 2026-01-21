<?php 
include 'admin-header.php'; 

// Get logistic tracking counts
require_once '../config/database.php';
$pdo = getConnection();

// Get active shipments (all orders that are not delivered or cancelled)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status IN ('pending', 'processing', 'in_transit')");
$activeShipments = $stmt->fetchColumn();

// Get in transit shipments
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'in_transit'");
$inTransit = $stmt->fetchColumn();

// Get delivered this month
$monthStart = date('Y-m-d', mktime(0, 0, 0, date('n'), 1));
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders WHERE status = 'delivered' AND updated_at >= ?");
$stmt->execute([$monthStart]);
$deliveredThisMonth = $stmt->fetchColumn();

// Get delayed shipments (assuming orders past their estimated delivery date that aren't delivered)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status != 'delivered' AND estimated_delivery_date < CURDATE()");
$delayedShipments = $stmt->fetchColumn();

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
                        <h1 class="h3 mb-0 text-gray-800">Logistic Tracking</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Export Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Active Shipments Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Active Shipments</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $activeShipments; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- In Transit Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                In Transit</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $inTransit; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-shipping-fast fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delivered This Month Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Delivered This Month</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $deliveredThisMonth; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delayed Shipments Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Delayed Shipments</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $delayedShipments; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search and Filter Section -->
                    <div class="row mb-4">
                        <div class="col-lg-12">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Search & Filter</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="searchInput" placeholder="Search shipments...">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <select class="form-control" id="statusFilter">
                                                    <option value="">All Status</option>
                                                    <option value="pending">Preparing</option>
                                                    <option value="processing">Processing</option>
                                                    <option value="in_transit">In Transit</option>
                                                    <option value="customs">Customs</option>
                                                    <option value="out_for_delivery">Out for Delivery</option>
                                                    <option value="delivered">Delivered</option>
                                                    <option value="delayed">Delayed</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipment Tracking Cards -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Shipment Tracking</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        // Get orders for shipment tracking
                                        $stmt = $pdo->query("
                                            SELECT o.order_number, o.destination, o.estimated_delivery_date, o.status,
                                                   u.first_name as vendor_name, 
                                                   CONCAT(c.first_name, ' ', c.last_name) as customer_name
                                            FROM orders o 
                                            LEFT JOIN users u ON o.vendor_id = u.id 
                                            LEFT JOIN users c ON o.customer_id = c.id 
                                            WHERE o.order_type = 'export'
                                            ORDER BY o.created_at DESC
                                        ");
                                        if ($stmt->rowCount() > 0) {
                                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                echo '<div class="col-xl-4 col-md-6 mb-4">';
                                                echo '<div class="card border-left-info h-100 py-2">';
                                                echo '<div class="card-body">';
                                                echo '<div class="row no-gutters align-items-center">';
                                                echo '<div class="col mr-2">';
                                                echo '<div class="text-xs font-weight-bold text-info text-uppercase mb-1">';
                                                echo 'Shipment ID: ' . htmlspecialchars($row['order_number']);
                                                echo '</div>';
                                                echo '<div class="mb-1 small">Vendor: ' . htmlspecialchars($row['vendor_name']) . '</div>';
                                                echo '<div class="mb-1 small">From-To: ' . htmlspecialchars($row['vendor_name'] . ' to ' . $row['customer_name']) . '</div>';
                                                echo '<div class="mb-1 small">ETA: ' . ($row['estimated_delivery_date'] ? date('Y-m-d', strtotime($row['estimated_delivery_date'])) : 'N/A') . '</div>';
                                                echo '<div class="mt-2">';
                                                echo '<span class="badge badge-' . getStatusClass($row['status']) . '">' . ucfirst(str_replace('_', ' ', $row['status'])) . '</span>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '<div class="col-auto">';
                                                echo '<i class="fas fa-truck fa-2x text-gray-300"></i>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '<div class="row no-gutters align-items-center mt-2">';
                                                echo '<div class="col-12 text-center">';
                                                echo '<a href="#" class="btn btn-sm btn-primary">Track Shipment</a>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="col-12"><div class="text-center py-4">No shipments to track</div></div>';
                                        }
                                        
                                        // Helper function to get status badge class
                                        function getStatusClass($status) {
                                            switch($status) {
                                                case 'pending':
                                                case 'processing':
                                                    return 'primary';
                                                case 'in_transit':
                                                case 'out_for_delivery':
                                                    return 'warning';
                                                case 'customs':
                                                    return 'info';
                                                case 'delivered':
                                                    return 'success';
                                                case 'delayed':
                                                case 'cancelled':
                                                    return 'danger';
                                                default:
                                                    return 'secondary';
                                            }
                                        }
                                        ?>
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
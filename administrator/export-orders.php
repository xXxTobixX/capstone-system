<?php 
include 'admin-header.php'; 

// Get export orders counts
require_once '../config/database.php';
$pdo = getConnection();

// Get total export orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE order_type = 'export'");
$totalExportOrders = $stmt->fetchColumn();

// Get in transit orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'in_transit'");
$inTransitOrders = $stmt->fetchColumn();

// Get total export value
$stmt = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) as total_value FROM orders WHERE order_type = 'export'");
$totalExportValue = $stmt->fetchColumn();

// Get pending compliance orders
$stmt = $pdo->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending_compliance'");
$pendingComplianceOrders = $stmt->fetchColumn();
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
                        <h1 class="h3 mb-0 text-gray-800">Export Orders</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Export Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total Export Orders Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Export Orders</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalExportOrders; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- In Transit Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                In Transit</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $inTransitOrders; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Total Export Value Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Total/Export Value</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">₱<?php echo number_format($totalExportValue, 2); ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Compliance Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pending Compliance</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pendingComplianceOrders; ?></div>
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
                                                <input type="text" class="form-control" id="searchInput" placeholder="Search orders...">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <select class="form-control" id="statusFilter">
                                                    <option value="">All Status</option>
                                                    <option value="processing">Processing</option>
                                                    <option value="in_transit">In Transit</option>
                                                    <option value="delivered">Delivered</option>
                                                    <option value="cancelled">Cancelled</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button class="btn btn-primary" id="exportReportBtn">
                                                <i class="fas fa-download fa-sm text-white-50"></i> Export Report
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Export Orders Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Export Orders</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="exportOrdersTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Order Number</th>
                                            <th>Vendor</th>
                                            <th>Customer</th>
                                            <th>Destination</th>
                                            <th>Price/Value</th>
                                            <th>Status</th>
                                            <th>Est. Delivery</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $sql = "SELECT o.order_number, u_vendor.first_name as vendor_fname, u_vendor.last_name as vendor_lname, u.first_name, u.last_name as customer_lname, 
                                                o.destination, o.total_amount, o.status, o.estimated_delivery_date 
                                                FROM orders o 
                                                LEFT JOIN users u_vendor ON o.vendor_id = u_vendor.id 
                                                LEFT JOIN users u ON o.customer_id = u.id 
                                                WHERE o.order_type = 'export' 
                                                ORDER BY o.created_at DESC";
                                        $result = $pdo->query($sql);
                                        
                                        if ($result && $result->rowCount() > 0) {
                                            while($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                                echo "<tr>";
                                                echo "<td>" . htmlspecialchars($row['order_number']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['vendor_fname'] . ' ' . $row['vendor_lname']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . "</td>";
                                                echo "<td>" . htmlspecialchars($row['destination']) . "</td>";
                                                echo "<td>₱" . number_format($row['total_amount'], 2) . "</td>";
                                                
                                                // Status badge based on current status
                                                $status_class = 'secondary';
                                                $status_text = ucfirst(str_replace('_', ' ', $row['status']));
                                                if($row['status'] == 'processing') {
                                                    $status_class = 'primary';
                                                } elseif($row['status'] == 'in_transit') {
                                                    $status_class = 'warning';
                                                } elseif($row['status'] == 'delivered') {
                                                    $status_class = 'success';
                                                } elseif($row['status'] == 'cancelled') {
                                                    $status_class = 'danger';
                                                } elseif($row['status'] == 'pending_compliance') {
                                                    $status_class = 'info';
                                                }
                                                
                                                echo "<td><span class='badge badge-" . $status_class . "'>" . $status_text . "</span></td>";
                                                echo "<td>" . ($row['estimated_delivery_date'] ? date('Y-m-d', strtotime($row['estimated_delivery_date'])) : 'N/A') . "</td>";
                                                echo "<td class='text-center'>
                                                        <a href='#' class='btn btn-sm btn-info' title='View'>
                                                            <i class='fas fa-eye'></i>
                                                        </a>
                                                      </td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='8' class='text-center'>No export orders found</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'admin-footer.php'; ?>
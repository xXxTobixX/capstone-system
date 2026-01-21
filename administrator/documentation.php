<?php 
include 'admin-header.php'; 

// Get documentation counts
require_once '../config/database.php';
$pdo = getConnection();

// Get total documents
$stmt = $pdo->query("SELECT COUNT(*) as count FROM vendor_applications");
$totalDocuments = $stmt->fetchColumn();

// Get pending review documents
$stmt = $pdo->query("SELECT COUNT(*) as count FROM vendor_applications WHERE status = 'pending'");
$pendingReview = $stmt->fetchColumn();

// Get verified documents
$stmt = $pdo->query("SELECT COUNT(*) as count FROM vendor_applications WHERE status = 'approved'");
$verified = $stmt->fetchColumn();

// Get expiring soon documents (assuming we have expiration dates in the future)
// For now, we'll just use a placeholder calculation
$expiringSoon = 5; // Placeholder - would need actual expiration logic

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
                        <h1 class="h3 mb-0 text-gray-800">Documentation</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Export Report</a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Total Documents Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Documents</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalDocuments; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pending Review Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Pending Review</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $pendingReview; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Verified Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Verified</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $verified; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Expiring Soon Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Expiring Soon</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $expiringSoon; ?></div>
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
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <input type="text" class="form-control" id="searchInput" placeholder="Search documents...">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <select class="form-control" id="categoryFilter">
                                                    <option value="">All Categories</option>
                                                    <?php
                                                    // Get all categories from the database
                                                    $stmt = $pdo->query("SELECT name FROM categories ORDER BY name");
                                                    while ($category = $stmt->fetch(PDO::FETCH_OBJ)) {
                                                        echo '<option value="' . htmlspecialchars($category->name) . '">' . htmlspecialchars($category->name) . '</option>';
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <select class="form-control" id="statusFilter">
                                                    <option value="">All Status</option>
                                                    <option value="pending">Pending Review</option>
                                                    <option value="approved">Verified</option>
                                                    <option value="rejected">Rejected</option>
                                                    <option value="expired">Expired</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Documents to Comply Cards -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Documents Needing Compliance</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        // Get vendor applications that need compliance (status = pending)
                                        $stmt = $pdo->query("SELECT * FROM vendor_applications WHERE status = 'pending' ORDER BY created_at DESC");
                                        if ($stmt->rowCount() > 0) {
                                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                                echo '<div class="col-xl-4 col-md-6 mb-4">';
                                                echo '<div class="card border-left-info h-100 py-2">';
                                                echo '<div class="card-body">';
                                                echo '<div class="row no-gutters align-items-center">';
                                                echo '<div class="col mr-2">';
                                                echo '<div class="text-xs font-weight-bold text-info text-uppercase mb-1">';
                                                echo htmlspecialchars($row['vendor_name']);
                                                echo '</div>';
                                                echo '<div class="mb-1 small">Order: ' . htmlspecialchars($row['business_store_name']) . '</div>';
                                                echo '<div class="mb-1 small">Vendor: ' . htmlspecialchars($row['vendor_name']) . '</div>';
                                                echo '<div class="mb-1 small">Destination: ' . htmlspecialchars($row['province'] . ', ' . $row['municipality_city']) . '</div>';
                                                echo '<div class="mb-1 small">Upload Date: ' . date('Y-m-d', strtotime($row['date_submitted'])) . '</div>';
                                                echo '</div>';
                                                echo '<div class="col-auto">';
                                                echo '<i class="fas fa-file-contract fa-2x text-gray-300"></i>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '<div class="row no-gutters align-items-center mt-2">';
                                                echo '<div class="col-12 text-center">';
                                                echo '<a href="#" class="btn btn-sm btn-primary">View Details</a>';
                                                echo '<span class="ml-2 badge badge-' . ($row['status'] == 'approved' ? 'success' : 'warning') . '">' . 
                                                     ($row['status'] == 'approved' ? 'Verified' : 'Not Verified') . '</span>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '</div>';
                                                echo '</div>';
                                            }
                                        } else {
                                            echo '<div class="col-12"><div class="text-center py-4">No documents requiring compliance</div></div>';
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
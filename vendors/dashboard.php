<?php include 'vendors-header.php'; ?>

        <?php include 'vendors-sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php 
                include 'vendors-topbar.php'; 
                
                // Get vendor information from session
                if(session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                $vendor_id = $_SESSION['vendor_id'] ?? null;
                
                // Connect to database and fetch vendor status
                require_once '../config/database.php';
                require_once '../includes/utils.php';
                
                $status = 'Unknown';
                $application_date = 'N/A';
                $documents_submitted = '0/0';
                $application_status_message = '';
                
                if($vendor_id) {
                    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                    if($conn->connect_error) {
                        $conn = null;
                    } else {
                        // Get the latest application status for this vendor
                        $stmt = $conn->prepare("SELECT status, created_at, rejection_reason FROM vendor_applications WHERE vendor_id = ? ORDER BY created_at DESC LIMIT 1");
                        if ($stmt) {
                            $stmt->bind_param("i", $vendor_id);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            
                            if($row = $result->fetch_assoc()) {
                                $status = ucfirst($row['status']);
                                $application_date = date('M j, Y', strtotime($row['created_at']));
                                
                                // Set application status message based on status
                                switch(strtolower($status)) {
                                    case 'pending':
                                        $application_status_message = 'Your application is currently under review. Please wait for admin approval.';
                                        break;
                                    case 'approved':
                                        $application_status_message = 'Your application has been approved. You can now start adding products.';
                                        break;
                                    case 'rejected':
                                        $application_status_message = 'Your application has been rejected. Please comply another application form.';
                                        if (!empty($row['rejection_reason'])) {
                                            $application_status_message .= ' Reason: ' . htmlspecialchars($row['rejection_reason']);
                                        }
                                        break;
                                    default:
                                        $application_status_message = 'Application status: ' . $status;
                                        break;
                                }
                            } else {
                                // If no application found, vendor might be registered but not applied yet
                                $status = 'Not Applied';
                                $application_status_message = 'You have not submitted a vendor application yet.';
                                $application_date = 'N/A';
                            }
                            $stmt->close();
                        }
                        
                        // Count submitted documents based on actual fields in vendor_applications
                        $doc_stmt = $conn->prepare("SELECT status, primary_id_type, primary_id_front, primary_id_back, registration_document_file, barangay_clearance, mayors_permit, bir_certificate, certificate_upload FROM vendor_applications WHERE vendor_id = ? ORDER BY created_at DESC LIMIT 1");
                        if ($doc_stmt) {
                            $doc_stmt->bind_param("i", $vendor_id);
                            $doc_stmt->execute();
                            $doc_result = $doc_stmt->get_result();
                            $doc_row = $doc_result->fetch_assoc();
                            
                            $submitted_docs = 0;
                            $total_required_docs = 0;
                            
                            if ($doc_row) {
                                // If application is rejected, reset document count to 0
                                if (strtolower($doc_row['status']) === 'rejected') {
                                    $submitted_docs = 0;
                                } else {
                                    // Count required documents based on ID type
                                    if ($doc_row['primary_id_type'] === 'national_id' || $doc_row['primary_id_type'] === 'ephilid' || $doc_row['primary_id_type'] === 'drivers_license' || $doc_row['primary_id_type'] === 'umid' || $doc_row['primary_id_type'] === 'pwd' || $doc_row['primary_id_type'] === 'postal_id' || $doc_row['primary_id_type'] === 'nbi' || $doc_row['primary_id_type'] === 'police_clearance') {
                                        // Dual upload IDs: require front and back
                                        if (!empty($doc_row['primary_id_front'])) $submitted_docs++;
                                        if (!empty($doc_row['primary_id_back'])) $submitted_docs++;
                                    } else {
                                        // Single upload IDs: require one
                                        if (!empty($doc_row['primary_id_front'])) $submitted_docs++; // Using primary_id_front for single uploads
                                    }
                                    
                                    // Registration document is always required
                                    if (!empty($doc_row['registration_document_file'])) $submitted_docs++;
                                    
                                    // Optional documents that might be submitted
                                    if (!empty($doc_row['barangay_clearance'])) $submitted_docs++;
                                    if (!empty($doc_row['mayors_permit'])) $submitted_docs++;
                                    if (!empty($doc_row['bir_certificate'])) $submitted_docs++;
                                    if (!empty($doc_row['certificate_upload'])) $submitted_docs++;
                                }
                            }
                            
                            // Set total required documents to 5
                            $total_required_docs = 5;
                            $documents_submitted = "$submitted_docs/$total_required_docs";
                            $doc_stmt->close();
                        }
                        
                        $conn->close();
                    }
                }
                
                
                // Set status badge color based on status
                $status_color = 'secondary'; // default for 'Not Applied'
                $status_icon = 'user'; // default
                if(strtolower($status) == 'approved') {
                    $status_color = 'success';
                    $status_icon = 'check-circle';
                } elseif(strtolower($status) == 'pending') {
                    $status_color = 'warning';
                    $status_icon = 'clock';
                } elseif(strtolower($status) == 'rejected') {
                    $status_color = 'danger';
                    $status_icon = 'times-circle';
                } elseif(strtolower($status) == 'not applied') {
                    $status_color = 'info';
                    $status_icon = 'edit';
                }
                ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
                    </div>

                    <!-- Application Status Message -->
                    <?php if (!empty($application_status_message)): ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-<?php echo $status_color; ?> alert-dismissible fade show" role="alert">
                                <strong>Application Status:</strong> <?php echo $application_status_message; ?>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Account Status Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-<?php echo $status_color; ?> shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-<?php echo $status_color; ?> text-uppercase mb-1">
                                                Account Status</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $status; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-<?php echo $status_icon; ?> fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Application Date Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Application Date</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $application_date; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Approval Timeline Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Expected Approval
                                            </div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    <?php
                                                    if (strtolower($status) == 'approved') {
                                                        echo '<div class="h5 mb-0 mr-3 font-weight-bold text-success">Completed</div>';
                                                    } elseif (strtolower($status) == 'rejected') {
                                                        echo '<div class="h5 mb-0 mr-3 font-weight-bold text-danger">Not Approved</div>';
                                                    } else {
                                                        // Calculate estimated approval date (e.g., 7 days from submission)
                                                        if ($application_date != 'N/A') {
                                                            $estimated_approval = date('M j', strtotime($application_date . ' +7 days'));
                                                            echo '<div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">' . $estimated_approval . '</div>';
                                                        } else {
                                                            echo '<div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">Pending</div>';
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                                <div class="col">
                                                    <div class="progress progress-sm mr-2">
                                                        <div class="progress-bar bg-info" role="progressbar"
                                                            style="width: <?php echo (strtolower($status) == 'approved') ? '100%' : ((strtolower($status) == 'rejected') ? '0%' : '50%'); ?>" aria-valuenow="<?php echo (strtolower($status) == 'approved') ? '100' : ((strtolower($status) == 'rejected') ? '0' : '50'); ?>" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documents Submitted Card -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Documents Submitted</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $documents_submitted; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Earnings Overview</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="myAreaChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pie Chart -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div
                                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Revenue Sources</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Dropdown Header:</div>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Another action</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="#">Something else here</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <div class="chart-pie pt-4 pb-2">
                                        <canvas id="myPieChart"></canvas>
                                    </div>
                                    <div class="mt-4 text-center small">
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-primary"></i> Direct
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-success"></i> Social
                                        </span>
                                        <span class="mr-2">
                                            <i class="fas fa-circle text-info"></i> Referral
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Content Column -->
                        <div class="col-lg-6 mb-4">

                            <!-- Project Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Projects</h6>
                                </div>
                                <div class="card-body">
                                    <h4 class="small font-weight-bold">Server Migration <span
                                            class="float-right">20%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 20%"
                                            aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Sales Tracking <span
                                            class="float-right">40%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 40%"
                                            aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Customer Database <span
                                            class="float-right">60%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar" role="progressbar" style="width: 60%"
                                            aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Payout Details <span
                                            class="float-right">80%</span></h4>
                                    <div class="progress mb-4">
                                        <div class="progress-bar bg-info" role="progressbar" style="width: 80%"
                                            aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <h4 class="small font-weight-bold">Account Setup <span
                                            class="float-right">Complete!</span></h4>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%"
                                            aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Color System -->
                            <div class="row">
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-primary text-white shadow">
                                        <div class="card-body">
                                            Primary
                                            <div class="text-white-50 small">#4e73df</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-success text-white shadow">
                                        <div class="card-body">
                                            Success
                                            <div class="text-white-50 small">#1cc88a</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-info text-white shadow">
                                        <div class="card-body">
                                            Info
                                            <div class="text-white-50 small">#36b9cc</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-warning text-white shadow">
                                        <div class="card-body">
                                            Warning
                                            <div class="text-white-50 small">#f6c23e</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-danger text-white shadow">
                                        <div class="card-body">
                                            Danger
                                            <div class="text-white-50 small">#e74a3b</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-secondary text-white shadow">
                                        <div class="card-body">
                                            Secondary
                                            <div class="text-white-50 small">#858796</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-light text-black shadow">
                                        <div class="card-body">
                                            Light
                                            <div class="text-black-50 small">#f8f9fc</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-dark text-white shadow">
                                        <div class="card-body">
                                            Dark
                                            <div class="text-white-50 small">#5a5c69</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-6 mb-4">

                            <!-- Illustrations -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Illustrations</h6>
                                </div>
                                <div class="card-body">
                                    <div class="text-center">
                                        <img class="img-fluid px-3 px-sm-4 mt-3 mb-4" style="width: 25rem;"
                                            src="img/undraw_posting_photo.svg" alt="...">
                                    </div>
                                    <p>Add some quality, svg illustrations to your project courtesy of <a
                                            target="_blank" rel="nofollow" href="https://undraw.co/">unDraw</a>, a
                                        constantly updated collection of beautiful svg images that you can use
                                        completely free and without attribution!</p>
                                    <a target="_blank" rel="nofollow" href="https://undraw.co/">Browse Illustrations on
                                        unDraw &rarr;</a>
                                </div>
                            </div>

                            <!-- Approach -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Development Approach</h6>
                                </div>
                                <div class="card-body">
                                    <p>SB Admin 2 makes extensive use of Bootstrap 4 utility classes in order to reduce
                                        CSS bloat and poor page performance. Custom CSS classes are used to create
                                        custom components and custom utility classes.</p>
                                    <p class="mb-0">Before working with this theme, you should become familiar with the
                                        Bootstrap framework, especially the utility classes.</p>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'vendors-footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>

</body>

</html>
</file>
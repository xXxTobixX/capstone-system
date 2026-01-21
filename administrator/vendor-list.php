<?php include 'admin-header.php'; ?>

        <?php include 'admin-sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'admin-topbar.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Vendors Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Vendors</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="vendorsTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="small">ID</th>
                                            <th class="small">Vendor Name</th>
                                            <th class="small">Business/Store Name</th>
                                            <th class="small">Email</th>
                                            <th class="small">Mobile</th>
                                            <th class="small">Status</th>
                                            <th class="small">Date Joined</th>
                                            <th class="small">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        require_once '../config/database.php';
                                        
                                        $pdo = getConnection();
                                        
                                        $sql = "SELECT va.*, u.first_name, u.last_name, u.email 
                                                FROM vendor_applications va 
                                                LEFT JOIN users u ON va.vendor_id = u.id 
                                                ORDER BY va.created_at DESC";
                                        $stmt = $pdo->prepare($sql);
                                        $stmt->execute();
                                        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                        
                                        if ($result === false) {
                                            echo "<tr><td colspan='8' class='text-center small'>Error loading vendors</td></tr>";
                                        } else if (count($result) > 0) {
                                            foreach($result as $row) {
                                                echo "<tr>";
                                                echo "<td class='small'>" . htmlspecialchars($row['id']) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars($row['vendor_name']) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars($row['business_store_name']) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars($row['email']) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars(($row['mobile_country_code'] ?? '+63') . ' ' . $row['mobile_no']) . "</td>";
                                                
                                                // Status badge - using same color scheme as vendor-approvals.php
                                                $status_class = '';
                                                switch($row['status']) {
                                                    case 'active':
                                                    case 'approved':
                                                        $status_class = 'success';
                                                        break;
                                                    case 'pending':
                                                        $status_class = 'warning';
                                                        break;
                                                    case 'rejected':
                                                        $status_class = 'danger';
                                                        break;
                                                    default:
                                                        $status_class = 'secondary';
                                                }
                                                $status_text = ucfirst($row['status']);
                                                echo "<td class='small'><span class='badge badge-" . $status_class . "'>" . $status_text . "</span></td>";
                                                
                                                echo "<td class='small'>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>";
                                                echo "<td class='d-flex justify-content-center small'>
                                                        <a href='view-vendor-details.php?id=" . $row['id'] . "' class='btn btn-sm btn-info mr-1' title='View'><i class='fas fa-eye'></i></a>
                                                      </td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='8' class='text-center small'>No vendors found</td></tr>";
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
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Approve/Reject Modal-->
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Confirm Action</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="statusModalBody">Are you sure you want to perform this action?</div>
                    <div id="rejectionReasonContainer" style="display: none; margin-top: 15px;">
                        <label for="rejectionReason">Rejection Reason:</label>
                        <textarea class="form-control" id="rejectionReason" rows="3" placeholder="Enter reason for rejection..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="confirmStatusBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Page level custom scripts -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="js/demo/datatables-demo.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();
            


            // Confirm status change
            $('#confirmStatusBtn').click(function() {
                var action = $(this).data('action');
                var vendorId = $(this).data('vendor-id');
                
                // Get rejection reason if rejecting
                var rejectionReason = '';
                if(action === 'rejected') {
                    rejectionReason = $('#rejectionReason').val().trim();
                    if(rejectionReason === '') {
                        alert('Please provide a reason for rejection.');
                        return;
                    }
                }

                $.ajax({
                    url: '../includes/update_vendor_status.php',
                    type: 'POST',
                    data: {
                        id: vendorId,
                        status: action,
                        rejection_reason: rejectionReason
                    },
                    dataType: 'json',
                    success: function(response) {
                        if(response && response.success) {
                            // Show success notification and reload page
                            showNotification('Vendor status updated successfully.', 'success', 'Success');
                            setTimeout(function() {
                                location.reload();
                            }, 1500); // Reload after 1.5 seconds to allow notification to be seen
                        } else {
                            var errorMessage = response && response.message ? response.message : 'Unknown error occurred';
                            showNotification('Error updating vendor status: ' + errorMessage, 'error', 'Error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('AJAX Error:', xhr.responseText);
                        showNotification('Error updating vendor status. Please check the console for details.', 'error', 'Error');
                    }
                });

                $('#statusModal').modal('hide');
            });
        });
    </script>

</body>

</html>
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

                    <!-- Vendor Applications Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">All Vendor Applications</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm" id="vendorApplicationsTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="small">Vendor Name</th>
                                            <th class="small">Business Type</th>
                                            <th class="small">Business/Store Name</th>
                                            <th class="small">Email</th>
                                            <th class="small">Contact</th>
                                            <th class="small">Applied Date</th>
                                            <th class="small">Status</th>
                                            <th class="small">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        require_once '../config/database.php';
                                        
                                        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
                                        
                                        if ($conn->connect_error) {
                                            die("Connection failed: " . $conn->connect_error);
                                        }
                                        
                                        $sql = "SELECT * FROM vendor_applications ORDER BY created_at DESC";
                                        $result = $conn->query($sql);
                                        
                                        if ($result === FALSE) {
                                            echo "<tr><td colspan='8' class='text-center small'>Error loading vendor applications: " . $conn->error . "</td></tr>";
                                        } else if ($result->num_rows > 0) {
                                            while($row = $result->fetch_assoc()) {
                                                echo "<tr>";
                                                echo "<td class='small'>" . htmlspecialchars($row['vendor_name']) . "</td>";
                                                echo "<td class='small'>" . ucfirst(str_replace('_', ' ', $row['business_type'])) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars($row['business_store_name']) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars($row['email_address']) . "</td>";
                                                echo "<td class='small'>" . htmlspecialchars($row['mobile_country_code'] . ' ' . $row['mobile_no']) . "</td>";
                                                echo "<td class='small'>" . date('Y-m-d', strtotime($row['created_at'])) . "</td>";
                                                
                                                // Status badge based on current status
                                                $status_class = 'warning';
                                                $status_text = 'Pending';
                                                if($row['status'] == 'approved') {
                                                    $status_class = 'success';
                                                    $status_text = 'Approved';
                                                } elseif($row['status'] == 'rejected') {
                                                    $status_class = 'danger';
                                                    $status_text = 'Rejected';
                                                }
                                                
                                                echo "<td class='small'><span class='badge badge-" . $status_class . "'>" . $status_text . "</span>";
                                                if($row['status'] == 'rejected' && !empty($row['rejection_reason'])) {
                                                    echo "<br><small title='\"" . htmlspecialchars($row['rejection_reason'], ENT_QUOTES) . "\"' style='cursor:help;' data-toggle='tooltip'>(Hover for reason)</small>";
                                                }
                                                echo "</td>";
                                                
                                                // Show actions only for pending applications
                                                if($row['status'] == 'pending') {
                                                    echo "<td class='d-flex justify-content-center small'>
                                                            <a href='view-vendor-details.php?id=" . $row['id'] . "' class='btn btn-sm btn-info mr-1' title='View'><i class='fas fa-eye'></i></a>
                                                            <button class='btn btn-sm btn-success approve-btn mr-1' data-id='" . $row['id'] . "' title='Approve'><i class='fas fa-check'></i></button>
                                                            <button class='btn btn-sm btn-danger reject-btn' data-id='" . $row['id'] . "' title='Reject'><i class='fas fa-times'></i></button>
                                                          </td>";
                                                } else {
                                                    echo "<td class='d-flex justify-content-center small'>
                                                            <a href='view-vendor-details.php?id=" . $row['id'] . "' class='btn btn-sm btn-info mr-1' title='View'><i class='fas fa-eye'></i></a>
                                                          </td>";
                                                }
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='8' class='text-center small'>No vendor applications</td></tr>";
                                        }
                                        
                                        $conn->close();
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

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="../js/demo/datatables-demo.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize tooltips and dropdowns
            $('[data-toggle="tooltip"]').tooltip();
            
            // Ensure dropdown functionality works
            $('.dropdown-toggle').dropdown();
            
            // Ensure sidebar toggle functionality works
            $('#sidebarToggle, #sidebarToggleTop').on('click', function(e) {
                $('body').toggleClass('sidebar-toggled');
                $('.sidebar').toggleClass('toggled');
                if ($('.sidebar').hasClass('toggled')) {
                    $('.sidebar .collapse').collapse('hide');
                }
            });
            
            // Approve button click handler
            $(document).on('click', '.approve-btn', function() {
                var vendorId = $(this).data('id');
                $('#statusModalLabel').text('Approve Vendor');
                $('#statusModalBody').text('Are you sure you want to approve this vendor application?');
                $('#rejectionReasonContainer').hide();
                $('#confirmStatusBtn').removeClass('btn-danger').addClass('btn-success').text('Approve');
                $('#confirmStatusBtn').data('action', 'approved').data('vendor-id', vendorId);
                $('#statusModal').modal('show');
            });

            // Reject button click handler
            $(document).on('click', '.reject-btn', function() {
                var vendorId = $(this).data('id');
                $('#statusModalLabel').text('Reject Vendor');
                $('#statusModalBody').text('Are you sure you want to reject this vendor application?');
                $('#rejectionReasonContainer').show();
                $('#rejectionReason').val('');
                $('#confirmStatusBtn').removeClass('btn-success').addClass('btn-danger').text('Reject');
                $('#confirmStatusBtn').data('action', 'rejected').data('vendor-id', vendorId);
                $('#statusModal').modal('show');
            });

            // Confirm status change
            $('#confirmStatusBtn').click(function() {
                var action = $(this).data('action');
                var vendorId = $(this).data('vendor-id');
                
                // Get rejection reason if rejecting
                var rejectionReason = '';
                if(action === 'rejected') {
                    rejectionReason = $('#rejectionReason').val().trim();
                    if(rejectionReason === '') {
                        showNotification('Please provide a reason for rejection.', 'error', 'Error');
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
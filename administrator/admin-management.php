<?php 
$page_title = "Admin Management";
include 'admin-header.php'; ?>

        <?php include 'admin-sidebar.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'admin-topbar.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Admins List Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Admins List</h6>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#adminModal" id="addAdminBtn">
                            <i class="fas fa-plus"></i> Add New Admin
                        </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                
                                <table class="table table-bordered" id="adminTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Email</th>
                                            <th>Created Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="adminTableBody">
                                        <!-- Admins data will be loaded here via AJAX -->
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

    <!-- Add/Edit Admin Modal -->
    <div class="modal fade" id="adminModal" tabindex="-1" role="dialog" aria-labelledby="adminModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminModalLabel">Add New Admin</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="adminForm">
                        <input type="hidden" id="admin_id" name="admin_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3" id="password-field">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" required 
                                       title="Password must be at least 12 characters and contain uppercase, lowercase, number, and symbol">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Password must be at least 12 characters and contain uppercase, lowercase, number, and symbol</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="saveAdminBtn">Add Admin</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View Admin Modal -->
    <div class="modal fade" id="viewAdminModal" tabindex="-1" role="dialog" aria-labelledby="viewAdminModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewAdminModalLabel">View Admin Details</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">First Name</label>
                            <p id="view_first_name" class="mb-0"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Last Name</label>
                            <p id="view_last_name" class="mb-0"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Email</label>
                        <p id="view_email" class="mb-0"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Created Date</label>
                        <p id="view_created_at" class="mb-0"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let isEditing = false;
        let adminDataTable;
    
        $(document).ready(function() {
            // Initialize DataTable
            adminDataTable = $('#adminTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "order": [[0, "asc"]],
                "columnDefs": [
                    { "orderable": true, "targets": [0, 1, 2, 3, 4] },
                    { "orderable": false, "targets": [5] }
                ],
                "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>t<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                "language": {
                    "lengthMenu": 'Show _MENU_ entries',
                    "search": "Search:"
                },
                "drawCallback": function(settings) {
                    // Apply consistent styling to all cells
                    $('#adminTable tbody td').css({'padding': '0.5rem 0.75rem', 'font-size': '0.85rem'});
                    $('#adminTable thead th').css({'padding': '0.5rem 0.75rem', 'font-size': '0.85rem'});
                    // Apply font size to DataTable controls
                    $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate').css({'font-size': '0.8rem'});
                    $('.dataTables_filter input').css({'font-size': '0.8rem', 'width': 'auto'});
                    $('.dataTables_length select').css({'font-size': '0.8rem', 'width': 'auto'});
                }
            });
            
            loadAdmins();

            // Handle add new admin button click
            $('#addAdminBtn').on('click', function() {
                resetModal();
                $('#adminModalLabel').text('Add New Admin');
                $('#saveAdminBtn').text('Add Admin');
                isEditing = false;
            });

            // Handle save button click
            $('#saveAdminBtn').on('click', function() {
                const formData = new FormData($('#adminForm')[0]);
                
                // Add action based on whether we're adding or editing
                formData.append('action', isEditing ? 'update' : 'create');
                
                $.ajax({
                    url: isEditing ? '../includes/update_admin.php' : '../includes/add_admin.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            $('#adminModal').modal('hide');
                            loadAdmins(); // Refresh the admin list
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while saving the admin.');
                    }
                });
            });
        });
    
        function loadAdmins() {
            $.ajax({
                url: '../includes/get_admins.php',
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        // Clear the existing table data
                        adminDataTable.clear();
                        
                        response.data.forEach(function(admin) {
                            // Add action buttons HTML
                            const actionHtml = `
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-warning btn-sm edit-admin mr-2" data-id="\${admin.id}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-info btn-sm view-admin" data-id="\${admin.id}" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            `;
                            
                            // Add row to DataTable
                            adminDataTable.row.add([
                                admin.id,
                                admin.first_name,
                                admin.last_name,
                                admin.email,
                                formatDate(admin.created_at),
                                actionHtml
                            ]);
                        });
                        
                        // Draw the table after adding all rows
                        adminDataTable.draw();
                        
                        // Add event listeners to edit and view buttons after loading data
                        $('.edit-admin').off('click').on('click', function() {
                            const adminId = $(this).data('id');
                            loadAdminData(adminId);
                        });
                        
                        $('.view-admin').off('click').on('click', function() {
                            const adminId = $(this).data('id');
                            viewAdminData(adminId);
                        });
                    } else {
                        console.error('Error loading admins:', response.message);
                    }
                },
                error: function() {
                    console.error('An error occurred while loading admins.');
                }
            });
        }
        
        function loadAdminData(id) {
            $.ajax({
                url: '../includes/get_admins.php',
                type: 'GET',
                data: {id: id},
                success: function(response) {
                    if (response.success && response.data && response.data.length > 0) {
                        const admin = response.data[0];
                        
                        $('#admin_id').val(admin.id);
                        $('#first_name').val(admin.first_name);
                        $('#last_name').val(admin.last_name);
                        $('#email').val(admin.email);
                        
                        // Show modal as edit mode
                        $('#adminModalLabel').text('Edit Admin');
                        $('#saveAdminBtn').text('Update Admin');
                        $('#password-field').show(); // Show password field for updates
                        isEditing = true;
                        
                        // Show the modal
                        $('#adminModal').modal('show');
                    } else {
                        alert('Error: Could not load admin data');
                    }
                },
                error: function() {
                    alert('An error occurred while loading admin data.');
                }
            });
        }
        
        function viewAdminData(id) {
            $.ajax({
                url: '../includes/get_admins.php',
                type: 'GET',
                data: {id: id},
                success: function(response) {
                    if (response.success && response.data && response.data.length > 0) {
                        const admin = response.data[0];
                        
                        $('#view_first_name').text(admin.first_name);
                        $('#view_last_name').text(admin.last_name);
                        $('#view_email').text(admin.email);
                        $('#view_created_at').text(formatDate(admin.created_at));
                        
                        // Show the view modal
                        $('#viewAdminModal').modal('show');
                    } else {
                        alert('Error: Could not load admin data');
                    }
                },
                error: function() {
                    alert('An error occurred while loading admin data.');
                }
            });
        }
        
        function resetModal() {
            $('#adminForm')[0].reset();
            $('#admin_id').val('');
            $('#password-field').show(); // Show password field for new admin
        }

        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            return new Date(dateString).toLocaleDateString(undefined, options);
        }
    </script>

    <!-- Script for toggling password visibility -->
    <script>
        // Toggle password visibility
        $(document).ready(function() {
            $(document).on('click', '#togglePassword', function() {
                const passwordField = $('#password');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                
                // Toggle the eye icon
                const icon = $(this).find('i');
                if (type === 'password') {
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                } else {
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                }
            });
        });
    </script>

</body>

</html>
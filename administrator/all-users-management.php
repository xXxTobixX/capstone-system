<?php 
$page_title = "All Users Management";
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

                    <!-- Users List Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Users List</h6>
                            <button class="btn btn-primary" data-toggle="modal" data-target="#addUserModal" id="addUserBtn">
                            <i class="fas fa-plus"></i> Add New User
                        </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                
                                <table class="table table-bordered" id="usersTable" width="100%" cellspacing="0" style="font-size: 0.85rem;">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Profile</th>
                                            <th>First Name</th>
                                            <th>Last Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Created Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="usersTableBody">
                                        <!-- Users data will be loaded here via AJAX -->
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

    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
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
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="vendor">Vendor</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>
                        <div class="mb-3">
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
                        <div class="mb-3">
                            <label for="profile_image" class="form-label">Profile Image</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                            <small class="form-text text-muted">Upload a profile picture (optional)</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="saveUserBtn">Add User</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editUserForm">
                        <input type="hidden" id="edit_user_id" name="user_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit_first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="edit_first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit_last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="edit_last_name" name="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_role" class="form-label">Role</label>
                            <select class="form-control" id="edit_role" name="role" required>
                                <option value="">Select Role</option>
                                <option value="vendor">Vendor</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label">New Password (Optional)</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="edit_password" name="password">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="toggleEditPassword" style="cursor: pointer;">
                                        <i class="fas fa-eye"></i>
                                    </span>
                                </div>
                            </div>
                            <small class="form-text text-muted">Leave blank to keep current password</small>
                        </div>
                        <div class="mb-3">
                            <label for="edit_profile_image" class="form-label">Profile Image</label>
                            <input type="file" class="form-control" id="edit_profile_image" name="profile_image" accept="image/*">
                            <small class="form-text text-muted">Upload a new profile picture (optional, leave blank to keep current)</small>
                            <div id="currentProfileImageContainer" style="margin-top: 10px; display: none;">
                                <label class="form-label">Current Profile Image:</label><br>
                                <img id="currentProfileImage" src="" alt="Current Profile" class="img-thumbnail" style="max-width: 100px; max-height: 100px;">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" id="updateUserBtn">Update User</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- View User Modal -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog" aria-labelledby="viewUserModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewUserModalLabel">View User Details</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div id="view_user_profile_image_container">
                            <img id="view_user_profile_image" src="../img/default-profile.png" alt="Profile" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #ddd;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">First Name</label>
                            <p id="view_user_first_name" class="mb-0"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Last Name</label>
                            <p id="view_user_last_name" class="mb-0"></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Email</label>
                        <p id="view_user_email" class="mb-0"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Role</label>
                        <p id="view_user_role" class="mb-0"></p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Created Date</label>
                        <p id="view_user_created_at" class="mb-0"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let usersDataTable;
        
        // Toggle password visibility for edit modal
        $(document).ready(function() {
            $(document).on('click', '#toggleEditPassword', function() {
                const passwordField = $('#edit_password');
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
            
            // Handle update user button click
            $('#updateUserBtn').on('click', function() {
                const formData = new FormData($('#editUserForm')[0]);
                
                $.ajax({
                    url: '../includes/update_user.php', // Assuming there's an update_user.php endpoint
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            $('#editUserModal').modal('hide');
                            loadUsers(); // Refresh the users list
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while updating the user.');
                    }
                });
            });
        });
    
$(document).ready(function() {
            // Initialize DataTable with default DOM structure
            usersDataTable = $('#usersTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "order": [[0, "asc"]],
                "columnDefs": [
                    { "orderable": true, "targets": [0, 2, 3, 4, 5, 6] },
                    { "orderable": false, "targets": [1, 7] },
                    {
                        "targets": 5, // Role column
                        "data": 5, // Use the 6th column (index 5) for sorting/filtering
                        "render": function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                // For display and filter, show the badge
                                return `<span class="badge badge-${data === 'vendor' ? 'warning' : 'info'}">${data.charAt(0).toUpperCase() + data.slice(1)}</span>`;
                            }
                            // For sorting and type detection, return the raw value
                            return data;
                        }
                    },
                    {
                        "targets": 1, // Profile image column
                        "render": function(data, type, row, meta) {
                            if (type === 'display' || type === 'filter') {
                                const profileImage = row[8]; // profile_image is the 9th column (index 8)
                                const firstName = row[2]; // first_name is the 3rd column (index 2)
                                const lastName = row[3]; // last_name is the 4th column (index 3)
                                
                                const initials = firstName.charAt(0).toUpperCase() + lastName.charAt(0).toUpperCase();
                                
                                if (profileImage) {
                                    return `<img src="../${profileImage}" alt="Profile" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #ddd;">`;
                                } else {
                                    return `<div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; font-size: 14px; border: 2px solid #ddd;">
                                        ${initials}
                                    </div>`;
                                }
                            }
                            return data;
                        }
                    }
                ],
                "dom": '<"row mb-3"<"col-md-6 d-flex align-items-center"l><"col-md-6 d-flex justify-content-end"f>>t<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                "language": {
                    "lengthMenu": 'Show _MENU_ entries',
                    "search": "Search:"
                },
                "initComplete": function(settings, json) {
                    // Add role filter after DataTable initialization
                    const roleFilterHtml = `
                        <div class="d-flex align-items-center mr-3">
                            <label class="col-form-label" style="font-size: 0.8rem; margin-bottom: 0; margin-right: 0.5rem;">Role:</label>
                            <select id="roleFilter" class="custom-select custom-select-sm form-control form-control-sm" style="width: auto; font-size: 0.8rem; min-width: 100px;">
                                <option value="">All Roles</option>
                                <option value="vendor">Vendor</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>
                    `;
                    
                    // Insert the role filter before the length selector
                    $('.dataTables_length').parent().prepend(roleFilterHtml);
                    
                    // Handle role filter change
                    $('#roleFilter').off('change').on('change', function() {
                        const selectedRole = $(this).val();
                        
                        // Reload the data based on selected role
                        if (selectedRole === '') {
                            loadUsers(); // Load all users
                        } else {
                            loadUsers(selectedRole); // Load filtered users
                        }
                    });
                },
                "drawCallback": function(settings) {
                    // Apply consistent styling to all cells
                    $('#usersTable tbody td').css({'padding': '0.5rem 0.75rem', 'font-size': '0.85rem'});
                    $('#usersTable thead th').css({'padding': '0.5rem 0.75rem', 'font-size': '0.85rem'});
                    // Apply font size to DataTable controls
                    $('.dataTables_length, .dataTables_filter, .dataTables_info, .dataTables_paginate, .dataTables_processing').css({'font-size': '0.8rem'});
                    $('.dataTables_filter input').css({'font-size': '0.8rem', 'width': 'auto'});
                    $('.dataTables_length select').css({'font-size': '0.8rem', 'width': 'auto'});
                }
            });
            
            loadUsers();

            // Handle add new user button click
            $('#addUserBtn').on('click', function() {
                resetUserModal();
                $('#addUserModalLabel').text('Add New User');
                $('#saveUserBtn').text('Add User');
            });

            // Handle save button click
            $('#saveUserBtn').on('click', function() {
                const formData = new FormData($('#userForm')[0]);
                
                $.ajax({
                    url: '../includes/add_user.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            $('#addUserModal').modal('hide');
                            loadUsers(); // Refresh the users list
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred while saving the user.');
                    }
                });
            });
        });
    
        function loadUsers(roleFilter = null) {
            let url = '../includes/get_users.php';
            if (roleFilter) {
                url += '?role=' + encodeURIComponent(roleFilter);
            }
            
            $.ajax({
                url: url,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        // Clear the existing table data
                        usersDataTable.clear();
                        
                        response.data.forEach(function(user) {
                            // Add action buttons HTML
                            const actionHtml = `
                                <div class="d-flex justify-content-center">
                                    <button class="btn btn-warning btn-sm edit-user mr-2" data-id="${user.id}" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-info btn-sm view-user" data-id="${user.id}" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            `;
                            
                            // Add row to DataTable - use raw role value for proper filtering
                            usersDataTable.row.add([
                                user.id,
                                '', // Profile image column (handled by renderer)
                                user.first_name,
                                user.last_name,
                                user.email,
                                user.role, // Raw role value for filtering
                                formatDate(user.created_at),
                                actionHtml,
                                user.profile_image // Hidden column for profile image path
                            ]);
                        });
                        
                        // Draw the table after adding all rows
                        usersDataTable.draw();
                        
                        // Add event listeners to view and edit buttons after loading data
                        $('.view-user').off('click').on('click', function() {
                            const userId = $(this).data('id');
                            viewUserData(userId);
                        });
                        
                        $('.edit-user').off('click').on('click', function() {
                            const userId = $(this).data('id');
                            editUserData(userId);
                        });
                    } else {
                        console.error('Error loading users:', response.message);
                    }
                },
                error: function() {
                    console.error('An error occurred while loading users.');
                }
            });
        }
        
        function resetUserModal() {
            $('#userForm')[0].reset();
        }

        function editUserData(id) {
            $.ajax({
                url: '../includes/get_users.php',
                type: 'GET',
                data: {id: id},
                success: function(response) {
                    if (response.success && response.data && response.data.length > 0) {
                        const user = response.data[0];
                        
                        $('#edit_user_id').val(user.id);
                        $('#edit_first_name').val(user.first_name);
                        $('#edit_last_name').val(user.last_name);
                        $('#edit_email').val(user.email);
                        $('#edit_role').val(user.role);
                        
                        // Handle profile image
                        if (user.profile_image) {
                            $('#currentProfileImage').attr('src', '../' + user.profile_image);
                            $('#currentProfileImageContainer').show();
                        } else {
                            $('#currentProfileImageContainer').hide();
                        }
                        
                        // Show the edit modal
                        $('#editUserModal').modal('show');
                    } else {
                        alert('Error: Could not load user data');
                    }
                },
                error: function() {
                    alert('An error occurred while loading user data.');
                }
            });
        }
        
        function viewUserData(id) {
            $.ajax({
                url: '../includes/get_users.php',
                type: 'GET',
                data: {id: id},
                success: function(response) {
                    if (response.success && response.data && response.data.length > 0) {
                        const user = response.data[0];
                        
                        $('#view_user_first_name').text(user.first_name);
                        $('#view_user_last_name').text(user.last_name);
                        $('#view_user_email').text(user.email);
                        $('#view_user_role').text(user.role.charAt(0).toUpperCase() + user.role.slice(1));
                        $('#view_user_created_at').text(formatDate(user.created_at));
                        
                        // Handle profile image
                        if (user.profile_image) {
                            $('#view_user_profile_image').attr('src', '../' + user.profile_image);
                        } else {
                            // Show default profile image
                            $('#view_user_profile_image').attr('src', '../img/default-profile.png');
                        }
                        
                        // Show the view modal
                        $('#viewUserModal').modal('show');
                    } else {
                        alert('Error: Could not load user data');
                    }
                },
                error: function() {
                    alert('An error occurred while loading user data.');
                }
            });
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
            
            // Password validation functionality
            $('#password').on('input', function() {
                const password = $(this).val();
                const requirements = {
                    length: password.length >= 12,
                    uppercase: /[A-Z]/.test(password),
                    lowercase: /[a-z]/.test(password),
                    number: /[0-9]/.test(password),
                    symbol: /[!"#$%&'()]/.test(password)
                };
                
                const allMet = Object.values(requirements).every(req => req);
                
                // Get the parent form group div
                const formGroup = $(this).closest('.mb-3');
                
                // Remove existing validation classes
                formGroup.removeClass('has-success has-error is-valid is-invalid');
                
                if (password.length > 0) {
                    if (allMet) {
                        // Add Bootstrap success styling
                        formGroup.addClass('has-success is-valid');
                        
                        // Also change border color to green
                        $(this).removeClass('is-invalid').addClass('is-valid');
                    } else {
                        // Add error styling
                        formGroup.addClass('has-error is-invalid');
                        $(this).removeClass('is-valid').addClass('is-invalid');
                    }
                } else {
                    // Reset if empty
                    $(this).removeClass('is-valid is-invalid');
                }
            });
        });
    </script>

</body>

</html>
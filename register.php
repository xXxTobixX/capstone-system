<?php
require_once 'config/database.php';
require_once __DIR__ . '/includes/utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = sanitizeInput($_POST['role']);
    $firstName = sanitizeInput($_POST['firstName']);
    $lastName = sanitizeInput($_POST['lastName']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Validation
    if (empty($role) || empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match";
    } elseif (!validatePassword($password)) {
        $error = "Password must be at least 12 characters long and contain uppercase, lowercase, numbers, and symbols";
    } else {
        try {
            $pdo = getConnection();
            
            // Check if email already exists in the appropriate table
            if ($role === 'admin') {
                $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
                $stmt->execute([$email]);
            } else {
                // For vendor/customer roles
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
            }
            
            if ($stmt->rowCount() > 0) {
                $error = "Email already exists";
            } else {
                // Hash the password
                $hashedPassword = hashPassword($password);
                
                // Insert new user in the appropriate table
                if ($role === 'admin') {
                    $stmt = $pdo->prepare("INSERT INTO admins (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
                    $result = $stmt->execute([$firstName, $lastName, $email, $hashedPassword]);
                } else {
                    // For vendor/customer roles
                    $stmt = $pdo->prepare("INSERT INTO users (role, first_name, last_name, email, password) VALUES (?, ?, ?, ?, ?)");
                    $result = $stmt->execute([$role, $firstName, $lastName, $email, $hashedPassword]);
                }
                
                if ($result) {
                    $success = "Registration successful! You can now log in.";
                } else {
                    $error = "Registration failed. Please try again.";
                }
            }
        } catch(PDOException $e) {
            $error = "Registration failed: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Register</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .role-btn {
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: all 0.3s ease;
            height: 100px;
        }
        
        .role-btn:hover {
            border-color: #4e73df;
            background-color: #f8f9fc;
        }
        
        .role-btn.btn-primary {
            border-color: #4e73df;
            background-color: #4e73df;
        }
        
        .role-btn i {
            color: #4e73df;
        }
        
        .role-btn.btn-primary i {
            color: white;
        }
        
        .role-btn span {
            color: #5a5c69;
        }
        
        .role-btn.btn-primary span {
            color: white;
        }
        
        /* Password strength indicator styles */
        .password-requirements {
            font-size: 0.85rem;
            background-color: #f8f9fc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e3e6f0;
        }
        
        .requirement-item {
            margin-bottom: 0.25rem;
            transition: all 0.3s ease;
        }
        
        .requirement-icon {
            width: 20px;
            transition: all 0.3s ease;
        }
        
        .requirement-icon.valid {
            animation: slideInRight 0.3s ease;
        }
        
        .requirement-text {
            transition: all 0.3s ease;
        }
        
        .requirement-text.valid {
            color: #28a745;
            font-weight: 500;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .requirement-item.satisfied {
            animation: slideInRight 0.3s ease;
        }
        
        /* Animated alert styles */
        .animated-alert {
            animation: slideInDown 0.5s ease;
            opacity: 0;
            animation-fill-mode: forwards;
        }
        
        @keyframes slideInDown {
            from {
                transform: translate3d(0, -100%, 0);
                visibility: visible;
                opacity: 0;
            }
            to {
                transform: translate3d(0, 0, 0);
                opacity: 1;
            }
        }
        
        /* Button click animation */
        .clicked-animation {
            transform: scale(0.95);
            transition: transform 0.2s ease;
        }
        
        .role-btn {
            transition: all 0.3s ease;
        }
    </style>

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-12"> <!-- Changed from col-lg-7 to col-lg-12 to take full width -->
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            </div>
                            
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger animated-alert" role="alert">
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($success)): ?>
                                <div class="alert alert-success animated-alert" role="alert">
                                    <?php echo $success; ?>
                                </div>
                                <script>
                                    // Redirect to login after successful registration
                                    setTimeout(function() {
                                        window.location.href = 'index.php';
                                    }, 2000); // 2 second delay before redirect
                                </script>
                            <?php else: ?>
                            
                            <!-- Role Selection Section -->
                            <div class="role-selection mb-4" id="roleSelectionSection">
                                <h6 class="text-center mb-3">Select Account Type</h6>
                                <div class="row text-center">
                                    <div class="col-4 mb-3">
                                        <button type="button" class="btn role-btn w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3" data-role="customer">
                                            <i class="fas fa-user fa-2x mb-2"></i>
                                            <span class="font-weight-bold">Customer</span>
                                        </button>
                                    </div>
                                    <div class="col-4 mb-3">
                                        <button type="button" class="btn role-btn w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3" data-role="vendor">
                                            <i class="fas fa-store fa-2x mb-2"></i>
                                            <span class="font-weight-bold">Vendor</span>
                                        </button>
                                    </div>
                                    <div class="col-4 mb-3">
                                        <button type="button" class="btn role-btn w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3" data-role="admin" disabled>
                                            <i class="fas fa-crown fa-2x mb-2"></i>
                                            <span class="font-weight-bold">Administrator</span>
                                        </button>
                                    </div>
                                </div>
                                <div class="alert alert-info" role="alert">
                                    <i class="fas fa-info-circle"></i> Note: Administrator accounts must be created by another administrator in the admin panel.
                                </div>
                            </div>
                            
                            <!-- Registration Form (Initially Hidden) -->
                            <form class="user" id="registrationForm" method="POST" style="display: none;">
                                <input type="hidden" id="userRole" name="role" value="">
                                
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" class="form-control form-control-user" id="exampleFirstName"
                                            name="firstName" placeholder="First Name" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" class="form-control form-control-user" id="exampleLastName"
                                            name="lastName" placeholder="Last Name" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="email" class="form-control form-control-user" id="exampleInputEmail"
                                        name="email" placeholder="Email Address" required>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <div class="input-group">
                                            <input type="password" class="form-control form-control-user" 
                                                id="exampleInputPassword" name="password" placeholder="Password" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="togglePassword1" style="cursor: pointer;">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <!-- Password strength indicator -->
                                        <div id="passwordStrength" class="mt-2" style="display: none;">
                                            <div class="password-requirements">
                                                <div class="requirement-item d-flex align-items-center">
                                                    <span class="requirement-icon" id="lengthReq"><i class="fas fa-times text-danger"></i></span>
                                                    <span class="requirement-text ml-2">At least 12 characters</span>
                                                </div>
                                                <div class="requirement-item d-flex align-items-center">
                                                    <span class="requirement-icon" id="upperReq"><i class="fas fa-times text-danger"></i></span>
                                                    <span class="requirement-text ml-2">Uppercase (A-Z)</span>
                                                </div>
                                                <div class="requirement-item d-flex align-items-center">
                                                    <span class="requirement-icon" id="lowerReq"><i class="fas fa-times text-danger"></i></span>
                                                    <span class="requirement-text ml-2">Lowercase (a-z)</span>
                                                </div>
                                                <div class="requirement-item d-flex align-items-center">
                                                    <span class="requirement-icon" id="numberReq"><i class="fas fa-times text-danger"></i></span>
                                                    <span class="requirement-text ml-2">Number (0-9)</span>
                                                </div>
                                                <div class="requirement-item d-flex align-items-center">
                                                    <span class="requirement-icon" id="symbolReq"><i class="fas fa-times text-danger"></i></span>
                                                    <span class="requirement-text ml-2">Symbol (~`!@#$%^&*()_-+={[}]|:;&quot;'&lt;,>.?/)</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="input-group">
                                            <input type="password" class="form-control form-control-user" 
                                                id="exampleRepeatPassword" name="confirmPassword" placeholder="Repeat Password" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="togglePassword2" style="cursor: pointer;">
                                                    <i class="fas fa-eye"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block" id="registerBtn">
                                    Register Account
                                </button>
                                <hr>
                                <a href="index.php" class="btn btn-google btn-user btn-block">
                                    <i class="fab fa-google fa-fw"></i> Register with Google
                                </a>
                                <a href="index.php" class="btn btn-facebook btn-user btn-block">
                                    <i class="fab fa-facebook-f fa-fw"></i> Register with Facebook
                                </a>
                            </form>
                            
                            <?php endif; ?>
                            
                            <hr>
                            <div class="text-center">
                                <a class="small" href="forgot-password.php">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="index.php">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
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
    
    <script>
        $(document).ready(function() {
            $('.role-btn[data-role!="admin"]').click(function() {
                // Add click animation
                $(this).addClass('clicked-animation');
                setTimeout(() => {
                    $(this).removeClass('clicked-animation');
                }, 300);
                
                // Remove active class from all buttons
                $('.role-btn').removeClass('btn-primary text-white').addClass('btn-light');
                
                // Add active class to clicked button
                $(this).addClass('btn-primary text-white');
                
                // Set the selected role in the hidden input
                var selectedRole = $(this).data('role');
                $('#userRole').val(selectedRole);
                
                // Hide role selection and show registration form after a short delay
                setTimeout(function() {
                    $('#roleSelectionSection').fadeOut(300, function() {
                        $('#registrationForm').fadeIn(300);
                    });
                }, 300);
            });
            
            // Disable admin role selection
            $('.role-btn[data-role="admin"]').click(function() {
                alert('Administrator accounts must be created by another administrator in the admin panel.');
            });
            
            // Toggle password visibility for first password field
            $('#togglePassword1').click(function() {
                const passwordInput = $('#exampleInputPassword');
                const icon = $(this).find('i');
                
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            // Toggle password visibility for confirm password field
            $('#togglePassword2').click(function() {
                const passwordInput = $('#exampleRepeatPassword');
                const icon = $(this).find('i');
                
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            // Password validation functionality
            $('#exampleInputPassword').on('input', function() {
                const password = $(this).val();
                
                // Show password strength indicator
                if (password.length > 0) {
                    $('#passwordStrength').fadeIn(300);
                } else {
                    $('#passwordStrength').fadeOut(300);
                }
                
                // Check each requirement
                checkPasswordRequirement(password, /(?=.*[A-Z])/, 'upperReq');
                checkPasswordRequirement(password, /(?=.*[a-z])/, 'lowerReq');
                checkPasswordRequirement(password, /(?=.*[0-9])/, 'numberReq');
                checkPasswordRequirement(password, /(?=.*[^A-Za-z0-9])/, 'symbolReq');
                checkPasswordRequirement(password, /^.{12,}$/, 'lengthReq');
                
                // Update form validation
                updateFormValidation();
            });
            
            // Check confirm password matches
            $('#exampleRepeatPassword').on('input', function() {
                const password = $('#exampleInputPassword').val();
                const confirmPassword = $(this).val();
                
                updateFormValidation();
            });
            
            // Form submission validation
            $('#registrationForm').on('submit', function(e) {
                // Add click animation to submit button
                $('#registerBtn').addClass('clicked-animation');
                setTimeout(() => {
                    $('#registerBtn').removeClass('clicked-animation');
                }, 300);
                
                const password = $('#exampleInputPassword').val();
                const confirmPassword = $('#exampleRepeatPassword').val();
                
                if (!validatePasswordRequirements(password)) {
                    e.preventDefault();
                    showValidationAlert('Please meet all password requirements before submitting.', 'danger');
                    return false;
                }
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    showValidationAlert('Passwords do not match!', 'danger');
                    return false;
                }
            });
            
            // Function to check individual password requirements
            function checkPasswordRequirement(password, regex, elementId) {
                const isValid = regex.test(password);
                const icon = $('#' + elementId + ' i');
                const item = $('#' + elementId).closest('.requirement-item');
                
                if (password.length > 0) {
                    if (isValid) {
                        icon.removeClass('fa-times text-danger').addClass('fa-check text-success');
                        item.addClass('satisfied');
                        item.find('.requirement-text').addClass('valid');
                    } else {
                        icon.removeClass('fa-check text-success').addClass('fa-times text-danger');
                        item.removeClass('satisfied');
                        item.find('.requirement-text').removeClass('valid');
                    }
                } else {
                    icon.removeClass('fa-check text-success').addClass('fa-times text-danger');
                    item.removeClass('satisfied');
                    item.find('.requirement-text').removeClass('valid');
                }
            }
            
            // Function to validate all password requirements
            function validatePasswordRequirements(password) {
                return password.length >= 12 &&
                       /(?=.*[A-Z])/.test(password) &&
                       /(?=.*[a-z])/.test(password) &&
                       /(?=.*[0-9])/.test(password) &&
                       /(?=.*[^A-Za-z0-9])/.test(password);
            }
            
            // Update form validation
            function updateFormValidation() {
                const password = $('#exampleInputPassword').val();
                const confirmPassword = $('#exampleRepeatPassword').val();
                const passwordValid = validatePasswordRequirements(password);
                const passwordsMatch = password === confirmPassword && password.length > 0;
                
                // Update password field styling
                const passwordField = $('#exampleInputPassword');
                if (password.length > 0) {
                    if (passwordValid) {
                        passwordField.removeClass('is-invalid').addClass('is-valid');
                    } else {
                        passwordField.removeClass('is-valid').addClass('is-invalid');
                    }
                } else {
                    passwordField.removeClass('is-valid is-invalid');
                }
                
                // Update confirm password field styling
                const confirmField = $('#exampleRepeatPassword');
                if (confirmPassword.length > 0) {
                    if (passwordsMatch) {
                        confirmField.removeClass('is-invalid').addClass('is-valid');
                    } else {
                        confirmField.removeClass('is-valid').addClass('is-invalid');
                    }
                } else {
                    confirmField.removeClass('is-valid is-invalid');
                }
            }
            
            // Function to show validation alerts
            function showValidationAlert(message, type) {
                // Remove any existing validation alerts
                $('.validation-alert').remove();
                
                // Create alert element
                const alertHtml = $('<div class="alert alert-' + type + ' validation-alert animated-alert" role="alert" style="margin-top: 15px;">' + message + '</div>');
                
                // Insert alert before the submit button
                $('#registerBtn').before(alertHtml);
                
                // Auto remove after 5 seconds
                setTimeout(function() {
                    alertHtml.fadeOut(500, function() {
                        alertHtml.remove();
                    });
                }, 5000);
            }
        });
    </script>

</body>

</html>
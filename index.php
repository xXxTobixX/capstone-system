<?php
session_start();
require_once 'config/database.php';
require_once __DIR__ . '/config/email.php';
require_once __DIR__ . '/includes/utils.php';

// Handle clear OTP request
if (isset($_GET['clear_otp'])) {
    // Clear OTP verification session variables
    unset($_SESSION['otp_verification']);
    unset($_SESSION['temp_user_id']);
    unset($_SESSION['temp_user_email']);
    unset($_SESSION['temp_user_role']);
    unset($_SESSION['temp_user_first_name']);
    unset($_SESSION['temp_user_last_name']);
    unset($_SESSION['otp_attempts']);
    unset($_SESSION['otp_sent_time']);
    // Redirect to clear the URL parameter
    header("Location: index.php");
    exit();
}

// Check if OTP verification is in progress
$otp_verification = isset($_SESSION['otp_verification']) ? $_SESSION['otp_verification'] : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$otp_verification) {
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "All fields are required";
    } else {
        try {
            $pdo = getConnection();
            
            // First, check if user exists in the users table (vendors and customers)
            $stmt = $pdo->prepare("SELECT id, email, password, role, first_name, last_name FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $userTable = 'users';
            
            // If not found in users table, check the admins table
            if (!$user) {
                $stmt = $pdo->prepare("SELECT id, email, password, 'admin' as role, first_name, last_name FROM admins WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                $userTable = 'admins';
            }
            
            if ($user && verifyPassword($password, $user['password'])) {
                // Generate OTP
                $otp = generateOTP();
                
                // Store user info temporarily
                $_SESSION['temp_user_id'] = $user['id'];
                $_SESSION['temp_user_email'] = $user['email'];
                $_SESSION['temp_user_role'] = $user['role'];
                $_SESSION['temp_user_first_name'] = $user['first_name'];
                $_SESSION['temp_user_last_name'] = $user['last_name'];
                $_SESSION['otp_attempts'] = 0;
                
                // Set OTP expiration (10 minutes from now)
                $otp_expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
                
                // Store OTP in the appropriate table
                if ($user['role'] === 'admin') {
                    $stmt = $pdo->prepare("UPDATE admins SET otp_code = ?, otp_expires_at = ? WHERE id = ?");
                    $stmt->execute([$otp, $otp_expires, $user['id']]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET otp_code = ?, otp_expires_at = ? WHERE id = ?");
                    $stmt->execute([$otp, $otp_expires, $user['id']]);
                }
                
                // Send OTP to user's email
                if (sendOTP($email, $otp)) {
                    // Set OTP verification flag
                    $_SESSION['otp_verification'] = true;
                    $_SESSION['otp_sent_time'] = time(); // Store time when OTP was sent
                    
                    // Redirect to reload the page to show OTP form
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Failed to send OTP. Please try again.";
                }
            } else {
                $error = "Invalid email or password";
            }
        } catch(PDOException $e) {
            $error = "Login failed: " . $e->getMessage();
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $otp_verification && isset($_POST['otp'])) {
    // Verify OTP
    $otp = sanitizeInput($_POST['otp']);
    $temp_user_id = $_SESSION['temp_user_id'];
    $temp_user_role = $_SESSION['temp_user_role']; // Get the role to know which table to query
    
    try {
        $pdo = getConnection();
        
        // Get user info with OTP from the appropriate table
        if ($temp_user_role === 'admin') {
            $stmt = $pdo->prepare("SELECT otp_code, otp_expires_at FROM admins WHERE id = ?");
            $stmt->execute([$temp_user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $pdo->prepare("SELECT otp_code, otp_expires_at FROM users WHERE id = ?");
            $stmt->execute([$temp_user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        if ($user) {
            // Check if OTP has expired
            if (strtotime($user['otp_expires_at']) < time()) {
                $otp_error = "OTP has expired. Please login again.";
                
                // Clear OTP from the appropriate database table
                if ($temp_user_role === 'admin') {
                    $stmt = $pdo->prepare("UPDATE admins SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?");
                    $stmt->execute([$temp_user_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?");
                    $stmt->execute([$temp_user_id]);
                }
                
                // Clear session
                unset($_SESSION['otp_verification']);
                unset($_SESSION['temp_user_id']);
                unset($_SESSION['temp_user_email']);
                unset($_SESSION['temp_user_role']);
                unset($_SESSION['temp_user_first_name']);
                unset($_SESSION['temp_user_last_name']);
                unset($_SESSION['otp_attempts']);
                unset($_SESSION['otp_sent_time']);
            } 
            // Check if OTP is correct
            elseif ($user['otp_code'] === $otp) {
                // Login successful - set session variables
                $_SESSION['user_id'] = $_SESSION['temp_user_id'];
                $_SESSION['user_email'] = $_SESSION['temp_user_email'];
                $_SESSION['user_role'] = $_SESSION['temp_user_role'];
                $_SESSION['user_first_name'] = $_SESSION['temp_user_first_name'];
                $_SESSION['user_last_name'] = $_SESSION['temp_user_last_name'];
                
                // Clear OTP from the appropriate database table
                if ($temp_user_role === 'admin') {
                    $stmt = $pdo->prepare("UPDATE admins SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?");
                    $stmt->execute([$temp_user_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET otp_code = NULL, otp_expires_at = NULL WHERE id = ?");
                    $stmt->execute([$temp_user_id]);
                }
                
                // Clear temporary session variables
                unset($_SESSION['otp_verification']);
                unset($_SESSION['temp_user_id']);
                unset($_SESSION['temp_user_email']);
                unset($_SESSION['temp_user_role']);
                unset($_SESSION['temp_user_first_name']);
                unset($_SESSION['temp_user_last_name']);
                unset($_SESSION['otp_attempts']);
                unset($_SESSION['otp_sent_time']);
                
                // Redirect based on role
                if ($_SESSION['user_role'] === 'admin') {
                    header("Location: administrator/dashboard.php");
                } elseif ($_SESSION['user_role'] === 'vendor') {
                    header("Location: vendors/dashboard.php");  
                } elseif ($_SESSION['user_role'] === 'customer') {
                    header("Location: customer/dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $otp_error = "Invalid OTP. Please try again.";
            }
        } else {
            $otp_error = "Invalid user. Please login again.";
            // Clear session
            unset($_SESSION['otp_verification']);
            unset($_SESSION['temp_user_id']);
            unset($_SESSION['temp_user_email']);
            unset($_SESSION['temp_user_role']);
            unset($_SESSION['temp_user_first_name']);
            unset($_SESSION['temp_user_last_name']);
            unset($_SESSION['otp_attempts']);
            unset($_SESSION['otp_sent_time']);
        }
    } catch(PDOException $e) {
        $otp_error = "Verification failed: " . $e->getMessage();
    }
} elseif (isset($_POST['resend_otp'])) {
    // Resend OTP
    $temp_user_email = $_SESSION['temp_user_email'];
    $temp_user_role = $_SESSION['temp_user_role'];
    
    try {
        $pdo = getConnection();
        
        // Get user info from the appropriate table
        if ($temp_user_role === 'admin') {
            $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
            $stmt->execute([$temp_user_email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$temp_user_email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        if ($user) {
            // Generate new OTP
            $otp = generateOTP();
            
            // Set OTP expiration (10 minutes from now)
            $otp_expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
            
            // Store new OTP in the appropriate database table
            if ($temp_user_role === 'admin') {
                $stmt = $pdo->prepare("UPDATE admins SET otp_code = ?, otp_expires_at = ? WHERE id = ?");
                $stmt->execute([$otp, $otp_expires, $user['id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE users SET otp_code = ?, otp_expires_at = ? WHERE id = ?");
                $stmt->execute([$otp, $otp_expires, $user['id']]);
            }
            
            // Send OTP to user's email
            if (sendOTP($temp_user_email, $otp)) {
                $otp_success = "New OTP sent successfully!";
                $_SESSION['otp_sent_time'] = time(); // Update time when new OTP was sent
            } else {
                $otp_error = "Failed to send new OTP. Please try again.";
            }
        } else {
            $otp_error = "User not found.";
        }
    } catch(PDOException $e) {
        $otp_error = "Failed to resend OTP: " . $e->getMessage();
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

    <title>Login</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">
                                            <?php if ($otp_verification): ?>
                                                Enter OTP Code
                                            <?php else: ?>
                                                Welcome Back!
                                            <?php endif; ?>
                                        </h1>
                                    </div>
                                    
                                    <?php if (isset($error)): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?php echo $error; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($otp_verification): ?>

                                        <!-- Email instruction message -->
                                            <div class="alert alert-info" role="alert">
                                                <i class="fas fa-envelope"></i> 
                                                <strong>Check your email!</strong> We've sent a 6-digit OTP code to <strong><?php echo $_SESSION['temp_user_email'] ?? 'your email'; ?></strong>.
                                                <br>Please check your <strong>inbox</strong> and <strong>spam</strong> folders.
                                            </div>
                                            
                                        <!-- OTP Verification Form -->
                                        <form class="user" method="POST" id="otpForm">
                                            <div class="form-group">
                                                <label for="otp">Enter the 6-digit OTP code sent to your email:</label>
                                                <input type="text" class="form-control form-control-user"
                                                    id="otp" name="otp" maxlength="6" placeholder="Enter OTP Code" required>
                                            </div>
                                            
                                            
                                            
                                            <button type="submit" class="btn btn-primary btn-user btn-block" id="verifyBtn">
                                                <i class="fas fa-check-circle"></i> Verify OTP
                                            </button>
                                            <hr>
                                            <button type="submit" name="resend_otp" class="btn btn-secondary btn-user btn-block" id="resendBtn">
                                                <i class="fas fa-redo"></i> Resend OTP <span id="timer">(10:00)</span>
                                            </button>
                                            <a href="?clear_otp=true" class="btn btn-link btn-user btn-block">
                                                <i class="fas fa-arrow-left"></i> Back to Login
                                            </a>
                                        </form>
                                        
                                        <?php if (isset($otp_error)): ?>
                                            <div class="alert alert-danger mt-3" role="alert">
                                                <?php echo $otp_error; ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (isset($otp_success)): ?>
                                            <div class="alert alert-success mt-3" role="alert">
                                                <?php echo $otp_success; ?>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <!-- Login Form -->
                                        <form class="user" method="POST">
                                            <div class="form-group">
                                                <input type="email" class="form-control form-control-user"
                                                    id="exampleInputEmail" name="email" aria-describedby="emailHelp"
                                                    placeholder="Enter Email Address..." required>
                                            </div>
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <input type="password" class="form-control form-control-user" 
                                                        id="exampleInputPassword" name="password" placeholder="Password" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                                            <i class="fas fa-eye"></i>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <div class="custom-control custom-checkbox small">
                                                    <input type="checkbox" class="custom-control-input" id="customCheck">
                                                    <label class="custom-control-label" for="customCheck">Remember
                                                        Me</label>
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-primary btn-user btn-block">
                                                Login
                                            </button>
                                            <hr>
                                            <a href="index.php" class="btn btn-google btn-user btn-block">
                                                <i class="fab fa-google fa-fw"></i> Login with Google
                                            </a>
                                            <a href="index.php" class="btn btn-facebook btn-user btn-block">
                                                <i class="fab fa-facebook-f fa-fw"></i> Login with Facebook
                                            </a>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <hr>
                                    <?php if (!$otp_verification): ?>
                                        <div class="text-center">
                                            <a class="small" href="forgot-password.php">Forgot Password?</a>
                                        </div>
                                        <div class="text-center">
                                            <a class="small" href="register.php">Create an Account!</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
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
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('exampleInputPassword');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // OTP input validation
        document.getElementById('otp')?.addEventListener('input', function() {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        // According to user preferences, don't autofocus on OTP input
        // This ensures users manually select which field to begin typing in
        
        // Add animation feedback for buttons
        document.getElementById('verifyBtn')?.addEventListener('click', function(e) {
            // Add animation class for visual feedback
            this.classList.add('btn-animating');
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
            
            // Revert after a short delay if form is not submitted
            setTimeout(() => {
                if (this.innerHTML.includes('Verifying...')) {
                    this.innerHTML = '<i class="fas fa-check-circle"></i> Verify OTP';
                    this.classList.remove('btn-animating');
                }
            }, 2000);
        });
        
        // Add visual feedback for form validation
        document.getElementById('otpForm')?.addEventListener('submit', function() {
            const otpInput = document.getElementById('otp');
            if (otpInput.value.length !== 6) {
                otpInput.classList.add('is-invalid');
                return false;
            } else {
                otpInput.classList.add('is-valid');
            }
        });
        
        // Add input validation feedback
        document.getElementById('otp')?.addEventListener('input', function() {
            if (this.value.length === 6) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.remove('is-valid');
                if (this.value.length > 0) {
                    this.classList.add('is-invalid');
                }
            }
        });
        
        // Clear validation classes when user starts typing again
        document.getElementById('otp')?.addEventListener('focus', function() {
            this.classList.remove('is-valid', 'is-invalid');
        });
        
        // Timer functionality for resend button
        <?php if ($otp_verification && isset($_SESSION['otp_sent_time'])): ?>
        let timeLeft = 600; // 10 minutes in seconds
        const startTime = <?php echo $_SESSION['otp_sent_time']; ?>;
        const currentTime = Math.floor(Date.now() / 1000);
        const elapsed = currentTime - startTime;
        timeLeft = Math.max(0, 600 - elapsed);
        
        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            const formattedTime = minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
            
            document.getElementById('timer').textContent = '(' + formattedTime + ')';
            
            if (timeLeft <= 0) {
                document.getElementById('resendBtn').disabled = false;
                document.getElementById('resendBtn').innerHTML = '<i class="fas fa-redo"></i> Resend OTP';
                clearInterval(timerInterval);
            } else {
                timeLeft--;
            }
        }
        
        // Initially disable the resend button if time hasn't expired
        if (timeLeft > 0) {
            document.getElementById('resendBtn').disabled = true;
            document.getElementById('resendBtn').innerHTML = '<i class="fas fa-clock"></i> Resend OTP (' + 
                Math.floor(timeLeft / 60) + ':' + (timeLeft % 60 < 10 ? '0' : '') + (timeLeft % 60) + ')';
        }
        
        // Update timer every second
        const timerInterval = setInterval(updateTimer, 1000);
        updateTimer(); // Initial call to show correct time immediately
        <?php endif; ?>
    </script>

    <style>
        /* Animation for buttons */
        .btn-animating {
            opacity: 0.8;
            pointer-events: none;
        }
        
        /* Validation styles */
        .form-control.is-valid {
            border-color: #28a745;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
        }
        
        .form-control.is-invalid {
            border-color: #dc3545;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        }
        
        /* Disabled button style */
        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>

</body>

</html>
<?php
require_once 'config/database.php';
require_once __DIR__ . '/includes/utils.php';

// Check if token is provided in URL
$token = isset($_GET['token']) ? sanitizeInput($_GET['token']) : '';

if (empty($token)) {
    $error = "Invalid or missing token.";
} else {
    try {
        $pdo = getConnection();
        
        // First, check if token exists in the users table
        $stmt = $pdo->prepare("SELECT id, reset_token, reset_token_expires_at FROM users WHERE reset_token = ?");
        $stmt->execute([$token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        $userTable = 'users';
        
        // If not found in users table, check the admins table
        if (!$user) {
            $stmt = $pdo->prepare("SELECT id, reset_token, reset_token_expires_at FROM admins WHERE reset_token = ?");
            $stmt->execute([$token]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $userTable = 'admins';
        }
        
        if ($user && strtotime($user['reset_token_expires_at']) > time()) {
            // Token is valid and not expired
            $tokenValid = true;
        } else {
            $error = "Invalid or expired token. Please request a new password reset.";
            $tokenValid = false;
        }
    } catch(PDOException $e) {
        $error = "An error occurred: " . $e->getMessage();
        $tokenValid = false;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($tokenValid) && $tokenValid) {
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    
    if (empty($password) || empty($confirmPassword)) {
        $error = "All fields are required";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match";
    } elseif (!validatePassword($password)) {
        $error = "Password must be at least 12 characters long and contain uppercase, lowercase, numbers, and symbols";
    } else {
        try {
            $pdo = getConnection();
            
            // Check if token still exists and is valid in the appropriate table
            if ($userTable === 'admins') {
                $stmt = $pdo->prepare("SELECT id FROM admins WHERE reset_token = ? AND reset_token_expires_at > NOW()");
                $stmt->execute([$token]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE reset_token = ? AND reset_token_expires_at > NOW()");
                $stmt->execute([$token]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            if ($user) {
                // Hash the new password
                $hashedPassword = hashPassword($password);
                
                // Update password in the appropriate table
                if ($userTable === 'admins') {
                    $stmt = $pdo->prepare("UPDATE admins SET password = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?");
                    $result = $stmt->execute([$hashedPassword, $user['id']]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?");
                    $result = $stmt->execute([$hashedPassword, $user['id']]);
                }
                
                if ($result) {
                    $success = "Password has been reset successfully. You can now log in with your new password.";
                    // Clear the token after successful reset
                    $tokenValid = false;
                } else {
                    $error = "Failed to reset password. Please try again.";
                }
            } else {
                $error = "Invalid or expired token. Please request a new password reset.";
            }
        } catch(PDOException $e) {
            $error = "An error occurred: " . $e->getMessage();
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

    <title>Reset Password</title>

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
                                        <h1 class="h4 text-gray-900 mb-2">Reset Your Password</h1>
                                        <p class="mb-4">Enter your new password below.</p>
                                    </div>
                                    
                                    <?php if (isset($error)): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?php echo $error; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (isset($success)): ?>
                                        <div class="alert alert-success" role="alert">
                                            <?php echo $success; ?>
                                        </div>
                                        <script>
                                            // Redirect to login after successful password reset
                                            setTimeout(function() {
                                                window.location.href = 'index.php';
                                            }, 3000); // 3 second delay before redirect
                                        </script>
                                    <?php elseif (isset($tokenValid) && $tokenValid): ?>
                                    
                                    <form class="user" method="POST">
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                id="exampleInputPassword" name="password" placeholder="New Password" required>
                                        </div>
                                        <div class="form-group">
                                            <input type="password" class="form-control form-control-user"
                                                id="exampleRepeatPassword" name="confirmPassword" placeholder="Repeat New Password" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Reset Password
                                        </button>
                                    </form>
                                    
                                    <?php elseif (!isset($success)): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <?php echo $error; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <hr>
                                    <div class="text-center">
                                        <a class="small" href="register.php">Create an Account!</a>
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

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>
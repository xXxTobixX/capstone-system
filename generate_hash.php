<?php
// Temporary script to generate a properly hashed password for admin accounts
// Delete this file after use for security purposes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($password)) {
        $error = "Password is required";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $success = "Password hash generated successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Password Hash</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Generate Admin Password Hash</h1>
                                <p class="mb-4">Use this tool to generate a properly hashed password for your admin account</p>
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
                                
                                <?php if (isset($hashedPassword)): ?>
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h6 class="m-0 font-weight-bold text-primary">Generated Hash</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="hashOutput">Copy this hash and update your database:</label>
                                            <textarea class="form-control" id="hashOutput" rows="3" readonly><?php echo $hashedPassword; ?></textarea>
                                            <small class="form-text text-muted">
                                                Use this SQL command to update your admin account:<br>
                                                <code>UPDATE admins SET password = '<?php echo $hashedPassword; ?>' WHERE email = 'your_admin_email@example.com';</code>
                                            </small>
                                        </div>
                                        <button class="btn btn-primary" onclick="copyToClipboard()">Copy Hash to Clipboard</button>
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <form method="POST">
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user" 
                                           name="password" placeholder="Enter new password" required>
                                    <small class="form-text text-muted">
                                        Password must be at least 12 characters with uppercase, lowercase, number, and symbol
                                    </small>
                                </div>
                                <div class="form-group">
                                    <input type="password" class="form-control form-control-user" 
                                           name="confirm_password" placeholder="Confirm password" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Generate Hash
                                </button>
                            </form>
                            
                            <hr>
                            <div class="text-center">
                                <a class="small" href="index.php">Back to Login</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function copyToClipboard() {
            const copyText = document.getElementById("hashOutput");
            copyText.select();
            copyText.setSelectionRange(0, 99999); // For mobile devices
            document.execCommand("copy");
            
            // Show feedback
            const originalText = document.querySelector('.btn-primary').textContent;
            document.querySelector('.btn-primary').textContent = 'Copied!';
            setTimeout(() => {
                document.querySelector('.btn-primary').textContent = originalText;
            }, 2000);
        }
    </script>
</body>
</html>
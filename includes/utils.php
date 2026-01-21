<?php
require_once __DIR__ . '/../config/email.php';

// Utility functions
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function validatePassword($password) {
    // Check if password is at least 12 characters
    if (strlen($password) < 12) {
        return false;
    }
    
    // Check for uppercase letter
    if (!preg_match('/[A-Z]/', $password)) {
        return false;
    }
    
    // Check for lowercase letter
    if (!preg_match('/[a-z]/', $password)) {
        return false;
    }
    
    // Check for number
    if (!preg_match('/[0-9]/', $password)) {
        return false;
    }
    
    // Check for symbol
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        return false;
    }
    
    return true;
}

// Function to generate OTP code
function generateOTP() {
    return rand(100000, 999999); // 6-digit OTP
}

// Function to send OTP via email
function sendOTP($email, $otp) {
    require_once 'vendor/autoload.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;
    
    $mail->setFrom(FROM_EMAIL, FROM_NAME);
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Your OTP Code for Login';
    $mail->Body = "
        <html>
        <body>
            <h2>Your OTP Code</h2>
            <p>Your OTP code for login is: <strong>$otp</strong></p>
            <p>This code will expire in 10 minutes.</p>
            <p>If you didn't request this, please ignore this email.</p>
        </body>
        </html>
    ";
    
    try {
        return $mail->send();
    } catch (Exception $e) {
        error_log("OTP Email Error: " . $e->getMessage());
        return false;
    }
}

// Function to send password reset email
function sendPasswordResetEmail($email, $token) {
    require_once 'vendor/autoload.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;
    
    $mail->setFrom(FROM_EMAIL, FROM_NAME);
    $mail->addAddress($email);
    $mail->isHTML(true);
    $mail->Subject = 'Password Reset Request';
    $mail->Body = "
        <html>
        <body>
            <h2>Password Reset Request</h2>
            <p>You have requested to reset your password.</p>
            <p>Click the link below to reset your password:</p>
            <p><a href='http://localhost/capstone-system/reset-password.php?token=" . $token . "' style='background-color: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Reset Password</a></p>
            <p>This link will expire in 1 hour.</p>
            <p>If you didn't request this, please ignore this email.</p>
        </body>
        </html>
    ";
    
    try {
        return $mail->send();
    } catch (Exception $e) {
        error_log("Password Reset Email Error: " . $e->getMessage());
        return false;
    }
}

// Function to check if current page matches the given page
function isActivePage($pageName) {
    $currentFile = basename($_SERVER['PHP_SELF']);
    return $currentFile === $pageName ? 'active' : '';
}

// Function to count pending vendor applications
function getPendingVendorCount() {
    require_once __DIR__ . '/../config/database.php';
    $pdo = getConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM vendor_applications WHERE status = 'pending'");
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting pending vendor applications: " . $e->getMessage());
        return 0;
    }
}

// Function to generate SKU for products
function generateSKU($vendorId, $productName) {
    // Get the current timestamp in YYMMDD format (shorter)
    $now = new DateTime();
    $timestamp = $now->format('ymd');

    // Generate a shorter random string (4 chars instead of 6)
    $randomStr = bin2hex(random_bytes(2)); // 4 hex chars
    $randomStr = strtoupper($randomStr);

    // Get product name component (first 3 letters/numbers, uppercase)
    $nameComponent = preg_replace('/[^A-Za-z0-9]/', '', $productName);
    $nameComponent = strtoupper(substr($nameComponent, 0, 3));
    if (empty($nameComponent)) {
        $nameComponent = 'PRO'; // Default if no alphanumeric chars in name
    }

    // Get vendor component (last 3 digits of vendor ID)
    $vendorComponent = str_pad($vendorId % 1000, 3, '0', STR_PAD_LEFT);

    // Combine components: {name}-{YYMMDD}-{random}-{vendor}
    return $nameComponent . '-' . $timestamp . '-' . $randomStr . '-' . $vendorComponent;
}

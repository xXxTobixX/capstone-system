<?php
session_start();

// Database connection
require_once '../config/database.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Collect form data
    $vendor_name = $_POST['vendor_name'];
    $business_type = $_POST['business_type'];
    $business_store_name = $_POST['business_store_name'];
    $email_address = $_POST['email_address'];
    $mobile_country_code = $_POST['mobile_country_code'];
    $mobile_no = $_POST['mobile_no'];
    $alt_contact_number = isset($_POST['alt_contact_number']) ? $_POST['alt_contact_number'] : '';
    $alt_country_code = isset($_POST['alt_country_code']) ? $_POST['alt_country_code'] : '+63'; // Default to PH if not provided
    $house_street = $_POST['house_street'];
    $barangay = $_POST['barangay'];
    $municipality_city = $_POST['municipality_city'];
    $province = $_POST['province'];
    $zip_code = $_POST['zip_code'];
    $same_as_production = isset($_POST['same_as_production']) ? 1 : 0;
    $production_address = isset($_POST['production_address']) ? $_POST['production_address'] : '';
    $primary_id_type = $_POST['primary_id_type'];
    $registration_document = $_POST['registration_document'];
    $barangay_clearance = isset($_FILES['barangay_clearance']) ? $_FILES['barangay_clearance'] : null;
    $mayors_permit = isset($_FILES['mayors_permit']) ? $_FILES['mayors_permit'] : null;
    $bir_certificate = isset($_FILES['bir_certificate']) ? $_FILES['bir_certificate'] : null;
    // TIN number field removed - no corresponding form field exists
    $primary_product_category = $_POST['primary_product_category'];
    $raw_materials_source = $_POST['raw_materials_source'];
    $product_description = $_POST['product_description'];
    $monthly_production_volume = $_POST['monthly_production_volume'];
    $certifications = isset($_POST['certifications']) ? implode(',', $_POST['certifications']) : '';
    $certificate_upload = isset($_FILES['certificate_upload']) ? $_FILES['certificate_upload'] : null;
    $bank_options = isset($_POST['bank_options']) ? implode(',', $_POST['bank_options']) : '';
    $other_bank_name = isset($_POST['other_bank_name']) ? $_POST['other_bank_name'] : '';
    $account_name = $_POST['account_name'];
    $account_number = $_POST['account_number'];
    $agreements = isset($_POST['agreements']) ? implode(',', $_POST['agreements']) : '';
    $digital_signature = $_POST['digital_signature'];
    $date_submitted = $_POST['date_submitted'];
    $signature_data = $_POST['signature_data']; // Base64 encoded signature image
    $face_verification_image_data = $_POST['face_verification_image_data'] ?? null; // Base64 encoded face verification image
    
    // Handle signature image
    $signature_filename = '';
    if (!empty($signature_data)) {
        // Remove data:image/png;base64, part
        $signature_parts = explode(',', $signature_data);
        if (count($signature_parts) > 1) {
            $signature_image = base64_decode($signature_parts[1]);
            
            // Create directory if it doesn't exist
            $upload_dir = '../uploads/signatures/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $signature_filename = 'signature_' . time() . '_' . uniqid() . '.png';
            $signature_path = $upload_dir . $signature_filename;
            
            // Save the image
            file_put_contents($signature_path, $signature_image);
        }
    }
    
    // Handle face verification image
    $face_verification_filename = '';
    if (!empty($face_verification_image_data)) {
        // Remove data:image/png;base64, part
        $face_parts = explode(',', $face_verification_image_data);
        if (count($face_parts) > 1) {
            $face_image = base64_decode($face_parts[1]);
            
            // Create directory if it doesn't exist
            $upload_dir = '../uploads/face-verifications/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $face_verification_filename = 'face_verification_' . time() . '_' . uniqid() . '.png';
            $face_verification_path = $upload_dir . $face_verification_filename;
            
            // Save the image
            file_put_contents($face_verification_path, $face_image);
        }
    }
    
    // Handle file uploads
    // Determine if we're using single or dual upload based on ID type
    if ($primary_id_type) {
        // IDs that require front/back uploads
        $dual_upload_ids = ['national_id', 'ephilid', 'drivers_license', 'umid', 'pwd', 'postal_id', 'nbi', 'police_clearance'];
        
        if (in_array($primary_id_type, $dual_upload_ids)) {
            // For dual upload IDs, use front and back files
            $primary_id_front = handleFileUpload($_FILES['primary_id_front'], 'ids/');
            $primary_id_back = handleFileUpload($_FILES['primary_id_back'], 'ids/');
        } else {
            // For single upload IDs, use the single file and duplicate for both fields
            $primary_id_single = handleFileUpload($_FILES['primary_id_single'], 'ids/');
            $primary_id_front = $primary_id_single;
            $primary_id_back = $primary_id_single; // For single upload IDs, use same file for both fields in DB
        }
    } else {
        $primary_id_front = '';
        $primary_id_back = '';
    }
    
    $registration_document_file = handleFileUpload($_FILES['registration_document'], 'registrations/');
    
    // Handle business logo upload
    $business_logo_file = '';
    if (isset($_FILES['business_logo']) && $_FILES['business_logo']['error'] == 0) {
        $business_logo_file = handleFileUpload($_FILES['business_logo'], 'logos/');
    }
    
    // Handle optional file uploads
    $barangay_clearance_file = '';
    if ($barangay_clearance && $barangay_clearance['error'] == 0) {
        $barangay_clearance_file = handleFileUpload($barangay_clearance, 'permits/');
    }
    
    $mayors_permit_file = '';
    if ($mayors_permit && $mayors_permit['error'] == 0) {
        $mayors_permit_file = handleFileUpload($mayors_permit, 'permits/');
    }
    
    $bir_certificate_file = '';
    if ($bir_certificate && $bir_certificate['error'] == 0) {
        $bir_certificate_file = handleFileUpload($bir_certificate, 'tax/');
    }
    
    $certificate_upload_file = '';
    if (isset($_FILES['certificate_upload']) && $_FILES['certificate_upload']['error'] == 0) {
        $certificate_upload_file = handleFileUpload($_FILES['certificate_upload'], 'certificates/');
    }
    
    // Prepare connection
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if face_verification_image column exists, if not create it
    try {
        $checkColStmt = $pdo->prepare("SHOW COLUMNS FROM vendor_applications LIKE 'face_verification_image'");
        $checkColStmt->execute();
        $columnExists = $checkColStmt->rowCount() > 0;
        
        if (!$columnExists) {
            $addColumnStmt = $pdo->prepare("ALTER TABLE vendor_applications ADD COLUMN face_verification_image VARCHAR(255) NULL");
            $addColumnStmt->execute();
        }
    } catch (PDOException $e) {
        // Log the error but continue processing
        error_log("Error checking/adding face_verification_image column: " . $e->getMessage());
    }
    
    // Get vendor ID from session
    $vendor_id = $_SESSION['user_id'] ?? null;
    
    // Insert vendor application into database
    $stmt = $pdo->prepare("INSERT INTO vendor_applications (
        vendor_id, vendor_name, business_type, business_logo, business_store_name, email_address, 
        mobile_country_code, mobile_no, alt_contact_number, alt_country_code, house_street, 
        barangay, municipality_city, province, zip_code, 
        same_as_production, production_address, primary_id_type, 
        primary_id_front, primary_id_back, registration_document, 
        registration_document_file, barangay_clearance, mayors_permit, 
        bir_certificate, primary_product_category, 
        raw_materials_source, product_description, monthly_production_volume, 
        certifications, certificate_upload, bank_options, other_bank_name, 
        account_name, account_number, agreements, digital_signature, 
        signature_image, face_verification_image, date_submitted, status
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt) {
        $stmt->bindParam(1, $vendor_id);
        $stmt->bindParam(2, $vendor_name);
        $stmt->bindParam(3, $business_type);
        $stmt->bindParam(4, $business_logo_file);
        $stmt->bindParam(5, $business_store_name);
        $stmt->bindParam(6, $email_address);
        $stmt->bindParam(7, $mobile_country_code);
        $stmt->bindParam(8, $mobile_no);
        $stmt->bindParam(9, $alt_contact_number);
        $stmt->bindParam(10, $alt_country_code);
        $stmt->bindParam(11, $house_street);
        $stmt->bindParam(12, $barangay);
        $stmt->bindParam(13, $municipality_city);
        $stmt->bindParam(14, $province);
        $stmt->bindParam(15, $zip_code);
        $stmt->bindParam(16, $same_as_production);
        $stmt->bindParam(17, $production_address);
        $stmt->bindParam(18, $primary_id_type);
        $stmt->bindParam(19, $primary_id_front);
        $stmt->bindParam(20, $primary_id_back);
        $stmt->bindParam(21, $registration_document);
        $stmt->bindParam(22, $registration_document_file);
        $stmt->bindParam(23, $barangay_clearance_file);
        $stmt->bindParam(24, $mayors_permit_file);
        $stmt->bindParam(25, $bir_certificate_file);
        $stmt->bindParam(26, $primary_product_category);
        $stmt->bindParam(27, $raw_materials_source);
        $stmt->bindParam(28, $product_description);
        $stmt->bindParam(29, $monthly_production_volume);
        $stmt->bindParam(30, $certifications);
        $stmt->bindParam(31, $certificate_upload_file);
        $stmt->bindParam(32, $bank_options);
        $stmt->bindParam(33, $other_bank_name);
        $stmt->bindParam(34, $account_name);
        $stmt->bindParam(35, $account_number);
        $stmt->bindParam(36, $agreements);
        $stmt->bindParam(37, $digital_signature);
        $stmt->bindParam(38, $signature_filename);
        $stmt->bindParam(39, $face_verification_filename);
        $stmt->bindParam(40, $date_submitted);
        $stmt->bindValue(41, 'pending');  // Status is always pending initially
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = 'Your application has been submitted successfully! Please wait for the admin approval.';
            header('Location: ../vendors/dashboard.php');
            exit();
        } else {
            $_SESSION['error_message'] = 'Error submitting application: Unable to execute statement';
            header('Location: ../vendors/vendor-application-form.php');
            exit();
        }
    } else {
        $_SESSION['error_message'] = 'Database error: Could not prepare statement';
        header('Location: ../vendors/vendor-application-form.php');
        exit();
    }
} else {
    // If not POST request, redirect back to form
    header('Location: ../vendors/vendor-application-form.php');
    exit();
}

/**
 * Handle file upload and return filename
 */
function handleFileUpload($file, $subdir) {
    if ($file && $file['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
        $file_type = $file['type'];
        $max_size = 5 * 1024 * 1024; // 5MB in bytes
        
        if (in_array($file_type, $allowed_types) && $file['size'] <= $max_size) {
            $upload_dir = '../uploads/' . $subdir;
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $timestamp = time();
            $unique_id = uniqid();
            $filename = $timestamp . '_' . $unique_id . '.' . $file_extension;
            $target_path = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $target_path)) {
                return $target_path;
            }
        }
    }
    return '';
}
?>
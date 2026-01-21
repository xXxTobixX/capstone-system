<?php 
include 'vendors-header.php'; 

// Get vendor information from session
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}
$vendor_id = $_SESSION['user_id'] ?? $_SESSION['vendor_id'] ?? null;

// Ensure user session data is populated
if ($vendor_id && (!isset($_SESSION['user_first_name']) || !isset($_SESSION['user_last_name']))) {
    require_once '../config/database.php';
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn->connect_error) {
        $stmt = $conn->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $vendor_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                $_SESSION['user_first_name'] = $row['first_name'];
                $_SESSION['user_last_name'] = $row['last_name'];
                $_SESSION['user_email'] = $row['email'];
            }
            $stmt->close();
        }
        $conn->close();
    }
}

// Connect to database and fetch vendor status
require_once '../config/database.php';
require_once '../includes/utils.php';

$application_status = 'unknown';

if($vendor_id) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if($conn->connect_error) {
        $conn = null;
    } else {
        // Get the latest application status for this vendor
        $stmt = $conn->prepare("SELECT status FROM vendor_applications WHERE vendor_id = ? ORDER BY created_at DESC LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("i", $vendor_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($row = $result->fetch_assoc()) {
                $application_status = strtolower($row['status']);
                
                // If application is rejected, clear any saved draft to force new application
                if ($application_status === 'rejected') {
                    echo '<script>localStorage.removeItem("vendor_application_draft");</script>';
                }
            }
            $stmt->close();
        }
        $conn->close();
    }
}
?>

        <?php include 'vendors-sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include 'vendors-topbar.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Application Form -->
                    <div class="row justify-content-center">
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Vendor Application Form</h6>
                                </div>
                                <div class="card-body">
                                    <?php if ($application_status === 'approved'): ?>
                                    <div class="alert alert-success">
                                        <h4 class="alert-heading"><i class="fas fa-check-circle"></i> Application Approved!</h4>
                                        <p><strong>Your vendor application has been approved.</strong></nIf you need to make changes to your application details, please contact the admin to request an update.</p>
                                        <hr>
                                        <p class="mb-0"><i class="fas fa-info-circle"></i> To request changes, please reach out to the administration team who will assist you with the update process.</p>
                                    </div>
                                    <style>
                                        /* Disable form when application is approved */
                                        .application-approved .form-content .form-control,
                                        .application-approved .form-content .form-select,
                                        .application-approved .form-content .btn {
                                            pointer-events: none;
                                            opacity: 0.6;
                                        }
                                        .application-approved .form-content {
                                            pointer-events: none;
                                        }
                                    </style>
                                    <script>
                                        // Add class to body to disable form inputs when approved
                                        document.addEventListener('DOMContentLoaded', function() {
                                            document.body.classList.add('application-approved');
                                        });
                                    </script>
                                    <?php else: ?>
                                    <?php if ($application_status === 'pending'): ?>
                                    <div class="alert alert-warning">
                                        <h4 class="alert-heading">Application Pending!</h4>
                                        <p>Your vendor application is currently under review. Please wait for admin approval.</p>
                                    </div>
                                    <?php endif; ?>
                                    <form id="vendorApplicationForm" method="POST" action="../includes/submit_vendor_application.php" enctype="multipart/form-data">
                                    
                                    <!-- Step Progress Bar -->
                                    <div class="step-progress mb-4">
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar" id="progressBar" role="progressbar" style="width: 20%;" aria-valuenow="1" aria-valuemin="1" aria-valuemax="5"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-2">
                                            <div class="step-item active" data-step="1">
                                                <div class="step-number">1</div>
                                                <div class="step-label">Basic Info</div>
                                            </div>
                                            <div class="step-item" data-step="2">
                                                <div class="step-number">2</div>
                                                <div class="step-label">Contact & Address</div>
                                            </div>
                                            <div class="step-item" data-step="3">
                                                <div class="step-number">3</div>
                                                <div class="step-label">Banking Info</div>
                                            </div>
                                            <div class="step-item" data-step="4">
                                                <div class="step-number">4</div>
                                                <div class="step-label">Documents</div>
                                            </div>
                                            <div class="step-item" data-step="5">
                                                <div class="step-number">5</div>
                                                <div class="step-label">Agreement</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Form Steps -->
                                    <div class="form-steps">
                                        <!-- Step 1: Basic Info -->
                                        <div class="form-step active" id="step1">
                                            <h4 class="mb-4 text-primary"><i class="fas fa-info-circle mr-2"></i>Basic Information</h4>
                                        <style>
                                            /* Improve form visibility */
                                            .form-control, .form-control::placeholder {
                                                color: #5a5c69 !important;
                                            }
                                            .form-control:focus {
                                                color: #5a5c69;
                                                border-color: #4e73df;
                                            }
                                            label {
                                                color: #5a5c69;
                                                font-weight: 600;
                                            }
                                            h4 {
                                                color: #5a5c69;
                                            }
                                            .input-group-text {
                                                color: #5a5c69;
                                                background-color: #f8f9fc;
                                            }
                                            /* Ensure country code dropdowns match input height */
                                            .input-group > select.form-control {
                                                height: calc(1.5em + 0.75rem + 2px);
                                                padding: 0.375rem 0.75rem;
                                                font-size: 1rem;
                                                border-top-right-radius: 0;
                                                border-bottom-right-radius: 0;
                                            }
                                            
                                            /* Professional Business Logo Upload Styling */
                                            .logo-upload-container {
                                                padding: 2rem;
                                                border-radius: 12px;
                                                background: linear-gradient(135deg, #f8f9fc 0%, #eef2f9 100%);
                                                box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
                                            }
                                            
                                            .logo-placeholder {
                                                cursor: pointer;
                                                transition: all 0.3s ease;
                                            }
                                            
                                            .logo-placeholder:hover {
                                                border-color: #4e73df;
                                                background-color: #eef2f9;
                                                transform: scale(1.02);
                                            }
                                            
                                            .logo-placeholder:hover .text-muted {
                                                color: #4e73df !important;
                                            }
                                            
                                            .logo-overlay {
                                                transition: all 0.3s ease;
                                            }
                                            
                                            .logo-upload-controls .btn {
                                                border-radius: 50px;
                                                font-weight: 600;
                                                padding: 0.75rem 1.5rem;
                                                transition: all 0.3s ease;
                                                box-shadow: 0 0.125rem 0.25rem 0 rgba(58, 59, 69, 0.2);
                                            }
                                            
                                            .logo-upload-controls .btn:hover {
                                                transform: translateY(-2px);
                                                box-shadow: 0 0.25rem 0.5rem 0 rgba(58, 59, 69, 0.3);
                                            }
                                            
                                            .logo-upload-controls .btn-outline-primary:hover {
                                                background-color: #4e73df;
                                                border-color: #4e73df;
                                            }
                                            
                                            .logo-upload-controls .btn-outline-secondary:hover {
                                                background-color: #858796;
                                                border-color: #858796;
                                            }
                                            
                                            .logo-file-info {
                                                min-height: 40px;
                                                display: flex;
                                                flex-direction: column;
                                                justify-content: center;
                                            }
                                            
                                            /* Animation for logo preview */
                                            @keyframes fadeInScale {
                                                from {
                                                    opacity: 0;
                                                    transform: scale(0.8);
                                                }
                                                to {
                                                    opacity: 1;
                                                    transform: scale(1);
                                                }
                                            }
                                            
                                            #logoPreview {
                                                animation: fadeInScale 0.3s ease-out;
                                            }
                                            
                                            /* Responsive adjustments */
                                            @media (max-width: 768px) {
                                                .logo-placeholder {
                                                    width: 140px !important;
                                                    height: 140px !important;
                                                }
                                                
                                                .logo-upload-container {
                                                    padding: 1.5rem;
                                                }
                                            }
                                            
                                            /* Face Verification Modal Styles */
                                            .camera-container {
                                                position: relative;
                                                margin: 20px auto;
                                                max-width: 500px;
                                            }
                                            
                                            .verification-steps ol {
                                                text-align: left;
                                                padding-left: 20px;
                                            }
                                            
                                            .camera-frame {
                                                position: absolute;
                                                top: 50%;
                                                left: 50%;
                                                transform: translate(-50%, -50%);
                                                border: 2px solid rgba(255, 255, 255, 0.8);
                                                border-radius: 8px;
                                                width: 200px;
                                                height: 200px;
                                            }
                                            
                                            .fallback-verification {
                                                display: none;
                                                padding: 20px;
                                                text-align: center;
                                            }
                                            
                                            /* Hide face verification elements if mediaDevices API is not supported */
                                            .unsupported-browser .camera-container {
                                                display: none;
                                            }
                                            
                                            .unsupported-browser .fallback-verification {
                                                display: block;
                                            }
                                            
                                            /* Face Guide Overlay Styles */
                                            .camera-wrapper {
                                                display: inline-block;
                                                position: relative;
                                            }
                                            
                                            .face-guide-overlay {
                                                position: absolute;
                                                top: 0;
                                                left: 0;
                                                width: 100%;
                                                height: 100%;
                                                pointer-events: none;
                                                border-radius: 8px;
                                                overflow: hidden;
                                            }
                                            
                                            /* Oval guide styles */
                                            .oval-guide {
                                                position: absolute;
                                                top: 50%;
                                                left: 50%;
                                                transform: translate(-50%, -50%);
                                                width: 180px;
                                                height: 220px;
                                                border: 3px solid rgba(255, 255, 255, 0.8);
                                                border-radius: 50%;
                                                animation: pulse 2s infinite;
                                                box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.5);
                                            }
                                            
                                            .face-guide-instructions {
                                                position: absolute;
                                                top: 20px;
                                                left: 0;
                                                right: 0;
                                                text-align: center;
                                                z-index: 10;
                                            }
                                            
                                            @keyframes pulse {
                                                0% {
                                                    border-color: rgba(255, 255, 255, 0.8);
                                                    box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.5);
                                                }
                                                50% {
                                                    border-color: rgba(255, 255, 255, 1);
                                                    box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.3);
                                                }
                                                100% {
                                                    border-color: rgba(255, 255, 255, 0.8);
                                                    box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.5);
                                                }
                                            }
                                            
                                            /* Adjust for smaller screens */
                                            @media (max-width: 576px) {
                                                .oval-guide {
                                                    width: 150px;
                                                    height: 180px;
                                                }
                                            }
                                            
                                            /* Eye Blink Detection Styles */
                                            .blink-indicator {
                                                position: absolute;
                                                top: 50%;
                                                left: 50%;
                                                transform: translate(-50%, -50%);
                                                text-align: center;
                                                z-index: 20;
                                            }
                                            
                                            .blink-animation {
                                                width: 60px;
                                                height: 30px;
                                                margin: 0 auto 10px;
                                                position: relative;
                                            }
                                            
                                            .blink-animation::before,
                                            .blink-animation::after {
                                                content: "";
                                                position: absolute;
                                                width: 20px;
                                                height: 20px;
                                                border: 3px solid rgba(255, 255, 255, 0.8);
                                                border-radius: 50%;
                                                top: 5px;
                                            }
                                            
                                            .blink-animation::before {
                                                left: 5px;
                                            }
                                            
                                            .blink-animation::after {
                                                right: 5px;
                                            }
                                            
                                            .blink-animation.blink-active::before,
                                            .blink-animation.blink-active::after {
                                                height: 3px;
                                                border-radius: 2px;
                                                top: 15px;
                                                animation: blinkEye 0.8s ease-in-out;
                                            }
                                            
                                            @keyframes blinkEye {
                                                0% { height: 20px; top: 5px; }
                                                50% { height: 3px; top: 15px; }
                                                100% { height: 20px; top: 5px; }
                                            }
                                            
                                            .blink-text {
                                                animation: pulseText 2s infinite;
                                            }
                                            
                                            @keyframes pulseText {
                                                0% { opacity: 0.7; }
                                                50% { opacity: 1; }
                                                100% { opacity: 0.7; }
                                            }

                                            /* Step Wizard Styles */
                                            .step-progress {
                                                margin-bottom: 2rem;
                                            }
                                            
                                            .step-item {
                                                text-align: center;
                                                flex: 1;
                                                position: relative;
                                            }
                                            
                                            .step-item:not(:last-child)::after {
                                                content: '';
                                                position: absolute;
                                                top: 15px;
                                                left: 50%;
                                                right: -50%;
                                                height: 2px;
                                                background-color: #e0e0e0;
                                                z-index: 1;
                                            }
                                            
                                            /* Completed step connector lines - GREEN */
                                            .step-item.completed:not(:last-child)::after,
                                            .step-item.completed-connector:not(:last-child)::after {
                                                background-color: #28a745 !important;
                                            }
                                            
                                            .step-number {
                                                width: 30px;
                                                height: 30px;
                                                border-radius: 50%;
                                                background-color: #e0e0e0;
                                                color: #6c757d;
                                                display: flex;
                                                align-items: center;
                                                justify-content: center;
                                                margin: 0 auto 8px;
                                                font-weight: bold;
                                                position: relative;
                                                z-index: 2;
                                                transition: all 0.3s ease;
                                            }
                                            
                                            .step-item.active .step-number {
                                                background-color: #4e73df;
                                                color: white;
                                            }
                                            
                                            /* Completed steps - GREEN */
                                            .step-item.completed .step-number {
                                                background-color: #28a745;
                                                color: white;
                                            }
                                            
                                            .step-item.partial-completed .step-number {
                                                background-color: #ffc107;
                                                color: #212529;
                                            }
                                            
                                            .step-label {
                                                font-size: 0.85rem;
                                                color: #6c757d;
                                                font-weight: 500;
                                                transition: all 0.3s ease;
                                            }
                                            
                                            .step-item.active .step-label {
                                                color: #4e73df;
                                                font-weight: 600;
                                            }
                                            
                                            /* Completed step labels - GREEN */
                                            .step-item.completed .step-label {
                                                color: #28a745;
                                                font-weight: 600;
                                            }
                                            
                                            .step-item.partial-completed .step-label {
                                                color: #ffc107;
                                            }
                                            
                                            .form-step {
                                                display: none;
                                            }
                                            
                                            .form-step.active {
                                                display: block;
                                                animation: fadeIn 0.3s ease-in;
                                            }
                                            
                                            @keyframes fadeIn {
                                                from { opacity: 0; transform: translateY(10px); }
                                                to { opacity: 1; transform: translateY(0); }
                                            }
                                            
                                            .form-navigation {
                                                padding-top: 2rem;
                                                border-top: 1px solid #e0e0e0;
                                                margin-top: 2rem;
                                            }

                                        </style>
                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <label for="vendorName">Vendor Full Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-user" id="vendorName" name="vendor_name" placeholder="Enter your full name" required>
                                                </div>
                                                <div class="col-md-6 mb-4">
                                                    <label for="businessType">Business Type <span class="text-danger">*</span></label>
                                                    <select class="form-control form-control-user" id="businessType" name="business_type" style="background-image: none; padding-right: 0.75rem;" required>
                                                        <option value="">Select Business Type</option>
                                                        <option value="sole_proprietor">Sole Proprietor/Individual</option>
                                                        <option value="cooperative">Cooperative</option>
                                                        <option value="partnership">Partnership</option>
                                                        <option value="corporation">Corporation</option>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6 mb-4">
                                                    <label for="businessStoreName">Business / Store Name <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control form-control-user" id="businessStoreName" name="business_store_name" placeholder="Enter business or store name" required>
                                                </div>
                                                <div class="col-md-6 mb-4">
                                                    <label for="dateEstablishment">Date of Establishment <span class="text-danger">*</span></label>
                                                    <input type="date" class="form-control form-control-user" id="dateEstablishment" name="date_establishment" required>
                                                </div>
                                            </div>
                                            
                                            <!-- Business Logo Section -->
                                            <div class="form-group mb-4">
                                                <label for="businessLogo">Business Logo <span class="text-danger">*</span></label>
                                                <div class="logo-upload-container text-center p-4 border rounded">
                                                    <div class="logo-preview-area mb-3">
                                                        <div class="logo-placeholder d-inline-block position-relative" style="width: 150px; height: 150px; border: 2px dashed #dee2e6; border-radius: 50%; background-color: #f8f9fc; display: flex; align-items: center; justify-content: center; transition: all 0.3s ease; cursor: pointer;" onclick="document.getElementById('businessLogo').click();">
                                                            <div class="logo-content">
                                                                <img id="logoPreview" src="" alt="Business Logo" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover; display: none;">
                                                                <div id="logoPlaceholderContent" class="text-center">
                                                                    <i class="fas fa-store fa-2x text-gray-400 mb-2"></i>
                                                                    <p class="text-muted mb-1">Upload Logo</p>
                                                                    <small class="text-muted">JPG, PNG (Max 2MB)</small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <input type="file" class="form-control" id="businessLogo" name="business_logo" accept="image/*" style="display: none;" required>
                                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('businessLogo').click();">
                                                        <i class="fas fa-cloud-upload-alt mr-2"></i>Browse Logo
                                                    </button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm ml-2" id="removeLogoBtn" style="display: none;" onclick="removeBusinessLogo();">
                                                        <i class="fas fa-trash-alt mr-2"></i>Remove
                                                    </button>
                                                    <p id="logoFileName" class="text-muted mt-2 mb-0" style="display: none;"></p>
                                                </div>
                                            </div>
                                            
                                            <div class="form-navigation text-right mt-4">
                                                <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                                                    Next <i class="fas fa-arrow-right ml-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Step 2: Contact & Address -->
                                        <div class="form-step" id="step2" style="display: none;">
                                            <h4 class="mb-4 text-primary"><i class="fas fa-address-book mr-2"></i>Contact & Address Information</h4>
                                            
                                            <!-- Contact Information -->
                                            <div class="contact-section mb-5">
                                                <h5 class="mb-3">Contact Information</h5>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="emailAddress">Email Address <span class="text-danger">*</span></label>
                                                        <input type="email" class="form-control form-control-user" id="emailAddress" name="email_address" placeholder="Enter email address" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="mobileNo">Mobile Number <span class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <div class="input-group-prepend">
                                                                <select class="form-control" name="mobile_country_code" id="mobileCountryCode" style="height: calc(1.5em + 0.75rem + 2px); border-top-right-radius: 0; border-bottom-right-radius: 0; width: auto; background-image: none; padding-right: 0.75rem;">
                                                                    <option value="+63">PH (+63)</option>
                                                                    <option value="+1">US (+1)</option>
                                                                    <option value="+44">UK (+44)</option>
                                                                    <option value="+61">AU (+61)</option>
                                                                    <option value="+81">JP (+81)</option>
                                                                    <option value="+86">CN (+86)</option>
                                                                    <option value="+91">IN (+91)</option>
                                                                </select>
                                                            </div>
                                                            <input type="tel" class="form-control form-control-user" id="mobileNo" name="mobile_no" placeholder="Enter mobile number" required>
                                                        </div>
                                                        <small id="mobileReminder" class="form-text text-muted" style="display: none;">Please enter 10 digits mobile number</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="altContactNumber">Telephone Number (Optional)</label>
                                                        <input type="tel" class="form-control form-control-user" id="altContactNumber" name="alt_contact_number" placeholder="Enter telephone number" pattern="[0-9\-\s+()]*">
                                                        <small id="altMobileReminder" class="form-text text-muted" style="display: none;">Please enter a valid telephone number</small>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="website">Website (Optional)</label>
                                                        <input type="url" class="form-control form-control-user" id="website" name="website" placeholder="https://www.example.com">
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="facebookPage">Facebook Page (Optional)</label>
                                                        <input type="text" class="form-control form-control-user" id="facebookPage" name="facebook_page" placeholder="Facebook page URL or name">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="preferredContact">Preferred Contact Method <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="preferredContact" name="preferred_contact" required>
                                                            <option value="">Select Contact Method</option>
                                                            <option value="email">Email</option>
                                                            <option value="sms">SMS</option>
                                                            <option value="phone">Phone Call</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <hr>
                                            
                                            <!-- Business Address -->
                                            <div class="address-section mt-4">
                                                <h5 class="mb-3">Business Address</h5>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="houseStreet">House / Building No. & Street <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control form-control-user" id="houseStreet" name="house_street" placeholder="House / Building No. & Street" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="zipCode">ZIP Code <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control form-control-user" id="zipCode" name="zip_code" placeholder="ZIP Code" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label for="province">Province <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="province" name="province" style="background-image: none; padding-right: 0.75rem;" required onchange="updateMunicipalityList()">
                                                            <option value="">Select Province</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label for="municipalityCity">Municipality City <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="municipalityCity" name="municipality_city" required style="background-image: none; padding-right: 0.75rem;" onchange="updateBarangayList()">
                                                            <option value="">Select Municipality/City</option>
                                                        </select>
                                                        <small class="form-text text-muted">Municipality/City list will update based on selected province</small>
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label for="barangay">Barangay <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="barangay" name="barangay" style="background-image: none; padding-right: 0.75rem;" required>
                                                            <option value="">Select Barangay</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-check mb-3">
                                                    <input type="checkbox" class="form-check-input" id="sameAsProduction" name="same_as_production" value="1">
                                                    <label class="form-check-label" for="sameAsProduction">Same as Production Address</label>
                                                </div>

                                                <div class="form-group" id="productionAddressGroup">
                                                    <label for="productionAddress">Different Production Address (please specify)</label>
                                                    <textarea class="form-control" id="productionAddress" name="production_address" rows="3" placeholder="Enter production address"></textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="form-navigation d-flex justify-content-between mt-4">
                                                <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                                                    <i class="fas fa-arrow-left mr-2"></i>Previous
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                                                    Next <i class="fas fa-arrow-right ml-2"></i>
                                                </button>
                                            </div>
                                        </div>

                                        
                                        <!-- Step 3: Banking Info -->
                                        <div class="form-step" id="step3" style="display: none;">
                                            <h4 class="mb-4 text-primary"><i class="fas fa-university mr-2"></i>Banking & Payout Information</h4>
                                            
                                            <!-- Bank Information -->
                                            <div class="bank-section mb-5">
                                                <h5 class="mb-3">Bank Information</h5>
                                                
                                                <!-- Payment Method Selection -->
                                                <div class="row mb-4">
                                                    <div class="col-md-12">
                                                        <label>Preferred Payment Method <span class="text-danger">*</span></label>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input payment-method" type="radio" name="payment_method" id="paymentBank" value="bank" required>
                                                            <label class="form-check-label" for="paymentBank">Bank Transfer</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input payment-method" type="radio" name="payment_method" id="paymentEwallet" value="ewallet" required>
                                                            <label class="form-check-label" for="paymentEwallet">E-Wallet</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Bank Fields (Initially Hidden) -->
                                                <div id="bankFields" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="bankName">Bank Name <span class="text-danger">*</span></label>
                                                            <select class="form-control form-control-user" id="bankName" name="bank_name" style="background-image: none; padding-right: 0.75rem;">
                                                                <option value="">Select Bank</option>
                                                                <option value="bdo">BDO</option>
                                                                <option value="bpi">BPI</option>
                                                                <option value="metrobank">Metrobank</option>
                                                                <option value="landbank">Landbank</option>
                                                                <option value="chinabank">China Bank</option>
                                                                <option value="unionbank">UnionBank</option>
                                                                <option value="eastwest">EastWest Bank</option>
                                                                <option value="rcbc">RCBC</option>
                                                                <option value="security_bank">Security Bank</option>
                                                                <option value="other">Other Bank</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="branchName">Branch Name/Location</label>
                                                            <input type="text" class="form-control form-control-user" id="branchName" name="branch_name" placeholder="Enter branch name/location">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="accountName">Account Name <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control form-control-user" id="accountName" name="account_name" placeholder="Enter account name" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="accountNumber">Account Number <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control form-control-user" id="accountNumber" name="account_number" placeholder="Enter account number" required>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Bank Verification Document (Only for Bank Transfer) -->
                                                    <div class="row">
                                                        <div class="col-md-12 mb-3">
                                                            <label for="bankStatement">Upload Bank Statement <span class="text-danger">*</span></label>
                                                            <div class="upload-container w-100">
                                                                <input type="file" class="form-control" id="bankStatement" name="bank_statement" accept="image/*,application/pdf" required style="display: none;">
                                                                <div class="upload-area w-100" id="bankStatementUploadArea" onclick="document.getElementById('bankStatement').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                    <i class="fas fa-cloud-upload-alt fa-2x text-gray-400 mb-2"></i>
                                                                    <p class="text-muted mb-1">Click to upload bank statement or passbook</p>
                                                                    <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                                </div>
                                                                <div class="preview-container w-100" id="bankStatementPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                    <div style="display: inline-block; position: relative;">
                                                                        <img id="bankStatementPreview" src="" alt="Bank Statement Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                    </div>
                                                                    <div id="bankStatementPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                        <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                        <p class="mb-0">PDF Document</p>
                                                                    </div>
                                                                    <p id="bankStatementFileName" class="mt-3 text-center"></p>
                                                                    <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('bankStatement', 'bankStatementPreview', 'bankStatementPdfPreview', 'bankStatementPreviewContainer', 'bankStatementFileName', 'bankStatementUploadArea'); return false;">Remove</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- E-Wallet Fields (Initially Hidden) -->
                                                <div id="ewalletFields" style="display: none;">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="ewalletProvider">E-Wallet Provider <span class="text-danger">*</span></label>
                                                            <select class="form-control form-control-user" id="ewalletProvider" name="ewallet_provider" style="background-image: none; padding-right: 0.75rem;" required>
                                                                <option value="">Select E-Wallet</option>
                                                                <option value="gcash">GCash</option>
                                                                <option value="maya">Maya</option>
                                                                <option value="paymaya">PayMaya</option>
                                                                <option value="coinsph">Coins.ph</option>
                                                                <option value="grabpay">GrabPay</option>
                                                                <option value="shopeepay">ShopeePay</option>
                                                                <option value="other_ewallet">Other E-Wallet</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label for="ewalletAccountName">E-Wallet Account Name <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control form-control-user" id="ewalletAccountName" name="ewallet_account_name" placeholder="Enter e-wallet account name" required>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label for="ewalletAccountNumber">E-Wallet Account Number/Mobile <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control form-control-user" id="ewalletAccountNumber" name="ewallet_account_number" placeholder="Enter mobile number or account ID" required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                            
                                            <div class="form-navigation d-flex justify-content-between mt-4">
                                                <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                                                    <i class="fas fa-arrow-left mr-2"></i>Previous
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                                                    Next <i class="fas fa-arrow-right ml-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Step 4: Documents -->
                                        <div class="form-step" id="step4" style="display: none;">
                                            <h4 class="mb-4 text-primary"><i class="fas fa-file-contract mr-2"></i>Required Documents</h4>
                                            
                                            <div class="documents-section">
                                                <!-- Primary ID Type Selection -->
                                                <div class="row mb-4">
                                                    <div class="col-md-12">
                                                        <label for="primaryIdType">Primary ID Type <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="primaryIdType" name="primary_id_type" style="background-image: none; padding-right: 0.75rem;" required>
                                                            <option value="">Select Primary ID Type</option>
                                                            <optgroup label="Government-Issued IDs">
                                                                <option value="national_id">PhilID (National ID)</option>
                                                                <option value="ephilid">EPhilID</option>
                                                                <option value="passport">Passport</option>
                                                                <option value="drivers_license">Driver's License</option>
                                                                <option value="umid">UMID</option>
                                                                <option value="sss">SSS ID</option>
                                                                <option value="philhealth">PhilHealth ID</option>
                                                                <option value="tin">TIN ID</option>
                                                                <option value="postal_id">Postal ID</option>
                                                                <option value="senior_citizen">Senior Citizen ID</option>
                                                                <option value="pwd">PWD ID</option>
                                                                <option value="ofw">OFW ID</option>
                                                            </optgroup>
                                                            <optgroup label="Clearances">
                                                                <option value="nbi">NBI Clearance</option>
                                                                <option value="police_clearance">Police Clearance</option>
                                                                <option value="barangay_clearance">Barangay Clearance</option>
                                                                <option value="cedula">Community Tax Certificate (Cedula)</option>
                                                            </optgroup>
                                                            <optgroup label="Student IDs">
                                                                <option value="student_id">School/University ID</option>
                                                                <option value="tesda_id">TESDA ID</option>
                                                            </optgroup>
                                                            <optgroup label="Professional IDs">
                                                                <option value="prc_license">PRC License</option>
                                                                <option value="bureau_of_fire_protection">BFP ID</option>
                                                                <option value="department_of_transportation">DOT ID</option>
                                                                <option value="philippine_coast_guard">PCG ID</option>
                                                                <option value="armed_forces">Armed Forces ID</option>
                                                            </optgroup>
                                                        </select>
                                                        <small class="form-text text-muted">Select your primary government-issued identification document</small>
                                                    </div>
                                                </div>
                                                
                                                <!-- ID Sample Preview Container -->
                                                <div class="row mb-4" id="idSampleContainer" style="display: none;">
                                                    <div class="col-md-12">
                                                        <div class="card border-left-info shadow h-100 py-2">
                                                            <div class="card-body">
                                                                <div class="row no-gutters align-items-center">
                                                                    <div class="col mr-2">
                                                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Sample ID Preview</div>
                                                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                                            <img id="idSampleImage" src="" alt="ID Sample" style="max-width: 300px; max-height: 200px; border-radius: 8px; display: none;">
                                                                            <p id="idSampleText" class="mt-2"></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Single ID Upload Container (Initially Hidden) -->
                                                <div class="row mb-4" id="singleUploadContainer" style="display: none;">
                                                    <div class="col-md-12">
                                                        <label for="primaryIdSingle">Upload ID <span class="text-danger">*</span></label>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="primaryIdSingle" name="primary_id_single" accept="image/*,application/pdf" style="display: none;">
                                                            <div class="upload-area w-100" id="singleUploadArea" onclick="document.getElementById('primaryIdSingle').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-id-card fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload your ID</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="singlePreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="singlePreview" src="" alt="ID Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="singlePdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="singleFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('primaryIdSingle', 'singlePreview', 'singlePdfPreview', 'singlePreviewContainer', 'singleFileName', 'singleUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Dual ID Upload Container (Initially Hidden) -->
                                                <div class="row" id="dualUploadContainer" style="display: none;">
                                                    <div class="col-md-6 mb-4">
                                                        <label for="primaryIdFront">Primary ID Front <span class="text-danger">*</span></label>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="primaryIdFront" name="primary_id_front" accept="image/*,application/pdf" style="display: none;">
                                                            <div class="upload-area w-100" id="frontUploadArea" onclick="document.getElementById('primaryIdFront').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-id-card fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload front of ID</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="frontPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="frontPreview" src="" alt="Front ID Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="frontPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="frontFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('primaryIdFront', 'frontPreview', 'frontPdfPreview', 'frontPreviewContainer', 'frontFileName', 'frontUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-4">
                                                        <label for="primaryIdBack">Primary ID Back <span class="text-danger">*</span></label>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="primaryIdBack" name="primary_id_back" accept="image/*,application/pdf" style="display: none;">
                                                            <div class="upload-area w-100" id="backUploadArea" onclick="document.getElementById('primaryIdBack').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-id-card fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload back of ID</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="backPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="backPreview" src="" alt="Back ID Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="backPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="backFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('primaryIdBack', 'backPreview', 'backPdfPreview', 'backPreviewContainer', 'backFileName', 'backUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <label for="registrationDocumentFile">Business Registration Document <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user mb-2" id="registrationDocument" name="registration_document" style="background-image: none; padding-right: 0.75rem;" required>
                                                            <option value="">Select Based on Business Type</option>
                                                            <option value="dti">DTI Certificate (Sole Proprietor)</option>
                                                            <option value="sec">SEC Registration (Corporation/Partnership)</option>
                                                            <option value="cda">CDA Certificate (Cooperative)</option>
                                                        </select>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="registrationDocumentFile" name="registration_document_file" accept="image/*,application/pdf" required style="display: none;">
                                                            <div class="upload-area w-100" id="registrationUploadArea" onclick="document.getElementById('registrationDocumentFile').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-file-contract fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload registration document</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="registrationPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="registrationPreview" src="" alt="Registration Document Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="registrationPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="registrationFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('registrationDocumentFile', 'registrationPreview', 'registrationPdfPreview', 'registrationPreviewContainer', 'registrationFileName', 'registrationUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-4">
                                                        <label for="barangayClearance">Barangay Clearance <span class="text-danger">*</span></label>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="barangayClearance" name="barangay_clearance" accept="image/*,application/pdf" required style="display: none;">
                                                            <div class="upload-area w-100" id="barangayUploadArea" onclick="document.getElementById('barangayClearance').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-building fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload Barangay Clearance</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="barangayPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="barangayPreview" src="" alt="Barangay Clearance Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="barangayPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="barangayFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('barangayClearance', 'barangayPreview', 'barangayPdfPreview', 'barangayPreviewContainer', 'barangayFileName', 'barangayUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-4">
                                                        <label for="mayorsPermit">Mayor's Permit <span class="text-danger">*</span></label>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="mayorsPermit" name="mayors_permit" accept="image/*,application/pdf" required style="display: none;">
                                                            <div class="upload-area w-100" id="mayorUploadArea" onclick="document.getElementById('mayorsPermit').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-file-signature fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload Mayor's Permit</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="mayorPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="mayorPreview" src="" alt="Mayor's Permit Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="mayorPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="mayorFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('mayorsPermit', 'mayorPreview', 'mayorPdfPreview', 'mayorPreviewContainer', 'mayorFileName', 'mayorUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-6 mb-4">
                                                        <label for="birCertificate">BIR Certificate <span class="text-danger">*</span></label>
                                                        <div class="upload-container w-100">
                                                            <input type="file" class="form-control" id="birCertificate" name="bir_certificate" accept="image/*,application/pdf" required style="display: none;">
                                                            <div class="upload-area w-100" id="birUploadArea" onclick="document.getElementById('birCertificate').click();" style="border: 2px dashed #ddd; border-radius: 8px; padding: 25px; text-align: center; cursor: pointer; transition: border-color 0.3s; min-height: 150px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                                                                <i class="fas fa-receipt fa-2x text-gray-400 mb-2"></i>
                                                                <p class="text-muted mb-1">Upload BIR Certificate</p>
                                                                <small class="text-muted">Supports JPG, PNG, PDF (Max 5MB)</small>
                                                            </div>
                                                            <div class="preview-container w-100" id="birPreviewContainer" style="display: none; margin-top: 15px; text-align: center;">
                                                                <div style="display: inline-block; position: relative;">
                                                                    <img id="birPreview" src="" alt="BIR Certificate Preview" style="max-width: 100%; max-height: 300px; border-radius: 8px; border: 1px solid #ddd; display: block; margin: 0 auto;">
                                                                </div>
                                                                <div id="birPdfPreview" style="display: none; text-align: center; padding: 25px; border: 1px solid #ddd; border-radius: 8px; background-color: #f8f9fa;">
                                                                    <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
                                                                    <p class="mb-0">PDF Document</p>
                                                                </div>
                                                                <p id="birFileName" class="mt-3 text-center"></p>
                                                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFile('birCertificate', 'birPreview', 'birPdfPreview', 'birPreviewContainer', 'birFileName', 'birUploadArea'); return false;">Remove</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-12 mb-4">
                                                        <label for="digitalSignature">Digital Signature <span class="text-danger">*</span></label>
                                                        <div class="signature-pad-container" style="border: 2px solid #ddd; border-radius: 8px; background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,.1);">
                                                            <canvas id="signatureCanvas" width="600" height="200" style="width: 100%; height: 200px; background-color: white; cursor: crosshair; border-radius: 6px;"></canvas>
                                                            <input type="hidden" name="signature_data" id="signatureData">
                                                        </div>
                                                        <div class="signature-controls mt-2">
                                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature">
                                                                <i class="fas fa-redo"></i> Clear Signature
                                                            </button>
                                                            <small class="form-text text-muted d-block mt-2">Draw your signature above using your mouse or touch device</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-navigation d-flex justify-content-between mt-4">
                                                <button type="button" class="btn btn-secondary" onclick="prevStep(4)">
                                                    <i class="fas fa-arrow-left mr-2"></i>Previous
                                                </button>
                                                <button type="button" class="btn btn-primary" onclick="nextStep(4)">
                                                    Next <i class="fas fa-arrow-right ml-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Step 5: Agreement -->
                                        <div class="form-step" id="step5" style="display: none;">
                                            <h4 class="mb-4 text-primary"><i class="fas fa-file-signature mr-2"></i>Vendor Agreement</h4>
                                            
                                            <div class="agreement-section">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="agreementType">Agreement Type <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="agreementType" name="agreement_type" style="background-image: none; padding-right: 0.75rem;" required>
                                                            <option value="">Select Agreement Type</option>
                                                            <option value="standard">Standard Vendor Agreement</option>
                                                            <option value="exclusive">Exclusive Partnership</option>
                                                            <option value="consignment">Consignment Agreement</option>
                                                            <option value="distribution">Distribution Agreement</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="startDate">Preferred Start Date <span class="text-danger">*</span></label>
                                                        <input type="date" class="form-control form-control-user" id="startDate" name="start_date" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="paymentTerms">Payment Terms <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="paymentTerms" name="payment_terms" style="background-image: none; padding-right: 0.75rem;" required>
                                                            <option value="">Select Payment Terms</option>
                                                            <option value="net_30">Net 30 Days</option>
                                                            <option value="net_60">Net 60 Days</option>
                                                            <option value="advance">Advance Payment</option>
                                                            <option value="cod">Cash on Delivery</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="deliveryTerms">Delivery Terms <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="deliveryTerms" name="delivery_terms" style="background-image: none; padding-right: 0.75rem;" required>
                                                            <option value="">Select Delivery Terms</option>
                                                            <option value="fob">FOB (Free on Board)</option>
                                                            <option value="cif">CIF (Cost, Insurance, Freight)</option>
                                                            <option value="ddp">DDP (Delivered Duty Paid)</option>
                                                            <option value="dap">DAP (Delivered at Place)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="minOrderQty">Minimum Order Quantity</label>
                                                        <input type="number" class="form-control form-control-user" id="minOrderQty" name="min_order_quantity" placeholder="Enter minimum order quantity" min="1">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="expectedVolume">Expected Monthly Volume</label>
                                                        <input type="text" class="form-control form-control-user" id="expectedVolume" name="expected_monthly_volume" placeholder="e.g., 1000 units, 500 kg">
                                                    </div>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-md-12 mb-3">
                                                        <label for="productCategories">Product Categories <span class="text-danger">*</span></label>
                                                        <select class="form-control form-control-user" id="productCategories" name="product_categories[]" style="background-image: none; padding-right: 0.75rem;" multiple required size="4">
                                                            <option value="food_beverage">Food & Beverage</option>
                                                            <option value="agricultural">Agricultural Products</option>
                                                            <option value="textile">Textile & Apparel</option>
                                                            <option value="handicraft">Handicraft & Souvenirs</option>
                                                            <option value="electronics">Electronics & Gadgets</option>
                                                            <option value="health_beauty">Health & Beauty</option>
                                                            <option value="household">Household Items</option>
                                                            <option value="automotive">Automotive Accessories</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                        <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple categories</small>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group mt-4">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" id="agreeTerms" name="agree_terms" value="1" required>
                                                        <label class="form-check-label" for="agreeTerms">
                                                            <strong>I agree to the terms and conditions of the vendor agreement and confirm that all information provided is accurate and complete. I understand that false information may result in application rejection.</strong> <span class="text-danger">*</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-navigation d-flex justify-content-between mt-4">
                                                <button type="button" class="btn btn-secondary" onclick="prevStep(5)">
                                                    <i class="fas fa-arrow-left mr-2"></i>Previous
                                                </button>
                                                <div>
                                                    <button type="button" class="btn btn-secondary mr-2" id="saveDraftBtn">
                                                        <i class="fas fa-save mr-2"></i>Save Draft
                                                    </button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-paper-plane mr-2"></i>Submit Application
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="draftStatus" class="mt-2 text-center" style="display: none;">
                                                <small class="text-muted">Draft saved successfully!</small>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- End Form Steps -->
                                    </form>
                                    <?php endif; ?>
                                    
                                    <!-- Face Verification Modal -->
                                    <div class="modal fade" id="faceVerificationModal" tabindex="-1" role="dialog" aria-labelledby="faceVerificationModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="faceVerificationModalLabel">Face Verification</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-center">
                                                    <div class="verification-steps">
                                                        <h4>Identity Verification Required</h4>
                                                        <p>Please position your face within the frame and follow the instructions below:</p>
                                                        <ol class="text-left">
                                                            <li>Ensure good lighting on your face</li>
                                                            <li>Remove any accessories that cover your face (glasses, masks, etc.)</li>
                                                            <li>Position your face within the camera frame</li>
                                                            <li>Follow the on-screen instructions</li>
                                                        </ol>
                                                    </div>
                                                    <div class="camera-container mt-3">
                                                        <div class="camera-wrapper position-relative d-inline-block">
                                                            <video id="video" width="100%" height="300" autoplay playsinline style="border: 2px solid #dee2e6; border-radius: 8px;"></video>
                                                            <!-- Oval guide overlay -->
                                                            <div class="face-guide-overlay">
                                                                <div class="oval-guide"></div>
                                                                <div class="face-guide-instructions">
                                                                    <p class="text-white small mb-0">Position your face within the outline</p>
                                                                </div>
                                                                <!-- Eye blink detection indicator -->
                                                                <div class="blink-indicator" id="blinkIndicator" style="display: none;">
                                                                    <div class="blink-animation"></div>
                                                                    <p class="blink-text text-white small mb-0">Blink your eyes to verify liveness</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <canvas id="canvas" style="display: none;"></canvas>
                                                        <div id="verificationPreview" class="mt-3" style="display: none;">
                                                            <h6>Verification Preview:</h6>
                                                            <img id="verificationImage" src="" alt="Verification Preview" style="width: 100%; max-width: 300px; border: 2px solid #28a745; border-radius: 8px;">
                                                        </div>
                                                    </div>
                                                    <div id="verificationStatus" class="mt-3">
                                                        <div class="spinner-border text-primary" role="status" id="loadingSpinner" style="display: none;">
                                                            <span class="sr-only">Verifying...</span>
                                                        </div>
                                                        <div id="verificationMessage" class="mt-2"></div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <div id="autoCaptureStatus" class="ml-2 text-muted">
                                                        <small><i class="fas fa-info-circle mr-1"></i>Face will be captured automatically after liveness verification</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <script>

                                        
                                        // Business Logo Upload Functionality
                                        function initializeLogoUpload() {
                                            const logoInput = document.getElementById('businessLogo');
                                            const logoPreview = document.getElementById('logoPreview');
                                            const logoPlaceholder = document.getElementById('logoPlaceholderContent');
                                            const logoOverlay = document.querySelector('.logo-overlay');
                                            const fileNameDisplay = document.getElementById('logoFileName');
                                            const removeBtn = document.getElementById('removeLogoBtn');
                                            
                                            logoInput.addEventListener('change', function(e) {
                                                const file = e.target.files[0];
                                                if (file) {
                                                    // Validate file type
                                                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                                                    if (!allowedTypes.includes(file.type)) {
                                                        showNotification('Please upload a valid image file (JPG, PNG, GIF).', 'error');
                                                        this.value = '';
                                                        return;
                                                    }
                                                    
                                                    // Validate file size (2MB max)
                                                    if (file.size > 2 * 1024 * 1024) {
                                                        showNotification('File size must be less than 2MB.', 'error');
                                                        this.value = '';
                                                        return;
                                                    }
                                                    
                                                    // Show loading overlay
                                                    logoOverlay.style.display = 'flex';
                                                    
                                                    const reader = new FileReader();
                                                    reader.onload = function(e) {
                                                        setTimeout(() => {
                                                            logoPreview.src = e.target.result;
                                                            logoPreview.style.display = 'block';
                                                            logoPlaceholder.style.display = 'none';
                                                            logoOverlay.style.display = 'none';
                                                            
                                                            // Show file name
                                                            fileNameDisplay.textContent = file.name;
                                                            fileNameDisplay.style.display = 'block';
                                                            removeBtn.style.display = 'inline-block';
                                                            
                                                            // Add success notification
                                                            showNotification('Logo uploaded successfully!', 'success');
                                                        }, 500); // Simulate loading delay
                                                    };
                                                    reader.readAsDataURL(file);
                                                }
                                            });
                                        }
                                        
                                        function removeBusinessLogo() {
                                            const logoInput = document.getElementById('businessLogo');
                                            const logoPreview = document.getElementById('logoPreview');
                                            const logoPlaceholder = document.getElementById('logoPlaceholderContent');
                                            const fileNameDisplay = document.getElementById('logoFileName');
                                            const removeBtn = document.getElementById('removeLogoBtn');
                                            
                                            // Reset input
                                            logoInput.value = '';
                                            
                                            // Reset preview
                                            logoPreview.src = '';
                                            logoPreview.style.display = 'none';
                                            logoPlaceholder.style.display = 'block';
                                            
                                            // Hide file info
                                            fileNameDisplay.style.display = 'none';
                                            removeBtn.style.display = 'none';
                                            
                                            showNotification('Logo removed successfully.', 'info');
                                        }
                                        
                                        // Initialize logo upload when page loads
                                        document.addEventListener('DOMContentLoaded', function() {
                                            initializeLogoUpload();
                                        });
                                        
                                        // Step Navigation Functions
                                        let currentStep = 1;
                                        const totalSteps = 5;
                                        let completedSteps = new Set(); // Track completed steps
                                        
                                        function showStep(stepNumber) {
                                            // Hide all steps
                                            document.querySelectorAll('.form-step').forEach(step => {
                                                step.classList.remove('active');
                                                step.style.display = 'none';
                                            });
                                            
                                            // Show current step
                                            const currentStepElement = document.getElementById(`step${stepNumber}`);
                                            if (currentStepElement) {
                                                currentStepElement.classList.add('active');
                                                currentStepElement.style.display = 'block';
                                            }
                                            
                                            // Update progress bar
                                            const progressBar = document.getElementById('progressBar');
                                            if (progressBar) {
                                                const progressPercent = (stepNumber / totalSteps) * 100;
                                                progressBar.style.width = `${progressPercent}%`;
                                                progressBar.setAttribute('aria-valuenow', stepNumber);
                                            }
                                            
                                            // Update step indicators
                                            updateStepIndicators(stepNumber);
                                            
                                            currentStep = stepNumber;
                                        }
                                        
                                        function updateStepIndicators(currentStepNumber) {
                                            document.querySelectorAll('.step-item').forEach((item, index) => {
                                                const stepIndex = index + 1;
                                                item.classList.remove('active', 'completed', 'partial-completed');
                                                
                                                if (stepIndex < currentStepNumber) {
                                                    // Previous steps - mark as completed
                                                    item.classList.add('completed');
                                                } else if (stepIndex === currentStepNumber) {
                                                    // Current step
                                                    item.classList.add('active');
                                                }
                                                // Future steps remain with default styling
                                            });
                                            
                                            // Update the connector lines between steps
                                            updateStepConnectorLines(currentStepNumber);
                                        }
                                        
                                        function updateStepConnectorLines(currentStepNumber) {
                                            // Remove all connector line classes first
                                            document.querySelectorAll('.step-item').forEach((item, index) => {
                                                item.classList.remove('completed-connector');
                                            });
                                            
                                            // Add completed connector class to all steps before current step
                                            document.querySelectorAll('.step-item').forEach((item, index) => {
                                                const stepIndex = index + 1;
                                                if (stepIndex < currentStepNumber) {
                                                    item.classList.add('completed-connector');
                                                }
                                            });
                                        }
                                        
                                        function nextStep(currentStepNumber) {
                                            // Validate current step before moving forward
                                            if (validateStep(currentStepNumber)) {
                                                completedSteps.add(currentStepNumber);
                                                if (currentStepNumber < totalSteps) {
                                                    showStep(currentStepNumber + 1);
                                                }
                                            }
                                        }
                                        
                                        function prevStep(currentStepNumber) {
                                            if (currentStepNumber > 1) {
                                                showStep(currentStepNumber - 1);
                                            }
                                        }
                                        
                                        // Real-time validation for form fields
                                        function setupRealTimeValidation() {
                                            // Add input listeners to all form fields
                                            document.querySelectorAll('#vendorApplicationForm input, #vendorApplicationForm select, #vendorApplicationForm textarea').forEach(field => {
                                                field.addEventListener('blur', function() {
                                                    validateCurrentStepFields();
                                                });
                                                
                                                field.addEventListener('input', function() {
                                                    // For file inputs, validate immediately
                                                    if (this.type === 'file') {
                                                        validateCurrentStepFields();
                                                    }
                                                });
                                            });
                                        }
                                        
                                        function validateCurrentStepFields() {
                                            const currentStepElement = document.getElementById(`step${currentStep}`);
                                            const requiredFields = currentStepElement.querySelectorAll('[required]');
                                            
                                            let allValid = true;
                                            let hasAnyValue = false;
                                            
                                            requiredFields.forEach(field => {
                                                // Skip validation for hidden required fields
                                                if (field.offsetParent === null) return;
                                                
                                                hasAnyValue = hasAnyValue || (field.value && field.value.trim() !== '');
                                                
                                                if (!field.checkValidity() || !field.value || field.value.trim() === '') {
                                                    allValid = false;
                                                }
                                            });
                                            
                                            // Special handling for file uploads
                                            const fileInputs = currentStepElement.querySelectorAll('input[type="file"]');
                                            fileInputs.forEach(input => {
                                                if (input.required && (!input.files || input.files.length === 0)) {
                                                    allValid = false;
                                                } else if (input.files && input.files.length > 0) {
                                                    hasAnyValue = true;
                                                }
                                            });
                                            
                                            // Update step indicator based on validation
                                            const stepItem = document.querySelector(`.step-item[data-step="${currentStep}"]`);
                                            if (stepItem) {
                                                stepItem.classList.remove('completed', 'partial-completed');
                                                
                                                if (allValid && hasAnyValue) {
                                                    stepItem.classList.add('completed');
                                                    completedSteps.add(currentStep);
                                                } else if (hasAnyValue) {
                                                    stepItem.classList.add('partial-completed');
                                                }
                                            }
                                        }
                                        
                                        function validateStep(stepNumber) {
                                            const stepElement = document.getElementById(`step${stepNumber}`);
                                            
                                            // For Step 3 (Banking Info), handle conditional validation
                                            if (stepNumber === 3) {
                                                const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
                                                
                                                if (!paymentMethod) {
                                                    showNotification('Please select a payment method.', 'error');
                                                    return false;
                                                }
                                                
                                                if (paymentMethod.value === 'bank') {
                                                    const bankName = document.getElementById('bankName');
                                                    const accountName = document.getElementById('accountName');
                                                    const accountNumber = document.getElementById('accountNumber');
                                                    
                                                    if (!bankName.value || !accountName.value || !accountNumber.value) {
                                                        showNotification('Please fill in all required bank information.', 'error');
                                                        return false;
                                                    }
                                                    
                                                    // Validate bank statement upload for bank transfer
                                                    const bankStatement = document.getElementById('bankStatement');
                                                    if (!bankStatement.files || bankStatement.files.length === 0) {
                                                        showNotification('Please upload your bank statement or passbook.', 'error');
                                                        return false;
                                                    }
                                                } else if (paymentMethod.value === 'ewallet') {
                                                    const ewalletProvider = document.getElementById('ewalletProvider');
                                                    const ewalletAccountName = document.getElementById('ewalletAccountName');
                                                    const ewalletAccountNumber = document.getElementById('ewalletAccountNumber');
                                                    
                                                    if (!ewalletProvider.value || !ewalletAccountName.value || !ewalletAccountNumber.value) {
                                                        showNotification('Please fill in all required e-wallet information.', 'error');
                                                        return false;
                                                    }
                                                }
                                                
                                                return true;
                                            }
                                            
                                            // For Step 4 (Documents), validate primary ID type selection
                                            if (stepNumber === 4) {
                                                const primaryIdType = document.getElementById('primaryIdType');
                                                if (!primaryIdType.value) {
                                                    showNotification('Please select a primary ID type.', 'error');
                                                    return false;
                                                }
                                            }
                                            
                                            // For other steps, use general validation
                                            const requiredFields = stepElement.querySelectorAll('[required]');
                                            
                                            let isValid = true;
                                            
                                            requiredFields.forEach(field => {
                                                // Skip validation for hidden required fields
                                                if (field.offsetParent === null) return;
                                                
                                                if (!field.checkValidity()) {
                                                    field.classList.add('is-invalid');
                                                    isValid = false;
                                                } else {
                                                    field.classList.remove('is-invalid');
                                                }
                                            });
                                            
                                            // Special validation for Step 1 (Business Logo)
                                            if (stepNumber === 1) {
                                                const logoInput = document.getElementById('businessLogo');
                                                if (!logoInput.files || logoInput.files.length === 0) {
                                                    showNotification('Please upload your business logo.', 'error');
                                                    isValid = false;
                                                }
                                            }
                                            
                                            // Special validation for Step 4 (Documents)
                                            if (stepNumber === 4) {
                                                const signatureData = document.getElementById('signatureData').value;
                                                if (!signatureData) {
                                                    showNotification('Please draw your signature.', 'error');
                                                    isValid = false;
                                                }
                                                
                                                // Validate ID uploads based on selected ID type
                                                const idType = document.getElementById('primaryIdType').value;
                                                if (idType) {
                                                    if (requiresFrontBackUpload(idType)) {
                                                        // For dual upload IDs, check both front and back
                                                        const frontFile = document.getElementById('primaryIdFront').files[0];
                                                        const backFile = document.getElementById('primaryIdBack').files[0];
                                                        
                                                        if (!frontFile) {
                                                            showNotification('Please upload the front of your ID.', 'error');
                                                            isValid = false;
                                                        }
                                                        
                                                        if (!backFile) {
                                                            showNotification('Please upload the back of your ID.', 'error');
                                                            isValid = false;
                                                        }
                                                    } else {
                                                        // For single upload IDs, check the single file
                                                        const singleFile = document.getElementById('primaryIdSingle').files[0];
                                                        
                                                        if (!singleFile) {
                                                            showNotification('Please upload your ID.', 'error');
                                                            isValid = false;
                                                        }
                                                    }
                                                }
                                            }
                                            
                                            if (!isValid) {
                                                showNotification('Please fill in all required fields.', 'error');
                                            }
                                            
                                            return isValid;
                                        }
                                        
                                        // Initialize first step on page load
                                        document.addEventListener('DOMContentLoaded', function() {
                                            showStep(1);
                                            
                                            // Add event listeners for payment method radio buttons
                                            document.querySelectorAll('.payment-method').forEach(radio => {
                                                radio.addEventListener('change', function() {
                                                    togglePaymentFields(this.value);
                                                });
                                            });
                                            
                                            // Setup real-time validation
                                            setupRealTimeValidation();
                                            
                                            // Initial validation check
                                            setTimeout(validateCurrentStepFields, 1000);
                                        });
                                        
                                        // Function to toggle payment method fields
                                        function togglePaymentFields(method) {
                                            const bankFields = document.getElementById('bankFields');
                                            const ewalletFields = document.getElementById('ewalletFields');
                                            
                                            if (method === 'bank') {
                                                bankFields.style.display = 'block';
                                                ewalletFields.style.display = 'none';
                                                
                                                // Make bank fields required
                                                document.getElementById('bankName').required = true;
                                                document.getElementById('accountName').required = true;
                                                document.getElementById('accountNumber').required = true;
                                                document.getElementById('bankStatement').required = true;
                                                
                                                // Remove required from e-wallet fields
                                                if (document.getElementById('ewalletProvider')) {
                                                    document.getElementById('ewalletProvider').required = false;
                                                }
                                                if (document.getElementById('ewalletAccountName')) {
                                                    document.getElementById('ewalletAccountName').required = false;
                                                }
                                                if (document.getElementById('ewalletAccountNumber')) {
                                                    document.getElementById('ewalletAccountNumber').required = false;
                                                }
                                            } else if (method === 'ewallet') {
                                                bankFields.style.display = 'none';
                                                ewalletFields.style.display = 'block';
                                                
                                                // Make e-wallet fields required
                                                document.getElementById('ewalletProvider').required = true;
                                                document.getElementById('ewalletAccountName').required = true;
                                                document.getElementById('ewalletAccountNumber').required = true;
                                                
                                                // Remove required from bank fields
                                                document.getElementById('bankName').required = false;
                                                document.getElementById('accountName').required = false;
                                                document.getElementById('accountNumber').required = false;
                                                if (document.getElementById('bankStatement')) {
                                                    document.getElementById('bankStatement').required = false;
                                                }
                                            }
                                        }
                                        
                                        // Set today's date as default for date submitted field
                                        window.onload = function() {
                                            const today = new Date().toISOString().split('T')[0];
                                            document.getElementById('dateSubmitted').value = today;
                                            
                                            // Initially show reminders if PH (+63) is selected
                                            const mobileCountryCode = document.getElementById('mobileCountryCode').value;
                                            if (mobileCountryCode === '+63') {
                                                document.getElementById('mobileReminder').style.display = 'block';
                                            }
                                            
                                            const altPhoneNumber = document.getElementById('altContactNumber').value.trim();
                                            
                                            // Show reminder for telephone number field if empty
                                            if (altPhoneNumber === '') {
                                                document.getElementById('altMobileReminder').style.display = 'block';
                                            }
                                        };
                                        
                                        // Variable to store original image style
                                        let originalImageStyle = null;
                                        
                                        // Add event listener for country code changes
                                        document.getElementById('mobileCountryCode').addEventListener('change', function() {
                                            const reminder = document.getElementById('mobileReminder');
                                            if (this.value === '+63') {
                                                reminder.style.display = 'block';
                                            } else {
                                                reminder.style.display = 'none';
                                            }
                                        });
                                        

                                        
                                        // Add input event listeners to hide reminders when 10 digits are entered
                                        document.getElementById('mobileNo').addEventListener('input', function() {
                                            const countryCode = document.getElementById('mobileCountryCode').value;
                                            const reminder = document.getElementById('mobileReminder');
                                            const phoneNumber = this.value.replace(/\D/g, ''); // Remove non-digit characters
                                            
                                            if (countryCode === '+63' && phoneNumber.length >= 10) {
                                                reminder.style.display = 'none';
                                            } else if (countryCode === '+63' && phoneNumber.length < 10) {
                                                reminder.style.display = 'block';
                                            }
                                        });
                                        
                                        document.getElementById('altContactNumber').addEventListener('input', function() {
                                            const reminder = document.getElementById('altMobileReminder');
                                            const phoneNumber = this.value.trim();
                                            
                                            // Show reminder when field is empty, hide when it has content
                                            if (phoneNumber === '') {
                                                reminder.style.display = 'block';
                                            } else {
                                                reminder.style.display = 'none';
                                            }
                                        });
                                        
                                        // Signature Pad functionality
                                        let signaturePad;
                                        let isDrawing = false;
                                        
                                        function initSignaturePad() {
                                            const canvas = document.getElementById('signatureCanvas');
                                            
                                            // Set the canvas resolution to match its display size
                                            const rect = canvas.getBoundingClientRect();
                                            canvas.width = rect.width;
                                            canvas.height = rect.height;
                                            
                                            const ctx = canvas.getContext('2d');
                                            
                                            // Set initial drawing styles
                                            ctx.strokeStyle = '#000';
                                            ctx.lineWidth = 2;
                                            ctx.lineCap = 'round';
                                            ctx.lineJoin = 'round';
                                            
                                            // Drawing functions
                                            function startDrawing(e) {
                                                isDrawing = true;
                                                const { clientX, clientY } = e.touches ? e.touches[0] : e;
                                                const rect = canvas.getBoundingClientRect();
                                                const x = clientX - rect.left;
                                                const y = clientY - rect.top;
                                                
                                                ctx.beginPath();
                                                ctx.moveTo(x, y);
                                            }
                                            
                                            function draw(e) {
                                                if (!isDrawing) return;
                                                
                                                const { clientX, clientY } = e.touches ? e.touches[0] : e;
                                                const rect = canvas.getBoundingClientRect();
                                                const x = clientX - rect.left;
                                                const y = clientY - rect.top;
                                                
                                                ctx.lineTo(x, y);
                                                ctx.stroke();
                                            }
                                            
                                            function stopDrawing() {
                                                if (isDrawing) {
                                                    isDrawing = false;
                                                    ctx.beginPath();
                                                    
                                                    // Update hidden input with signature data
                                                    const signatureData = canvas.toDataURL('image/png');
                                                    document.getElementById('signatureData').value = signatureData;
                                                }
                                            }
                                            
                                            // Mouse event listeners
                                            canvas.addEventListener('mousedown', startDrawing);
                                            canvas.addEventListener('mousemove', draw);
                                            canvas.addEventListener('mouseup', stopDrawing);
                                            canvas.addEventListener('mouseout', stopDrawing);
                                            
                                            // Touch event listeners for mobile devices
                                            canvas.addEventListener('touchstart', startDrawing);
                                            canvas.addEventListener('touchmove', draw);
                                            canvas.addEventListener('touchend', stopDrawing);
                                            
                                            // Clear signature button
                                            document.getElementById('clearSignature').addEventListener('click', function() {
                                                ctx.clearRect(0, 0, canvas.width, canvas.height);
                                                document.getElementById('signatureData').value = '';
                                                
                                                // Show professional notification instead of alert
                                                showNotification('Signature cleared. Please draw your signature again.', 'info');
                                            });
                                        }
                                        
                                        // Initialize signature pad when page loads
                                        document.addEventListener('DOMContentLoaded', initSignaturePad);
                                        
                                        // Form validation for signature and ID uploads
                                        document.getElementById('vendorApplicationForm').addEventListener('submit', function(e) {
                                            const signatureData = document.getElementById('signatureData').value;
                                            if (!signatureData) {
                                                e.preventDefault();
                                                showNotification('Please draw your signature before submitting the form.', 'error');
                                                return false;
                                            }
                                            
                                            // Check ID upload requirements based on ID type
                                            const idType = document.getElementById('primaryIdType').value;
                                            if (idType) {
                                                if (requiresFrontBackUpload(idType)) {
                                                    // For dual upload IDs, check both front and back
                                                    const frontFile = document.getElementById('primaryIdFront').files[0];
                                                    const backFile = document.getElementById('primaryIdBack').files[0];
                                                    
                                                    if (!frontFile) {
                                                        e.preventDefault();
                                                        showNotification('Please upload the front of your ID.', 'error');
                                                        return false;
                                                    }
                                                    
                                                    if (!backFile) {
                                                        e.preventDefault();
                                                        showNotification('Please upload the back of your ID.', 'error');
                                                        return false;
                                                    }
                                                } else {
                                                    // For single upload IDs, check the single file
                                                    const singleFile = document.getElementById('primaryIdSingle').files[0];
                                                    
                                                    if (!singleFile) {
                                                        e.preventDefault();
                                                        showNotification('Please upload your ID.', 'error');
                                                        return false;
                                                    }
                                                }
                                            } else {
                                                e.preventDefault();
                                                showNotification('Please select a primary ID type.', 'error');
                                                return false;
                                            }
                                            
                                            // Check if any certifications are selected and require corresponding uploads
                                            const certCheckboxes = document.querySelectorAll('input[name="certifications[]"]:checked');
                                            if (certCheckboxes.length > 0) {
                                                const certUploadFiles = document.getElementById('certificateUpload').files;
                                                if (certUploadFiles.length === 0) {
                                                    e.preventDefault();
                                                    showNotification('Since you have selected certifications, please upload the corresponding certificate(s).', 'error');
                                                    return false;
                                                }
                                            }
                                        });
                                        
                                        // Professional notification function
                                        function showNotification(message, type) {
                                            // Use the global notification system if available, otherwise fallback to local
                                            if (typeof window.showNotification !== 'undefined' && window.showNotification !== showNotification) {
                                                window.showNotification(message, type);
                                            } else {
                                                // Remove any existing notifications
                                                const existingNotifications = document.querySelectorAll('.custom-notification');
                                                existingNotifications.forEach(notification => notification.remove());
                                                
                                                // Create notification element
                                                const notification = document.createElement('div');
                                                notification.className = `alert alert-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info'} alert-dismissible fade show custom-notification position-fixed`;
                                                notification.style.cssText = 'top: 20px; right: 20px; min-width: 300px; z-index: 9999;';
                                                notification.innerHTML = `
                                                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                                                    ${message}
                                                `;
                                                
                                                // Add to body
                                                document.body.appendChild(notification);
                                                
                                                // Auto dismiss after 5 seconds
                                                setTimeout(() => {
                                                    if (notification.parentNode) {
                                                        notification.remove();
                                                    }
                                                }, 5000);
                                            }
                                        }
                                        
                                        // Face Verification System
                                        let videoStream = null;
                                        let blinkDetected = false;
                                        let blinkDetectionActive = false;
                                        
                                        // Initialize face verification
                                        async function initFaceVerification() {
                                            const video = document.getElementById('video');
                                            
                                            try {
                                                videoStream = await navigator.mediaDevices.getUserMedia({ 
                                                    video: { facingMode: 'user' }, 
                                                    audio: false 
                                                });
                                                video.srcObject = videoStream;
                                                
                                                // Start blink detection after a short delay
                                                setTimeout(startBlinkDetection, 1000);
                                            } catch (err) {
                                                console.error('Error accessing camera:', err);
                                                document.getElementById('verificationMessage').innerHTML = 
                                                    '<div class="alert alert-danger">Camera access denied. Please enable camera permissions to proceed with verification.</div>';
                                            }
                                        }
                                        
                                        // Start blink detection
                                        function startBlinkDetection() {
                                            blinkDetectionActive = true;
                                            document.getElementById('blinkIndicator').style.display = 'block';
                                            
                                            // Simulate blink detection (in a real implementation, this would use computer vision)
                                            // For demo purposes, we'll trigger blink detection randomly
                                            const blinkInterval = setInterval(() => {
                                                if (blinkDetectionActive && Math.random() > 0.7) {
                                                    triggerBlinkAnimation();
                                                }
                                            }, 2000);
                                            
                                            // Stop blink detection after 30 seconds
                                            setTimeout(() => {
                                                clearInterval(blinkInterval);
                                                if (blinkDetectionActive) {
                                                    stopBlinkDetection();
                                                }
                                            }, 30000);
                                        }
                                        
                                        // Trigger blink animation
                                        function triggerBlinkAnimation() {
                                            const blinkAnimation = document.querySelector('.blink-animation');
                                            blinkAnimation.classList.add('blink-active');
                                            
                                            setTimeout(() => {
                                                blinkAnimation.classList.remove('blink-active');
                                                blinkDetected = true;
                                                showBlinkSuccess();
                                            }, 800);
                                        }
                                        
                                        // Show blink detection success and auto-capture
                                        function showBlinkSuccess() {
                                            const blinkIndicator = document.getElementById('blinkIndicator');
                                            const blinkText = blinkIndicator.querySelector('.blink-text');
                                            const verificationMessage = document.getElementById('verificationMessage');
                                            
                                            blinkText.textContent = 'Liveness verified! Capturing face...';
                                            blinkText.style.color = '#28a745';
                                            blinkText.style.fontWeight = 'bold';
                                            
                                            // Auto-capture after a brief delay to show success message
                                            setTimeout(() => {
                                                autoCaptureFace();
                                            }, 1500);
                                        }
                                        
                                        // Automatic face capture function
                                        function autoCaptureFace() {
                                            const video = document.getElementById('video');
                                            const canvas = document.getElementById('canvas');
                                            const ctx = canvas.getContext('2d');
                                            const loadingSpinner = document.getElementById('loadingSpinner');
                                            const verificationMessage = document.getElementById('verificationMessage');
                                            
                                            // Capture the image
                                            canvas.width = video.videoWidth;
                                            canvas.height = video.videoHeight;
                                            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                                            
                                            const imageData = canvas.toDataURL('image/png');
                                            document.getElementById('verificationImage').src = imageData;
                                            document.getElementById('verificationPreview').style.display = 'block';
                                            
                                            // Show loading indicator for automatic verification
                                            loadingSpinner.style.display = 'block';
                                            verificationMessage.innerHTML = '<div class="alert alert-info">Verifying identity and liveness...</div>';
                                            
                                            // Automatically verify after a short delay
                                            setTimeout(() => {
                                                // In a real implementation, this would send the captured image to a verification service
                                                // For this demo, we'll simulate a verification process
                                                
                                                // Stop camera stream
                                                if (videoStream) {
                                                    const tracks = videoStream.getTracks();
                                                    tracks.forEach(track => track.stop());
                                                }
                                                
                                                // Show success message with liveness confirmation
                                                loadingSpinner.style.display = 'none';
                                                verificationMessage.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Identity and liveness verified successfully!</div>';
                                                
                                                // Submit the form after verification
                                                setTimeout(() => {
                                                    document.getElementById('vendorApplicationForm').submit();
                                                    
                                                    // Close modal after success
                                                    $('#faceVerificationModal').modal('hide');
                                                }, 1000);
                                            }, 1500); // Simulate verification time
                                        }
                                        
                                        // Stop blink detection
                                        function stopBlinkDetection() {
                                            blinkDetectionActive = false;
                                            document.getElementById('blinkIndicator').style.display = 'none';
                                        }
                                        
                                        // Capture face image and automatically verify
                                        function captureFace() {
                                            const video = document.getElementById('video');
                                            const canvas = document.getElementById('canvas');
                                            const ctx = canvas.getContext('2d');
                                            const loadingSpinner = document.getElementById('loadingSpinner');
                                            const verificationMessage = document.getElementById('verificationMessage');
                                            
                                            // Check if blink was detected
                                            if (!blinkDetected) {
                                                verificationMessage.innerHTML = '<div class="alert alert-warning">Please blink your eyes to verify liveness before capturing.</div>';
                                                return;
                                            }
                                            
                                            // Capture the image
                                            canvas.width = video.videoWidth;
                                            canvas.height = video.videoHeight;
                                            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                                            
                                            const imageData = canvas.toDataURL('image/png');
                                            document.getElementById('verificationImage').src = imageData;
                                            document.getElementById('verificationPreview').style.display = 'block';
                                            
                                            // Show loading indicator for automatic verification
                                            loadingSpinner.style.display = 'block';
                                            verificationMessage.innerHTML = '<div class="alert alert-info">Verifying identity and liveness...</div>';
                                            
                                            // Automatically verify after a short delay
                                            setTimeout(() => {
                                                // In a real implementation, this would send the captured image to a verification service
                                                // For this demo, we'll simulate a verification process
                                                
                                                // Stop camera stream
                                                if (videoStream) {
                                                    const tracks = videoStream.getTracks();
                                                    tracks.forEach(track => track.stop());
                                                }
                                                
                                                // Show success message with liveness confirmation
                                                loadingSpinner.style.display = 'none';
                                                verificationMessage.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Identity and liveness verified successfully!</div>';
                                                
                                                // Submit the form after verification
                                                setTimeout(() => {
                                                    document.getElementById('vendorApplicationForm').submit();
                                                    
                                                    // Close modal after success
                                                    $('#faceVerificationModal').modal('hide');
                                                }, 1000);
                                            }, 1500); // Simulate verification time
                                        }
                                        
                                        // Function to show face verification modal
                                        function showFaceVerification() {
                                            $('#faceVerificationModal').modal('show');
                                            
                                            // Initialize camera after modal is shown
                                            setTimeout(initFaceVerification, 500);
                                        }
                                        
                                        // Override the form submit to show face verification first
                                        document.getElementById('vendorApplicationForm').addEventListener('submit', function(e) {
                                            // Only show face verification if form is valid and we're not on the approved page
                                            const signatureData = document.getElementById('signatureData').value;
                                            if (signatureData && !document.body.classList.contains('application-approved')) {
                                                e.preventDefault();
                                                showFaceVerification();
                                                return false;
                                            }
                                        });
                                        
// Automatic capture replaces manual button functionality
                                        
                                        // Close modal cleanup
                                        document.getElementById('faceVerificationModal').addEventListener('hidden.bs.modal', function () {
                                            // Stop camera stream when modal is closed
                                            if (videoStream) {
                                                const tracks = videoStream.getTracks();
                                                tracks.forEach(track => track.stop());
                                            }
                                            
                                            // Reset blink detection state
                                            blinkDetected = false;
                                            blinkDetectionActive = false;
                                            stopBlinkDetection();
                                            
                                            // Reset verification message
                                            document.getElementById('verificationMessage').innerHTML = '';
                                        });
                                        
                                        // Function to show sample ID based on selected ID type
                                        function showSampleId(idType) {
                                            const sampleContainer = document.getElementById('idSampleContainer');
                                            const sampleImage = document.getElementById('idSampleImage');
                                            const sampleText = document.getElementById('idSampleText');
                                            
                                            if (!idType) {
                                                sampleContainer.style.display = 'none';
                                                return;
                                            }
                                            
                                            let imageUrl = '';
                                            let description = '';
                                            
                                            switch(idType) {
                                                case 'national_id':
                                                    imageUrl = '../img/sample-national-id.png';
                                                    description = 'Sample PhilID - Front and back with clear photo and personal information';
                                                    break;
                                                case 'ephilid':
                                                    imageUrl = '../img/sample-ephilid.jpg';
                                                    description = 'Sample EPhilID - Front and back with clear photo and personal information';
                                                    break;
                                                case 'passport':
                                                    imageUrl = '../img/sample-passport.jpg';
                                                    description = 'Sample Passport - Bio page with photo and personal information';
                                                    break;
                                                case 'drivers_license':
                                                    imageUrl = '../img/sample-drivers_license.jpg';
                                                    description = 'Sample Driver\'s License - Front and back with photo and license details';
                                                    break;
                                                case 'philhealth':
                                                    imageUrl = '../img/sample-philhealth.jpg';
                                                    description = 'Sample PhilHealth ID - Front with member information';
                                                    break;
                                                case 'sss':
                                                    imageUrl = '../img/sample-sss.jpg';
                                                    description = 'Sample SSS ID - Front with member details';
                                                    break;
                                                case 'tin':
                                                    imageUrl = '../img/sample-tin.jpg';
                                                    description = 'Sample TIN ID - With tax identification number';
                                                    break;
                                                case 'umid':
                                                    imageUrl = '../img/sample-umid.png';
                                                    description = 'Sample UMID - With personal information and photo';
                                                    break;
                                                case 'senior_citizen':
                                                    imageUrl = '../img/sample-senior_citizen.jpg';
                                                    description = 'Sample Senior Citizen ID - With photo and ID number';
                                                    break;
                                                case 'pwd':
                                                    imageUrl = '../img/sample-pwd.png';
                                                    description = 'Sample PWD ID - With personal information and disability details';
                                                    break;
                                                case 'postal_id':
                                                    imageUrl = '../img/sample-postal_id.png';
                                                    description = 'Sample Postal ID - With photo and personal information';
                                                    break;
                                                case 'nbi':
                                                    imageUrl = '../img/sample-nbi.png';
                                                    description = 'Sample NBI Clearance - With photo and clearance details';
                                                    break;
                                                case 'police_clearance':
                                                    imageUrl = '../img/sample-police_clearance.jpg';
                                                    description = 'Sample Police Clearance - With personal information';
                                                    break;
                                                default:
                                                    sampleContainer.style.display = 'none';
                                                    return;
                                            }
                                            
                                            // Set the image source and description
                                            sampleImage.src = imageUrl;
                                            sampleText.textContent = description;
                                            
                                            // For PhilID, display at original size; for others, use medium size
                                            if (idType === 'national_id') {  // PhilID case
                                                // Store original style if not already stored
                                                if (!originalImageStyle) {
                                                    originalImageStyle = {
                                                        width: sampleImage.style.width,
                                                        height: sampleImage.style.height,
                                                        objectFit: sampleImage.style.objectFit
                                                    };
                                                }
                                                // Reset to original size (natural size)
                                                sampleImage.style.width = 'auto';
                                                sampleImage.style.height = 'auto';
                                                sampleImage.style.maxWidth = '100%';
                                                sampleImage.style.objectFit = 'contain';
                                            } else {
                                                // Apply medium size for other ID types
                                                sampleImage.style.width = '300px';
                                                sampleImage.style.height = '180px';
                                                sampleImage.style.maxWidth = 'none';
                                                sampleImage.style.objectFit = 'cover';
                                            }
                                            
                                            // Show the sample container
                                            sampleContainer.style.display = 'block';
                                            
                                            // Add error handling for image loading
                                            sampleImage.onerror = function() {
                                                // If image doesn't exist, show a placeholder or text description
                                                this.style.display = 'none';
                                                sampleText.innerHTML = '<i class="fas fa-id-card"></i> ' + description + '<br><small class="text-muted">Sample image not available. Please upload a clear photo of your ' + idType.replace(/_/g, ' ') + '.</small>';
                                            };
                                        }
                                        
                                        // Function to determine if ID requires front/back upload
                                        function requiresFrontBackUpload(idType) {
                                            // IDs that typically require both front and back
                                            const dualUploadIds = [
                                                'national_id',      // PhilID
                                                'ephilid',          // EPhilID
                                                'drivers_license',  // Driver's License
                                                'umid',             // UMID
                                                'pwd',              // PWD ID
                                                'postal_id',        // Postal ID
                                                'nbi',              // NBI Clearance
                                                'police_clearance'  // Police Clearance
                                            ];
                                            
                                            return dualUploadIds.includes(idType);
                                        }
                                        
                                        // Function to handle ID type change
                                        function handleIdTypeChange(idType) {
                                            showSampleId(idType);
                                            
                                            const singleUploadContainer = document.getElementById('singleUploadContainer');
                                            const dualUploadContainer = document.getElementById('dualUploadContainer');
                                            
                                            if (idType) {
                                                if (requiresFrontBackUpload(idType)) {
                                                    // Show dual upload container, hide single upload container
                                                    dualUploadContainer.style.display = 'block';
                                                    singleUploadContainer.style.display = 'none';
                                                    
                                                    // Ensure the required fields are properly set for dual upload
                                                    document.getElementById('primaryIdFront').required = true;
                                                    document.getElementById('primaryIdBack').required = true;
                                                    
                                                    // Clear single upload field requirements
                                                    document.getElementById('primaryIdSingle').required = false;
                                                } else {
                                                    // Show single upload container, hide dual upload container
                                                    singleUploadContainer.style.display = 'block';
                                                    dualUploadContainer.style.display = 'none';
                                                    
                                                    // Ensure the required field is properly set for single upload
                                                    document.getElementById('primaryIdSingle').required = true;
                                                    
                                                    // Clear dual upload field requirements
                                                    document.getElementById('primaryIdFront').required = false;
                                                    document.getElementById('primaryIdBack').required = false;
                                                }
                                            } else {
                                                // If no ID type selected, hide both containers
                                                singleUploadContainer.style.display = 'none';
                                                dualUploadContainer.style.display = 'none';
                                                
                                                // Clear all requirements
                                                document.getElementById('primaryIdFront').required = false;
                                                document.getElementById('primaryIdBack').required = false;
                                                document.getElementById('primaryIdSingle').required = false;
                                            }
                                        }
                                        
                                        // Add event listener to primary ID type dropdown
                                        document.getElementById('primaryIdType').addEventListener('change', function() {
                                            handleIdTypeChange(this.value);
                                        });
                                        
                                        // Initialize on page load if a value is already selected
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const selectedIdType = document.getElementById('primaryIdType').value;
                                            if (selectedIdType) {
                                                handleIdTypeChange(selectedIdType);
                                            }
                                        });
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'vendors-footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Philippine Locations Database -->
    <script src="../js/philippine-locations.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../js/sb-admin-2.js"></script>

    <script>
        $(document).ready(function() {
            // Toggle production address field based on checkbox
            $('#sameAsProduction').change(function() {
                if ($(this).is(':checked')) {
                    $('#productionAddressGroup').hide();
                } else {
                    $('#productionAddressGroup').show();
                }
            });
            
            // Initialize the field visibility - show by default
            $('#productionAddressGroup').show();
            
            // Handle business type change to show appropriate registration document
            $('#businessType').change(function() {
                var businessType = $(this).val();
                var $regDocSelect = $('#registrationDocument');
                
                $regDocSelect.empty();
                $regDocSelect.append('<option value="">Select Registration Document</option>');
                
                if (businessType === 'sole_proprietor') {
                    $regDocSelect.append('<option value="dti">DTI Certificate (Sole Proprietor)</option>');
                } else if (businessType === 'partnership' || businessType === 'corporation') {
                    $regDocSelect.append('<option value="sec">SEC Registration (Corporation/Partnership)</option>');
                } else if (businessType === 'cooperative') {
                    $regDocSelect.append('<option value="cda">CDA Certificate (Cooperative)</option>');
                } else {
                    $regDocSelect.append('<option value="dti">DTI Certificate (Sole Proprietor)</option>');
                    $regDocSelect.append('<option value="sec">SEC Registration (Corporation/Partnership)</option>');
                    $regDocSelect.append('<option value="cda">CDA Certificate (Cooperative)</option>');
                }
            });
            
            // Populate provinces dropdown on page load
            $(document).ready(function() {
                // Load all provinces on page load
                var provinces = getAllProvinces();
                var $provinceSelect = $('#province');
                
                // Add province options
                provinces.forEach(function(province) {
                    var option = $('<option></option>').attr('value', province).text(province);
                    $provinceSelect.append(option);
                });
                
                // Handle province change to update municipalities/cities
                $('#province').change(function() {
                    var province = $(this).val();
                    var $municipalityCitySelect = $('#municipalityCity');
                    
                    // Clear current options except the first one
                    $municipalityCitySelect.empty();
                    $municipalityCitySelect.append('<option value="">Select Municipality/City</option>');
                    
                    // Get cities for the selected province
                    if (province) {
                        var cities = getCitiesByProvince(province);
                        
                        // Add city options
                        cities.forEach(function(city) {
                            var option = $('<option></option>').attr('value', city).text(city);
                            $municipalityCitySelect.append(option);
                        });
                    }
                });
            });
            
            // Handle file input changes for ID uploads
            $('#primaryIdFront').on('change', function() {
                handleFileUpload(this, 'frontPreview', 'frontPdfPreview', 'frontPreviewContainer', 'frontFileName', 'frontUploadArea');
            });
            
            $('#primaryIdBack').on('change', function() {
                handleFileUpload(this, 'backPreview', 'backPdfPreview', 'backPreviewContainer', 'backFileName', 'backUploadArea');
            });
            
            $('#primaryIdSingle').on('change', function() {
                handleFileUpload(this, 'singlePreview', 'singlePdfPreview', 'singlePreviewContainer', 'singleFileName', 'singleUploadArea');
            });
        });
        
        function removeFile(inputId, previewId, pdfPreviewId, containerId, fileNameId, uploadAreaId) {
            // Reset the file input
            const inputElement = document.getElementById(inputId);
            if (inputElement) {
                inputElement.value = '';
            }
            
            // Clear the previews
            const preview = document.getElementById(previewId);
            const pdfPreview = document.getElementById(pdfPreviewId);
            if (preview) {
                preview.src = '';
                preview.style.display = 'none';
            }
            if (pdfPreview) {
                pdfPreview.style.display = 'none';
            }
            
            // Clear the filename
            const fileNameElement = document.getElementById(fileNameId);
            if (fileNameElement) {
                fileNameElement.textContent = '';
            }
            
            // Show the upload content and hide the preview
            const uploadAreaElement = document.getElementById(uploadAreaId);
            if (uploadAreaElement) {
                const uploadContent = uploadAreaElement.querySelector('.upload-content');
                if (uploadContent) {
                    uploadContent.style.display = 'block';
                }
            }
            const container = document.getElementById(containerId);
            if (container) {
                container.style.display = 'none';
            }
        }
        
        function handleFileUpload(input, previewId, pdfPreviewId, containerId, fileNameId, uploadAreaId) {
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const preview = document.getElementById(previewId);
                    const pdfPreview = document.getElementById(pdfPreviewId);
                    const container = document.getElementById(containerId);
                    const fileName = document.getElementById(fileNameId);
                    
                    // Reset displays
                    if (preview) preview.style.display = 'none';
                    if (pdfPreview) pdfPreview.style.display = 'none';
                    
                    // Set the preview based on file type
                    if (file.type.startsWith('image/')) {
                        if (preview) {
                            preview.src = e.target.result;
                            preview.style.display = 'block';
                        }
                    } else if (file.type === 'application/pdf') {
                        if (pdfPreview) {
                            pdfPreview.style.display = 'block';
                        }
                    }
                    
                    // Show the filename
                    if (fileName) {
                        fileName.textContent = file.name;
                    }
                    
                    // Hide the upload content and show the preview
                    const uploadAreaElement = document.getElementById(uploadAreaId);
                    if (uploadAreaElement) {
                        const uploadContent = uploadAreaElement.querySelector('.upload-content');
                        if (uploadContent) {
                            uploadContent.style.display = 'none';
                        }
                    }
                    if (container) {
                        container.style.display = 'block';
                    }
                };
                
                reader.readAsDataURL(file);
            }
        }
                                        
        function updateBarangayList() {
            const province = document.getElementById('province').value;
            const municipality = document.getElementById('municipalityCity').value;
            const barangaySelect = document.getElementById('barangay');
                                                
            // Clear current options except the first one
            barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
            
            // Check if province and municipality are selected
            if (province && municipality) {
                // Get barangays for the selected municipality in the province
                const barangays = getBarangaysByCity(province, municipality);
                
                // Add barangay options
                barangays.forEach(barangay => {
                    const option = document.createElement('option');
                    option.value = barangay;
                    option.textContent = barangay;
                    barangaySelect.appendChild(option);
                });
            }
        }
        
        // Also update barangay list when municipality changes
        $(document).ready(function() {
            $('#municipalityCity').change(function() {
                updateBarangayList();
            });
            
            // Handle file input changes for all upload areas
            $('#primaryIdFront').on('change', function() {
                handleFileUpload(this, 'frontPreview', 'frontPdfPreview', 'frontPreviewContainer', 'frontFileName', 'frontUploadArea');
            });
            
            $('#primaryIdBack').on('change', function() {
                handleFileUpload(this, 'backPreview', 'backPdfPreview', 'backPreviewContainer', 'backFileName', 'backUploadArea');
            });
            
            $('#primaryIdSingle').on('change', function() {
                handleFileUpload(this, 'singlePreview', 'singlePdfPreview', 'singlePreviewContainer', 'singleFileName', 'singleUploadArea');
            });
            
            $('#registrationDocumentFile').on('change', function() {
                handleFileUpload(this, 'registrationPreview', 'registrationPdfPreview', 'registrationPreviewContainer', 'registrationFileName', 'registrationUploadArea');
            });
            
            $('#barangayClearance').on('change', function() {
                handleFileUpload(this, 'barangayPreview', 'barangayPdfPreview', 'barangayPreviewContainer', 'barangayFileName', 'barangayUploadArea');
            });
            
            $('#mayorsPermit').on('change', function() {
                handleFileUpload(this, 'mayorPreview', 'mayorPdfPreview', 'mayorPreviewContainer', 'mayorFileName', 'mayorUploadArea');
            });
            
            $('#birCertificate').on('change', function() {
                handleFileUpload(this, 'birPreview', 'birPdfPreview', 'birPreviewContainer', 'birFileName', 'birUploadArea');
            });
            
            $('#certificateUpload').on('change', function() {
                handleMultipleCertificateUploads(this);
            });
            
            // Function to handle multiple certificate uploads
            function handleMultipleCertificateUploads(input) {
                const files = input.files;
                const previewsContainer = document.getElementById('certificatePreviews');
                
                // Clear previous previews
                previewsContainer.innerHTML = '';
                
                if (files.length > 0) {
                    // Show the previews container
                    document.getElementById('certificatePreviewContainer').style.display = 'block';
                    
                    // Process each file
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        
                        // Create a wrapper for each file preview
                        const fileWrapper = document.createElement('div');
                        fileWrapper.className = 'file-preview-wrapper';
                        fileWrapper.style.cssText = 'position: relative; display: inline-block; margin: 5px; border: 1px solid #ddd; border-radius: 8px; padding: 10px; width: 180px;';
                        
                        // Create preview based on file type
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.cssText = 'width: 100%; height: 120px; object-fit: cover; border-radius: 4px;';
                                img.alt = 'Certificate Preview';
                                
                                fileWrapper.appendChild(img);
                                
                                // Add file name
                                const fileName = document.createElement('div');
                                fileName.textContent = file.name.length > 15 ? file.name.substring(0, 15) + '...' : file.name;
                                fileName.style.cssText = 'font-size: 12px; text-align: center; margin-top: 5px; overflow: hidden; text-overflow: ellipsis;';
                                fileWrapper.appendChild(fileName);
                                
                                // Add remove button
                                const removeBtn = document.createElement('button');
                                removeBtn.type = 'button';
                                removeBtn.className = 'btn btn-danger btn-sm';
                                removeBtn.style.cssText = 'position: absolute; top: -8px; right: -8px; width: 24px; height: 24px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; z-index: 10;';
                                removeBtn.innerHTML = '&times;';
                                removeBtn.onclick = function() {
                                    removeCertificateFile(file.name);
                                };
                                fileWrapper.appendChild(removeBtn);
                                
                                previewsContainer.appendChild(fileWrapper);
                            };
                            
                            reader.readAsDataURL(file);
                        } else if (file.type === 'application/pdf') {
                            // For PDF files, show PDF icon
                            const pdfIconDiv = document.createElement('div');
                            pdfIconDiv.style.cssText = 'display: flex; flex-direction: column; align-items: center; justify-content: center; height: 120px; text-align: center; background-color: #f8f9fa; border-radius: 4px;';
                            
                            const pdfIcon = document.createElement('i');
                            pdfIcon.className = 'fas fa-file-pdf fa-3x text-danger';
                            pdfIconDiv.appendChild(pdfIcon);
                            
                            const pdfLabel = document.createElement('span');
                            pdfLabel.textContent = 'PDF';
                            pdfLabel.style.cssText = 'margin-top: 5px; font-size: 12px;';
                            pdfIconDiv.appendChild(pdfLabel);
                            
                            fileWrapper.appendChild(pdfIconDiv);
                            
                            // Add file name
                            const fileName = document.createElement('div');
                            fileName.textContent = file.name.length > 15 ? file.name.substring(0, 15) + '...' : file.name;
                            fileName.style.cssText = 'font-size: 12px; text-align: center; margin-top: 5px; overflow: hidden; text-overflow: ellipsis;';
                            fileWrapper.appendChild(fileName);
                            
                            // Add remove button
                            const removeBtn = document.createElement('button');
                            removeBtn.type = 'button';
                            removeBtn.className = 'btn btn-danger btn-sm';
                            removeBtn.style.cssText = 'position: absolute; top: -8px; right: -8px; width: 24px; height: 24px; padding: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px; z-index: 10;';
                            removeBtn.innerHTML = '&times;';
                            removeBtn.onclick = function() {
                                removeCertificateFile(file.name);
                            };
                            fileWrapper.appendChild(removeBtn);
                            
                            previewsContainer.appendChild(fileWrapper);
                        }
                    }
                } else {
                    // Hide the previews container if no files
                    document.getElementById('certificatePreviewContainer').style.display = 'none';
                }
            }
            
            // Function to remove a specific certificate file
            function removeCertificateFile(fileName) {
                const fileInput = document.getElementById('certificateUpload');
                const dt = new DataTransfer();
                
                // Filter out the file to be removed
                for (let i = 0; i < fileInput.files.length; i++) {
                    if (fileInput.files[i].name !== fileName) {
                        dt.items.add(fileInput.files[i]);
                    }
                }
                
                // Update the file input
                fileInput.files = dt.files;
                
                // Re-trigger the change event to update previews
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
            
            // Function to remove all certificate files
            function removeAllCertificateFiles() {
                const fileInput = document.getElementById('certificateUpload');
                const dt = new DataTransfer();
                
                // Clear all files
                fileInput.files = dt.files;
                
                // Hide the preview container
                document.getElementById('certificatePreviewContainer').style.display = 'none';
                
                // Clear the previews
                document.getElementById('certificatePreviews').innerHTML = '';
            }
            
            // Remove the old certification checkbox event listener since we no longer have checkboxes
            // Add event listeners to update required attribute based on file uploads
            $('#certificateUpload').on('change', function() {
                // The required attribute is handled by the product category selection
                // but we can still check if files exist to adjust UI if needed
            });
            
            // Function to update certification requirements based on product category
            function updateCertificationRequirements(category) {
                const requirementsDiv = document.getElementById('certificationRequirements');
                const certList = document.getElementById('certificationList');
                
                // Clear previous list
                certList.innerHTML = '';
                
                // Show the requirements div
                requirementsDiv.style.display = 'block';
                
                // Define requirements based on product category
                let requirements = [];
                
                switch(category) {
                    case 'food_beverage':
                        requirements = [
                            'FDA License to Operate (Food)',
                            'FDA Product Registration',
                            'Halal Certification (if applicable)',
                            'Organic Certification (if applicable)',
                            'Export Certification (if exporting)'
                        ];
                        break;
                    case 'health_beauty':
                        requirements = [
                            'FDA License to Operate (Cosmetics/Sunscreens)',
                            'FDA Product Registration',
                            'Halal Certification (if applicable)',
                            'Organic Certification (if applicable)',
                            'Export Certification (if exporting)'
                        ];
                        break;
                    case 'agricultural':
                        requirements = [
                            'DA Certification (Agricultural Products)',
                            'Organic Certification (if applicable)',
                            'Export Certification (if exporting)'
                        ];
                        break;
                    case 'handicraft':
                        requirements = [
                            'Halal Certification (if applicable)',
                            'Export Certification (if exporting)'
                        ];
                        break;
                    case 'textile':
                        requirements = [
                            'Halal Certification (if applicable)',
                            'Export Certification (if exporting)'
                        ];
                        break;
                    case 'electronics':
                    case 'household':
                    case 'automotive':
                    case 'other':
                        requirements = [
                            'Export Certification (if exporting)'
                        ];
                        break;
                    default:
                        requirementsDiv.style.display = 'none';
                        return;
                }
                
                // Add each requirement to the list
                requirements.forEach(req => {
                    const li = document.createElement('li');
                    li.textContent = req;
                    certList.appendChild(li);
                });
                
                // Update required attribute on certificate upload based on whether any requirements exist
                const certificateUpload = $('#certificateUpload');
                
                if (requirements.length > 0) {
                    certificateUpload.attr('required', true);
                } else {
                    certificateUpload.removeAttr('required');
                }
            }
            
            // Initialize certification requirements on page load if a category is already selected
            var initialCategory = $('#primaryProductCategory').val();
            if (initialCategory) {
                updateCertificationRequirements(initialCategory);
            }
            
            // Handle product category change to update certification requirements
            $('#primaryProductCategory').change(function() {
                var productCategory = $(this).val();
                
                // Update certification requirements based on selected product category
                updateCertificationRequirements(productCategory);
            });
        });
    </script>
    
    <!-- Explicit initialization for sidebar toggle and dropdowns -->
    <script>
        $(document).ready(function() {
            // Initialize sidebar toggle functionality
            $("#sidebarToggle, #sidebarToggleTop").on('click', function(e) {
                $("body").toggleClass("sidebar-toggled");
                $(".sidebar").toggleClass("toggled");
                if ($(".sidebar").hasClass("toggled")) {
                    $('.sidebar .collapse').collapse('hide');
                };
            });
            
            // Ensure dropdowns are properly initialized
            setTimeout(function() {
                $('[data-toggle="dropdown"]').each(function() {
                    if (!$(this).data('bs.dropdown')) {
                        $(this).dropdown();
                    }
                });
            }, 100);
            
            // Make sure collapse functionality works
            $('.collapse').collapse({toggle: false});
        });
    </script>
    
    <!-- Autosave and Draft Management Script -->
    <script>
        // Draft saving functionality
        const DRAFT_KEY = 'vendor_application_draft';
        const SAVE_INTERVAL = 30000; // Save every 30 seconds
        
        // Function to save form data to localStorage
        function saveDraft() {
            const formData = {};
            
            // Collect text inputs, selects, and textareas
            $('#vendorApplicationForm input[type="text"], #vendorApplicationForm input[type="email"], #vendorApplicationForm input[type="tel"], #vendorApplicationForm input[type="date"], #vendorApplicationForm select, #vendorApplicationForm textarea').each(function() {
                const id = $(this).attr('id');
                const name = $(this).attr('name');
                const value = $(this).val();
                
                if (id && value) {
                    formData[id] = value;
                } else if (name && value) {
                    formData[name] = value;
                }
            });
            
            // Collect checkboxes
            $('#vendorApplicationForm input[type="checkbox"]').each(function() {
                const id = $(this).attr('id');
                const name = $(this).attr('name');
                const checked = $(this).is(':checked');
                
                if (id) {
                    formData[id] = checked;
                } else if (name) {
                    formData[name] = checked;
                }
            });
            
            // Collect radio buttons
            $('#vendorApplicationForm input[type="radio"]:checked').each(function() {
                const id = $(this).attr('id');
                const name = $(this).attr('name');
                const value = $(this).val();
                
                if (id) {
                    formData[id] = value;
                } else if (name) {
                    formData[name] = value;
                }
            });
            
            // Save signature data if exists
            const signatureData = $('#signatureData').val();
            if (signatureData) {
                formData.signatureData = signatureData;
            }
            
            // Save uploaded documents/files
            formData.uploadedFiles = {};
            
            // Save business logo
            const businessLogoInput = document.getElementById('businessLogo');
            if (businessLogoInput && businessLogoInput.files.length > 0) {
                saveFileToDraft(businessLogoInput.files[0], 'businessLogo').then(dataUrl => {
                    formData.uploadedFiles.businessLogo = {
                        name: businessLogoInput.files[0].name,
                        type: businessLogoInput.files[0].type,
                        size: businessLogoInput.files[0].size,
                        data: dataUrl
                    };
                    // Save the updated formData
                    localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
                });
            }
            
            // Save ID documents
            const idInputs = ['primaryIdSingle', 'primaryIdFront', 'primaryIdBack'];
            idInputs.forEach(inputId => {
                const input = document.getElementById(inputId);
                if (input && input.files.length > 0) {
                    saveFileToDraft(input.files[0], inputId).then(dataUrl => {
                        formData.uploadedFiles[inputId] = {
                            name: input.files[0].name,
                            type: input.files[0].type,
                            size: input.files[0].size,
                            data: dataUrl
                        };
                        // Save the updated formData
                        localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
                    });
                }
            });
            
            // Save registration document
            const regDocInput = document.getElementById('registrationDocumentFile');
            if (regDocInput && regDocInput.files.length > 0) {
                saveFileToDraft(regDocInput.files[0], 'registrationDocumentFile').then(dataUrl => {
                    formData.uploadedFiles.registrationDocumentFile = {
                        name: regDocInput.files[0].name,
                        type: regDocInput.files[0].type,
                        size: regDocInput.files[0].size,
                        data: dataUrl
                    };
                    // Save the updated formData
                    localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
                });
            }
            
            // Save LGU permits
            const permitInputs = ['barangayClearance', 'mayorsPermit'];
            permitInputs.forEach(inputId => {
                const input = document.getElementById(inputId);
                if (input && input.files.length > 0) {
                    saveFileToDraft(input.files[0], inputId).then(dataUrl => {
                        formData.uploadedFiles[inputId] = {
                            name: input.files[0].name,
                            type: input.files[0].type,
                            size: input.files[0].size,
                            data: dataUrl
                        };
                        // Save the updated formData
                        localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
                    });
                }
            });
            
            // Save BIR certificate
            const birInput = document.getElementById('birCertificate');
            if (birInput && birInput.files.length > 0) {
                saveFileToDraft(birInput.files[0], 'birCertificate').then(dataUrl => {
                    formData.uploadedFiles.birCertificate = {
                        name: birInput.files[0].name,
                        type: birInput.files[0].type,
                        size: birInput.files[0].size,
                        data: dataUrl
                    };
                    // Save the updated formData
                    localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
                });
            }
            
            // Save certificate uploads
            const certInput = document.getElementById('certificateUpload');
            if (certInput && certInput.files.length > 0) {
                const certFiles = [];
                const promises = [];
                
                for (let i = 0; i < certInput.files.length; i++) {
                    const file = certInput.files[i];
                    const promise = saveFileToDraft(file, `certificate_${i}`);
                    promises.push(promise);
                    
                    promise.then(dataUrl => {
                        certFiles.push({
                            name: file.name,
                            type: file.type,
                            size: file.size,
                            data: dataUrl
                        });
                    });
                }
                
                Promise.all(promises).then(() => {
                    formData.uploadedFiles.certificates = certFiles;
                    // Save the updated formData
                    localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
                });
            }
            
            // Save to localStorage (immediate fields)
            localStorage.setItem(DRAFT_KEY, JSON.stringify(formData));
            
            // Show save confirmation
            showDraftSaved();
        }
        
        // Function to restore form data from localStorage
        function restoreDraft() {
            const savedData = localStorage.getItem(DRAFT_KEY);
            if (!savedData) return;
            
            try {
                const formData = JSON.parse(savedData);
                
                // Restore text inputs, selects, and textareas
                Object.keys(formData).forEach(key => {
                    const element = $(`#${key}`);
                    if (element.length > 0) {
                        if (element.is('input[type="checkbox"]')) {
                            element.prop('checked', formData[key]);
                        } else if (element.is('input[type="radio"]')) {
                            $(`input[name="${element.attr('name')}"][value="${formData[key]}"]`).prop('checked', true);
                        } else {
                            element.val(formData[key]);
                        }
                    } else {
                        // Try by name for elements without id
                        const nameElement = $(`[name="${key}"]`);
                        if (nameElement.length > 0 && !nameElement.attr('id')) {
                            if (nameElement.is('input[type="checkbox"]')) {
                                nameElement.prop('checked', formData[key]);
                            } else {
                                nameElement.val(formData[key]);
                            }
                        }
                    }
                });
                
                // Trigger change events for dependent fields
                $('#province').trigger('change');
                $('#municipalityCity').trigger('change');
                $('#primaryProductCategory').trigger('change');
                $('#primaryIdType').trigger('change');
                
                // Restore uploaded files
                if (formData.uploadedFiles) {
                    setTimeout(() => {
                        restoreUploadedFiles(formData.uploadedFiles);
                    }, 500); // Small delay to ensure DOM is ready
                }
                
                console.log('Draft restored successfully');
            } catch (e) {
                console.error('Error restoring draft:', e);
            }
        }
        
        // Helper function to convert file to data URL
        function saveFileToDraft(file, fieldName) {
            return new Promise((resolve, reject) => {
                if (!file) {
                    resolve(null);
                    return;
                }
                
                // Check file size (limit to 5MB for localStorage)
                if (file.size > 5 * 1024 * 1024) {
                    console.warn(`File ${file.name} is too large for draft saving. Max 5MB.`);
                    resolve(null);
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    resolve(e.target.result);
                };
                reader.onerror = function(error) {
                    console.error('Error reading file:', error);
                    resolve(null);
                };
                reader.readAsDataURL(file);
            });
        }
        
        // Function to restore uploaded files
        function restoreUploadedFiles(filesData) {
            if (!filesData) return;
            
            Object.keys(filesData).forEach(fieldId => {
                const fileInfo = filesData[fieldId];
                
                if (fieldId === 'certificates' && Array.isArray(fileInfo)) {
                    // Handle multiple certificate files
                    restoreCertificateFiles(fileInfo);
                } else if (fileInfo && fileInfo.data) {
                    // Handle single file
                    restoreSingleFile(fieldId, fileInfo);
                }
            });
        }
        
        // Function to restore a single file
        function restoreSingleFile(fieldId, fileInfo) {
            const inputElement = document.getElementById(fieldId);
            if (!inputElement) return;
            
            // Create a blob from data URL
            fetch(fileInfo.data)
                .then(response => response.blob())
                .then(blob => {
                    const file = new File([blob], fileInfo.name, { type: fileInfo.type });
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    inputElement.files = dataTransfer.files;
                    
                    // Trigger the change event to update previews
                    const event = new Event('change', { bubbles: true });
                    inputElement.dispatchEvent(event);
                })
                .catch(error => {
                    console.error('Error restoring file:', error);
                });
        }
        
        // Function to restore certificate files
        function restoreCertificateFiles(certFiles) {
            const certInput = document.getElementById('certificateUpload');
            if (!certInput || !certFiles.length) return;
            
            const dataTransfer = new DataTransfer();
            
            certFiles.forEach(fileInfo => {
                fetch(fileInfo.data)
                    .then(response => response.blob())
                    .then(blob => {
                        const file = new File([blob], fileInfo.name, { type: fileInfo.type });
                        dataTransfer.items.add(file);
                        
                        // When all files are added, update the input
                        if (dataTransfer.files.length === certFiles.length) {
                            certInput.files = dataTransfer.files;
                            
                            // Trigger the change event to update previews
                            const event = new Event('change', { bubbles: true });
                            certInput.dispatchEvent(event);
                        }
                    })
                    .catch(error => {
                        console.error('Error restoring certificate file:', error);
                    });
            });
        }
        
        // Function to show draft saved confirmation
        function showDraftSaved() {
            const statusDiv = $('#draftStatus');
            statusDiv.fadeIn().delay(2000).fadeOut();
        }
        
        // Function to clear draft
        function clearDraft() {
            localStorage.removeItem(DRAFT_KEY);
        }
        
        // Set up event listeners
        $(document).ready(function() {
            // Restore draft on page load
            restoreDraft();
            
            // Set up auto-save interval
            setInterval(saveDraft, SAVE_INTERVAL);
            
            // Save on form changes (debounced)
            let saveTimeout;
            $('#vendorApplicationForm').on('input change', 'input, select, textarea', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(saveDraft, 1000);
            });
            
            // Manual save button
            $('#saveDraftBtn').on('click', function() {
                saveDraft();
            });
            
            // Clear draft on successful form submission
            $('#vendorApplicationForm').on('submit', function(e) {
                // Only show face verification if form is valid and we're not on the approved page
                const signatureData = $('#signatureData').val();
                if (signatureData && !$('body').hasClass('application-approved')) {
                    e.preventDefault();
                    showFaceVerification();
                    return false;
                }
                
                // Only clear if form is valid
                if (this.checkValidity()) {
                    clearDraft();
                }
            });
            
            // Save before page unload
            $(window).on('beforeunload', function() {
                saveDraft();
            });
        });
        
        // Face Verification System
        // All face verification functions moved inside document.ready for proper initialization
        
        // Function to show face verification modal
        function showFaceVerification() {
            $('#faceVerificationModal').modal('show');
            
            // Initialize camera after modal is shown
            setTimeout(initFaceVerification, 500);
        }
        
        // Initialize face verification
        async function initFaceVerification() {
            const video = document.getElementById('video');
            
            try {
                videoStream = await navigator.mediaDevices.getUserMedia({ 
                    video: { facingMode: 'user' }, 
                    audio: false 
                });
                video.srcObject = videoStream;
                
                // Start blink detection after a short delay
                setTimeout(startBlinkDetection, 1000);
            } catch (err) {
                console.error('Error accessing camera:', err);
                $('#verificationMessage').html(
                    '<div class="alert alert-danger">Camera access denied. Please enable camera permissions to proceed with verification.</div>');
            }
        }
        
        // Start blink detection
        function startBlinkDetection() {
            blinkDetectionActive = true;
            $('#blinkIndicator').show();
            
            // Simulate blink detection (in a real implementation, this would use computer vision)
            // For demo purposes, we'll trigger blink detection randomly
            const blinkInterval = setInterval(() => {
                if (blinkDetectionActive && Math.random() > 0.7) {
                    triggerBlinkAnimation();
                }
            }, 2000);
            
            // Stop blink detection after 30 seconds
            setTimeout(() => {
                clearInterval(blinkInterval);
                if (blinkDetectionActive) {
                    stopBlinkDetection();
                }
            }, 30000);
        }
        
        // Trigger blink animation
        function triggerBlinkAnimation() {
            const blinkAnimation = document.querySelector('.blink-animation');
            blinkAnimation.classList.add('blink-active');
            
            setTimeout(() => {
                blinkAnimation.classList.remove('blink-active');
                blinkDetected = true;
                showBlinkSuccess();
            }, 800);
        }
        
        // Show blink detection success and auto-capture
        function showBlinkSuccess() {
            const blinkIndicator = document.getElementById('blinkIndicator');
            const blinkText = blinkIndicator.querySelector('.blink-text');
            
            blinkText.textContent = 'Liveness verified! Capturing face...';
            blinkText.style.color = '#28a745';
            blinkText.style.fontWeight = 'bold';
            
            // Auto-capture after a brief delay to show success message
            setTimeout(() => {
                autoCaptureFace();
            }, 1500);
        }
        
        // Automatic face capture function with brightness detection
        function autoCaptureFace() {
            const video = document.getElementById('video');
            const canvas = document.getElementById('canvas');
            const ctx = canvas.getContext('2d');
            
            // Capture the image
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            // Check brightness before proceeding
            const brightnessResult = checkImageBrightness(canvas);
            
            if (!brightnessResult.isBrightEnough) {
                // Show error message for dark image
                $('#verificationMessage').html(
                    `<div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Insufficient Lighting Detected!</strong><br>
                        Please improve lighting conditions and ensure your face is well-lit before capture.<br>
                        <small>Current brightness: ${Math.round(brightnessResult.averageBrightness)}% (Minimum required: 30%)</small>
                    </div>`
                );
                
                // Reset blink detection to allow retry
                blinkDetected = false;
                const blinkIndicator = document.getElementById('blinkIndicator');
                const blinkText = blinkIndicator.querySelector('.blink-text');
                blinkText.textContent = 'Blink your eyes to verify liveness';
                blinkText.style.color = 'white';
                blinkText.style.fontWeight = 'normal';
                
                // Restart blink detection
                setTimeout(startBlinkDetection, 2000);
                return;
            }
            
            // Proceed with capture if brightness is adequate
            const imageData = canvas.toDataURL('image/png');
            document.getElementById('verificationImage').src = imageData;
            $('#verificationPreview').show();
            
            // Store the face verification image data in a hidden input
            let faceImageDataInput = document.getElementById('faceVerificationImageData');
            if (!faceImageDataInput) {
                faceImageDataInput = document.createElement('input');
                faceImageDataInput.type = 'hidden';
                faceImageDataInput.id = 'faceVerificationImageData';
                faceImageDataInput.name = 'face_verification_image_data';
                document.getElementById('vendorApplicationForm').appendChild(faceImageDataInput);
            }
            faceImageDataInput.value = imageData;
            
            // Show loading indicator for automatic verification
            $('#loadingSpinner').show();
            $('#verificationMessage').html('<div class="alert alert-info">Verifying identity and liveness...</div>');
            
            // Automatically verify after a short delay
            setTimeout(() => {
                // In a real implementation, this would send the captured image to a verification service
                // For this demo, we'll simulate a verification process
                
                // Stop camera stream
                if (videoStream) {
                    const tracks = videoStream.getTracks();
                    tracks.forEach(track => track.stop());
                }
                
                // Show success message with liveness confirmation
                $('#loadingSpinner').hide();
                $('#verificationMessage').html('<div class="alert alert-success"><i class="fas fa-check-circle mr-2"></i>Identity and liveness verified successfully!</div>');
                
                // Submit the form after verification
                setTimeout(() => {
                    document.getElementById('vendorApplicationForm').submit();
                    
                    // Close modal after success
                    $('#faceVerificationModal').modal('hide');
                }, 1000);
            }, 1500); // Simulate verification time
        }
        
        // Function to check image brightness
        function checkImageBrightness(canvas) {
            const ctx = canvas.getContext('2d');
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const data = imageData.data;
            
            let totalBrightness = 0;
            let pixelCount = 0;
            
            // Sample pixels to calculate average brightness
            // Sample every 10th pixel for performance
            for (let i = 0; i < data.length; i += 40) { // 40 = 10 pixels * 4 (RGBA)
                const r = data[i];
                const g = data[i + 1];
                const b = data[i + 2];
                
                // Convert RGB to perceived brightness (luminance)
                const brightness = 0.299 * r + 0.587 * g + 0.114 * b;
                totalBrightness += brightness;
                pixelCount++;
            }
            
            // Calculate average brightness (0-255 scale)
            const averageBrightness = totalBrightness / pixelCount;
            
            // Convert to percentage (0-100%)
            const brightnessPercentage = (averageBrightness / 255) * 100;
            
            // Minimum brightness threshold (30%)
            const minBrightness = 30;
            
            return {
                isBrightEnough: brightnessPercentage >= minBrightness,
                averageBrightness: brightnessPercentage,
                threshold: minBrightness
            };
        }
        
        // Stop blink detection
        function stopBlinkDetection() {
            blinkDetectionActive = false;
            $('#blinkIndicator').hide();
        }
        
        // Close modal cleanup
        $('#faceVerificationModal').on('hidden.bs.modal', function () {
            // Stop camera stream when modal is closed
            if (videoStream) {
                const tracks = videoStream.getTracks();
                tracks.forEach(track => track.stop());
            }
            
            // Reset blink detection state
            blinkDetected = false;
            blinkDetectionActive = false;
            stopBlinkDetection();
            
            // Reset verification message
            $('#verificationMessage').html('');
        });
        
        // File Upload Event Handlers
        
        // Generic file upload handler
        function handleFileUpload(inputId, previewId, pdfPreviewId, containerId, fileNameId, uploadAreaId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            const pdfPreview = document.getElementById(pdfPreviewId);
            const container = document.getElementById(containerId);
            const fileName = document.getElementById(fileNameId);
            const uploadArea = document.getElementById(uploadAreaId);
            
            if (input && input.files && input.files[0]) {
                const file = input.files[0];
                
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please upload a valid file (JPG, PNG, PDF).');
                    input.value = '';
                    return;
                }
                
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB.');
                    input.value = '';
                    return;
                }
                
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (file.type.startsWith('image/')) {
                        // Handle image files
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                        if (pdfPreview) pdfPreview.style.display = 'none';
                    } else if (file.type === 'application/pdf') {
                        // Handle PDF files
                        if (pdfPreview) {
                            pdfPreview.style.display = 'block';
                            preview.style.display = 'none';
                        }
                    }
                    
                    // Show filename
                    if (fileName) {
                        fileName.textContent = file.name;
                        fileName.style.display = 'block';
                    }
                    
                    // Show container
                    if (container) container.style.display = 'block';
                    
                    // Save draft after file upload
                    setTimeout(saveDraft, 500);
                };
                
                reader.readAsDataURL(file);
            }
        }
        
        // Remove file function
        function removeFile(inputId, previewId, pdfPreviewId, containerId, fileNameId, uploadAreaId) {
            // Clear the file input
            const input = document.getElementById(inputId);
            if (input) input.value = '';
            
            // Hide previews
            const preview = document.getElementById(previewId);
            if (preview) preview.style.display = 'none';
            
            const pdfPreview = document.getElementById(pdfPreviewId);
            if (pdfPreview) pdfPreview.style.display = 'none';
            
            // Hide filename
            const fileName = document.getElementById(fileNameId);
            if (fileName) fileName.style.display = 'none';
            
            // Hide container
            const container = document.getElementById(containerId);
            if (container) container.style.display = 'none';
            
            // Save draft after file removal
            setTimeout(saveDraft, 100);
        }
        
        // Add event listeners for all file inputs
        $(document).ready(function() {
            // Business logo upload
            $('#businessLogo').on('change', function() {
                const file = this.files[0];
                if (file) {
                    // Validate file type
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                    if (!allowedTypes.includes(file.type)) {
                        alert('Please upload a valid image file (JPG, PNG, GIF).');
                        this.value = '';
                        return;
                    }
                    
                    // Validate file size (2MB max)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('File size must be less than 2MB.');
                        this.value = '';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#logoPreview').attr('src', e.target.result).show();
                        $('#logoPlaceholderContent').hide();
                        $('#logoFileName').text(file.name).show();
                        $('#removeLogoBtn').show();
                        
                        // Save draft
                        setTimeout(saveDraft, 500);
                    };
                    reader.readAsDataURL(file);
                }
            });
            
            // ID uploads
            $('#primaryIdSingle').on('change', function() {
                handleFileUpload('primaryIdSingle', 'singlePreview', 'singlePdfPreview', 'singlePreviewContainer', 'singleFileName', 'singleUploadArea');
            });
            
            $('#primaryIdFront').on('change', function() {
                handleFileUpload('primaryIdFront', 'frontPreview', 'frontPdfPreview', 'frontPreviewContainer', 'frontFileName', 'frontUploadArea');
            });
            
            $('#primaryIdBack').on('change', function() {
                handleFileUpload('primaryIdBack', 'backPreview', 'backPdfPreview', 'backPreviewContainer', 'backFileName', 'backUploadArea');
            });
            
            // Registration document
            $('#registrationDocumentFile').on('change', function() {
                handleFileUpload('registrationDocumentFile', 'registrationPreview', 'registrationPdfPreview', 'registrationPreviewContainer', 'registrationFileName', 'registrationUploadArea');
            });
            
            // LGU permits
            $('#barangayClearance').on('change', function() {
                handleFileUpload('barangayClearance', 'barangayPreview', 'barangayPdfPreview', 'barangayPreviewContainer', 'barangayFileName', 'barangayUploadArea');
            });
            
            $('#mayorsPermit').on('change', function() {
                handleFileUpload('mayorsPermit', 'mayorPreview', 'mayorPdfPreview', 'mayorPreviewContainer', 'mayorFileName', 'mayorUploadArea');
            });
            
            // BIR certificate
            $('#birCertificate').on('change', function() {
                handleFileUpload('birCertificate', 'birPreview', 'birPdfPreview', 'birPreviewContainer', 'birFileName', 'birUploadArea');
            });
            
            // Certificate uploads
            $('#certificateUpload').on('change', function() {
                // Handle multiple certificate files
                if (this.files.length > 0) {
                    $('#certificatePreviewContainer').show();
                    const previewsContainer = document.getElementById('certificatePreviews');
                    previewsContainer.innerHTML = '';
                    
                    for (let i = 0; i < this.files.length; i++) {
                        const file = this.files[i];
                        
                        // Create preview wrapper
                        const fileWrapper = document.createElement('div');
                        fileWrapper.className = 'file-preview-wrapper';
                        fileWrapper.style.cssText = 'position: relative; display: inline-block; margin: 5px; border: 1px solid #ddd; border-radius: 8px; padding: 10px; width: 180px;';
                        
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.style.cssText = 'width: 100%; height: 120px; object-fit: cover; border-radius: 4px;';
                                img.alt = 'Certificate Preview';
                                fileWrapper.appendChild(img);
                                
                                // Add filename
                                const fileName = document.createElement('div');
                                fileName.textContent = file.name.length > 15 ? file.name.substring(0, 15) + '...' : file.name;
                                fileName.style.cssText = 'font-size: 12px; text-align: center; margin-top: 5px; overflow: hidden; text-overflow: ellipsis;';
                                fileWrapper.appendChild(fileName);
                                
                                previewsContainer.appendChild(fileWrapper);
                            };
                            reader.readAsDataURL(file);
                        } else if (file.type === 'application/pdf') {
                            // PDF preview
                            const pdfIconDiv = document.createElement('div');
                            pdfIconDiv.style.cssText = 'display: flex; flex-direction: column; align-items: center; justify-content: center; height: 120px; text-align: center; background-color: #f8f9fa; border-radius: 4px;';
                            
                            const pdfIcon = document.createElement('i');
                            pdfIcon.className = 'fas fa-file-pdf fa-3x text-danger';
                            pdfIconDiv.appendChild(pdfIcon);
                            
                            const pdfLabel = document.createElement('span');
                            pdfLabel.textContent = 'PDF';
                            pdfLabel.style.cssText = 'margin-top: 5px; font-size: 12px;';
                            pdfIconDiv.appendChild(pdfLabel);
                            
                            fileWrapper.appendChild(pdfIconDiv);
                            
                            // Add filename
                            const fileName = document.createElement('div');
                            fileName.textContent = file.name.length > 15 ? file.name.substring(0, 15) + '...' : file.name;
                            fileName.style.cssText = 'font-size: 12px; text-align: center; margin-top: 5px; overflow: hidden; text-overflow: ellipsis;';
                            fileWrapper.appendChild(fileName);
                            
                            previewsContainer.appendChild(fileWrapper);
                        }
                    }
                    
                    // Save draft
                    setTimeout(saveDraft, 1000);
                }
            });
        });
    </script>

</body>

</html>
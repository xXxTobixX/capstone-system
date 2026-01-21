<?php 
include 'admin-header.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$vendor_id = $_GET['id'] ?? null;

if (!$vendor_id) {
    header("Location: vendor-approvals.php");
    exit();
}

require_once '../config/database.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM vendor_applications WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
$vendor = $result->fetch_assoc();

if (!$vendor) {
    header("Location: vendor-approvals.php");
    exit();
}

include 'admin-sidebar.php';
?>

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        <?php include 'admin-topbar.php'; ?>
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Vendor Details</h1>
                <a href="vendor-approvals.php" class="btn btn-primary">Back to Approvals</a>
            </div>

            <!-- Business Info Section -->
            <div class="row mb-4">
                <div class="col-xl-3 col-lg-4 mb-4 mb-lg-0 text-center">
                    <div class="card h-100 shadow">
                        <div class="card-body d-flex flex-column align-items-center justify-content-center p-4">
                            <?php if (!empty($vendor['business_logo'])): ?>
                                <?php $logo_path = $vendor['business_logo']; ?>
                                <?php 
                                // Handle file path resolution properly - convert relative path to absolute for file check
                                $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $logo_path), '/');
                                ?>
                                <?php if (file_exists($full_path)): ?>
                                    <img src="<?php echo $logo_path; ?>" alt="Business Logo" class="img-fluid rounded mb-3" style="max-height: 150px; max-width: 150px; object-fit: contain;">
                                <?php else: ?>
                                    <div class="bg-gray-200 rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                        <i class="fas fa-store fa-2x text-gray-400"></i>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="bg-gray-200 rounded-circle d-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                    <i class="fas fa-store fa-2x text-gray-400"></i>
                                </div>
                            <?php endif; ?>
                            <h5 class="font-weight-bold text-gray-800"><?php echo htmlspecialchars($vendor['vendor_name']); ?></h5>
                            <h6 class="text-primary"><?php echo htmlspecialchars($vendor['business_store_name']); ?></h6>
                            <p class="mb-0"><?php echo ucfirst(str_replace('_', ' ', $vendor['business_type'])); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">

                    <!-- Contact Details Section -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Contact Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-envelope text-primary mt-1 mr-2"></i>
                                        <div>
                                            <h6 class="font-weight-bold text-gray-800">Email Address</h6>
                                            <p class="mb-0"><?php echo htmlspecialchars($vendor['email_address']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-phone text-primary mt-1 mr-2"></i>
                                        <div>
                                            <h6 class="font-weight-bold text-gray-800">Mobile Number</h6>
                                            <p class="mb-0"><?php echo htmlspecialchars($vendor['mobile_country_code'] . ' ' . $vendor['mobile_no']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-mobile-alt text-primary mt-1 mr-2"></i>
                                        <div>
                                            <h6 class="font-weight-bold text-gray-800">Alternative Number</h6>
                                            <p class="mb-0"><?php echo !empty($vendor['alt_contact_number']) ? htmlspecialchars($vendor['alt_country_code'] . ' ' . $vendor['alt_contact_number']) : 'N/A'; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Information Section -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Address Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-home text-primary mt-1 mr-2"></i>
                                        <div>
                                            <h6 class="font-weight-bold text-gray-800">Business/Store Address</h6>
                                            <p class="mb-0"><?php echo htmlspecialchars($vendor['house_street']); ?></p>
                                            <p class="mb-0"><?php echo htmlspecialchars($vendor['barangay']); ?></p>
                                            <p class="mb-0"><?php echo htmlspecialchars($vendor['municipality_city'] . ', ' . $vendor['province'] . ' ' . $vendor['zip_code']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-industry text-primary mt-1 mr-2"></i>
                                        <div>
                                            <h6 class="font-weight-bold text-gray-800">Production Address</h6>
                                            <p class="mb-0"><?php echo $vendor['same_as_production'] == 1 ? 'Same as Business Address' : htmlspecialchars($vendor['production_address']); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Uploaded Documents Section -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Uploaded Documents</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Primary ID (Front)</h6>
                                <?php if (!empty($vendor['primary_id_front'])): ?>
                                    <?php $file_path = $vendor['primary_id_front']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $file_path), '/'); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $file_path; ?>" alt="Primary ID Front" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Primary ID (Back)</h6>
                                <?php if (!empty($vendor['primary_id_back'])): ?>
                                    <?php $file_path = $vendor['primary_id_back']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $file_path), '/'); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $file_path; ?>" alt="Primary ID Back" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">
                                    <?php 
                                    $reg_doc_display = 'Business Registration';
                                    switch($vendor['registration_document']) {
                                        case 'dti':
                                            $reg_doc_display = 'DTI Certificate';
                                            break;
                                        case 'sec':
                                            $reg_doc_display = 'SEC Registration';
                                            break;
                                        case 'cda':
                                            $reg_doc_display = 'CDA Certificate';
                                            break;
                                        default:
                                            $reg_doc_display = 'Business Registration';
                                    }
                                    echo $reg_doc_display; 
                                    ?>
                                </h6>
                                <?php if (!empty($vendor['registration_document_file'])): ?>
                                    <?php $file_path = $vendor['registration_document_file']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $file_path), '/'); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $file_path; ?>" alt="<?php echo $reg_doc_display; ?>" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Barangay Clearance</h6>
                                <?php if (!empty($vendor['barangay_clearance'])): ?>
                                    <?php $file_path = $vendor['barangay_clearance']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $file_path), '/'); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $file_path; ?>" alt="Barangay Clearance" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Mayor's Permit</h6>
                                <?php if (!empty($vendor['mayors_permit'])): ?>
                                    <?php $file_path = $vendor['mayors_permit']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $file_path), '/'); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $file_path; ?>" alt="Mayor's Permit" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">BIR Certificate</h6>
                                <?php if (!empty($vendor['bir_certificate'])): ?>
                                    <?php $file_path = $vendor['bir_certificate']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/' . ltrim(str_replace('../', '', $file_path), '/'); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $file_path; ?>" alt="BIR Certificate" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $file_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Digital Signature</h6>
                                <?php if (!empty($vendor['signature_image'])): ?>
                                    <?php $file_path = $vendor['signature_image']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/uploads/signatures/' . basename($file_path); ?>
                                    <?php $display_path = '../uploads/signatures/' . basename($file_path); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                            <img src="<?php echo $display_path; ?>" alt="Digital Signature" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                        </div>
                                        <a href="<?php echo $display_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No signature uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Face Verification</h6>
                                <?php if (!empty($vendor['face_verification_image'])): ?>
                                    <?php $file_path = $vendor['face_verification_image']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/uploads/face-verifications/' . basename($file_path); ?>
                                    <?php $display_path = '../uploads/face-verifications/' . basename($file_path); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                            <img src="<?php echo $display_path; ?>" alt="Face Verification" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                        </div>
                                        <a href="<?php echo $display_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                    <?php else: ?>
                                        <p class="text-muted">File not found</p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No face verification captured</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4 text-center mb-4">
                            <div class="border rounded p-3 h-100 d-flex flex-column">
                                <h6 class="font-weight-bold text-gray-800">Certificate Upload</h6>
                                <?php if (!empty($vendor['certificate_upload'])): ?>
                                    <?php $file_path = $vendor['certificate_upload']; ?>
                                    <?php $full_path = $_SERVER['DOCUMENT_ROOT'] . '/capstone-system/uploads/certificates/' . basename($file_path); ?>
                                    <?php $display_path = '../uploads/certificates/' . basename($file_path); ?>
                                    <?php if (file_exists($full_path)): ?>
                                        <?php if (strtolower(pathinfo($file_path, PATHINFO_EXTENSION)) === 'pdf'): ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <i class="fas fa-file-pdf fa-3x text-danger"></i>
                                            </div>
                                            <a href="<?php echo $display_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View PDF</a>
                                        <?php else: ?>
                                            <div class="text-center mb-2 flex-grow-1 d-flex align-items-center justify-content-center" style="min-height: 150px;">
                                                <img src="<?php echo $display_path; ?>" alt="Certificate Upload" class="img-fluid rounded" style="max-height: 150px; object-fit: contain;">
                                            </div>
                                            <a href="<?php echo $display_path; ?>" target="_blank" class="btn btn-sm btn-primary mt-2">View Full Size</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <p class="text-muted">File not found at: <?php echo htmlspecialchars($full_path); ?></p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-muted">No file uploaded</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agreement Information Section -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Agreement Information</h6>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-gray-800">Standard Vendor Agreement</h6>
                    <p class="mb-4">Agreement No. <?php echo $vendor['id']; ?></p>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-calendar-check fa-2x text-primary mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Effective Date</h6>
                                <p class="mb-0"><?php echo date('M j, Y', strtotime($vendor['created_at'])); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-calendar-times fa-2x text-warning mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Expiration Date</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as expiration date not in DB -->
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-pen-fancy fa-2x text-success mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Signed Date</h6>
                                <p class="mb-0"><?php echo htmlspecialchars($vendor['date_submitted']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-percentage fa-2x text-info mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Payment Terms</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as payment terms not in DB -->
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-shipping-fast fa-2x text-info mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Delivery Terms</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as delivery terms not in DB -->
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-box-open fa-2x text-info mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Minimum Order</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as minimum order not in DB -->
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Termination Notice</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as termination notice not in DB -->
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-sync-alt fa-2x text-success mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Auto Renewal</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as auto renewal not in DB -->
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-file-contract fa-2x text-secondary mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Discount Order</h6>
                                <p class="mb-0">-</p> <!-- Placeholder as discount order not in DB -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Terms & Conditions Section -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Terms & Conditions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-user-edit fa-2x text-primary mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Signed By</h6>
                                <p class="mb-0"><?php echo htmlspecialchars($vendor['vendor_name']); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 text-center h-100 d-flex flex-column justify-content-center">
                                <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                                <h6 class="font-weight-bold text-gray-800">Approved By</h6>
                                <p class="mb-0">Administrator</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Section -->
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <?php if ($vendor['status'] === 'pending'): ?>
                        <button class="btn btn-success btn-lg approve-btn mr-2" data-id="<?php echo $vendor['id']; ?>">Approve</button>
                        <button class="btn btn-danger btn-lg reject-btn ml-2" data-id="<?php echo $vendor['id']; ?>">Reject</button>
                    <?php else: ?>
                        <p><strong>Current Status:</strong> 
                            <span class="badge badge-<?php echo $vendor['status'] === 'approved' ? 'success' : 'danger'; ?>">
                                <?php echo ucfirst($vendor['status']); ?>
                            </span>
                        </p>
                    <?php endif; ?>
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
            <div class="modal-body" id="statusModalBody">
                <div id="confirmMessage">Are you sure you want to perform this action?</div>
                <div id="rejectionReasonSection" style="display:none; margin-top: 15px;">
                    <label for="rejectionReason">Rejection Reason:</label>
                    <textarea id="rejectionReason" class="form-control" rows="3" placeholder="Enter reason for rejection..."></textarea>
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

<script>
$(document).ready(function() {
    // Approve button click handler
    $('.approve-btn').click(function() {
        var vendorId = $(this).data('id');
        $('#statusModalLabel').text('Approve Vendor');
        $('#confirmMessage').text('Are you sure you want to approve this vendor application?');
        $('#rejectionReasonSection').hide();
        $('#rejectionReason').val('');
        $('#confirmStatusBtn').removeClass('btn-danger').addClass('btn-success').text('Approve');
        $('#confirmStatusBtn').data('action', 'approved').data('vendor-id', vendorId);
        $('#statusModal').modal('show');
    });

    // Reject button click handler
    $('.reject-btn').click(function() {
        var vendorId = $(this).data('id');
        $('#statusModalLabel').text('Reject Vendor');
        $('#confirmMessage').text('Please provide a reason for rejecting this vendor application:');
        $('#rejectionReasonSection').show();
        $('#rejectionReason').val('').focus();
        $('#confirmStatusBtn').removeClass('btn-success').addClass('btn-danger').text('Reject');
        $('#confirmStatusBtn').data('action', 'rejected').data('vendor-id', vendorId);
        $('#statusModal').modal('show');
    });

    // Confirm status change
    $('#confirmStatusBtn').click(function() {
        var action = $('#confirmStatusBtn').data('action');
        var vendorId = $('#confirmStatusBtn').data('vendor-id');
        var rejectionReason = '';
        
        if(action === 'reject') {
            rejectionReason = $('#rejectionReason').val().trim();
            if(rejectionReason === '') {
                alert('Please enter a reason for rejection.');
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
            success: function(response) {
                if(response.success) {
                    // Show success message and redirect back to approvals
                    alert('Vendor status updated successfully.');
                    window.location.href = 'vendor-approvals.php';
                } else {
                    alert('Operation failed: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.log('Error details:', xhr.responseText, status, error);
                alert('Connection error: Unable to update vendor status. Please check your connection and try again.');
            }
        });

        $('#statusModal').modal('hide');
    });
});
</script>

</body>

</html>
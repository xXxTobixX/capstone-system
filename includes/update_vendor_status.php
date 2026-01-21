<?php
require_once 'utils.php';
require_once '../config/database.php';

header('Content-Type: application/json');

// Check if user is admin
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $status = $_POST['status'] ?? null;
    $rejection_reason = $_POST['rejection_reason'] ?? '';
    
    if (!$id || !$status) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        exit();
    }
    
    if ($status !== 'approved' && $status !== 'rejected') {
        echo json_encode(['success' => false, 'message' => 'Invalid status value']);
        exit();
    }
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit();
    }
    
    // Update vendor application status with rejection reason if rejected
    if ($status === 'rejected') {
        $stmt = $conn->prepare("UPDATE vendor_applications SET status = ?, rejection_reason = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ssi", $status, $rejection_reason, $id);
    } else {
        // When approving or changing to any other status, clear the rejection reason
        $stmt = $conn->prepare("UPDATE vendor_applications SET status = ?, rejection_reason = NULL, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
    }
    
    if ($stmt->execute()) {
        // If approved, we might want to perform additional actions
        if ($status === 'approved') {
            // Could send notification to vendor, activate account, etc.
        }
        
        echo json_encode(['success' => true, 'message' => 'Vendor status updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update vendor status']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
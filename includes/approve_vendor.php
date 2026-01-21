<?php
require_once 'utils.php';
require_once '../config/database.php';

// Check if user is admin
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Update vendor application status to approved
    $stmt = $conn->prepare("UPDATE vendor_applications SET status = 'approved', updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        // Redirect back to vendor list with success message
        $_SESSION['message'] = 'Vendor application approved successfully.';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Failed to approve vendor application.';
        $_SESSION['message_type'] = 'error';
    }
    
    $stmt->close();
    $conn->close();
    
    header('Location: ../administrator/vendor-list.php');
    exit();
} else {
    header('Location: ../administrator/vendor-list.php');
    exit();
}
?>
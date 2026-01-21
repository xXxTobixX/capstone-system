<?php
require_once '../config/database.php';

header('Content-Type: application/json');

try {
    $pdo = getConnection(); // Use the function defined in database.php
    
    if (isset($_GET['id'])) {
        // Get a single admin by ID (for editing)
        $admin_id = (int)$_GET['id'];
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, created_at FROM admins WHERE id = ?");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin) {
            echo json_encode(['success' => true, 'data' => [$admin]]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Admin not found']);
        }
    } else {
        // Get all admins from the admins table
        $stmt = $pdo->query("SELECT id, first_name, last_name, email, created_at FROM admins ORDER BY created_at DESC");
        $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $admins]);
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
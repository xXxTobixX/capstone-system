<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_POST['action']) || $_POST['action'] !== 'update') {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

// Validate required fields
if (empty($_POST['admin_id']) || empty($_POST['first_name']) || empty($_POST['last_name']) || empty($_POST['email'])) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$admin_id = (int)$_POST['admin_id'];
$first_name = trim($_POST['first_name']);
$last_name = trim($_POST['last_name']);
$email = trim($_POST['email']);
$password = !empty($_POST['password']) ? trim($_POST['password']) : null;

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format']);
    exit;
}

// If password is provided, validate it
if ($password !== null) {
    // Password validation: at least 12 characters with uppercase, lowercase, number, and symbol
    if (strlen($password) < 12 || 
        !preg_match('/[A-Z]/', $password) || 
        !preg_match('/[a-z]/', $password) || 
        !preg_match('/[0-9]/', $password) || 
        !preg_match('/[^A-Za-z0-9]/', $password)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Password must be at least 12 characters and contain uppercase, lowercase, number, and symbol'
        ]);
        exit;
    }
    
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE admins SET first_name = ?, last_name = ?, email = ?, password = ? WHERE id = ?";
    $params = [$first_name, $last_name, $email, $hashed_password, $admin_id];
} else {
    // Update without changing password
    $sql = "UPDATE admins SET first_name = ?, last_name = ?, email = ? WHERE id = ?";
    $params = [$first_name, $last_name, $email, $admin_id];
}

try {
    $pdo = getConnection(); // Use the function defined in database.php
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute($params)) {
        echo json_encode(['success' => true, 'message' => 'Admin updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update admin']);
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
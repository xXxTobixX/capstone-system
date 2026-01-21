<?php
require_once '../config/database.php';

header('Content-Type: application/json');

try {
    $pdo = getConnection(); // Use the function defined in database.php
    
    if (isset($_GET['id'])) {
        // Get a single user by ID (for viewing)
        $user_id = (int)$_GET['id'];
        
        // Check if profile_image column exists
        $columns_stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
        $has_profile_image = $columns_stmt->rowCount() > 0;
        
        if ($has_profile_image) {
            $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, role, created_at, profile_image FROM users WHERE id = ?");
        } else {
            $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, role, created_at FROM users WHERE id = ?");
        }
        
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // If profile_image column doesn't exist, add a default value
            if (!$has_profile_image) {
                $user['profile_image'] = null;
            }
            
            echo json_encode(['success' => true, 'data' => [$user]]);
        } else {
            echo json_encode(['success' => false, 'message' => 'User not found']);
        }
    } else {
        // Get all users (vendors and customers) from the users table
        $roleFilter = $_GET['role'] ?? null;
        
        // Check if profile_image column exists
        $columns_stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'profile_image'");
        $has_profile_image = $columns_stmt->rowCount() > 0;
        
        if ($has_profile_image) {
            if ($roleFilter) {
                $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, role, created_at, profile_image FROM users WHERE role = ? ORDER BY created_at DESC");
                $stmt->execute([$roleFilter]);
            } else {
                $stmt = $pdo->query("SELECT id, first_name, last_name, email, role, created_at, profile_image FROM users ORDER BY created_at DESC");
            }
        } else {
            if ($roleFilter) {
                $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, role, created_at FROM users WHERE role = ? ORDER BY created_at DESC");
                $stmt->execute([$roleFilter]);
            } else {
                $stmt = $pdo->query("SELECT id, first_name, last_name, email, role, created_at FROM users ORDER BY created_at DESC");
            }
        }
        
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // If profile_image column doesn't exist, add default value to each user
        if (!$has_profile_image) {
            foreach ($users as &$user) {
                $user['profile_image'] = null;
            }
        }
        
        echo json_encode(['success' => true, 'data' => $users]);
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
}
?>
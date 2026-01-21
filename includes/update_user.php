<?php
session_start();

// Include database connection
require_once __DIR__ . '/../config/database.php';

// Check if user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit;
}

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get form data
    $user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $first_name = trim(filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_STRING));
    $last_name = trim(filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_STRING));
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $role = filter_input(INPUT_POST, 'role', FILTER_SANITIZE_STRING);
    $password = trim(filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING));

    // Validate required fields
    if (!$user_id || !$first_name || !$last_name || !$email || !$role) {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit;
    }

    // Validate role
    if (!in_array($role, ['vendor', 'customer'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid role']);
        exit;
    }

    // Check if email already exists for another user
    $check_email_sql = "SELECT id FROM users WHERE email = :email AND id != :user_id";
    $check_email_stmt = $pdo->prepare($check_email_sql);
    $check_email_stmt->bindParam(':email', $email);
    $check_email_stmt->bindParam(':user_id', $user_id);
    $check_email_stmt->execute();
    
    if ($check_email_stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit;
    }

    // Handle profile image upload
    $profile_image = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
        $file_type = $_FILES['profile_image']['type'];
        $file_size = $_FILES['profile_image']['size'];
        
        // Validate file type
        if (!in_array($file_type, $allowed_types)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and GIF are allowed.']);
            exit;
        }
        
        // Validate file size (max 5MB)
        if ($file_size > 5 * 1024 * 1024) {
            echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit.']);
            exit;
        }
        
        // Create uploads directory if it doesn't exist
        $upload_dir = __DIR__ . '/../uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate unique filename
        $file_extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
        $target_path = $upload_dir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_path)) {
            $profile_image = 'uploads/' . $filename; // Store relative path
            
            // Get current user data to delete old image if exists
            $current_user_stmt = $pdo->prepare("SELECT profile_image FROM users WHERE id = :user_id");
            $current_user_stmt->bindParam(':user_id', $user_id);
            $current_user_stmt->execute();
            $current_user = $current_user_stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($current_user && !empty($current_user['profile_image'])) {
                $old_image_path = __DIR__ . '/../' . $current_user['profile_image'];
                if (file_exists($old_image_path)) {
                    unlink($old_image_path); // Delete old image
                }
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to upload profile image.']);
            exit;
        }
    }

    // Prepare SQL query
    $sql = "UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email, role = :role";
    
    // If password is provided, hash it and add to the query
    if (!empty($password)) {
        // Validate password strength
        if (strlen($password) < 12) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 12 characters']);
            exit;
        }
        
        // Check for required password complexity
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || 
            !preg_match('/[0-9]/', $password) || !preg_match('/[^A-Za-z0-9]/', $password)) {
            echo json_encode(['success' => false, 'message' => 'Password must contain uppercase, lowercase, number, and symbol']);
            exit;
        }
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql .= ", password = :password";
    }
    
    // Add profile image to query if provided
    if ($profile_image !== null) {
        $sql .= ", profile_image = :profile_image";
    }
    
    $sql .= " WHERE id = :user_id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':first_name', $first_name);
    $stmt->bindParam(':last_name', $last_name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':user_id', $user_id);
    
    if (!empty($password)) {
        $stmt->bindParam(':password', $hashed_password);
    }
    
    if ($profile_image !== null) {
        $stmt->bindParam(':profile_image', $profile_image);
    }
    
    // Execute the query
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'User updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update user']);
    }
} catch (Exception $e) {
    error_log($e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred while updating the user']);
}
?>
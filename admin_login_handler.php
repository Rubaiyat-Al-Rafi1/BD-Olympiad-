<?php
// Start session if not already started
session_start();

// Set headers for JSON response
header('Content-Type: application/json');

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get the JSON data from the request body
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Check if data is valid JSON
if ($data === null) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON data']);
    exit;
}

// Validate required fields
if (!isset($data['email']) || !isset($data['password'])) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit;
}

// Include database connection
require_once 'includes/databaseconnect.php';

try {
    // Get database connection
    $pdo = get_db_connection();
    if (!$pdo) {
        throw new Exception('Database connection failed');
    }
    
    // Prepare the SQL query to check admin credentials
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin' LIMIT 1");
    $stmt->execute([$data['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if user exists and verify password
    if ($user && password_verify($data['password'], $user['password'])) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['is_admin'] = true;
        
        // Set remember me cookie if requested
        if (isset($data['remember']) && $data['remember']) {
            $token = bin2hex(random_bytes(32));
            
            // Store token in database
            $stmt = $pdo->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            $stmt->execute([$token, $user['id']]);
            
            // Set cookie for 30 days
            setcookie('admin_remember_token', $token, time() + (86400 * 30), '/');
        }
        
        // Return success response with user data (excluding password)
        unset($user['password']);
        echo json_encode([
            'success' => true, 
            'message' => 'Admin login successful', 
            'user' => $user
        ]);
    } else {
        // Invalid credentials
        echo json_encode(['success' => false, 'message' => 'Invalid admin credentials']);
    }
} catch (PDOException $e) {
    // Database error
    error_log('Database error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    // General error
    error_log('Error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
?>
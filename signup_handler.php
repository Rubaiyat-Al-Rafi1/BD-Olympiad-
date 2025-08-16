<?php
// Start session
session_start();

// Include database connection
require_once 'includes/databaseconnect.php';

// Response array
$response = array(
    'success' => false,
    'message' => ''
);

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the JSON data from the request body
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);
    
    // Check if all required fields are provided
    if (isset($data['fullName']) && isset($data['email']) && isset($data['phone']) && isset($data['password'])) {
        $fullName = $data['fullName'];
        $email = $data['email'];
        $phone = $data['phone'];
        $password = $data['password'];
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $response['message'] = 'Invalid email format';
        }
        // Validate password length
        else if (strlen($password) < 6) {
            $response['message'] = 'Password must be at least 6 characters long';
        }
        else {
        
        try {
            // Get database connection
            $pdo = get_db_connection();
            if (!$pdo) {
                throw new Exception('Database connection failed');
            }
            
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                // Email already exists
                $response['message'] = 'Email already registered';
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Prepare the SQL statement for insertion
                $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password, created_at) VALUES (?, ?, ?, ?, NOW())");
                $result = $stmt->execute([$fullName, $email, $phone, $hashed_password]);
                
                if ($result) {
                    // Get the user ID
                    $user_id = $pdo->lastInsertId();
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $fullName;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['logged_in'] = true;
                    
                    // Set response
                    $response['success'] = true;
                    $response['message'] = 'Registration successful';
                    $response['user'] = array(
                        'id' => $user_id,
                        'name' => $fullName,
                        'email' => $email
                    );
                } else {
                    // Registration failed
                    $response['message'] = 'Registration failed';
                }
            }
        } catch (PDOException $e) {
            // Database error
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
        }
    } else {
        // Required fields not provided
        $response['message'] = 'All fields are required';
    }
} else {
    // Not a POST request
    $response['message'] = 'Invalid request method';
}

// Set content type to JSON
header('Content-Type: application/json');

// Return the response
echo json_encode($response);
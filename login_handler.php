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
    
    // Check if email and password are provided
    if (isset($data['email']) && isset($data['password'])) {
        $email = $data['email'];
        $password = $data['password'];
        
        try {
            // Get database connection
            $pdo = get_db_connection();
            if (!$pdo) {
                throw new Exception('Database connection failed');
            }
            
            // Prepare the SQL statement to get all user data including password
            $stmt = $pdo->prepare("SELECT id, name, email, phone, role, password, created_at FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            // Check if user exists
            if ($stmt->rowCount() > 0) {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Verify password
                if (password_verify($password, $user['password'])) {
                    // Password is correct, set session variables
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['logged_in'] = true;
                    
                    // Set response
                    $response['success'] = true;
                    $response['message'] = 'Login successful';
                    $response['user'] = array(
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email']
                    );
                } else {
                    // Password is incorrect
                    $response['message'] = 'Invalid email or password';
                }
            } else {
                // User does not exist
                $response['message'] = 'Invalid email or password';
            }
        } catch (PDOException $e) {
            // Database error
            $response['message'] = 'Database error: ' . $e->getMessage();
        }
    } else {
        // Email or password not provided
        $response['message'] = 'Email and password are required';
    }
} else {
    // Not a POST request
    $response['message'] = 'Invalid request method';
}

// Set content type to JSON
header('Content-Type: application/json');

// Return the response
echo json_encode($response);
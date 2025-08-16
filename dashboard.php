<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.html');
    exit;
}

// Include database connection
require_once 'includes/databaseconnect.php';

// Get user data
try {
    $pdo = get_db_connection();
    if (!$pdo) {
        throw new Exception('Database connection failed');
    }

    // Get user details
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get user's registered events
    $stmt = $pdo->prepare("
        SELECT e.*, p.status as registration_status, p.payment_status 
        FROM events e 
        JOIN participants p ON e.id = p.event_id 
        WHERE p.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $registeredEvents = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get user's results
    $stmt = $pdo->prepare("
        SELECT r.*, e.title as event_title 
        FROM results r 
        JOIN participants p ON r.participant_id = p.id 
        JOIN events e ON p.event_id = e.id 
        WHERE p.user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare response
    $response = [
        'success' => true,
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'created_at' => $user['created_at']
        ],
        'registered_events' => $registeredEvents,
        'results' => $results
    ];

} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => 'Error fetching user data: ' . $e->getMessage()
    ];
}

// Return JSON response
header('Content-Type: application/json');
echo json_encode($response);
<?php
require_once '../config/cors.php';
require_once '../controllers/NotificationController.php';

// Start session after setting headers
session_start();

// Set JSON content type
header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON input');
        }
        
        $user_id = $_SESSION['user_id'] ?? null;
        $response = NotificationController::push($data, $user_id);
        
        if (!isset($response['success'])) {
            $response['success'] = true;
        }
        echo json_encode($response);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $user_id = $_SESSION['user_id'] ?? null;
        $response = NotificationController::fetch($user_id);
        echo json_encode($response);
        exit;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        $user_id = $_SESSION['user_id'] ?? null;
        $notif_id = $data['notif_id'] ?? null;
        $response = NotificationController::markAsRead($notif_id, $user_id);
        echo json_encode($response);
        exit;
    } else {
        throw new Exception('Invalid request method');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
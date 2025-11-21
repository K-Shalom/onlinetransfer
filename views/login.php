<?php
// Include CORS headers
require_once '../cors.php';
require_once '../controllers/AuthController.php';

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Credentials: true');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        // Preflight request. Respond with 200 OK
        http_response_code(200);
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST requests are allowed');
    }

    // Get JSON input
    $json = file_get_contents('php://input');
    if (empty($json)) {
        throw new Exception('No input received');
    }

    $data = json_decode($json, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Invalid JSON: ' . json_last_error_msg());
    }

    $email = filter_var(trim($data['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    if (!$email) {
        throw new Exception('Valid email is required');
    }

    $password = $data['password'] ?? '';
    if (empty($password)) {
        throw new Exception('Password is required');
    }

    $response = AuthController::login($email, $password);
    
    // Set session cookie parameters
    $sessionParams = session_get_cookie_params();
    setcookie(
        session_name(),
        session_id(),
        [
            'expires' => time() + (24 * 60 * 60), // 1 day
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'],
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );
    
    http_response_code(200);
    echo json_encode($response);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error' => [
            'code' => $e->getCode(),
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
}
?>
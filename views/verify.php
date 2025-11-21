<?php
require_once '../config/cors.php';
require_once '../controllers/AuthController.php';

// Get token from URL
$token = $_GET['token'] ?? '';

if (empty($token)) {
    header('Location: /onlinetransfer/views/verification-failed.php?error=no_token');
    exit;
}

// Verify the token
$result = AuthController::verifyEmail($token);

// Redirect based on verification result
if ($result['success']) {
    header('Location: /onlinetransfer/views/verification-success.php');
} else {
    header('Location: /onlinetransfer/views/verification-failed.php?error=' . urlencode($result['message']));
}
exit;
?>
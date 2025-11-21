<?php
session_start();
header('Content-Type: application/json');
require_once '../config/constants.php';

if (isset($_SESSION['user_id'])) {
    $inactive = time() - ($_SESSION['last_activity'] ?? 0);
    if ($inactive > SESSION_TIMEOUT_SECONDS) {
        $_SESSION = [];
        session_destroy();
        echo json_encode(['active' => false, 'message' => 'Session timed out.']);
        exit;
    }
    $_SESSION['last_activity'] = time();
    echo json_encode(['active' => true, 'role' => $_SESSION['role']]);
    exit;
}
echo json_encode(['active' => false, 'message' => 'No active session.']);
?>
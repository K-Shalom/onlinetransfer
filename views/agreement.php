<?php
require_once '../controllers/AgreementController.php';
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $data = $_POST;
    $file = $_FILES['file'];
    $user_id = $_SESSION['user_id'] ?? null;
    $response = AgreementController::upload($data, $file, $user_id);
    echo json_encode($response);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $_SESSION['user_id'] ?? null;
    $response = AgreementController::generatePDF($data, $user_id);
    echo json_encode($response);
    exit;
}
echo json_encode(['error' => 'Invalid request']);
?>
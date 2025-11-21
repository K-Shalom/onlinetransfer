<?php
require_once '../controllers/TransferController.php';
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $params = $_GET;
    $response = TransferController::list($params);
    echo json_encode($response);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $ids = $data['ids'] ?? [];
    $user_id = $_SESSION['user_id'] ?? null;
    $response = TransferController::batchDelete($ids, $user_id);
    echo json_encode($response);
    exit;
}
echo json_encode(['error' => 'Invalid request']);
?>
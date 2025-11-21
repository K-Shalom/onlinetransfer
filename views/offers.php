<?php
require_once '../controllers/OfferController.php';
session_start();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $params = $_GET;
    $response = OfferController::list($params);
    echo json_encode($response);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $_SESSION['user_id'] ?? null;
    $response = OfferController::create($data, $user_id);
    echo json_encode($response);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = $_SESSION['user_id'] ?? null;
    $response = OfferController::update($data, $user_id);
    echo json_encode($response);
    exit;
}
echo json_encode(['error' => 'Invalid request']);
?>
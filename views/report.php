<?php
require_once '../controllers/ReportController.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $params = $_GET;
    if (isset($params['csv'])) {
        $response = ReportController::exportCSV($params);
        echo json_encode($response);
        exit;
    }
    $response = ReportController::analytics($params);
    echo json_encode($response);
    exit;
}
echo json_encode(['error' => 'Invalid request']);
?>
<?php
require_once __DIR__ . "/attendance_controller.php";

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ids'])) {
    $controller = new AttendanceController($conn);
    $result = $controller->bulkTimeOut($_POST['ids']);

    if ($result) {
        echo json_encode([
            'success' => true,
            'count' => $result['affected_rows'],
            'formatted_time_out' => $result['formatted_time']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to process bulk time out']);
    }
}
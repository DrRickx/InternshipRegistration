<?php
header('Content-Type: application/json');
require_once __DIR__ . "/attendance_controller.php";

// Validate input
if (!isset($_POST['log_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing ID']);
    exit;
}

$log_id = $_POST['log_id'];

$attendanceController = new AttendanceController($conn);
$result = $attendanceController->deleteAttendanceLog($log_id);

if ($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete record from database.']);
}
<?php
header('Content-Type: application/json');
require_once __DIR__ . '/attendance_controller.php';

// Validate input
if (!isset($_POST['log_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing ID']);
    exit;
}

$log_id = $_POST['log_id'];
$time_in = $_POST['time_in'];
$status = strtoupper($_POST['status']);
$time_out = $_POST['time_out'] ?? null;

// Logic: If status is IN, we explicitly want to send null to the database
// Logic: If status is OUT and frontend didn't send a time, we generate it here as a fallback
if ($status === 'IN') {
    $time_out = null;
} elseif ($status === 'OUT' && (empty($time_out) || $time_out === "CLEAR_TIMEOUT")) {
    $time_out = date('Y-m-d H:i:s');
}

$attendanceController = new AttendanceController($conn);
$result = $attendanceController->updateAttendanceLog($log_id, $time_in, $time_out, $status);

if ($result) {
    echo json_encode([
        'success' => true,
        'new_status' => $status,
        'new_time_in' => $time_in ? date('h:i A', strtotime($time_in)) : '--:--',
        'new_time_out' => ($status === 'IN' || !$time_out) ? '--:--' : date('h:i A', strtotime($time_out))
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
?>
<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../config/config.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    if (empty($_POST['pid']) || empty($_POST['event_id']) || empty($_POST['status'])) {
        throw new Exception("Please select an event first.");
    }

    $pid = intval($_POST['pid']);
    $event_id = intval($_POST['event_id']);
    $status = strtoupper(trim($_POST['status'])); // 'IN' or 'OUT'

    if (!$conn) {
        throw new Exception("Database connection failed.");
    }

    if ($status === 'IN') {
        // --- TIME IN LOGIC: Create new entry ---

        // Optional: Check if already timed in but not timed out to prevent duplicates
        $check = $conn->prepare("SELECT attendance_id FROM attendance_logs WHERE event_id = ? AND profile_id = ? AND status = 'IN' AND time_out IS NULL");
        $check->bind_param("ii", $event_id, $pid);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            throw new Exception("Student is already Timed In for this event.");
        }

        $stmt = $conn->prepare("INSERT INTO attendance_logs (event_id, profile_id, status, time_in) VALUES (?, ?, 'IN', NOW())");
        $stmt->bind_param("ii", $event_id, $pid);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Timed In successfully."]);
        } else {
            throw new Exception("Error recording Time In.");
        }

    } else {
        // --- TIME OUT LOGIC: Update existing entry ---

        // Find the most recent 'IN' entry for this student/event that doesn't have a 'time_out' yet
        $stmt = $conn->prepare("UPDATE attendance_logs 
                                SET time_out = NOW(), status = 'OUT' 
                                WHERE event_id = ? AND profile_id = ? AND status = 'IN' AND time_out IS NULL 
                                ORDER BY time_in DESC LIMIT 1");

        $stmt->bind_param("ii", $event_id, $pid);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            echo json_encode(["success" => true, "message" => "Timed Out successfully."]);
        } else {
            throw new Exception("No active 'Time In' record found for this student at this event.");
        }
    }

    $stmt->close();
    $conn->close();

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
<?php
require_once __DIR__ . '/../../config/config.php';

class AttendanceController
{
    private $db;

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    public function getAllAttendanceLogs()
    {
        $logs = [];
        $sql = "SELECT * FROM attendance_logs";
        $result = $this->db->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $logs[] = $row;
            }
        }
        return $logs;
    }

    public function getAllAttendanceLogsByEvent($eventId)
    {
        $logs = [];
        $sql = "SELECT 
                    a.attendance_id,
                    e.event_name,
                    s.first_name,
                    s.last_name, 
                    CONCAT_WS(
					' ',
					-- First Name
					CASE 
						WHEN s.first_name IS NOT NULL AND s.first_name != ''
						THEN CONCAT(
							UPPER(LEFT(s.first_name, 1)),
							LOWER(SUBSTRING(s.first_name, 2))
						)
						ELSE NULL
					END,

					-- Middle Initial (only if not NULL/empty)
					CASE
						WHEN s.middle_name IS NOT NULL AND s.middle_name != ''
						THEN CONCAT(UPPER(LEFT(s.middle_name, 1)), '.')
						ELSE NULL
					END,

					-- Last Name
					CASE 
						WHEN s.last_name IS NOT NULL AND s.last_name != ''
						THEN CONCAT(
							UPPER(LEFT(s.last_name, 1)),
							LOWER(SUBSTRING(s.last_name, 2))
						)
						ELSE NULL
					END
				) AS full_name,
                    a.profile_id,
                    a.status, 
                    c.course_acronym,
                    sec.section_name,
                    a.time_in, 
                    a.time_out
                FROM attendance_logs a 
                LEFT JOIN event e ON e.event_id = a.event_id  
                LEFT JOIN student_profile s ON s.profile_id = a.profile_id
                LEFT JOIN course c ON s.course_id = c.course_id
                LEFT JOIN section sec ON s.section_id = sec.section_id
                WHERE a.event_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $eventId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $logs[] = $row;
            }
        }
        return $logs;
    }

    public function updateAttendanceLog($attendanceId, $timeIn, $timeOut, $status)
    {
        $status = strtoupper($status);

        if ($status === 'IN') {
            $timeOut = null;
        } else if ($status === 'OUT' && (empty($timeOut) || $timeOut === "CLEAR_TIMEOUT")) {
            $timeOut = date('Y-m-d H:i:s');
        }

        $timeIn = empty($timeIn) ? null : $timeIn;

        $sql = "UPDATE attendance_logs 
            SET time_in = ?, time_out = ?, status = ?
            WHERE attendance_id = ?";

        $stmt = $this->db->prepare($sql);

        $stmt->bind_param("sssi", $timeIn, $timeOut, $status, $attendanceId);

        return $stmt->execute();
    }

    public function bulkTimeOut($ids)
    {
        if (empty($ids))
            return false;

        $now = date('Y-m-d H:i:s');
        // Create ?,?,? placeholders based on array size
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "UPDATE attendance_logs 
                SET status = 'OUT', time_out = ? 
                WHERE attendance_id IN ($placeholders) AND status = 'IN'";

        $stmt = $this->db->prepare($sql);

        // Build dynamic binding
        $types = "s" . str_repeat("i", count($ids)); // 's' for time, 'i' for IDs
        $params = array_merge([$now], $ids);

        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {
            return [
                'affected_rows' => $stmt->affected_rows,
                'raw_time' => $now,
                'formatted_time' => date('h:i A', strtotime($now))
            ];
        }
        return false;
    }

    public function deleteAttendanceLog($attendanceId)
    {
        $sql = "DELETE FROM attendance_logs WHERE attendance_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $attendanceId);
        return $stmt->execute();
    }


}

?>
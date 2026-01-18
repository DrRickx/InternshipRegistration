<?php
require_once __DIR__ . '/student_controller.php';

$controller = new studentController($conn);

// Check both GET and POST for the action
$action = $_REQUEST['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action'];

// Set header to JSON for all responses
header('Content-Type: application/json');

switch ($action) {
    case 'fetch_all':
        echo json_encode($controller->getAllStudents());
        exit;

    case 'get_single':
        $id = $_GET['id'] ?? 0;
        echo json_encode($controller->getStudentById($id));
        exit;

    case 'fetch_sections':
        // New case for dynamic dropdown
        $courseId = $_GET['course_id'] ?? 0;
        echo json_encode($controller->getSectionsByCourse($courseId));
        exit;

    case 'save':
        $id = $_POST['student_id'] ?? null;
        $fname = $_POST['first_name'] ?? '';
        $mname = $_POST['middle_name'] ?? '';
        $lname = $_POST['last_name'] ?? '';
        $cid = $_POST['course_id'] ?? 0;
        $sid = $_POST['section_id'] ?? 0;

        if (!empty($id)) {
            $res = $controller->updateStudent($id, $fname, $mname, $lname, $cid, $sid);
        } else {
            $res = $controller->addStudent($fname, $mname, $lname, $cid, $sid);
        }

        $response = [
            'success' => $res,
            'message' => $res ? 'Student record saved successfully' : 'Error processing request'
        ];
        break;

    case 'delete':
        $id = $_POST['id'] ?? 0;
        $res = $controller->deleteStudent($id);
        $response = ['success' => $res, 'message' => $res ? 'Deleted' : 'Failed to delete'];
        break;
}

echo json_encode($response);
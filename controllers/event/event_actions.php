<?php
require_once __DIR__ . '/event_controller.php';

$eventController = new EventController($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'create':
            $name = $_POST['event_name'] ?? '';
            $date = $_POST['event_date'] ?? '';

            if (!empty($name) && !empty($date)) {
                $eventController->createEvent($name, $date);
            }
            break;

        case 'update':
            $id = $_POST['event_id'] ?? '';
            $name = $_POST['event_name'] ?? '';
            $date = $_POST['event_date'] ?? '';

            if (!empty($id) && !empty($name) && !empty($date)) {
                $eventController->updateEvent($id, $name, $date);
            }
            break;

        case 'delete':
            $id = $_POST['event_id'] ?? '';

            if (!empty($id)) {
                $eventController->deleteEvent($id);
            }
            break;

        default:
            break;
    }

    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'events.php'));
    exit();
} else {
    header("Location: home.php");
    exit();
}
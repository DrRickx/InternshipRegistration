<?php
require_once __DIR__ . '/../../config/config.php';

class EventController
{
    private $db;

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    public function getAllEvents()
    {
        $events = [];
        $sql = "SELECT * FROM event ORDER BY event_date DESC";
        $result = $this->db->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $events[] = $row;
            }
        }
        return $events;
    }

    public function createEvent($name, $date)
    {
        $stmt = $this->db->prepare("INSERT INTO event (event_name, event_date) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $date);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function updateEvent($id, $name, $date)
    {
        $stmt = $this->db->prepare("UPDATE event SET event_name = ?, event_date = ? WHERE event_id = ?");
        $stmt->bind_param("ssi", $name, $date, $id);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deleteEvent($id)
    {
        $stmt = $this->db->prepare("DELETE FROM event WHERE event_id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getEventById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM event WHERE event_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
?>
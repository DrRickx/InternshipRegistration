<?php
require_once __DIR__ . '/../../config/config.php';
class studentController
{
    private $db;

    public function __construct($conn)
    {
        $this->db = $conn;
    }

    public function getSectionsByCourse($courseId)
    {
        $stmt = $this->db->prepare("SELECT section_id, section_name FROM section WHERE course_id = ? ORDER BY section_name ASC");
        $stmt->bind_param("i", $courseId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllStudents()
    {
        $sql = "SELECT sp.*, c.course_acronym, s.section_name 
                FROM student_profile sp
                LEFT JOIN course c ON sp.course_id = c.course_id
                LEFT JOIN section s ON sp.section_id = s.section_id
                ORDER BY sp.last_name ASC";
        return $this->db->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getStudentById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM student_profile WHERE profile_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addStudent($firstName, $middleName, $lastName, $courseId, $sectionId)
    {
        $stmt = $this->db->prepare("INSERT INTO student_profile (first_name, middle_name, last_name, course_id, section_id, profile_created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssii", $firstName, $middleName, $lastName, $courseId, $sectionId);
        return $stmt->execute();
    }

    public function updateStudent($id, $firstName, $middleName, $lastName, $courseId, $sectionId)
    {
        $stmt = $this->db->prepare("
        UPDATE student_profile 
        SET first_name = ?, 
            middle_name = ?, 
            last_name = ?, 
            course_id = ?, 
            section_id = ?, 
            profile_updated_at = NOW() 
        WHERE student_id = ?
    ");

        if (!$stmt) {
            return false; // or throw exception
        }

        $stmt->bind_param(
            "sssiii",
            $firstName,
            $middleName,
            $lastName,
            $courseId,
            $sectionId,
            $id
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }


    public function deleteStudent($id)
    {
        $stmt = $this->db->prepare("DELETE FROM student_profile WHERE profile_id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
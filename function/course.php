<?php
require_once __DIR__ . '/../config/config.php';

function getAllCourses()
{
    global $conn;
    $courses = [];
    $sql = "SELECT * FROM course";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
    }
    return $courses;
}



?>
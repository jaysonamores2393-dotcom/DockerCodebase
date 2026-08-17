<?php
// Generic API entry point for the Course Directory Microservice.
// GET /api.php?action=list        -> all courses
// GET /api.php?action=get&id=1    -> single course

require_once 'db_config.php';
header("Content-Type: application/json");

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $stmt = $conn->query("SELECT id, course_code, course_name, department FROM courses ORDER BY course_name ASC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'get':
        $id = intval($_GET['id'] ?? 0);
        $stmt = $conn->prepare("SELECT id, course_code, course_name, department FROM courses WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($row ?: ["error" => "Course not found"]);
        break;

    default:
        http_response_code(400);
        echo json_encode(["error" => "Unknown action"]);
}

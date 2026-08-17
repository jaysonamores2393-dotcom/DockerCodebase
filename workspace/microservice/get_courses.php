<?php
// Dedicated endpoint (mirrors the "get_employees.php" example from
// the task sheet) that simply returns all courses as JSON. This is
// the endpoint the Main System's dropdown will call.

require_once 'db_config.php';
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$stmt = $conn->query("SELECT id, course_code, course_name, department FROM courses ORDER BY course_name ASC");
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($courses);

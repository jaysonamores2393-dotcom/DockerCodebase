<?php
require_once 'db_config.php';
$stmt = $conn->query("SELECT COUNT(*) AS total FROM courses");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Course Directory Microservice</title>
    <style>
        body { font-family: Arial, sans-serif; background: #1e2530; color: #eee; padding: 40px; }
        h1 { color: #4fd1c5; }
        code { background: #2d3748; padding: 2px 6px; border-radius: 4px; }
        ul { line-height: 2; }
    </style>
</head>
<body>
    <h1>Course Directory Microservice</h1>
    <p>Status: <strong style="color:#48bb78;">Running</strong> &mdash; <?php echo $count; ?> courses in database.</p>
    <p>Available endpoints:</p>
    <ul>
        <li><code>GET /get_courses.php</code> &mdash; returns all courses as JSON (used by Main System dropdown)</li>
        <li><code>GET /api.php?action=list</code> &mdash; returns all courses</li>
        <li><code>GET /api.php?action=get&id=1</code> &mdash; returns a single course</li>
    </ul>
</body>
</html>

<?php
require_once 'db_config.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email, year_level, course_id, course_name, date_enrolled)
                             VALUES (:first_name, :last_name, :email, :year_level, :course_id, :course_name, :date_enrolled)");
    $stmt->execute([
        'first_name'    => $_POST['first_name'],
        'last_name'     => $_POST['last_name'],
        'email'         => $_POST['email'],
        'year_level'    => $_POST['year_level'],
        'course_id'     => $_POST['course_id'],
        'course_name'   => $_POST['course_name'], // hidden field, set by JS from the dropdown's selected option text
        'date_enrolled' => $_POST['date_enrolled'],
    ]);
    header("Location: read.php?created=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enroll a Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Enroll New Student</h1>
        <form method="POST" action="create.php">
            <label>First Name</label>
            <input type="text" name="first_name" required>

            <label>Last Name</label>
            <input type="text" name="last_name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Year Level</label>
            <select name="year_level" required>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>

            <label>Course</label>
            <!-- This dropdown is populated dynamically from the
                 Microservice API via script.js -> fetch_api.php -->
            <select name="course_id" id="course_id" required>
                <option value="">Loading courses...</option>
            </select>
            <input type="hidden" name="course_name" id="course_name">

            <label>Date Enrolled</label>
            <input type="date" name="date_enrolled" required>

            <button type="submit">Enroll Student</button>
            <a href="read.php" class="btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="script.js"></script>
    <script>
        // Populate the Course dropdown from the microservice on page load.
        document.addEventListener("DOMContentLoaded", () => {
            loadCourseDropdown("course_id", "course_name");
        });
    </script>
</body>
</html>

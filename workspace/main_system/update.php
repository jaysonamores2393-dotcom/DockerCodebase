<?php
require_once 'db_config.php';

$id = intval($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE students SET
        first_name = :first_name,
        last_name = :last_name,
        email = :email,
        year_level = :year_level,
        course_id = :course_id,
        course_name = :course_name,
        date_enrolled = :date_enrolled
        WHERE id = :id");
    $stmt->execute([
        'first_name'    => $_POST['first_name'],
        'last_name'     => $_POST['last_name'],
        'email'         => $_POST['email'],
        'year_level'    => $_POST['year_level'],
        'course_id'     => $_POST['course_id'],
        'course_name'   => $_POST['course_name'],
        'date_enrolled' => $_POST['date_enrolled'],
        'id'            => $_POST['id'],
    ]);
    header("Location: read.php?updated=1");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Update Student</h1>
        <form method="POST" action="update.php">
            <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

            <label>First Name</label>
            <input type="text" name="first_name" value="<?php echo htmlspecialchars($student['first_name']); ?>" required>

            <label>Last Name</label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($student['last_name']); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>

            <label>Year Level</label>
            <select name="year_level" required>
                <?php foreach (['1st Year','2nd Year','3rd Year','4th Year'] as $yl): ?>
                    <option value="<?php echo $yl; ?>" <?php echo $student['year_level'] === $yl ? 'selected' : ''; ?>><?php echo $yl; ?></option>
                <?php endforeach; ?>
            </select>

            <label>Course</label>
            <!-- Populated dynamically from the Microservice API,
                 then pre-selected to the student's current course. -->
            <select name="course_id" id="course_id" required>
                <option value="<?php echo $student['course_id']; ?>"><?php echo htmlspecialchars($student['course_name']); ?></option>
            </select>
            <input type="hidden" name="course_name" id="course_name" value="<?php echo htmlspecialchars($student['course_name']); ?>">

            <label>Date Enrolled</label>
            <input type="date" name="date_enrolled" value="<?php echo $student['date_enrolled']; ?>" required>

            <button type="submit">Save Changes</button>
            <a href="read.php" class="btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            loadCourseDropdown("course_id", "course_name", <?php echo $student['course_id']; ?>);
        });
    </script>
</body>
</html>

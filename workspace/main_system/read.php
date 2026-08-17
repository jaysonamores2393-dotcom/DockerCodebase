<?php
require_once 'db_config.php';
$stmt = $conn->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Student Enrollment System</h1>

        <?php if (isset($_GET['created'])): ?>
            <p class="alert success">Student enrolled successfully.</p>
        <?php elseif (isset($_GET['updated'])): ?>
            <p class="alert success">Student updated successfully.</p>
        <?php elseif (isset($_GET['deleted'])): ?>
            <p class="alert success">Student removed successfully.</p>
        <?php endif; ?>

        <a href="create.php" class="btn-primary">+ Enroll New Student</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Year Level</th>
                    <th>Course</th>
                    <th>Date Enrolled</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><?php echo $s['id']; ?></td>
                    <td><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($s['email']); ?></td>
                    <td><?php echo htmlspecialchars($s['year_level']); ?></td>
                    <td><?php echo htmlspecialchars($s['course_name']); ?></td>
                    <td><?php echo htmlspecialchars($s['date_enrolled']); ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $s['id']; ?>" class="btn-small">Edit</a>
                        <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn-small btn-danger"
                           onclick="return confirm('Delete this student?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?>
                <tr><td colspan="7" style="text-align:center;">No students enrolled yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

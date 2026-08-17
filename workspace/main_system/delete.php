<?php
require_once 'db_config.php';

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

header("Location: read.php?deleted=1");
exit;

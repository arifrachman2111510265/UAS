<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Invalid request.';
    exit;
}

$student_id = trim($_POST['student_id']);
$name = trim($_POST['name']);
$major = trim($_POST['major']);

if (empty($student_id) || empty($name) || empty($major)) {
    echo 'Semua field wajib diisi.';
    exit;
}

$check = $pdo->prepare("SELECT id FROM students WHERE student_id = ?");
$check->execute([$student_id]);
if ($check->fetch()) {
    echo 'Student ID sudah digunakan.';
    exit;
}

$stmt = $pdo->prepare("INSERT INTO students (student_id, name, major) VALUES (?, ?, ?)");
$stmt->execute([$student_id, $name, $major]);

echo 'success';
exit;
?>
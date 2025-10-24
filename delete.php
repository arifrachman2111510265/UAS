<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Invalid request.';
    exit;
}

if (!isset($_POST['id'])) {
    echo 'ID mahasiswa tidak ditemukan.';
    exit;
}

$id = $_POST['id'];

$stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
$stmt->execute([$id]);

echo 'success';
exit;
?>
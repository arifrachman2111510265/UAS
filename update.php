<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Invalid request.';
    exit;
}

// Pastikan id ada
if (!isset($_POST['id'])) {
    echo 'ID mahasiswa tidak ditemukan.';
    exit;
}

$id = $_POST['id'];
$name = trim($_POST['name']);
$major = trim($_POST['major']);

if (empty($name) || empty($major)) {
    echo 'Nama dan jurusan wajib diisi.';
    exit;
}

$stmt = $pdo->prepare("UPDATE students SET name = ?, major = ? WHERE id = ?");
$stmt->execute([$name, $major, $id]);

echo 'success';
exit;
?>
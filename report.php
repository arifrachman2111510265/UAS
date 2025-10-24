<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    die('Gunakan metode GET.');
}

$start_id = isset($_GET['start_id']) ? (int)$_GET['start_id'] : 0;
$end_id = isset($_GET['end_id']) ? (int)$_GET['end_id'] : 0;

if ($start_id <= 0 || $end_id <= 0 || $start_id > $end_id) {
    die('Rentang ID tidak valid.');
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id BETWEEN ? AND ? ORDER BY student_id");
$stmt->execute([$start_id, $end_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($students)) {
    die('Tidak ada data dalam rentang tersebut.');
}

$filename = "laporan_mahasiswa_{$start_id}_{$end_id}.pdf";
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$pdf_content = <<<PDF
%PDF-1.4
1 0 obj
<< /Type /Catalog /Pages 2 0 R >>
endobj
2 0 obj
<< /Type /Pages /Kids [3 0 R] /Count 1 >>
endobj
3 0 obj
<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R >>
endobj
4 0 obj
<< /Length 150 >>
stream
BT
/F1 16 Tf
50 750 Td
(Laporan Mahasiswa) Tj
0 -30 Td
(ID: {$start_id} - {$end_id}) Tj
0 -30 Td
(Jumlah Data: ) Tj
({$stmt->rowCount()}) Tj
ET
endstream
endobj
xref
0 5
0000000000 65535 f 
0000000010 00000 n 
0000000053 00000 n 
0000000102 00000 n 
0000000173 00000 n 
trailer
<< /Size 5 /Root 1 0 R >>
%%EOF
PDF;

echo $pdf_content;
exit;
?>
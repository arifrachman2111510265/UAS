<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM students ORDER BY student_id");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <img src="images/logo.png" alt="Logo">
    <h1>Sistem Manajemen Data Mahasiswa</h1>
</header>

<main>
    <section class="form-section">
        <h2>Tambah Mahasiswa Baru</h2>
        <form id="createForm">
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="text" name="name" placeholder="Nama Lengkap" required>
            <input type="text" name="major" placeholder="Jurusan" required>
            <button type="submit">Simpan</button>
        </form>
    </section>

    <section class="list-section">
        <h2>Daftar Mahasiswa</h2>
        <?php if (empty($students)): ?>
            <p>Tidak ada data mahasiswa.</p>
        <?php else: ?>
            <?php foreach ($students as $index => $s): ?>
                <div class="card" style="background-image: url('images/bg<?= ($index % 3) + 1 ?>.jpg');">
                    <h3>ID: <?= htmlspecialchars($s['student_id']) ?></h3>
                    <p>Nama: <?= htmlspecialchars($s['name']) ?></p>
                    <p>Jurusan: <?= htmlspecialchars($s['major']) ?></p>
                    <div class="actions">
                        <form class="update-form" data-id="<?= $s['id'] ?>">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" required>
                            <input type="text" name="major" value="<?= htmlspecialchars($s['major']) ?>" required>
                            <button type="submit">Update</button>
                        </form>
                        <button type="button" class="btn-delete" data-id="<?= $s['id'] ?>">Hapus</button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <section class="report-section">
        <h2>Generate Laporan PDF</h2>
        <form id="reportForm">
            <label>Student ID Awal: <input type="number" name="start_id" min="1" required></label>
            <label>Student ID Akhir: <input type="number" name="end_id" min="1" required></label>
            <button type="submit">Buat Laporan</button>
        </form>
    </section>
</main>

<footer>
    <p>Halaman 1 dari 1</p>
</footer>

<script>
// Fungsi helper untuk kirim data via fetch
async function sendForm(formElement, actionUrl) {
    const formData = new FormData(formElement);
    const response = await fetch(actionUrl, {
        method: 'POST',
        body: formData
    });
    const result = await response.text();
    if (result.trim() === 'success') {
        alert('Operasi berhasil.');
        location.reload(); // refresh halaman
    } else {
        alert(result); // tampilkan pesan error
    }
}

// Handle Create Form
document.getElementById('createForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    await sendForm(this, 'create.php');
});

// Handle Update Forms
document.querySelectorAll('.update-form').forEach(form => {
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        await sendForm(this, 'update.php');
    });
});

// Handle Delete Button
document.querySelectorAll('.btn-delete').forEach(button => {
    button.addEventListener('click', async function() {
        if (!confirm('Hapus data ini?')) return;
        const id = this.getAttribute('data-id');
        const response = await fetch('delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${id}`
        });
        const result = await response.text();
        if (result.trim() === 'success') {
            alert('Data dihapus.');
            location.reload();
        } else {
            alert(result);
        }
    });
});

// Handle Report Form
document.getElementById('reportForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    const startId = formData.get('start_id');
    const endId = formData.get('end_id');

    if (parseInt(startId) > parseInt(endId)) {
        alert('ID awal tidak boleh lebih besar dari ID akhir.');
        return;
    }

    // Redirect ke report.php (karena perlu download PDF)
    window.location.href = `report.php?start_id=${startId}&end_id=${endId}`;
});
</script>

</body>
</html>
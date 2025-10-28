<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Todo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .card {
            background: #f5f5f5;
            padding: 20px;
            border-radius: 10px;
            max-width: 400px;
        }
        a { text-decoration: none; color: #007BFF; }
    </style>
</head>
<body>

<h2>👁️ Detail Todo</h2>

<div class="card">
    <p><strong>Judul:</strong> <?= htmlspecialchars($todo['title']) ?></p>
    <p><strong>Deskripsi:</strong> <?= nl2br(htmlspecialchars($todo['description'])) ?></p>
    <p><strong>Status:</strong> <?= $todo['is_finished'] ? '✅ Selesai' : '❌ Belum Selesai' ?></p>
</div>

<p><a href="index.php">← Kembali ke Daftar Todo</a></p>

</body>
</html>

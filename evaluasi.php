<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
require_once 'config/database.php';

$evaluasi = readJson('evaluasi.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $catatan = trim($_POST['catatan'] ?? '');
    $vod = trim($_POST['vod'] ?? '');
    if ($judul && $catatan) {
        $evaluasi[] = [
            'id' => count($evaluasi) + 1,
            'tanggal' => date('Y-m-d'),
            'judul' => htmlspecialchars($judul),
            'catatan' => htmlspecialchars($catatan),
            'vod' => htmlspecialchars($vod),
            'penulis' => $_SESSION['user']['name']
        ];
        writeJson('evaluasi.json', $evaluasi);
        header('Location: evaluasi.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evaluasi Tim - QINGDAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 sidebar d-none d-md-block">
            <div class="brand-pill">QINGDAO</div>
            <a class="nav-link" href="dashboard.php">DASHBOARD</a>
            <a class="nav-link" href="scrim.php">JADWAL SCRIM</a>
            <a class="nav-link" href="match.php">MATCH HISTORY</a>
            <a class="nav-link" href="hero.php">DATA HERO</a>
            <a class="nav-link" href="roster.php">ROSTER PEMAIN</a>
            <a class="nav-link active" href="evaluasi.php">EVALUASI</a>
            <a class="nav-link bg-danger text-white mt-4" href="logout.php">LOGOUT</a>
        </nav>

        <main class="col-md-10 p-4">
            <h3 class="mb-3">Evaluasi Pascapertandingan (Post-Scrim Review)</h3>

            <div class="card p-3 mb-4 shadow-sm">
                <h6 class="fw-bold mb-3">Tambah Catatan Evaluasi</h6>
                <form method="POST">
                    <div class="mb-2">
                        <input type="text" name="judul" class="form-control" required placeholder="Judul Evaluasi (contoh: Review Scrim vs ONIC)">
                    </div>
                    <div class="mb-2">
                        <textarea name="catatan" class="form-control" rows="2" required placeholder="Poin perbaikan rotasi, objektif, komunikasi..."></textarea>
                    </div>
                    <div class="mb-3">
                        <input type="url" name="vod" class="form-control" placeholder="Tautan VOD / Rekaman YouTube (opsional)">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Evaluasi</button>
                </form>
            </div>

            <div class="row g-3">
                <?php if (empty($evaluasi)): ?>
                    <div class="col-12"><div class="alert alert-secondary">Belum ada catatan evaluasi tersimpan.</div></div>
                <?php else: ?>
                    <?php foreach (array_reverse($evaluasi) as $ev): ?>
                        <div class="col-md-6">
                            <div class="card p-3 shadow-sm">
                                <div class="d-flex justify-content-between">
                                    <h6 class="fw-bold"><?= htmlspecialchars($ev['judul']) ?></h6>
                                    <small class="text-muted"><?= htmlspecialchars($ev['tanggal']) ?></small>
                                </div>
                                <p class="mb-2"><?= nl2br(htmlspecialchars($ev['catatan'])) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Oleh: <?= htmlspecialchars($ev['penulis']) ?></small>
                                    <?php if (!empty($ev['vod'])): ?>
                                        <a href="<?= htmlspecialchars($ev['vod']) ?>" target="_blank" class="btn btn-sm btn-outline-primary">Tonton VOD</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>
</div>
</body>
</html>
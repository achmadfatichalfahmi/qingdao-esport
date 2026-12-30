<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
require_once 'config/database.php';

$matches = readJson('matches.json');
if (empty($matches)) {
    $matches = [
        [
            'id' => 1,
            'date' => '2026-12-28',
            'opponent' => 'ONIC Prodigy',
            'result' => 'Menang (2 - 0)',
            'duration' => '14:22',
            'draft_ours' => 'Lam, Angela, Consort Yu, Yuhuan, Biron',
            'draft_enemy' => 'Arli, Dolia, Sun Ce, Mai Shiranui, Zhang Fei',
            'kda_team' => '18 / 6 / 32'
        ],
        [
            'id' => 2,
            'date' => '2026-12-25',
            'opponent' => 'EVOS Holy',
            'result' => 'Kalah (1 - 2)',
            'duration' => '19:05',
            'draft_ours' => 'Pei, Yaria, Marco Polo, Xiao Qiao, Xiang Yu',
            'draft_enemy' => 'Jing, Da Qiao, Gongsun Li, Shangguan, Lian Po',
            'kda_team' => '11 / 17 / 20'
        ]
    ];
    writeJson('matches.json', $matches);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match History - QINGDAO</title>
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
            <a class="nav-link active" href="match.php">MATCH HISTORY</a>
            <a class="nav-link" href="hero.php">DATA HERO</a>
            <a class="nav-link" href="roster.php">ROSTER PEMAIN</a>
            <a class="nav-link" href="evaluasi.php">EVALUASI</a>
            <a class="nav-link bg-danger text-white mt-4" href="logout.php">LOGOUT</a>
        </nav>

        <main class="col-md-10 p-0">
            <div class="topbar d-flex justify-content-between align-items-center">
                <input type="text" id="searchMatch" class="form-control w-50" placeholder="Cari lawan atau hero draft...">
                <div class="fw-semibold"><?= htmlspecialchars($_SESSION['user']['name']) ?></div>
            </div>

            <div class="p-4">
                <h3 class="mb-3">Match History & Analisis Draft</h3>
                <div class="card p-3 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="matchTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Lawan</th>
                                    <th>Hasil</th>
                                    <th>Durasi</th>
                                    <th>Draft QINGDAO</th>
                                    <th>Draft Lawan</th>
                                    <th>KDA Tim</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($matches as $m): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($m['date']) ?></td>
                                        <td><strong><?= htmlspecialchars($m['opponent']) ?></strong></td>
                                        <td>
                                            <span class="badge <?= str_contains($m['result'], 'Menang') ? 'bg-success' : 'bg-danger' ?>">
                                                <?= htmlspecialchars($m['result']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($m['duration']) ?></td>
                                        <td class="small text-primary"><?= htmlspecialchars($m['draft_ours']) ?></td>
                                        <td class="small text-danger"><?= htmlspecialchars($m['draft_enemy']) ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($m['kda_team']) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="assets/js/app.js"></script>
<script>filterTable('searchMatch', 'matchTable');</script>
</body>
</html>
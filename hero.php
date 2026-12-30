<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

$heroes = [
    ['name' => 'Lam', 'role' => 'Jungler', 'winrate' => '64%', 'pickrate' => '72%', 'tier' => 'S+'],
    ['name' => 'Loong', 'role' => 'Farm Lane', 'winrate' => '61%', 'pickrate' => '80%', 'tier' => 'S+'],
    ['name' => 'Dolia', 'role' => 'Roamer', 'winrate' => '58%', 'pickrate' => '65%', 'tier' => 'S'],
    ['name' => 'Mai Shiranui', 'role' => 'Mid Lane', 'winrate' => '55%', 'pickrate' => '48%', 'tier' => 'S'],
    ['name' => 'Biron', 'role' => 'Clash Lane', 'winrate' => '53%', 'pickrate' => '52%', 'tier' => 'A'],
    ['name' => 'Yaria', 'role' => 'Roamer', 'winrate' => '51%', 'pickrate' => '60%', 'tier' => 'A']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hero - QINGDAO</title>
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
            <a class="nav-link active" href="hero.php">DATA HERO</a>
            <a class="nav-link" href="roster.php">ROSTER PEMAIN</a>
            <a class="nav-link" href="evaluasi.php">EVALUASI</a>
            <a class="nav-link bg-danger text-white mt-4" href="logout.php">LOGOUT</a>
        </nav>

        <main class="col-md-10 p-0">
            <div class="topbar d-flex justify-content-between align-items-center">
                <input type="text" id="searchHero" class="form-control w-50" placeholder="Cari nama hero atau role...">
                <div class="fw-semibold"><?= htmlspecialchars($_SESSION['user']['name']) ?></div>
            </div>

            <div class="p-4">
                <h3 class="mb-3">Database Hero & Meta Drafting</h3>
                <div class="card p-3 shadow-sm">
                    <table class="table table-striped align-middle" id="heroTable">
                        <thead class="table-light">
                            <tr><th>Nama Hero</th><th>Role</th><th>Win Rate</th><th>Pick/Ban Rate</th><th>Tier Meta</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($heroes as $h): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($h['name']) ?></strong></td>
                                    <td><?= htmlspecialchars($h['role']) ?></td>
                                    <td class="text-success fw-bold"><?= htmlspecialchars($h['winrate']) ?></td>
                                    <td><?= htmlspecialchars($h['pickrate']) ?></td>
                                    <td>
                                        <span class="badge <?= str_contains($h['tier'], 'S') ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                            Tier <?= htmlspecialchars($h['tier']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="assets/js/app.js"></script>
<script>filterTable('searchHero', 'heroTable');</script>
</body>
</html>
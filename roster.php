<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }

$roster = [
    ['ign' => 'QD.Kuro', 'name' => 'Rizky Pratama', 'role' => 'Clash Lane', 'kda' => '4.2', 'tf' => '68%', 'status' => 'Inti'],
    ['ign' => 'QD.Sora', 'name' => 'Fajar Nugroho', 'role' => 'Jungler', 'kda' => '6.5', 'tf' => '75%', 'status' => 'Inti'],
    ['ign' => 'QD.Vex', 'name' => 'Bagas Saputra', 'role' => 'Mid Lane', 'kda' => '5.8', 'tf' => '82%', 'status' => 'Inti'],
    ['ign' => 'QD.Ren', 'name' => 'Dimas Aditya', 'role' => 'Farm Lane', 'kda' => '5.1', 'tf' => '70%', 'status' => 'Inti'],
    ['ign' => 'QD.Aoi', 'name' => 'Naufal Hakim', 'role' => 'Roamer', 'kda' => '3.9', 'tf' => '88%', 'status' => 'Kapten']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roster Pemain - QINGDAO</title>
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
            <a class="nav-link active" href="roster.php">ROSTER PEMAIN</a>
            <a class="nav-link" href="evaluasi.php">EVALUASI</a>
            <a class="nav-link bg-danger text-white mt-4" href="logout.php">LOGOUT</a>
        </nav>

        <main class="col-md-10 p-4">
            <h3 class="mb-4">Roster & Statistik Individu Pemain</h3>
            <div class="row g-3">
                <?php foreach ($roster as $p): ?>
                    <div class="col-md-4">
                        <div class="card p-3 shadow-sm h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold mb-0"><?= htmlspecialchars($p['ign']) ?></h5>
                                <span class="badge bg-primary"><?= htmlspecialchars($p['status']) ?></span>
                            </div>
                            <p class="text-muted small mb-2"><?= htmlspecialchars($p['name']) ?> — <strong><?= htmlspecialchars($p['role']) ?></strong></p>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between">
                                <span>Avg KDA: <strong class="text-success"><?= htmlspecialchars($p['kda']) ?></strong></span>
                                <span>TF%: <strong class="text-primary"><?= htmlspecialchars($p['tf']) ?></strong></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>
</body>
</html>
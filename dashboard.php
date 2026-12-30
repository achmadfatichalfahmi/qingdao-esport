<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
require_once 'config/database.php';

$allScrims = readJson('scrims.json');
$scrims = array_filter($allScrims, fn($s) => ($s['deleted_at'] ?? null) === null);

$totalScrim = count($scrims);
$wins = count(array_filter($scrims, fn($s) => $s['status'] === 'Menang'));
$losses = count(array_filter($scrims, fn($s) => $s['status'] === 'Kalah'));
$scheduled = count(array_filter($scrims, fn($s) => $s['status'] === 'Terjadwal'));
$winrate = $totalScrim > 0 ? round(($wins / $totalScrim) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QINGDAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Desktop -->
        <nav class="col-md-2 sidebar d-none d-md-block">
            <div class="brand-pill">QINGDAO</div>
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>DASHBOARD</a>
            <a class="nav-link" href="scrim.php"><i class="bi bi-calendar-event me-2"></i>JADWAL SCRIM</a>
            <a class="nav-link" href="match.php"><i class="bi bi-trophy me-2"></i>MATCH HISTORY</a>
            <a class="nav-link" href="hero.php"><i class="bi bi-shield-shaded me-2"></i>DATA HERO</a>
            <a class="nav-link" href="roster.php"><i class="bi bi-people-fill me-2"></i>ROSTER PEMAIN</a>
            <a class="nav-link" href="evaluasi.php"><i class="bi bi-journal-check me-2"></i>EVALUASI</a>
            <a class="nav-link bg-danger text-white mt-4" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>LOGOUT</a>
        </nav>

        <!-- Main Content -->
        <main class="col-md-10 p-0">
            <!-- Topbar -->
            <div class="topbar d-flex justify-content-between align-items-center gap-2">
                <input type="text" id="globalSearch" class="form-control w-50" placeholder="Pencarian hero / Tim Lawan...">
                <div class="d-flex align-items-center gap-3">
                    <button id="themeToggle" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="toggleDarkMode()">
                        <i class="bi bi-moon-stars-fill me-1"></i> Dark Mode
                    </button>
                    <div class="fw-semibold d-none d-sm-block">
                        <i class="bi bi-person-circle me-1 text-primary"></i>
                        <?= htmlspecialchars($_SESSION['user']['name']) ?>
                    </div>
                </div>
            </div>

            <div class="p-4">
                <!-- External API Quote -->
                <div class="alert alert-info py-2 mb-4" id="daily-quote"></div>

                <!-- 3 Stat Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h6 class="text-muted"><i class="bi bi-graph-up-arrow me-1 text-primary"></i>WINRATE SCRIM</h6>
                            <h2 class="fw-bold text-primary mb-0"><?= $winrate ?>%</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h6 class="text-muted"><i class="bi bi-controller me-1 text-info"></i>TOTAL PERTANDINGAN</h6>
                            <h2 class="fw-bold mb-0"><?= $totalScrim ?></h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card">
                            <h6 class="text-muted"><i class="bi bi-calendar-check me-1 text-success"></i>JADWAL SCRIM AKTIF</h6>
                            <h2 class="fw-bold text-success mb-0"><?= $scheduled ?></h2>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row g-3 mb-4">
                    <div class="col-md-7">
                        <div class="card p-3">
                            <h6 class="fw-bold">Tren Winrate (2021 - 2025)</h6>
                            <canvas id="lineChart" height="120"></canvas>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card p-3">
                            <h6 class="fw-bold">Distribusi Performa (Data Asli Scrim)</h6>
                            <canvas id="pieChart" height="120"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Scrim -->
                <div class="card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">RIWAYAT SCRIM</h6>
                        <button class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="bi bi-printer me-1"></i> Cetak Laporan
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle" id="scrimTable">
                            <thead>
                                <tr><th>Lawan</th><th>Tanggal</th><th>Waktu</th><th>Format</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($scrims as $s): ?>
                                    <?php
                                        $badge = $s['status'] === 'Menang' ? 'bg-success' : ($s['status'] === 'Kalah' ? 'bg-danger' : 'bg-primary');
                                    ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($s['opponent']) ?></strong></td>
                                        <td><?= htmlspecialchars($s['date']) ?></td>
                                        <td><?= htmlspecialchars($s['time']) ?></td>
                                        <td><?= htmlspecialchars($s['format']) ?></td>
                                        <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($s['status']) ?></span></td>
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
<script>
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: ['2021', '2022', '2023', '2024', '2025'],
        datasets: [{
            label: 'Winrate (%)',
            data: [42, 55, 58, 68, <?= $winrate > 0 ? $winrate : 74 ?>],
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            fill: true,
            tension: 0.35
        }]
    }
});

new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Menang', 'Kalah', 'Terjadwal'],
        datasets: [{
            data: [<?= $wins ?>, <?= $losses ?>, <?= $scheduled ?>],
            backgroundColor: ['#2563eb', '#ef4444', '#f59e0b'],
            borderWidth: 2
        }]
    }
});
</script>
</body>
</html>
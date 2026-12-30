<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Scrim - QINGDAO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 sidebar d-none d-md-block">
            <div class="brand-pill">QINGDAO</div>
            <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>DASHBOARD</a>
            <a class="nav-link active" href="scrim.php"><i class="bi bi-calendar-event me-2"></i>JADWAL SCRIM</a>
            <a class="nav-link" href="match.php"><i class="bi bi-trophy me-2"></i>MATCH HISTORY</a>
            <a class="nav-link" href="hero.php"><i class="bi bi-shield-shaded me-2"></i>DATA HERO</a>
            <a class="nav-link" href="roster.php"><i class="bi bi-people-fill me-2"></i>ROSTER PEMAIN</a>
            <a class="nav-link" href="evaluasi.php"><i class="bi bi-journal-check me-2"></i>EVALUASI</a>
            <a class="nav-link bg-danger text-white mt-4" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>LOGOUT</a>
        </nav>

        <main class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3><i class="bi bi-calendar-event me-2 text-primary"></i>Manajemen Jadwal Scrim</h3>
                <div class="d-flex gap-2">
                    <button id="themeToggle" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="toggleDarkMode()">
                        <i class="bi bi-moon-stars-fill me-1"></i> Dark Mode
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#scrimModal" onclick="document.getElementById('scrimForm').reset(); document.getElementById('scrimId').value='';">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Scrim
                    </button>
                </div>
            </div>

            <!-- Tabs Aktif vs Arsip -->
            <ul class="nav nav-pills mb-3">
                <li class="nav-item">
                    <button class="nav-link active" id="tabAktif" onclick="switchScrimTab(false)">
                        <i class="bi bi-list-check me-1"></i> Jadwal Aktif
                    </button>
                </li>
                <li class="nav-item ms-2">
                    <button class="nav-link" id="tabArsip" onclick="switchScrimTab(true)">
                        <i class="bi bi-trash3 me-1"></i> Arsip (Soft Delete)
                    </button>
                </li>
            </ul>

            <div id="loadingState" class="alert alert-secondary d-none">Memuat data...</div>
            <div id="errorState" class="alert alert-danger d-none"></div>

            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="scrimTable">
                        <thead>
                            <tr><th>Tim Lawan</th><th>Tanggal</th><th>Waktu</th><th>Format</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody id="scrimTableBody"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal Form Scrim -->
<div class="modal fade" id="scrimModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content text-dark" id="scrimForm" onsubmit="saveScrim(event)">
            <div class="modal-header">
                <h5 class="modal-title">Form Jadwal Scrim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="scrimId">
                <div class="mb-2">
                    <label class="form-label">Tim Lawan</label>
                    <input type="text" id="opponent" class="form-control" required>
                </div>
                <div class="row mb-2">
                    <div class="col"><label class="form-label">Tanggal</label><input type="date" id="date" class="form-control" required></div>
                    <div class="col"><label class="form-label">Waktu</label><input type="time" id="time" class="form-control" required></div>
                </div>
                <div class="row mb-2">
                    <div class="col">
                        <label class="form-label">Format</label>
                        <select id="format" class="form-select"><option>BO1</option><option>BO3</option><option>BO5</option></select>
                    </div>
                    <div class="col">
                        <label class="form-label">Status</label>
                        <select id="status" class="form-select"><option>Terjadwal</option><option>Menang</option><option>Kalah</option></select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Catatan</label>
                    <textarea id="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
<script>
let showingTrash = false;

function switchScrimTab(isTrash) {
    showingTrash = isTrash;
    document.getElementById('tabAktif').classList.toggle('active', !isTrash);
    document.getElementById('tabArsip').classList.toggle('active', isTrash);
    loadScrimsWithTrash();
}

async function loadScrimsWithTrash() {
    const tbody = document.getElementById('scrimTableBody');
    const loading = document.getElementById('loadingState');
    const errorBox = document.getElementById('errorState');
    if (!tbody) return;

    loading.classList.remove('d-none');
    errorBox.classList.add('d-none');
    tbody.innerHTML = '';

    try {
        const res = await fetch(`api/scrim_api.php${showingTrash ? '?trash=1' : ''}`);
        const result = await res.json();
        if (result.status !== 'success') throw new Error(result.message);

        if (result.data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted">${showingTrash ? 'Arsip kosong.' : 'Belum ada jadwal scrim.'}</td></tr>`;
        } else {
            result.data.forEach(s => {
                const badgeClass = s.status === 'Menang' ? 'bg-success' : (s.status === 'Kalah' ? 'bg-danger' : 'bg-primary');
                const actions = showingTrash
                    ? `<button class="btn btn-sm btn-success" onclick="restoreScrim(${s.id})"><i class="bi bi-arrow-counterclockwise me-1"></i>Pulihkan</button>`
                    : `<button class="btn btn-sm btn-warning" onclick='editScrim(${JSON.stringify(s)})'>Edit</button>
                       <button class="btn btn-sm btn-danger" onclick="deleteScrim(${s.id})">Hapus</button>`;
                tbody.innerHTML += `
                    <tr>
                        <td><strong>${s.opponent}</strong></td>
                        <td>${s.date}</td>
                        <td>${s.time}</td>
                        <td>${s.format}</td>
                        <td><span class="badge ${badgeClass}">${s.status}</span></td>
                        <td>${actions}</td>
                    </tr>
                `;
            });
        }
    } catch (err) {
        errorBox.textContent = 'Gagal memuat data: ' + err.message;
        errorBox.classList.remove('d-none');
    } finally {
        loading.classList.add('d-none');
    }
}

async function restoreScrim(id) {
    const res = await fetch(`api/scrim_api.php?id=${id}`, { method: 'PATCH' });
    const result = await res.json();
    if (result.status === 'success') loadScrimsWithTrash();
    else alert(result.message);
}

// Overwrite loadScrims agar tab tetap sinkron saat tambah/edit/hapus
window.loadScrims = loadScrimsWithTrash;
document.addEventListener('DOMContentLoaded', () => loadScrimsWithTrash());
</script>
</body>
</html>
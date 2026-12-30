// Fetch External Public API (Motivational Quote untuk Tim Esport)
async function loadDailyQuote() {
    const quoteEl = document.getElementById('daily-quote');
    if (!quoteEl) return;
    quoteEl.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memuat motivasi tim...';
    try {
        const res = await fetch('https://api.quotable.io/random?tags=technology|success');
        if (!res.ok) throw new Error('API Error');
        const data = await res.json();
        quoteEl.innerHTML = `<i class="fst-italic">"${data.content}"</i> — <strong>${data.author}</strong>`;
    } catch (err) {
        quoteEl.innerHTML = '<em>"Kerja sama tim dan analisis data adalah kunci kemenangan."</em> — <strong>QINGDAO Coach</strong>';
    }
}

// Pencarian Real-time DOM Manipulation
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    input.addEventListener('keyup', function () {
        const filter = this.value.toLowerCase();
        const rows = table.querySelectorAll('tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
}

// CRUD Scrim via Fetch API (HTTP GET, POST, PUT, DELETE)
async function loadScrims() {
    const tbody = document.getElementById('scrimTableBody');
    const loading = document.getElementById('loadingState');
    const errorBox = document.getElementById('errorState');
    if (!tbody) return;

    loading.classList.remove('d-none');
    errorBox.classList.add('d-none');
    tbody.innerHTML = '';

    try {
        const res = await fetch('api/scrim_api.php');
        const result = await res.json();
        if (result.status !== 'success') throw new Error(result.message);

        if (result.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Belum ada jadwal scrim.</td></tr>';
        } else {
            result.data.forEach(s => {
                const badgeClass = s.status === 'Menang' ? 'bg-success' : (s.status === 'Kalah' ? 'bg-danger' : 'bg-primary');
                tbody.innerHTML += `
                    <tr>
                        <td><strong>${s.opponent}</strong></td>
                        <td>${s.date}</td>
                        <td>${s.time}</td>
                        <td>${s.format}</td>
                        <td><span class="badge ${badgeClass}">${s.status}</span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick='editScrim(${JSON.stringify(s)})'>Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteScrim(${s.id})">Hapus</button>
                        </td>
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

async function saveScrim(e) {
    e.preventDefault();
    const id = document.getElementById('scrimId').value;
    const payload = {
        id: id ? parseInt(id) : null,
        opponent: document.getElementById('opponent').value.trim(),
        date: document.getElementById('date').value,
        time: document.getElementById('time').value,
        format: document.getElementById('format').value,
        status: document.getElementById('status').value,
        notes: document.getElementById('notes').value.trim()
    };

    // Validasi Client-Side
    if (!payload.opponent || !payload.date || !payload.time) {
        alert('Nama tim lawan, tanggal, dan waktu wajib diisi!');
        return;
    }

    const method = id ? 'PUT' : 'POST';
    const res = await fetch('api/scrim_api.php', {
        method: method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    });
    const result = await res.json();
    if (result.status === 'success') {
        bootstrap.Modal.getInstance(document.getElementById('scrimModal')).hide();
        document.getElementById('scrimForm').reset();
        document.getElementById('scrimId').value = '';
        loadScrims();
    } else {
        alert(result.message);
    }
}

function editScrim(s) {
    document.getElementById('scrimId').value = s.id;
    document.getElementById('opponent').value = s.opponent;
    document.getElementById('date').value = s.date;
    document.getElementById('time').value = s.time;
    document.getElementById('format').value = s.format;
    document.getElementById('status').value = s.status;
    document.getElementById('notes').value = s.notes || '';
    new bootstrap.Modal(document.getElementById('scrimModal')).show();
}

async function deleteScrim(id) {
    if (!confirm('Hapus jadwal scrim ini? (Soft Delete)')) return;
    const res = await fetch(`api/scrim_api.php?id=${id}`, { method: 'DELETE' });
    const result = await res.json();
    if (result.status === 'success') loadScrims();
    else alert(result.message);
}

document.addEventListener('DOMContentLoaded', () => {
    loadDailyQuote();
    filterTable('globalSearch', 'scrimTable');
    loadScrims();
});

// ===== DARK MODE TOGGLE =====
function applyTheme(theme) {
    const btn = document.getElementById('themeToggle');
    if (theme === 'dark') {
        document.body.classList.add('dark-mode');
        if (btn) btn.innerHTML = '<i class="bi bi-sun-fill me-1"></i> Light Mode';
    } else {
        document.body.classList.remove('dark-mode');
        if (btn) btn.innerHTML = '<i class="bi bi-moon-stars-fill me-1"></i> Dark Mode';
    }
}

function toggleDarkMode() {
    const isDark = document.body.classList.toggle('dark-mode');
    const theme = isDark ? 'dark' : 'light';
    localStorage.setItem('qingdao_theme', theme);
    applyTheme(theme);
}

// Otomatis terapkan tema saat halaman dimuat
document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('qingdao_theme') || 'light';
    applyTheme(savedTheme);
});
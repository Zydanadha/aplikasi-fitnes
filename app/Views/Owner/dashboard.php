<?= $this->extend('layouts/owner_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-white">Dashboard Owner</h2>
            <p class="text-muted">Ringkasan bisnis gym dan laporan penting</p>
        </div>
        <small class="text-muted"><?= date('d M Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Pendapatan Hari Ini</p>
                            <h3 class="fw-bold text-white">Rp <?= number_format($pendapatan_hari_ini ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <span class="badge bg-success">+15%</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Total Member Aktif</p>
                            <h3 class="fw-bold text-white"><?= number_format($total_member_aktif ?? 0) ?></h3>
                        </div>
                        <span class="badge bg-info">+8%</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Membership Expired Soon</p>
                            <h3 class="fw-bold text-warning"><?= $membership_expired_soon ?? 0 ?></h3>
                        </div>
                        <i class="bi bi-exclamation-triangle-fill text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Penjualan Suplemen Hari Ini</p>
                            <h3 class="fw-bold text-white">Rp <?= number_format($penjualan_suplemen_hari_ini ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <span class="badge bg-primary">+22%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="mb-0">Pendapatan Bulanan</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 h-100">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="mb-0">Membership Status</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-3">
                            <span><span class="text-success">●</span> Active</span>
                            <strong><?= number_format($total_member_aktif ?? 0) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span><span class="text-danger">●</span> Expired</span>
                            <strong><?= $membership_expired_soon ?? 0 ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Hampir Expired -->
    <div class="card border-0 mt-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Member Hampir Expired</h5>
            <a href="#" class="btn btn-sm btn-danger">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Telepon</th>
                        <th>Tanggal Expired</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($expired_members ?? [] as $m): ?>
                    <tr>
                        <td><?= esc($m['nama']) ?></td>
                        <td><?= esc($m['telpon']) ?></td>
                        <td><?= date('d M Y', strtotime($m['expired'])) ?></td>
                        <td><span class="text-warning">Segera</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('revenueChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar'],
        datasets: [{
            label: 'Pendapatan',
            data: <?= json_encode($monthly_revenue ?? [82,95,78,105,92,112]) ?>,
            backgroundColor: '#EF4444',
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#334155' }, ticks: { color: '#94A3B8' } },
            x: { grid: { color: '#334155' }, ticks: { color: '#94A3B8' } }
        }
    }
});
</script>

<?= $this->endSection() ?>
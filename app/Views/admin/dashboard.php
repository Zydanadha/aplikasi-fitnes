<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Dashboard Admin</h2>
            <p class="text-muted mb-0">Selamat datang kembali di FitAdmin</p>
        </div>
        <small class="text-muted"><?= date('d F Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Total Member</p>
                            <h3 class="mb-0 fw-bold"><?= number_format($totalMember ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Kasir Aktif</p>
                            <h3 class="mb-0 fw-bold"><?= number_format($totalKasir ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-person-badge-fill fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Produk Suplemen</p>
                            <h3 class="mb-0 fw-bold"><?= number_format($totalProduk ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-box-seam-fill fs-1 text-info"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted mb-1">Omzet Hari Ini</p>
                            <h3 class="mb-0 fw-bold">Rp <?= number_format($totalOmzetHariIni ?? 0) ?></h3>
                        </div>
                        <i class="bi bi-currency-dollar fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Grafik Pendapatan Bulanan -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-semibold">Pendapatan Bulanan</h5>
                    <select class="form-select form-select-sm w-auto">
                        <option>6 Bulan Terakhir</option>
                    </select>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="110"></canvas>
                </div>
            </div>
        </div>

        <!-- Statistik Cepat -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-semibold">Statistik Cepat</h5>
                </div>
                <div class="card-body">

                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-person-plus fs-2 text-primary"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Member Baru Hari Ini</p>
                            <h4 class="fw-bold mb-0">23</h4>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-check-circle fs-2 text-success"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Check-in Hari Ini</p>
                            <h4 class="fw-bold mb-0">156</h4>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-clock-history fs-2 text-warning"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Segera Kedaluwarsa</p>
                            <h4 class="fw-bold mb-0">34</h4>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                            <i class="bi bi-box-seam fs-2 text-danger"></i>
                        </div>
                        <div>
                            <p class="text-muted mb-1 small">Produk Stok Rendah</p>
                            <h4 class="fw-bold mb-0">7</h4>
                        </div>
                    </div>

                </div>
                <div class="card-footer bg-white border-top">
                    <a href="#" class="btn btn-danger w-100">Lihat Semua Peringatan</a>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart');

    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Pendapatan',
                    data: [850000, 920000, 1050000, 1180000, 1320000, 1480000],
                    backgroundColor: '#1E3A5F',
                    borderRadius: 8,
                    barThickness: 35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1E3A5F',
                        titleColor: '#fff',
                        bodyColor: '#ddd'
                    }
                },
                scales: {
                    y: {
                        grid: { color: '#e5e7eb' },
                        ticks: { 
                            color: '#6b7280',
                            callback: function(val) { return 'Rp ' + (val/1000000) + 'jt'; }
                        }
                    },
                    x: {
                        grid: { color: '#e5e7eb' },
                        ticks: { color: '#6b7280' }
                    }
                }
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
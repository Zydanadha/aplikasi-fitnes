<?= $this->extend('layouts/kasir_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">

    <!-- Welcome -->
    <div class="d-flex align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            👋 Selamat Datang, <?= esc(session()->get('username') ?? 'Kasir') ?>!
        </h2>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-1">Transaksi Hari Ini</h5>
                    <h2 class="mb-0"><?= number_format($totalTransaksiHariIni ?? 0) ?></h2>
                    <small>Transaksi</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-1">Omzet Hari Ini</h5>
                    <h2 class="mb-0">Rp <?= number_format($omzetHariIni ?? 0, 0, ',', '.') ?></h2>
                    <small>Pendapatan</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-1">Total Member</h5>
                    <h2 class="mb-0"><?= number_format($totalMember ?? 0) ?></h2>
                    <small>Terdaftar</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="mb-1">Member Baru Hari Ini</h5>
                    <h2 class="mb-0"><?= number_format($newMembersToday ?? 0) ?></h2>
                    <small>Bergabung</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Penjualan -->
    <div class="card shadow-sm mb-5">
        <div class="card-header bg-white">
            <h5 class="mb-0">📊 Grafik Penjualan 7 Hari Terakhir</h5>
        </div>
        <div class="card-body">
            <canvas id="salesChart" height="100"></canvas>
        </div>
    </div>

    <!-- Tombol Buat Transaksi -->
    <div class="text-center">
        <a href="<?= base_url('kasir/home') ?>" class="btn btn-primary btn-lg px-5 py-3">
            <i class="bi bi-cart-check fs-4 me-2"></i> Buat Transaksi Baru
        </a>
    </div>

</div>

<?= $this->endSection() ?>

<!-- Chart.js Script -->
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Omzet (Rp)',
                data: <?= json_encode($salesData ?? [1200000, 850000, 2100000, 1450000, 980000, 1750000, 1320000]) ?>,
                backgroundColor: '#0d6efd',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
});
</script>
<?= $this->endSection() ?>
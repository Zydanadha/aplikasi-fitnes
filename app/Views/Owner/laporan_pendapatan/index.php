<?= $this->extend('layouts/owner_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Laporan Pendapatan</h2>
    </div>

    <!-- Filter -->
    <div class="card border-0 mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sumber</label>
                    <select name="source" class="form-select">
                        <option value="">Semua Sumber</option>
                        <option value="membership">Membership</option>
                        <option value="suplemen">Suplemen</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-danger w-100">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Chart Pendapatan Harian -->
    <div class="card border-0 mb-4">
        <div class="card-header bg-transparent border-bottom">
            <h5 class="mb-0">Pendapatan Harian</h5>
        </div>
        <div class="card-body">
            <canvas id="dailyChart" height="100"></canvas>
        </div>
    </div>

    <!-- Tabel Detail Transaksi -->
    <div class="card border-0">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between">
            <h5 class="mb-0">Detail Transaksi</h5>
            <small class="text-muted">Menampilkan <?= count($transactions) ?> transaksi</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Tanggal & Waktu</th>
                            <th>Jenis Transaksi</th>
                            <th>Nama Pembeli</th>
                            <th>Kasir</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($transactions as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= $t['invoice_number'] ?? 'TRX-' . $t['id'] ?></strong></td>
                            <td><?= date('d M Y, H:i', strtotime($t['transaction_date'])) ?></td>
                            <td>
                                <span class="badge <?= $t['member_id'] ? 'bg-success' : 'bg-info' ?>">
                                    <?= $t['member_id'] ? 'Membership' : 'Suplemen' ?>
                                </span>
                            </td>
                            <td><?= esc($t['nama_pembeli'] ?? 'Umum') ?></td>
                            <td><?= esc($t['nama_kasir'] ?? '-') ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-outline-light">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const dailyCtx = document.getElementById('dailyChart');

new Chart(dailyCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($daily_revenue ?? [], 'tanggal')) ?>,
        datasets: [{
            label: 'Pendapatan Harian',
            data: <?= json_encode(array_column($daily_revenue ?? [], 'revenue')) ?>,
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
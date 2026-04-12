<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Transactions</h2>
            <p class="text-muted mb-0">View all transactions and details</p>
        </div>
        <small class="text-muted"><?= date('F d, Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Transactions</p>
                            <h3 class="mb-0"><?= number_format($totalTransactions ?? 0) ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-receipt fs-3 text-primary"></i>
                        </div>
                    </div>
                    <small class="text-success">+0%</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Revenue</p>
                            <h3 class="mb-0">Rp <?= number_format($totalRevenue ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-currency-dollar fs-3 text-success"></i>
                        </div>
                    </div>
                    <small class="text-success">+8%</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Transactions Today</p>
                            <h3 class="mb-0"><?= number_format($transactionsToday ?? 0) ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-graph-up fs-3 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="date" class="form-control" value="2026-03-01">
                        <span class="input-group-text bg-white">-</span>
                        <input type="date" class="form-control" value="2026-03-12">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select">
                        <option>All Types</option>
                        <option>Membership</option>
                        <option>Suplemen</option>
                    </select>
                </div>
                <div class="col-md-5 text-end">
                    <button class="btn btn-danger me-2">Apply Filter</button>
                    <button class="btn btn-outline-secondary">Export to CSV/PDF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID Transaksi</th>
                        <th>Tanggal</th>
                        <th>Nama Member / Customer</th>
                        <th>Jenis Transaksi</th>
                        <th>Total</th>
                        <th>Kasir</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Belum ada transaksi</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $key => $t): ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><strong><?= esc($t['invoice_number']) ?></strong></td>
                            <td><?= date('d-m-Y', strtotime($t['transaction_date'])) ?></td>
                            <td><?= esc($t['member_name'] ?? 'Umum') ?></td>
                           <td>
    <span class="badge 
        <?= ($t['jenis_transaksi'] == 'Membership') ? 'bg-primary' : 'bg-info' ?>">
        <?= esc($t['jenis_transaksi'] ?? 'Lainnya') ?>
    </span>
</td>
                            <td class="fw-bold text-success">Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                            <td><?= esc($t['cashier_name']) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/transactions/'.$t['id']) ?>" 
                                   class="btn btn-sm btn-primary">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
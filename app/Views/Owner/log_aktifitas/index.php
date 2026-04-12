<?= $this->extend('layouts/owner_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Log Aktivitas</h2>
            <p class="text-muted">Riwayat aktivitas Admin, Kasir, dan Owner</p>
        </div>
        <small class="text-muted"><?= date('d M Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- Filter -->
    <div class="card border-0 mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <select class="form-select">
                        <option>Semua Role</option>
                        <option>Owner</option>
                        <option>Admin</option>
                        <option>Kasir</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" class="form-control">
                </div>
                <div class="col-md-6">
                    <button class="btn btn-danger">Terapkan Filter</button>
                    <button class="btn btn-outline-light ms-2">Export CSV</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Log -->
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Aktivitas</th>
                            <th>Keterangan</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= date('d M Y, H:i', strtotime($log['created_at'])) ?></td>
                            <td><strong><?= esc($log['username'] ?? 'System') ?></strong></td>
                            <td>
                                <span class="badge 
                                    <?= $log['role'] == 'owner' ? 'bg-danger' : 
                                       ($log['role'] == 'admin' ? 'bg-primary' : 'bg-info') ?>">
                                    <?= ucfirst($log['role']) ?>
                                </span>
                            </td>
                            <td><?= esc($log['activity']) ?></td>
                            <td><?= esc($log['description']) ?></td>
                            <td class="text-muted"><?= esc($log['ip_address'] ?? '-') ?></td>
                        </tr>
                        <?php endforeach; ?>

                        <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada aktivitas tercatat</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
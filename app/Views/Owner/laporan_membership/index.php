<?= $this->extend('layouts/owner_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Laporan Membership</h2>
            <p class="text-muted">Ringkasan status membership member gym</p>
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
                            <p class="text-muted small">Total Member</p>
                            <h3 class="fw-bold"><?= number_format($total_member ?? 0) ?></h3>
                        </div>
                        <span class="badge bg-info">+5%</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Member Aktif</p>
                            <h3 class="fw-bold"><?= number_format($member_aktif ?? 0) ?></h3>
                        </div>
                        <span class="badge bg-success">+3%</span>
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
                            <h3 class="fw-bold text-warning"><?= number_format($expired_soon ?? 0) ?></h3>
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
                            <p class="text-muted small">Member Baru Bulan Ini</p>
                            <h3 class="fw-bold"><?= number_format($member_baru_bulan_ini ?? 0) ?></h3>
                        </div>
                        <span class="badge bg-primary">+12%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card border-0 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Periode</label>
                    <input type="text" class="form-control" value="1 Maret - 13 Maret 2026" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select">
                        <option>Semua Status</option>
                        <option>Aktif</option>
                        <option>Hampir Expired</option>
                        <option>Expired</option>
                    </select>
                </div>
                <div class="col-md-5 text-end">
                    <button class="btn btn-danger me-2">Terapkan Filter</button>
                    <button class="btn btn-outline-light">Export CSV/PDF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Membership -->
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Member</th>
                            <th>Telepon</th>
                            <th>Tanggal Daftar</th>
                            <th>Status Membership</th>
                            <th>Tanggal Expired</th>
                            <th>Paket Saat Ini</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($memberships ?? [] as $m): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= esc($m['nama']) ?></strong></td>
                            <td><?= esc($m['phone']) ?></td>
                            <td><?= date('d M Y', strtotime($m['tanggal_daftar'])) ?></td>
                            <td>
                                <span class="badge <?= $m['status'] == 'active' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= ucfirst($m['status']) ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($m['end_date'])) ?></td>
                            <td><?= esc($m['package_name'] ?? '-') ?></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-outline-light">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
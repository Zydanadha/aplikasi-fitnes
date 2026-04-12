<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Membership</h2>
            <p class="text-muted mb-0">Kelola paket membership gym dan detailnya</p>
        </div>
        <div class="text-end">
            <small class="text-muted"><?= date('d F Y') ?> pukul <?= date('H:i') ?> WIB</small>
        </div>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Total Paket</p>
                            <h3 class="mb-0"><?= $totalPackages ?? 0 ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-box-seam fs-3 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Paket Aktif</p>
                            <h3 class="mb-0"><?= $activePackages ?? 0 ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Total Pendapatan</p>
                            <h3 class="mb-0">Rp <?= number_format($totalRevenue ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-currency-dollar fs-3 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small mb-1">Akan Berakhir</p>
                            <h3 class="mb-0 text-warning"><?= $expiringSoon ?? 0 ?></h3>
                            <small class="text-muted">member</small>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clock-history fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= base_url('admin/packages/new') ?>" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah Paket Baru
        </a>
        
        <div class="d-flex gap-2">
            <select class="form-select">
                <option>Filter: Semua</option>
                <option>Hanya Aktif</option>
                <option>Tidak Aktif</option>
            </select>
            <input type="text" class="form-control" style="width: 280px;" 
                   placeholder="Cari nama, durasi...">
        </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="80" class="text-center">Foto</th>
                        <th>ID</th>
                        <th>Nama Paket</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Aktif</th>
                        <th>Member</th>
                        <th>Total Pendapatan</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-end" width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($packages)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">Belum ada paket membership</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($packages as $p): ?>
                        <tr>
                            <td class="text-center">
                                <?php if (!empty($p['photo'])): ?>
                                    <img src="<?= base_url('uploads/packages/' . $p['photo']) ?>" 
                                         width="55" height="55" class="rounded" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center rounded" style="width:55px;height:55px;">
                                        <i class="bi bi-image text-secondary"></i>
                                    </div>
                                <?php endif; ?>
                            </td>

                            <td><?= esc($p['package_code'] ?? '#PKG-'.str_pad($p['id'], 3, '0', STR_PAD_LEFT)) ?></td>
                            <td><strong><?= esc($p['package_name']) ?></strong></td>
                            
<td class="fw-medium">
    <?php 
    if (!empty($p['duration_months']) && $p['duration_months'] > 0) {
        echo $p['duration_months'] . ' Bulan';
    } 
    elseif (!empty($p['duration_days']) && $p['duration_days'] > 0) {
        if ($p['duration_days'] % 7 === 0) {
            $minggu = $p['duration_days'] / 7;
            echo $minggu . ' Minggu';
        } else {
            echo $p['duration_days'] . ' Hari';
        }
    } else {
        echo '<span class="text-muted">-</span>';
    }
    ?>
</td>
                            <td class="fw-medium">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($p['is_active'] == 1): ?>
                                    <span class="badge bg-success">Ya</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $p['members_using'] ?? 0 ?></td>
                            <td>Rp <?= number_format($p['total_revenue'] ?? 0, 0, ',', '.') ?></td>
                            <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                            
                            <!-- AKSI EDIT & HAPUS -->
                           <td class="text-end">
    <a href="<?= base_url('admin/packages/' . $p['id'] . '/edit') ?>" 
       class="btn btn-sm btn-outline-primary me-1">
        <i class="bi bi-pencil"></i>
    </a>
    
    <form action="<?= base_url('admin/packages/' . $p['id'] . '/delete') ?>" 
          method="post" class="d-inline"
          onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
        <button type="submit" class="btn btn-sm btn-outline-danger">
            <i class="bi bi-trash"></i>
        </button>
    </form>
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
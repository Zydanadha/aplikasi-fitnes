<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid" style="background:#f5f7fa; min-height:100vh; padding:20px;">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Member</h2>
            <p class="text-muted mb-0">Kelola data member gym</p>
        </div>
        <small class="text-muted"><?= date('d F Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- SUMMARY CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Total Member</p>
                        <h3 class="mb-0"><?= number_format($totalMembers ?? 0) ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="bi bi-people fs-3 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Member Aktif</p>
                        <h3 class="mb-0"><?= number_format($activeMembers ?? 0) ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="bi bi-check-circle fs-3 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Member Baru</p>
                        <h3 class="mb-0"><?= number_format($newMembers ?? 0) ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="bi bi-person-plus fs-3 text-info"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small mb-1">Akan Berakhir</p>
                        <h3 class="mb-0 text-warning"><?= number_format($expiringSoon ?? 0) ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="bi bi-clock-history fs-3 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ACTION BAR -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="<?= base_url('admin/members/new') ?>" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah Member Baru
        </a>

        <div class="d-flex gap-2">
            <select class="form-select">
                <option>Filter: Semua</option>
                <option>Aktif</option>
                <option>Kadaluarsa</option>
            </select>
            <input type="text" class="form-control" style="width: 260px;" 
                   placeholder="Cari nama, no hp...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>No HP</th>
                        <th>Email</th>
                        <th>Tanggal Gabung</th>
                        <th>Status</th>
                        <th>Berlaku Sampai</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada data member
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($members as $m): ?>
                        <tr>
                            <td>
                                <strong><?= esc($m['member_code'] ?? '#'.str_pad($m['id'], 3, '0', STR_PAD_LEFT)) ?></strong>
                            </td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['phone']) ?></td>
                            <td><?= esc($m['email'] ?? '-') ?></td>
                            <td><?= date('d M Y', strtotime($m['join_date'])) ?></td>

                            <!-- Status -->
                            <td>
                                <?php if (!empty($m['expiry_date']) && strtotime($m['expiry_date']) >= time()): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Tidak Aktif</span>
                                <?php endif; ?>
                            </td>

                            <!-- Berlaku Sampai -->
                            <td class="text-muted">
                                <?= !empty($m['expiry_date']) 
                                    ? date('d M Y', strtotime($m['expiry_date'])) 
                                    : '-' ?>
                            </td>

                            <!-- Aksi Edit & Hapus -->
                            <td class="text-end">
                                <!-- Edit -->
                                <a href="<?= base_url('admin/members/' . $m['id'] . '/edit') ?>" 
                                   class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <!-- Hapus -->
                                <form action="<?= base_url('admin/members/' . $m['id'] . '/delete') ?>" 
                                      method="post" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus member <?= esc($m['nama']) ?>?')">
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
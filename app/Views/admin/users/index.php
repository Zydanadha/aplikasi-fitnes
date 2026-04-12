<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Kelola User</h2>
            <p class="text-muted mb-0">Manage admin, kasir, and owner accounts</p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Total Users</div>
                            <h3 class="fw-bold mb-0"><?= $totalUsers ?? 0 ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-people-fill fs-3 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Active Admins</div>
                            <h3 class="fw-bold mb-0"><?= $totalAdmin ?? 0 ?></h3>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-shield-lock-fill fs-3 text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Active Kasir</div>
                            <h3 class="fw-bold mb-0"><?= $totalKasir ?? 0 ?></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-cash-stack fs-3 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small mb-1">Active Owner</div>
                            <h3 class="fw-bold mb-0"><?= $totalOwner ?? 0 ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-3">
                            <i class="bi bi-person-badge-fill fs-3 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Bar - Putih Clean -->
    <div class="bg-white p-3 rounded-3 shadow-sm border mb-4 d-flex flex-wrap align-items-center gap-3">
        
        <!-- Tombol Tambah User -->
        <a href="<?= base_url('admin/users/new') ?>" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah User
        </a>

        <!-- Filter Role -->
        <select class="form-select" style="width: 180px;">
            <option value="">All Roles</option>
            <option value="admin">Admin</option>
            <option value="kasir">Kasir</option>
            <option value="owner">Owner</option>
        </select>

        <!-- Search -->
        <div class="input-group" style="width: 320px;">
            <span class="input-group-text bg-white border">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control" 
                   placeholder="Search by name, email, role...">
        </div>
    </div>

    <!-- Tabel User -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">Belum ada data user</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['id'] ?></td>
                            <td><strong><?= esc($user['username']) ?></strong></td>
                            <td><?= esc($user['email']) ?></td>
                            <td>
                                <?php 
                                    $roleColor = $user['role'] == 'admin' ? 'danger' : ($user['role'] == 'kasir' ? 'warning' : 'info');
                                ?>
                                <span class="badge bg-<?= $roleColor ?>">
                                    <?= ucfirst($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                    $statusClass = isset($user['active']) && $user['active'] ? 'success' : 'secondary';
                                    $statusText  = isset($user['active']) && $user['active'] ? 'Aktif' : 'Nonaktif';
                                ?>
                                <span class="badge bg-<?= $statusClass ?>">
                                    <?= $statusText ?>
                                </span>
                            </td>
                            <td><?= date('d M Y', strtotime($user['created_at'] ?? date('Y-m-d'))) ?></td>
                            <td class="text-end">
                                <a href="<?= base_url('admin/users/' . $user['id'] . '/edit') ?>" 
                                   class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="return confirm('Yakin hapus user ini?')" 
                                   class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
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
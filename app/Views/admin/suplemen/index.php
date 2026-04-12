<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Products</h2>
            <p class="text-muted mb-0">Manage supplements, protein, pre-workout and other products</p>
        </div>
        <small class="text-muted"><?= date('F d, Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Products</p>
                            <h3 class="mb-0"><?= number_format($totalProducts ?? 0) ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-box-seam fs-3 text-primary"></i>
                        </div>
                    </div>
                    <small class="text-success">+2%</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Barang Tersedia</p>
                            <h3 class="mb-0"><?= number_format($totalStock ?? 0) ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                    </div>
                    <small class="text-success">+4%</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Stok Sedikit</p>
                            <h3 class="mb-0 text-warning"><?= $lowStock ?? 0 ?></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-exclamation-triangle fs-3 text-warning"></i>
                        </div>
                    </div>
                    <small class="text-warning">Warning</small>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-muted small mb-1">Total Pendapatan</p>
                            <h3 class="mb-0">Rp <?= number_format($totalRevenue ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-currency-dollar fs-3 text-info"></i>
                        </div>
                    </div>
                    <small class="text-success">+15%</small>
                </div>
            </div>
        </div>
    </div>

   <!-- Action Bar - Versi Compact -->
<div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm border">
    
    <!-- Tombol Add New Product -->
    <a href="<?= base_url('admin/suplemen/new') ?>" class="btn btn-danger btn-sm px-3 py-2">
        <i class="bi bi-plus-lg"></i> Add New Product
    </a>

    <!-- Right Side Controls -->
    <div class="d-flex align-items-center gap-2">
        
        <button class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-upload"></i> Import CSV
        </button>
        
        <button class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-download"></i> Export
        </button>

        <select class="form-select form-select-sm" style="width: 160px;">
            <option value="">All Products</option>
            <option value="active">Active Only</option>
            <option value="lowstock">Low Stock</option>
        </select>

        <div class="input-group" style="width: 280px;">
            <input type="text" class="form-control form-control-sm" 
                   placeholder="Search by name, category...">
            <button class="btn btn-outline-secondary btn-sm" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
</div>

    <!-- Tabel Products -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="60" class="text-center">Photo</th>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Stock</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($suplemen)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">Belum ada data suplemen</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($suplemen as $s): ?>
                        <tr>
                            <td class="text-center">
                                <?php if (!empty($s['photo'])): ?>
                                    <img src="<?= base_url('uploads/suplemen/' . $s['photo']) ?>" 
                                         width="45" height="45" class="rounded" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="rounded bg-secondary d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                        <i class="bi bi-image text-white"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong>#PRD-<?= str_pad($s['id'], 3, '0', STR_PAD_LEFT) ?></strong></td>
                            <td><?= esc($s['product_name']) ?></td>
                            <td><?= esc($s['category'] ?? '-') ?></td>
                            <td class="text-end fw-bold">Rp <?= number_format($s['price'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <span class="badge <?= $s['stock'] <= 20 ? 'bg-danger' : 'bg-success' ?>">
                                    <?= $s['stock'] ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($s['is_active']): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center text-muted small">
                                <?= date('M d, Y', strtotime($s['created_at'])) ?>
                            </td>
                            <td class="text-end">
                                <!-- Tombol Edit -->
                                <a href="<?= base_url('admin/suplemen/' . $s['id'] . '/edit') ?>" 
                                   class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <!-- Tombol Delete -->
                                <a href="<?= base_url('admin/suplemen/' . $s['id'] . '/delete')?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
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
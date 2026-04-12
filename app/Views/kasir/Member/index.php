<?= $this->extend('layouts/kasir_layout') ?>   <!-- atau admin_layout jika di admin -->

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Member</h2>
            <p class="text-muted mb-0">Kelola data member gym</p>
        </div>
        <a href="<?= base_url('kasir/member/new') ?>" class="btn btn-danger">
            <i class="bi bi-plus-lg"></i> Tambah Member Baru
        </a>
    </div>

    <!-- Search -->
    <div class="mb-4">
        <input type="text" id="searchMember" class="form-control" 
               placeholder="Cari nama member, kode, atau nomor HP..." 
               style="max-width: 500px;">
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Kode Member</th>
                        <th>Nama Lengkap</th>
                        <th>No. HP</th>
                        <th>Email</th>
                        <th>Tanggal Gabung</th>
                        <th>Berlaku Sampai</th>   <!-- Kolom baru -->
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Belum ada data member</td>
                    </tr>
                    <?php else: ?>
                        <?php foreach ($members as $m): ?>
                        <tr>
                            <td><strong><?= esc($m['member_code']) ?></strong></td>
                            <td><?= esc($m['nama']) ?></td>
                            <td><?= esc($m['phone']) ?></td>
                            <td><?= esc($m['email'] ?? '-') ?></td>
                            <td><?= date('d M Y', strtotime($m['join_date'])) ?></td>
                            
                            <!-- Berlaku Sampai -->
                            <td>
                                <?php if (!empty($m['expiry_date'])): ?>
                                    <span class="text-danger fw-medium">
                                        <?= date('d M Y', strtotime($m['expiry_date'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>

<td>
    <?php if (isset($m['is_active']) && $m['is_active'] == 1): ?>
        <span class="badge bg-success">Aktif</span>
    <?php else: ?>
        <span class="badge bg-secondary">Tidak Aktif</span>
    <?php endif; ?>
</td>

                            <td class="text-end">
                                <!-- Edit -->
                               <a href="<?= base_url('kasir/member/' . $m['id'] . '/edit') ?>" 
   class="btn btn-sm btn-outline-primary me-1">
    <i class="bi bi-pencil"></i>
</a>
                                
                                <!-- Hapus -->
                               <form action="<?= base_url('kasir/member/' . $m['id'] . '/delete') ?>" 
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
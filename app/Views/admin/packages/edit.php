<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Edit Paket Membership</h2>
            <p class="text-muted">Ubah detail paket membership</p>
        </div>
        <a href="<?= base_url('admin/packages') ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= base_url('admin/packages/' . $package['id'] . '/update') ?>" method="POST" enctype="multipart/form-data">
                
                <!-- Foto Saat Ini -->
                <?php if (!empty($package['photo'])): ?>
                <div class="mb-3 text-center">
                    <img src="<?= base_url('uploads/packages/' . $package['photo']) ?>" 
                         class="rounded" style="max-height: 150px;">
                </div>
                <?php endif; ?>

                <!-- Upload Foto Baru -->
                <div class="mb-4">
                    <label class="form-label fw-medium">Foto Paket</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto</small>
                </div>

                <?php
                // 🔥 AUTO ISI DURASI
                $duration = 1;
                if ($package['category'] === 'Mingguan') {
                    $duration = ($package['duration_days'] ?? 0) / 7;
                } elseif ($package['category'] === 'Harian') {
                    $duration = $package['duration_days'] ?? 1;
                } elseif ($package['category'] === 'Bulanan') {
                    $duration = $package['duration_months'] ?? 1;
                } else {
                    $duration = $package['duration_days'] ?? 1;
                }
                ?>

                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-medium">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="package_name" class="form-control" 
                               value="<?= esc($package['package_name']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-medium">Kategori</label>
                        <select name="category" id="category" class="form-select">
                            <option value="Harian" <?= $package['category'] == 'Harian' ? 'selected' : '' ?>>Harian</option>
                            <option value="Mingguan" <?= $package['category'] == 'Mingguan' ? 'selected' : '' ?>>Mingguan</option>
                            <option value="Bulanan" <?= $package['category'] == 'Bulanan' ? 'selected' : '' ?>>Bulanan</option>
                            <option value="Elite" <?= $package['category'] == 'Elite' ? 'selected' : '' ?>>Elite</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    
                    <!-- 🔥 SATU INPUT DURASI -->
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-medium" id="durasi_label">
                            Durasi <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="duration" id="duration" class="form-control" 
                               value="<?= $duration ?>" min="1" required>
                        <small class="text-muted" id="durasi_small"></small>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" 
                               value="<?= $package['price'] ?>" required>
                    </div>

                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"><?= esc($package['description'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-medium">Status</label>
                        <select name="is_active" class="form-select">
                            <option value="1" <?= $package['is_active'] == 1 ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= $package['is_active'] == 0 ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="<?= base_url('admin/packages') ?>" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateLabel() {
    const cat = document.getElementById('category').value;
    const label = document.getElementById('durasi_label');
    const small = document.getElementById('durasi_small');

    if (cat === 'Harian') {
        label.innerHTML = 'Durasi (Hari) <span class="text-danger">*</span>';
        small.textContent = 'Contoh: 1, 3, 7 hari';
    } 
    else if (cat === 'Mingguan') {
        label.innerHTML = 'Durasi (Minggu) <span class="text-danger">*</span>';
        small.textContent = 'Contoh: 1, 2, 4 minggu';
    } 
    else if (cat === 'Bulanan') {
        label.innerHTML = 'Durasi (Bulan) <span class="text-danger">*</span>';
        small.textContent = 'Contoh: 1, 3, 6 bulan';
    } 
    else {
        label.innerHTML = 'Durasi (Custom) <span class="text-danger">*</span>';
        small.textContent = 'Akan dihitung sebagai hari';
    }
}

document.getElementById('category').addEventListener('change', updateLabel);
window.onload = updateLabel;
</script>

<?= $this->endSection() ?>
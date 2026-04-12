<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Tambah Paket Membership Baru</h2>
            <p class="text-muted">Isi detail paket membership gym</p>
        </div>
        <a href="<?= base_url('admin/packages') ?>" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= base_url('admin/packages/create') ?>" method="POST" enctype="multipart/form-data">
                
                <!-- Foto -->
                <div class="mb-4">
                    <label class="form-label fw-medium">Foto Paket (Opsional)</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted">Format: JPG, PNG. Maksimal 2MB</small>
                </div>

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-medium">Nama Paket <span class="text-danger">*</span></label>
                        <input type="text" name="package_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Harian">Harian</option>
                            <option value="Mingguan">Mingguan</option>
                            <option value="Bulanan">Bulanan</option>
                            <option value="Elite">Elite</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-3">
                    
                    <!-- 🔥 SATU INPUT DURASI -->
                    <div class="col-md-4">
                        <label class="form-label fw-medium" id="durasi_label">
                            Durasi <span class="text-danger">*</span>
                        </label>
                        <input type="number" name="duration" id="duration" class="form-control" min="1" required>
                        <small class="text-muted" id="durasi_small">
                            Pilih kategori dulu
                        </small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" required>
                    </div>

                </div>

                <div class="mb-4 mt-3">
                    <label class="form-label fw-medium">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-medium">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" selected>Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                    <a href="<?= base_url('admin/packages') ?>" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-danger px-4">
                        <i class="bi bi-save"></i> Simpan Paket
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('category').addEventListener('change', function() {
    const cat = this.value;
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
    else if (cat === 'Elite') {
        label.innerHTML = 'Durasi (Custom) <span class="text-danger">*</span>';
        small.textContent = 'Bebas (akan dihitung sebagai hari)';
    } 
    else {
        label.innerHTML = 'Durasi <span class="text-danger">*</span>';
        small.textContent = 'Pilih kategori dulu';
    }
});
</script>

<?= $this->endSection() ?>
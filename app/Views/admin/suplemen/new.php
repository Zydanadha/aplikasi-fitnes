<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Tambah Suplemen Baru</h3>
        <a href="<?= base_url('admin/suplemen') ?>" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Form Input Suplemen</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/suplemen/create') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Suplemen <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" 
                               placeholder="Contoh: Whey Protein Gold 1kg" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="harga" class="form-control" placeholder="45000" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" 
                               placeholder="Protein, Creatine, Vitamin, Pre-Workout, dll">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stok Awal <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control" value="0" min="0" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Foto Suplemen</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                        <small class="text-muted">JPG, PNG, Max 2MB</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4" 
                                  placeholder="Masukkan deskripsi produk, komposisi, dll..."></textarea>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="reset" class="btn btn-secondary px-4">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save"></i> Simpan Suplemen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
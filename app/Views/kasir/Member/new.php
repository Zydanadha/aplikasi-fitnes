<?= $this->extend('layouts/kasir_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Tambah Member Baru</h2>
        <a href="<?= base_url('kasir/member') ?>" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= base_url('kasir/member/create') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="gender" class="form-select">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <a href="<?= base_url('kasir/member') ?>" class="btn btn-secondary me-2">Batal</a>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-save"></i> Simpan Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
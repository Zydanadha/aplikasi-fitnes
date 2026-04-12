<?= $this->extend('layouts/kasir_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h4 class="mb-0">Edit Data Member</h4>
                </div>
                <div class="card-body">

                    <form action="<?= base_url('kasir/member/' . $member['id'] . '/update') ?>" method="post">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Member</label>
                                <input type="text" class="form-control" value="<?= esc($member['member_code']) ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Gabung</label>
                                <input type="text" class="form-control" 
                                       value="<?= date('d M Y', strtotime($member['join_date'])) ?>" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" 
                                   value="<?= esc($member['nama']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. HP <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" 
                                   value="<?= esc($member['phone']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= esc($member['email'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="Laki-laki" <?= ($member['gender'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="Perempuan" <?= ($member['gender'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>

                        <!-- STATUS MEMBER - MANUAL -->
                        <div class="mb-3">
                            <label class="form-label">Status Member</label>
                            <select name="is_active" class="form-select">
                                <option value="1" <?= (isset($member['is_active']) && $member['is_active'] == 1) ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= (isset($member['is_active']) && $member['is_active'] == 0) ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="<?= base_url('kasir/member') ?>" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
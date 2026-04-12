<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid" style="background:#f5f7fa; min-height:100vh; padding:20px 40px;">

    <div class="row justify-content-center">
        <!-- Diperlebar maksimal -->
        <div class="col-xl-11 col-lg-12">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-4">
                    <h4 class="mb-0 fw-bold">Edit Data Member</h4>
                </div>
                
                <div class="card-body p-5">

                    <form action="<?= base_url('admin/members/' . $member['id'] . '/update') ?>" method="post">

                        <div class="row g-4">

                            <!-- Baris 1: Kode & Tanggal Gabung -->
                            <div class="col-md-6">
                                <label class="form-label">Kode Member</label>
                                <input type="text" class="form-control bg-light" 
                                       value="<?= esc($member['member_code']) ?>" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal Gabung</label>
                                <input type="text" class="form-control bg-light" 
                                       value="<?= date('d M Y', strtotime($member['join_date'])) ?>" readonly>
                            </div>

                            <!-- Nama Lengkap (full width) -->
                            <div class="col-12">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" 
                                       value="<?= esc($member['nama']) ?>" required>
                            </div>

                            <!-- No HP & Email -->
                            <div class="col-md-6">
                                <label class="form-label">No. HP <span class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control" 
                                       value="<?= esc($member['phone']) ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= esc($member['email'] ?? '') ?>">
                            </div>

                            <!-- Jenis Kelamin & Status -->
                            <div class="col-md-6">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="gender" class="form-select">
                                    <option value="Laki-laki" <?= ($member['gender'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= ($member['gender'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status Member</label>
                                <select name="is_active" class="form-select">
                                    <option value="1" <?= (isset($member['is_active']) && $member['is_active'] == 1) ? 'selected' : '' ?>>Aktif</option>
                                    <option value="0" <?= (isset($member['is_active']) && $member['is_active'] == 0) ? 'selected' : '' ?>>Tidak Aktif</option>
                                </select>
                                <small class="text-muted">Jika dinonaktifkan, member tidak akan muncul di kasir.</small>
                            </div>

                        </div>

                        <!-- Tombol -->
                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-primary px-5 py-3">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                            <a href="<?= base_url('admin/members') ?>" class="btn btn-secondary px-5 py-3">
                                Batal
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

<?= $this->endSection() ?>
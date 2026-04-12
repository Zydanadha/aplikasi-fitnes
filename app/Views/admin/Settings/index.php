<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h2 class="fw-bold mb-4">Settings Akun</h2>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/settings/update') ?>" method="post" enctype="multipart/form-data">
                        
                       <!-- Foto Profil -->
<div class="text-center mb-5">
    <div class="position-relative d-inline-block">
        <?php 
        $photoPath = $user['photo'] ? 'uploads/profile/' . $user['photo'] : 'uploads/profile/default.jpg';
        ?>
        <img src="<?= base_url($photoPath) ?>" 
             class="rounded-circle border border-3 border-white shadow" 
             width="160" height="160" style="object-fit: cover;">
        
        <label for="foto" class="btn btn-dark btn-sm position-absolute bottom-0 end-0 rounded-circle">
            <i class="bi bi-camera-fill"></i>
        </label>
        <input type="file" id="foto" name="foto" class="d-none" accept="image/*">
    </div>
    <p class="mt-3 text-muted">Klik ikon kamera untuk mengganti foto profil</p>
</div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= esc($user['email']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" 
                                       value="<?= esc($user['username']) ?>">
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="form-label">Role Saat Ini</label>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary fs-6 px-3 py-2">
                                    <i class="bi bi-shield-check"></i> <?= esc(ucfirst($user['role'])) ?>
                                </span>
                                <span class="badge bg-warning text-dark">Locked</span>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="form-label">Status Akun</label>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    <i class="bi bi-check-circle"></i> Active
                                </span>
                                <small class="text-muted">Hanya bisa diubah oleh Admin lain.</small>
                            </div>
                        </div>

                        <hr class="my-5">

                        <h5 class="mb-3">Ganti Password</h5>
                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password_baru" class="form-control" 
                                   placeholder="Minimal 6 karakter">
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
                        </div>

                        <button type="submit" class="btn btn-primary px-5 mt-4">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>  
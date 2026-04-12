<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid" style="background:#f5f7fa; min-height:100vh; padding:30px;">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0 fw-bold">Edit User</h4>
                </div>
                
                <div class="card-body p-4">

                    <form action="<?= base_url('admin/users/' . $user['id'] . '/update') ?>" method="post">

                        <div class="row g-3">

                            <!-- Username -->
                            <div class="col-md-6">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" 
                                       value="<?= esc($user['username']) ?>" required>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?= esc($user['email']) ?>" required>
                            </div>

                            <!-- Password Baru (Opsional) -->
                            <div class="col-md-6">
                                <label class="form-label">Password Baru <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small></label>
                                <input type="password" name="password_baru" class="form-control" 
                                       placeholder="Minimal 6 karakter">
                            </div>

                            <!-- Role -->
                            <div class="col-md-6">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role" class="form-select" required>
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="kasir" <?= $user['role'] === 'kasir' ? 'selected' : '' ?>>Kasir</option>
                                    <option value="owner" <?= $user['role'] === 'owner' ? 'selected' : '' ?>>Owner</option>
                                </select>
                            </div>

                            <!-- Status Aktif -->
                            <div class="col-12">
                                <label class="form-label">Status Akun</label>
                                <select name="active" class="form-select">
                                    <option value="1" <?= $user['active'] == 1 ? 'selected' : '' ?>>Aktif</option>
                                    <option value="0" <?= $user['active'] == 0 ? 'selected' : '' ?>>Non Aktif</option>
                                </select>
                            </div>

                        </div>

                        <div class="d-flex gap-3 mt-5">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                            <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary px-4">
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
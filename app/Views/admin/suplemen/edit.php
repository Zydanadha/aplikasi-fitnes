<?= $this->extend('layouts/admin_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h2 class="fw-bold mb-4"><?= $title ?? 'Edit Suplemen' ?></h2>

    <div class="card shadow-sm">
        <div class="card-body">
           <form action="<?= base_url('admin/suplemen/' . $product['id'] . '/update') ?>" 
                  method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-8">

                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="nama" class="form-control" 
                                   value="<?= old('nama', $product['product_name'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" 
                                   value="<?= old('kategori', $product['category'] ?? '') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" 
                                   value="<?= old('harga', $product['price'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" 
                                   value="<?= old('stok', $product['stock'] ?? '') ?>" required>
                        </div>

                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Foto Produk</label><br>
                        <?php if (!empty($product['photo'])): ?>
                            <img src="<?= base_url('uploads/suplemen/' . $product['photo']) ?>" 
                                 class="img-thumbnail mb-3" width="200">
                        <?php endif; ?>

                        <input type="file" name="foto" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ingin ganti foto</small>
                    </div>
                </div>

                <hr>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= base_url('admin/suplemen') ?>" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
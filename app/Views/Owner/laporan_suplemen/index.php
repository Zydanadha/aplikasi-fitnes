<?= $this->extend('layouts/owner_layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Laporan Penjualan Suplemen</h2>
            <p class="text-muted">Ringkasan penjualan produk suplemen dan stok</p>
        </div>
        <small class="text-muted"><?= date('d M Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-5">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Total Penjualan Suplemen Hari Ini</p>
                            <h3 class="fw-bold text-white">Rp <?= number_format($penjualan_hari_ini ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <span class="badge bg-success">+22%</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Total Penjualan Bulan Ini</p>
                            <h3 class="fw-bold text-white">Rp <?= number_format($penjualan_bulan_ini ?? 0, 0, ',', '.') ?></h3>
                        </div>
                        <span class="badge bg-success">+18%</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Produk Terlaris</p>
                            <h5 class="fw-bold"><?= esc($produk_terlaris->product_name ?? 'Belum ada data') ?></h5>
                            <small class="text-muted"><?= $produk_terlaris->total_qty ?? 0 ?> terjual</small>
                        </div>
                        <i class="bi bi-trophy-fill text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Stok Rendah (<10)</p>
                            <h3 class="fw-bold text-warning"><?= $stok_rendah ?? 0 ?> produk</h3>
                        </div>
                        <i class="bi bi-exclamation-triangle-fill text-warning fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="text-muted small">Transaksi Suplemen Hari Ini</p>
                            <h3 class="fw-bold"><?= number_format($transaksi_suplemen_hari_ini ?? 0) ?></h3>
                        </div>
                        <span class="badge bg-primary">+12%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card border-0 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Periode</label>
                    <input type="text" class="form-control" value="1 Maret - 13 Maret 2026" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Semua Produk</label>
                    <select class="form-select">
                        <option>Semua Produk</option>
                    </select>
                </div>
                <div class="col-md-5 text-end">
                    <button class="btn btn-danger me-2">Terapkan Filter</button>
                    <button class="btn btn-outline-light">Export CSV/PDF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Detail Penjualan Suplemen -->
    <div class="card border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Invoice</th>
                            <th>Tanggal & Waktu</th>
                            <th>Nama Produk</th>
                            <th>Qty</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                            <th>Kasir</th>
                            <th>Nama Pembeli</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($transactions ?? [] as $t): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= $t['invoice_number'] ?? 'TRX-' . $t['id'] ?></strong></td>
                            <td><?= date('d M Y, H:i', strtotime($t['transaction_date'])) ?></td>
                            <td><?= esc($t['product_name']) ?></td>
                            <td><?= $t['quantity'] ?></td>
                            <td>Rp <?= number_format($t['unit_price'], 0, ',', '.') ?></td>
                            <td class="fw-bold">Rp <?= number_format($t['subtotal'], 0, ',', '.') ?></td>
                            <td><?= esc($t['kasir'] ?? '-') ?></td>
                            <td><?= esc($t['pembeli'] ?? 'Umum') ?></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-sm btn-outline-light"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
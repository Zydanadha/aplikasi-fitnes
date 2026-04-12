<?= $this->extend('layouts/kasir_layout') ?>

<?= $this->section('content') ?>
<div class="container py-5">

    <div class="text-center mb-5">
        <!-- Header Biru -->
        <div style="background: #1E3A5F; color: white; padding: 50px 20px; border-radius: 16px 16px 0 0; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
            <h1 class="display-3 fw-bold mb-2">Berhasil!</h1>
           <p class="lead mb-0">Terima kasih telah memilih REXFITNESS sebagai partner kebugaran Anda</p>
        </div>

        <!-- Kotak Putih Utama (Rapi & Centered) -->
     <div class="bg-white shadow rounded-bottom p-5">
            
            <p class="text-muted fs-5 mb-5">
                Pesanan Anda sedang kami siapkan dengan penuh cinta ❤️
            </p>

            <div class="row g-5">
                
                <!-- Informasi Pesanan -->
                <div class="col-lg-5">
                    <div class="border rounded-4 p-4 h-100" style="background:#f8f9fa;">
                        <h5 class="fw-bold mb-4 text-start">Informasi Pesanan</h5>
                        <table class="table table-borderless text-start">
                            <tr>
                                <td class="fw-medium py-2">ID Order</td>
                                <td class="text-end py-2"><strong class="text-primary"><?= $order_id ?></strong></td>
                            </tr>
                            <tr>
                                <td class="fw-medium py-2">Tanggal</td>
                                <td class="text-end py-2"><?= $tanggal ?></td>
                            </tr>
                            <tr>
                                <td class="fw-medium py-2">Nama Customer</td>
                                <td class="text-end py-2"><?= esc($customer_name) ?></td>
                            </tr>
                            <tr>
                                <td class="fw-medium py-2">Total</td>
                                <td class="text-end py-2 fw-bold text-danger fs-4">
                                    Rp <?= number_format($total, 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-medium py-2">Status</td>
                                <td class="text-end py-2">
                                    <span class="badge bg-primary px-4 py-2 fs-6">LUNAS</span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Item yang Dipesan -->
                <div class="col-lg-7">
                    <h5 class="fw-bold mb-4 text-start">Item yang Dipesan</h5>
                    <div class="bg-light rounded-4 p-4">
                        <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between align-items-center py-4 border-bottom last:border-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-white p-3 rounded-3 shadow-sm">
                                    <?= ($item['type'] ?? '') === 'membership' ? 
                                        '<i class="bi bi-person-badge fs-2 text-primary"></i>' : 
                                        '<i class="bi bi-box-seam fs-2 text-muted"></i>' ?>
                                </div>
                                <div>
                                    <strong class="fs-5"><?= esc($item['item_name']) ?></strong><br>
                                    <small class="text-muted">
                                        <?= ($item['type'] ?? '') === 'membership' 
                                            ? '1 Paket Membership' 
                                            : ($item['quantity'] ?? $item['qty']) . ' pcs' ?>
                                    </small>
                                </div>
                            </div>
                            <div class="text-end">
                                <strong class="fs-5 text-danger">
                                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                </strong>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Tombol -->
            <div class="d-flex gap-3 justify-content-center mt-5">
                <button onclick="lihatSemuaPesanan()" 
                        class="btn btn-dark px-5 py-3 rounded-pill fw-semibold">
                    Lihat Semua Pesanan
                </button>
                
                <button onclick="lanjutBelanja()" 
                        class="btn px-5 py-3 rounded-pill fw-semibold"
                        style="background:#1E3A5F; color:white;">
                    Lanjut Belanja
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function lanjutBelanja() {
    window.location.href = '<?= base_url('kasir') ?>';
}

function lihatSemuaPesanan() {
    window.location.href = '<?= base_url('kasir/history') ?>';
}
</script>

<?= $this->endSection() ?>
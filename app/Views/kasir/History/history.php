<?= $this->extend('layouts/kasir_layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Transaction History</h2>
            <p class="text-muted mb-0">Riwayat transaksi yang kamu proses</p>
        </div>
        <small class="text-muted"><?= date('d F Y') ?> pukul <?= date('H:i') ?> WIB</small>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Transaction ID</th>
                            <th>Member</th>
                            <th>Waktu</th>
                            <th>Durasi</th>
                            <th>Berlaku Sampai</th>
                            <th>Item / Suplemen</th>
                            <th class="text-end">Total</th>
                            <th>Metode Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">Belum ada transaksi</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($transactions as $i => $t): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= esc($t['invoice_number'] ?? '#'.$t['id']) ?></strong></td>
                                <td><?= esc($t['member_name'] ?? 'Non Member') ?></td>
                                <td><?= date('d M Y H:i', strtotime($t['transaction_date'])) ?></td>
<!-- Durasi -->
<td class="fw-medium">
    <?php 
    if (!empty($t['duration_months']) && $t['duration_months'] > 0) {
        echo $t['duration_months'] . ' Bulan';
    } 
    elseif (!empty($t['duration_days']) && $t['duration_days'] > 0) {
        if ($t['duration_days'] % 7 === 0) {
            $minggu = $t['duration_days'] / 7;
            echo $minggu . ' Minggu';
        } else {
            echo $t['duration_days'] . ' Hari';
        }
    } else {
        echo '-';
    }
    ?>
</td>
                                
                                <!-- Berlaku Sampai -->
                                <td>
                                    <?php if (!empty($t['end_date'])): ?>
                                        <span class="text-danger fw-medium">
                                            <?= date('d M Y', strtotime($t['end_date'])) ?>
                                        </span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                
                                <!-- Item / Suplemen -->
                                <td>
                                    <?= esc($t['item_name'] ?? '-') ?>
                                    <?php if (isset($t['item_type']) && $t['item_type'] === 'membership'): ?>
                                        <span class="badge bg-primary ms-2">Membership</span>
                                    <?php endif; ?>
                                </td>
                                
                                <td class="text-end fw-bold text-danger">
                                    Rp <?= number_format($t['total'] ?? 0, 0, ',', '.') ?>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?= esc(ucfirst($t['payment_method'] ?? 'cash')) ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
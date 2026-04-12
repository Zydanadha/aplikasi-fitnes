<?= $this->extend('layouts/kasir_layout') ?>

<?= $this->section('content') ?>

<div class="row">

    <!-- KIRI: Daftar Produk -->
    <div class="col-lg-8">

        <div class="mb-4">
            <input type="text" id="searchInput" class="form-control bg-white border-0 shadow-sm py-3" 
                   placeholder="Cari suplemen, paket membership, atau nama member..." 
                   style="font-size: 1.05rem;">
        </div>

        <!-- Tab Kategori -->
        <div class="mb-4 d-flex gap-2 flex-wrap">
            <button class="btn active px-4 py-2 category-btn" data-category="all">Semua</button>
            <button class="btn btn-outline-secondary px-4 py-2 category-btn" data-category="harian">Membership Harian</button>
            <button class="btn btn-outline-secondary px-4 py-2 category-btn" data-category="mingguan">Membership Mingguan</button>
            <button class="btn btn-outline-secondary px-4 py-2 category-btn" data-category="bulanan">Membership Bulanan</button>
            <button class="btn btn-outline-secondary px-4 py-2 category-btn" data-category="suplemen">Suplemen Protein</button>
        </div>

        <!-- Grid Produk & Paket -->
        <div class="row g-3" id="productGrid">
            
            <!-- PAKET MEMBERSHIP -->
            <?php foreach ($packages as $pkg): ?>
            <div class="col-md-4 col-sm-6 product-item" 
                 data-category="<?= strtolower($pkg['category'] ?? 'harian') ?>">
                
                <div class="card h-100 shadow-sm border-0 product-card text-center" 
                     data-type="membership"
                     data-id="<?= $pkg['id'] ?>"
                     data-name="<?= esc($pkg['package_name']) ?>"
                     data-price="<?= $pkg['price'] ?>">
                    
                    <div style="height: 170px; background:#f8f9fa; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <?php if (!empty($pkg['photo'])): ?>
                            <img src="<?= base_url('uploads/packages/' . $pkg['photo']) ?>" 
                                 style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <i class="bi bi-person-badge fs-1 text-primary"></i>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-3">
                        <h6 class="fw-bold"><?= esc($pkg['package_name']) ?></h6>
                        <p class="text-danger fw-bold fs-4 mb-3">
                            Rp <?= number_format($pkg['price'], 0, ',', '.') ?>
                        </p>
                        <button class="btn w-100 py-2 add-to-cart-btn" 
                                style="background:#1E3A5F; color:white; border-radius:8px;">
                            + Tambah
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- PRODUK SUPLEMEN -->
            <?php foreach ($products as $prod): ?>
            <div class="col-md-4 col-sm-6 product-item" data-category="suplemen">
                <div class="card h-100 shadow-sm border-0 product-card text-center" 
                     data-type="suplemen"
                     data-id="<?= $prod['id'] ?>"
                     data-name="<?= esc($prod['product_name']) ?>"
                     data-price="<?= $prod['price'] ?>">
                    
                    <div style="height: 170px; background:#f8f9fa; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        <?php if (!empty($prod['photo'])): ?>
                            <img src="<?= base_url('uploads/suplemen/' . $prod['photo']) ?>" 
                                 style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <i class="bi bi-box-seam fs-1 text-muted"></i>
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-3">
                        <h6 class="fw-bold"><?= esc($prod['product_name']) ?></h6>
                        <p class="text-danger fw-bold fs-4 mb-3">
                            Rp <?= number_format($prod['price'], 0, ',', '.') ?>
                        </p>
                        <button class="btn w-100 py-2 add-to-cart-btn" 
                                style="background:#1E3A5F; color:white; border-radius:8px;">
                            + Tambah
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- KANAN: Keranjang -->
    <div class="col-lg-4">
        <div class="card shadow-sm sticky-top" style="top: 20px;">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-bold">Pesanan Saat Ini</h5>
            </div>
            
            <div class="card-body p-3" id="cartItems" style="min-height: 320px; max-height: 55vh; overflow-y: auto;">
                <!-- Diisi oleh JS -->
            </div>

<!-- Nama Customer / Member -->
<div class="mb-3">
    <label class="form-label fw-medium">Pilih Member</label>
    <select id="selectedMember" class="form-select form-select-lg">
        <option value="">-- Umum / Non Member --</option>
        <?php foreach ($members as $m): ?>
            <?php 
            $isActive = true;
            if (!empty($m['expiry_date'])) {
                $isActive = strtotime($m['expiry_date']) >= time();
            }
            ?>
            <?php if ($isActive): ?>   <!-- Hanya tampilkan member yang AKTIF -->
                <option value="<?= $m['id'] ?>">
                    <?= esc($m['nama']) ?> (<?= esc($m['member_code']) ?>)
                </option>
            <?php endif; ?>
        <?php endforeach; ?>
    </select>
</div>

            <!-- Total -->
            <div class="px-3 pb-3 border-top pt-3">
                <div class="d-flex justify-content-between fs-4 fw-bold">
                    <span>Total</span>
                    <span id="total" class="text-danger">Rp 0</span>
                </div>
            </div>

            <!-- Uang Bayar & Kembalian -->
            <div class="px-3 pb-3">
                <label class="form-label fw-medium">Uang Dibayar (Tunai)</label>
                <input type="number" id="paidAmount" class="form-control form-control-lg text-end" 
                       placeholder="0" onkeyup="hitungKembalian()">
                
                <div class="mt-3 bg-light p-3 rounded">
                    <div class="d-flex justify-content-between fs-5">
                        <span>Kembalian</span>
                        <strong id="changeAmount" class="text-success">Rp 0</strong>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 p-3">
                <button onclick="prosesBayar()" id="btnBayar" class="btn w-100 py-3 mb-2 fw-bold fs-5" 
                        style="background:#1E3A5F; color:white;" disabled>
                    <i class="bi bi-cash-stack"></i> Bayar Tunai & Cetak Struk
                </button>
                <button onclick="clearCart()" class="btn btn-outline-secondary w-100 py-3">
                    <i class="bi bi-trash"></i> Hapus Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<!-- ==================== JAVASCRIPT ==================== -->
<?= $this->section('scripts') ?>
<script>
let cart = [];

// === FILTER TAB ===
document.querySelectorAll('.category-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.category-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const category = this.getAttribute('data-category');
        filterProducts(category);
    });
});

function filterProducts(category) {
    document.querySelectorAll('.product-item').forEach(item => {
        item.style.display = (category === 'all' || item.getAttribute('data-category') === category) ? 'block' : 'none';
    });
}

// === TAMBAH KE KERANJANG ===
document.getElementById('productGrid').addEventListener('click', function(e) {
    if (!e.target.classList.contains('add-to-cart-btn')) return;

    const card = e.target.closest('.product-card');
    const item = {
        id: card.dataset.id,
        name: card.dataset.name,
        price: parseFloat(card.dataset.price),
        type: card.dataset.type
    };

    // === LOGIKA MEMBERSHIP ===
    if (item.type === 'membership') {
        // Cek apakah sudah ada membership di keranjang
        const existingMembership = cart.find(i => i.type === 'membership');
        
        if (existingMembership) {
            alert("❌ Hanya boleh membeli 1 paket membership dalam 1 transaksi!");
            return;
        }

        // Tambahkan membership (qty = 1)
        item.qty = 1;
        cart.push(item);
        renderCart();
        return;
    }

    // === LOGIKA SUPLEMEN (normal) ===
    const existing = cart.find(i => i.id === item.id && i.type === 'suplemen');
    if (existing) {
        existing.qty += 1;
    } else {
        item.qty = 1;
        cart.push(item);
    }
    renderCart();
});

function renderCart() {
    const container = document.getElementById('cartItems');
    let html = '';

    if (cart.length === 0) {
        container.innerHTML = `<p class="text-muted text-center py-5">Keranjang masih kosong</p>`;
        updateTotal();
        return;
    }

    cart.forEach((item, index) => {
        const subtotal = item.price * item.qty;

        html += `
            <div class="d-flex justify-content-between align-items-center p-3 mb-3 bg-light rounded border">
                <div class="flex-grow-1">
                    <strong>${item.name}</strong><br>
                    <small class="text-muted">Rp ${item.price.toLocaleString('id-ID')}</small>
                </div>`;

        if (item.type === 'membership') {
            // Tampilan khusus membership (tanpa + -)
            html += `
                <div class="text-end">
                    <span class="badge bg-primary fs-6">1 Paket</span>
                    <div class="fw-bold text-danger mt-1">Rp ${subtotal.toLocaleString('id-ID')}</div>
                    <button onclick="removeItem(${index})" class="btn btn-sm text-danger mt-2">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>`;
        } else {
            // Tampilan normal untuk suplemen
            html += `
                <div class="d-flex align-items-center gap-2">
                    <button onclick="changeQty(${index}, -1)" class="btn btn-sm btn-outline-secondary rounded-circle">–</button>
                    <span class="mx-2 fw-bold">${item.qty}</span>
                    <button onclick="changeQty(${index}, 1)" class="btn btn-sm btn-outline-secondary rounded-circle">+</button>
                </div>
                <div class="text-end ms-3">
                    <div class="fw-bold text-danger">Rp ${subtotal.toLocaleString('id-ID')}</div>
                    <button onclick="removeItem(${index})" class="btn btn-sm text-danger"><i class="bi bi-trash"></i></button>
                </div>`;
        }

        html += `</div>`;
    });

    container.innerHTML = html;
    updateTotal();
}

function changeQty(index, change) {
    const item = cart[index];
    if (item.type === 'membership') return; // Jaga-jaga

    item.qty += change;
    if (item.qty < 1) cart.splice(index, 1);
    renderCart();
}

function removeItem(index) {
    if (confirm('Hapus item ini dari keranjang?')) {
        cart.splice(index, 1);
        renderCart();
    }
}

function updateTotal() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    hitungKembalian();
}

// Fungsi lainnya tetap sama (hitungKembalian, prosesBayar, clearCart)
function hitungKembalian() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    const paid = parseInt(document.getElementById('paidAmount').value) || 0;
    const change = paid - total;

    if (change >= 0) {
        document.getElementById('changeAmount').innerHTML = `Rp ${change.toLocaleString('id-ID')}`;
        document.getElementById('btnBayar').disabled = false;
    } else {
        document.getElementById('changeAmount').innerHTML = `<span class="text-danger">Kurang Rp ${Math.abs(change).toLocaleString('id-ID')}</span>`;
        document.getElementById('btnBayar').disabled = true;
    }
}

// ==================== PROSES BAYAR ====================
function prosesBayar() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }

    const total = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
    const paid = parseFloat(document.getElementById('paidAmount').value) || 0;
    const memberId = document.getElementById('selectedMember').value;

    if (paid < total) {
        alert("Uang yang dibayarkan kurang!");
        return;
    }

    const data = {
        cart: cart,
        customer_id: memberId || null,
        paid_amount: paid,
        total_amount: total,
        payment_method: 'tunai'
    };

    // Disable tombol saat proses
    const btnBayar = document.getElementById('btnBayar');
    btnBayar.disabled = true;
    btnBayar.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';

    fetch('<?= base_url("kasir/proses_bayar") ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        if (result.status === 'success') {
            window.location.href = `<?= base_url("kasir/success") ?>?invoice=${result.invoice_number}`;
        } else {
            alert(result.message || 'Gagal memproses pembayaran');
            btnBayar.disabled = false;
            btnBayar.innerHTML = '<i class="bi bi-cash-stack"></i> Bayar Tunai & Cetak Struk';
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi kesalahan saat menghubungi server');
        btnBayar.disabled = false;
        btnBayar.innerHTML = '<i class="bi bi-cash-stack"></i> Bayar Tunai & Cetak Struk';
    });
}

// Inisialisasi
document.addEventListener('DOMContentLoaded', function() {
    renderCart();

    // Event untuk input uang bayar
    const paidInput = document.getElementById('paidAmount');
    if (paidInput) {
        paidInput.addEventListener('keyup', hitungKembalian);
    }
});
</script>
<?= $this->endSection() ?>
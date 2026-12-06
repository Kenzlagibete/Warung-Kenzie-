<?php $__env->startSection('title', 'Kasir'); ?>

<?php $__env->startSection('content'); ?>
<h4 class="page-title mb-3"><i class="bi bi-cart3 me-2"></i>Kasir</h4>

<?php if($errors->any()): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-3">
    
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Pilih Barang</h6>

                <div class="mb-3">
                    <select id="productSelect" class="form-select">
                        <option value="">-- Pilih barang --</option>
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($p->id); ?>"><?php echo e($p->kode); ?> - <?php echo e($p->nama); ?> (stok <?php echo e($p->stok); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Qty</label>
                    <input type="number" id="qtyInput" class="form-control" value="1" min="1">
                </div>

                <button type="button" id="addBtn" class="btn btn-primary w-100">Tambah ke Keranjang</button>
            </div>
        </div>
    </div>

    
    <div class="col-lg-7">
        <form action="<?php echo e(route('kasir.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-3">Keranjang</h6>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th>Qty</th>
                                    <th class="text-end">Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="cartBody"></tbody>
                        </table>
                    </div>

                    <div id="hiddenInputs"></div>

                    <div class="total-box d-flex justify-content-between align-items-center">
                        <span>Total</span>
                        <span id="totalText">Rp 0</span>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">Uang Bayar (Rp)</label>
                        <input type="number" name="bayar" id="bayarInput" class="form-control"
                               min="0" value="<?php echo e(old('bayar')); ?>">
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Kembalian</span>
                        <strong id="kembalianText">Rp 0</strong>
                    </div>

                    <button class="btn btn-success btn-lg w-100 mt-3" id="submitBtn" disabled>
                        <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const products = <?php echo json_encode($products, 15, 512) ?>;
    const oldItems = <?php echo json_encode(old('items', []), 512) ?>;
    let cart = [];

    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const productById = id => products.find(p => p.id == id);
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    // Pulihkan keranjang jika validasi server gagal
    Object.values(oldItems).forEach(i => {
        if (productById(i.product_id)) {
            cart.push({ id: parseInt(i.product_id), qty: parseInt(i.qty) });
        }
    });

    function getTotal() {
        return cart.reduce((sum, item) => sum + productById(item.id).harga * item.qty, 0);
    }

    function updateTotals() {
        const total   = getTotal();
        const bayar   = parseInt(document.getElementById('bayarInput').value) || 0;
        const kembali = bayar - total;

        document.getElementById('totalText').textContent = rupiah(total);
        document.getElementById('kembalianText').textContent = kembali >= 0 ? rupiah(kembali) : '-';
        document.getElementById('submitBtn').disabled = cart.length === 0 || bayar < total;
    }

    function render() {
        const body   = document.getElementById('cartBody');
        const hidden = document.getElementById('hiddenInputs');
        body.innerHTML = '';
        hidden.innerHTML = '';

        if (cart.length === 0) {
            body.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Keranjang kosong.</td></tr>';
        }

        cart.forEach((item, i) => {
            const p = productById(item.id);
            body.insertAdjacentHTML('beforeend', `
                <tr>
                    <td>${esc(p.nama)}</td>
                    <td class="text-end">${rupiah(p.harga)}</td>
                    <td width="100">
                        <input type="number" min="1" max="${p.stok}" value="${item.qty}"
                               class="form-control form-control-sm" onchange="updateQty(${i}, this.value)">
                    </td>
                    <td class="text-end">${rupiah(p.harga * item.qty)}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(${i})">&times;</button>
                    </td>
                </tr>`);

            hidden.insertAdjacentHTML('beforeend', `
                <input type="hidden" name="items[${i}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${i}][qty]" value="${item.qty}">`);
        });

        updateTotals();
    }

    function updateQty(i, value) {
        const p = productById(cart[i].id);
        let qty = parseInt(value);

        if (isNaN(qty) || qty < 1) qty = 1;
        if (qty > p.stok) {
            alert(`Stok ${p.nama} hanya ${p.stok}.`);
            qty = p.stok;
        }

        cart[i].qty = qty;
        render();
    }

    function removeItem(i) {
        cart.splice(i, 1);
        render();
    }

    document.getElementById('addBtn').addEventListener('click', () => {
        const select = document.getElementById('productSelect');
        const qtyEl  = document.getElementById('qtyInput');
        const id     = select.value;
        const qty    = parseInt(qtyEl.value) || 0;

        if (!id) return alert('Pilih barang dulu.');
        if (qty < 1) return alert('Qty minimal 1.');

        const p        = productById(id);
        const existing = cart.find(item => item.id == id);
        const newQty   = (existing ? existing.qty : 0) + qty;

        if (newQty > p.stok) {
            return alert(`Stok ${p.nama} hanya ${p.stok}.`);
        }

        if (existing) {
            existing.qty = newQty;
        } else {
            cart.push({ id: p.id, qty });
        }

        select.value = '';
        qtyEl.value = 1;
        render();
    });

    document.getElementById('bayarInput').addEventListener('input', updateTotals);

    render();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\kasir-sederhana\resources\views/kasir/index.blade.php ENDPATH**/ ?>
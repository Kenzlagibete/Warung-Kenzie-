<?php $__env->startSection('title', 'Laporan Harian'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="page-title mb-0"><i class="bi bi-bar-chart-line me-2"></i>Laporan Harian</h4>

    <form method="GET" class="d-flex gap-2">
        <input type="date" name="tanggal" value="<?php echo e($tanggal); ?>" max="<?php echo e(today()->toDateString()); ?>"
               class="form-control">
        <button class="btn btn-primary">Tampilkan</button>
        <a href="<?php echo e(route('laporan.index')); ?>" class="btn btn-outline-secondary">Hari Ini</a>
    </form>
</div>

<p class="text-muted">
    Tanggal: <strong><?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y')); ?></strong>
</p>



<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon"><i class="bi bi-cash-coin"></i></div>
            <div>
                <div class="small text-muted">Total Pendapatan</div>
                <div class="fs-4 fw-bold">Rp <?php echo e(number_format($totalPendapatan, 0, ',', '.')); ?></div>
            </div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon alt"><i class="bi bi-receipt"></i></div>
            <div>
                <div class="small text-muted">Jumlah Transaksi</div>
                <div class="fs-4 fw-bold"><?php echo e($jumlahTransaksi); ?></div>
            </div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon warm"><i class="bi bi-bag-check"></i></div>
            <div>
                <div class="small text-muted">Barang Terjual</div>
                <div class="fs-4 fw-bold"><?php echo e($jumlahItem); ?> item</div>
            </div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header fw-bold">Daftar Transaksi</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>No Transaksi</th>
                            <th>Jam</th>
                            <th class="text-end">Total</th>
                            <th width="80">Struk</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($trx->no_transaksi); ?></td>
                                <td><?php echo e($trx->created_at->format('H:i')); ?></td>
                                <td class="text-end">Rp <?php echo e(number_format($trx->total, 0, ',', '.')); ?></td>
                                <td>
                                    <a href="<?php echo e(route('kasir.struk', $trx)); ?>" target="_blank"
                                       class="btn btn-sm btn-outline-primary">Lihat</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada transaksi pada tanggal ini.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header fw-bold">Rekap Barang Terjual</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $barangTerjual; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($row->product->nama); ?></td>
                                <td class="text-end"><?php echo e($row->total_qty); ?></td>
                                <td class="text-end">Rp <?php echo e(number_format($row->total_subtotal, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Belum ada data.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\kasir-sederhana\resources\views/laporan/index.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk <?php echo e($transaction->no_transaksi); ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #000;
            background: #eee;
            margin: 0;
            padding: 16px;
        }
        .struk {
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
            padding: 8px 10px;
            background: #fff;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .line { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1px 0; }
        .row { display: flex; justify-content: space-between; }
        .actions { text-align: center; margin-top: 16px; }
        .actions a, .actions button {
            font-family: Arial, sans-serif;
            font-size: 14px;
            padding: 8px 16px;
            margin: 0 4px;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-print { background: #198754; color: #fff; }
        .btn-back  { background: #6c757d; color: #fff; }

        @page { size: 80mm auto; margin: 0; }
        @media print {
            body { background: #fff; padding: 0; }
            .struk { width: 100%; padding: 4mm; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="center">
            <strong style="font-size: 14px;"><?php echo e(config('app.name')); ?></strong><br>
            Terima kasih telah berbelanja
        </div>

        <div class="line"></div>

        <div>No : <?php echo e($transaction->no_transaksi); ?></div>
        <div>Tgl: <?php echo e($transaction->created_at->format('d/m/Y H:i')); ?></div>

        <div class="line"></div>

        <table>
            <?php $__currentLoopData = $transaction->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td colspan="2"><?php echo e($item->product->nama); ?></td>
                </tr>
                <tr>
                    <td><?php echo e($item->qty); ?> x <?php echo e(number_format($item->harga, 0, ',', '.')); ?></td>
                    <td class="right"><?php echo e(number_format($item->subtotal, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>

        <div class="line"></div>

        <div class="row"><strong>TOTAL</strong><strong><?php echo e(number_format($transaction->total, 0, ',', '.')); ?></strong></div>
        <div class="row"><span>Bayar</span><span><?php echo e(number_format($transaction->bayar, 0, ',', '.')); ?></span></div>
        <div class="row"><span>Kembali</span><span><?php echo e(number_format($transaction->kembalian, 0, ',', '.')); ?></span></div>

        <div class="line"></div>

        <div class="center">*** Terima Kasih ***</div>
    </div>

    <div class="actions">
        <button class="btn-print" onclick="window.print()">Cetak Struk</button>
        <a class="btn-back" href="<?php echo e(route('kasir.index')); ?>">Transaksi Baru</a>
    </div>
</body>
</html>
<?php /**PATH D:\laragon\www\kasir-sederhana\resources\views/kasir/struk.blade.php ENDPATH**/ ?>
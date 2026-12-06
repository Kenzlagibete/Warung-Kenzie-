<?php $__env->startSection('title', 'Tambah Barang'); ?>

<?php $__env->startSection('content'); ?>
<h4 class="mb-3">Tambah Barang</h4>
<div class="card"><div class="card-body">
    <form action="<?php echo e(route('products.store')); ?>" method="POST">
        <?php echo $__env->make('products._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\kasir-sederhana\resources\views/products/create.blade.php ENDPATH**/ ?>
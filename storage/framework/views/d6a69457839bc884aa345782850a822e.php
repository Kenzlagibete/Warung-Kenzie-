<?php $__env->startSection('title', 'Edit Barang'); ?>

<?php $__env->startSection('content'); ?>
<h4 class="mb-3">Edit Barang</h4>
<div class="card"><div class="card-body">
    <form action="<?php echo e(route('products.update', $product)); ?>" method="POST">
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('products._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
</div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\laragon\www\kasir-sederhana\resources\views/products/edit.blade.php ENDPATH**/ ?>
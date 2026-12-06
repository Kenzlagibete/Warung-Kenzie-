<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Kasir'); ?> · <?php echo e(config('app.name')); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0f766e;
            --brand-dark: #115e59;
            --brand-soft: #ccfbf1;
            --ink: #0f172a;
            --muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: #f1f5f9;
            color: var(--ink);
        }

        /* Navbar */
        .app-nav {
            background: linear-gradient(135deg, var(--brand) 0%, #0e7490 100%);
            box-shadow: 0 4px 20px rgba(15, 118, 110, .25);
        }
        .app-nav .navbar-brand { font-weight: 700; letter-spacing: -.01em; }
        .app-nav .nav-link {
            color: rgba(255, 255, 255, .8);
            font-weight: 600;
            border-radius: .65rem;
            padding: .5rem .95rem;
            margin-left: .25rem;
        }
        .app-nav .nav-link:hover { color: #fff; background: rgba(255, 255, 255, .1); }
        .app-nav .nav-link.active { color: #fff; background: rgba(255, 255, 255, .2); }

        /* Tombol */
        .btn { border-radius: .75rem; font-weight: 600; padding: .55rem 1.1rem; }
        .btn-sm { padding: .3rem .7rem; border-radius: .6rem; }
        .btn-primary, .btn-success {
            --bs-btn-bg: var(--brand);
            --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark);
            --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark);
            --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-disabled-bg: var(--brand);
            --bs-btn-disabled-border-color: var(--brand);
        }

        /* Kartu */
        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .06), 0 8px 24px rgba(15, 23, 42, .04);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #eef2f6;
            border-radius: 1rem 1rem 0 0 !important;
            padding: 1rem 1.25rem;
        }

        /* Form */
        .form-control, .form-select {
            border-radius: .75rem;
            padding: .6rem .9rem;
            border-color: #e2e8f0;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 .2rem rgba(15, 118, 110, .15);
        }
        .form-label { font-weight: 600; font-size: .875rem; }

        /* Tabel */
        .table { --bs-table-striped-bg: #f8fafc; margin-bottom: 0; }
        .table > :not(caption) > * > * { padding: .85rem 1rem; }
        .table thead th {
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--muted);
            background: #f8fafc;
            border-bottom: 0;
        }

        /* Komponen khusus */
        .page-title { font-weight: 700; letter-spacing: -.02em; }
        .total-box {
            background: var(--brand-soft);
            color: var(--brand-dark);
            border-radius: .9rem;
            padding: 1rem 1.25rem;
            font-size: 1.35rem;
            font-weight: 700;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: .9rem;
            display: grid; place-items: center;
            font-size: 1.4rem;
            background: var(--brand-soft);
            color: var(--brand-dark);
        }
        .stat-icon.alt { background: #e0f2fe; color: #0369a1; }
        .stat-icon.warm { background: #fef3c7; color: #b45309; }

        .alert { border: 0; border-radius: .9rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark app-nav mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-shop me-1"></i> <?php echo e(config('app.name')); ?>

            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <div class="navbar-nav ms-auto">
                    <a class="nav-link <?php echo e(request()->routeIs('kasir.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('kasir.index')); ?>"><i class="bi bi-cart3 me-1"></i> Kasir</a>
                    <a class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('products.index')); ?>"><i class="bi bi-box-seam me-1"></i> Barang</a>
                    <a class="nav-link <?php echo e(request()->routeIs('laporan.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('laporan.index')); ?>"><i class="bi bi-bar-chart-line me-1"></i> Laporan</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if(session('success')): ?>
            <div class="alert alert-success d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH D:\laragon\www\kasir-sederhana\resources\views/layouts/app.blade.php ENDPATH**/ ?>
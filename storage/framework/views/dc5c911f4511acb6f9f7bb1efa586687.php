<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Tableau de bord'); ?> · <?php echo e(config('app.name', 'Gestion Boutique')); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('favicon.svg')); ?>">
    <link rel="icon" type="image/x-icon" href="<?php echo e(asset('favicon.ico')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('apple-touch-icon.png')); ?>">
    <meta name="theme-color" content="#2855d9">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?php echo e(route('dashboard')); ?>"><img class="brand-logo" src="<?php echo e(asset('images/logo.svg')); ?>" alt="Logo Boutique"><span><strong>Boutique</strong><small>GESTION DE STOCK</small></span></a>
        <div class="nav-caption">MENU PRINCIPAL</div>
        <nav class="main-nav">
            <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>"><span class="nav-ico">⌂</span>Vue d’ensemble</a>
            <a class="nav-link <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>" href="<?php echo e(route('products.index')); ?>"><span class="nav-ico">▤</span>Produits</a>
            <a class="nav-link <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>" href="<?php echo e(route('categories.index')); ?>"><span class="nav-ico">▦</span>Catégories</a>
            <a class="nav-link <?php echo e(request()->routeIs('sales.*') ? 'active' : ''); ?>" href="<?php echo e(route('sales.index')); ?>"><span class="nav-ico">↗</span>Ventes</a>
            <a class="nav-link <?php echo e(request()->routeIs('stock-movements.*') ? 'active' : ''); ?>" href="<?php echo e(route('stock-movements.index')); ?>"><span class="nav-ico">⇄</span>Mouvements</a>
            <a class="nav-link <?php echo e(request()->routeIs('notifications.*') ? 'active' : ''); ?>" href="<?php echo e(route('notifications.index')); ?>"><span class="nav-ico">◉</span>Notifications <?php if(($lowStockCount ?? 0) > 0): ?><span class="nav-badge"><?php echo e($lowStockCount); ?></span><?php endif; ?></a>
        </nav>
        <div class="sidebar-bottom"><div class="store-card"><span class="store-dot"></span><div><strong>Votre boutique</strong><small>Gestion locale</small></div></div><p class="sidebar-foot">© <?php echo e(date('Y')); ?> · Gestion Boutique</p></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div class="crumb">Gestion <span>/</span> <?php echo $__env->yieldContent('crumb', 'Vue d’ensemble'); ?></div><div class="topbar-right"><span class="today"><?php echo e(now()->translatedFormat('l j F Y')); ?></span><a class="top-alert" href="<?php echo e(route('notifications.index')); ?>" aria-label="Notifications">◉ <?php if(($lowStockCount ?? 0) > 0): ?><span><?php echo e($lowStockCount); ?></span><?php endif; ?></a><div class="avatar">GB</div></div></header>
        <div class="page-wrap">
            <?php if(session('success')): ?><div class="flash flash-success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if(session('error')): ?><div class="flash flash-error"><?php echo e(session('error')); ?></div><?php endif; ?>
            <?php if(isset($errors) && $errors->any()): ?><div class="flash flash-error"><strong>Vérifiez les informations saisies.</strong><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>
</div>
</body>
</html>
<?php /**PATH C:\Users\LENOVO\Downloads\boutique-gestion-projet-web\boutique-gestion\resources\views/layouts/app.blade.php ENDPATH**/ ?>
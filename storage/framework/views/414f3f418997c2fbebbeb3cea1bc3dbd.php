<?php $__env->startSection('title', 'Vue d’ensemble'); ?>
<?php $__env->startSection('crumb', 'Vue d’ensemble'); ?>
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><div class="eyebrow">APERÇU DE L’ACTIVITÉ</div><h1>Bonjour, bienvenue dans votre boutique</h1><p>Voici le résumé de votre stock et de vos ventes.</p></div><a class="btn btn-primary" href="<?php echo e(route('sales.create')); ?>">＋ Nouvelle vente</a></div>
<div class="stats-grid">
    <div class="stat-card"><div class="stat-top">Produits au catalogue <span class="stat-icon">▤</span></div><div class="stat-value"><?php echo e(number_format($productCount, 0, ',', ' ')); ?></div><div class="stat-note">Références actives</div></div>
    <div class="stat-card"><div class="stat-top">Valeur du stock <span class="stat-icon green">◈</span></div><div class="stat-value"><?php echo e(number_format((float)$inventoryValue, 2, ',', ' ')); ?> €</div><div class="stat-note">Calculée au prix d’achat</div></div>
    <div class="stat-card"><div class="stat-top">Ventes du jour <span class="stat-icon gold">↗</span></div><div class="stat-value"><?php echo e(number_format((float)$todaySales, 2, ',', ' ')); ?> €</div><div class="stat-note"><?php echo e($todaySaleCount); ?> vente(s) enregistrée(s)</div></div>
    <div class="stat-card"><div class="stat-top">Stock bas <span class="stat-icon red">!</span></div><div class="stat-value" style="color:<?php echo e($lowStock->count() ? 'var(--red)' : 'var(--ink)'); ?>"><?php echo e(number_format($lowStockCount, 0, ',', ' ')); ?></div><div class="stat-note">Au seuil ou sous le seuil</div></div>
</div>
<div class="dashboard-grid">
    <section class="panel"><div class="panel-head"><div><h2>Produits à réapprovisionner</h2><p>Les produits sous le seuil apparaissent en rouge.</p></div><a class="text-link" href="<?php echo e(route('notifications.index')); ?>">Voir les alertes →</a></div>
        <div class="panel-body">
            <?php $__empty_1 = true; $__currentLoopData = $lowStock; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="alert-row"><span class="alert-mark">!</span><div><div class="alert-title"><?php echo e($product->name); ?></div><div class="alert-detail"><?php echo e($product->reference); ?> · <?php echo e($product->category->name); ?> · seuil <?php echo e($product->low_stock_threshold); ?></div></div><div class="alert-qty"><?php echo e($product->stock_quantity); ?> en stock</div></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state"><strong>Tout va bien</strong>Aucun produit n’a atteint son seuil d’alerte.</div>
            <?php endif; ?>
        </div>
    </section>
    <section class="panel"><div class="panel-head"><div><h2>Ventes récentes</h2><p>Dernières transactions enregistrées</p></div><a class="text-link" href="<?php echo e(route('sales.index')); ?>">Tout voir →</a></div>
        <div class="panel-body">
            <?php $__empty_1 = true; $__currentLoopData = $recentSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a class="sale-row" href="<?php echo e(route('sales.show', $sale)); ?>"><div><div class="sale-ref"><?php echo e($sale->reference); ?></div><div class="sale-date"><?php echo e($sale->created_at->format('d/m/Y à H:i')); ?></div></div><div class="sale-total"><?php echo e(number_format((float)$sale->total, 2, ',', ' ')); ?> €</div></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="empty-state"><strong>Pas encore de vente</strong>Vos ventes enregistrées apparaîtront ici.</div>
            <?php endif; ?>
        </div>
    </section>
</div>
<div class="panel" style="margin-top:16px"><div class="panel-head"><div><h2>Démarrage rapide</h2><p>Configurez le catalogue avant d’enregistrer votre première vente.</p></div></div><div class="panel-body" style="display:flex;gap:9px;flex-wrap:wrap"><a class="btn btn-secondary" href="<?php echo e(route('products.create')); ?>">＋ Ajouter un produit</a><a class="btn btn-secondary" href="<?php echo e(route('categories.index')); ?>">▦ Gérer les catégories</a><a class="btn btn-secondary" href="<?php echo e(route('products.index')); ?>">▤ Consulter le stock</a></div></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\boutique-gestion-projet-web\boutique-gestion\resources\views/dashboard.blade.php ENDPATH**/ ?>
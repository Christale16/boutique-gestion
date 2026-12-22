<?php $__env->startSection('title', 'Nouvelle vente'); ?>
<?php $__env->startSection('crumb'); ?><a href="<?php echo e(route('sales.index')); ?>">Ventes</a> <span>/</span> Nouvelle vente@endsection
<?php $__env->startSection('content'); ?>
<div class="page-heading"><div><div class="eyebrow">ENCAISSEMENT</div><h1>Enregistrer une vente</h1><p>Le stock est mis à jour automatiquement après validation.</p></div><a class="btn btn-secondary" href="<?php echo e(route('sales.index')); ?>">← Retour aux ventes</a></div>
<?php if($products->isEmpty()): ?><div class="flash flash-error">Aucun produit n’a de stock disponible. Ajoutez des produits avant de créer une vente.</div><a class="btn btn-primary" href="<?php echo e(route('products.create')); ?>">Ajouter un produit</a><?php else: ?>
<form class="form-card" method="POST" action="<?php echo e(route('sales.store')); ?>" id="sale-form"><?php echo csrf_field(); ?>
<div class="panel-head" style="padding:0 0 15px;border:0"><div><h2>Articles de la vente</h2><p>Choisissez un produit et une quantité pour chaque ligne.</p></div><button class="btn btn-secondary btn-sm" type="button" id="add-line">＋ Ajouter une ligne</button></div>
<div id="sale-items" class="sale-items"></div>
<template id="product-options"><?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($product->id); ?>" data-price="<?php echo e($product->sale_price); ?>" data-stock="<?php echo e($product->stock_quantity); ?>"><?php echo e($product->name); ?> · <?php echo e($product->reference); ?> (<?php echo e($product->stock_quantity); ?> en stock · <?php echo e(number_format((float)$product->sale_price, 2, ',', ' ')); ?> €)</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></template>
<div class="sale-summary">Total de la vente <strong id="sale-total">0,00 €</strong></div>
<div class="field" style="margin-top:18px"><label for="note">Note (facultatif)</label><input class="field-input" id="note" name="note" value="<?php echo e(old('note')); ?>" placeholder="Commentaire sur la vente"></div>
<div class="note-box" style="margin-top:15px">Les quantités sont contrôlées une nouvelle fois lors de l’enregistrement. Si le stock ne suffit plus, la vente entière est annulée et aucune quantité n’est modifiée.</div>
<div class="form-actions"><a class="btn btn-secondary" href="<?php echo e(route('sales.index')); ?>">Annuler</a><button class="btn btn-primary" type="submit">Enregistrer la vente</button></div>
</form>
<script>
(() => {
 const wrapper=document.getElementById('sale-items'), template=document.getElementById('product-options'); let next=0;
 const format=n=>new Intl.NumberFormat('fr-FR',{style:'currency',currency:'EUR'}).format(n);
 function recalc(){let total=0; wrapper.querySelectorAll('.sale-item').forEach(row=>{const select=row.querySelector('select'), qty=Number(row.querySelector('input').value||0), opt=select.selectedOptions[0]; total+=(Number(opt?.dataset.price||0)*qty);});document.getElementById('sale-total').textContent=format(total);}
 function addLine(){const i=next++, row=document.createElement('div');row.className='sale-item';row.innerHTML=`<div class="field"><label>Produit</label><select class="field-select" name="items[${i}][product_id]" required><option value="">Choisir un produit</option>${template.innerHTML}</select></div><div class="field"><label>Quantité</label><input class="field-input" type="number" name="items[${i}][quantity]" value="1" min="1" step="1" required></div><button class="btn btn-danger btn-sm remove-item" type="button">Retirer</button>`;row.addEventListener('input',recalc);row.addEventListener('change',recalc);row.querySelector('.remove-item').addEventListener('click',()=>{row.remove();recalc();});wrapper.appendChild(row);recalc();}
 document.getElementById('add-line').addEventListener('click',addLine); addLine();
})();
</script>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\LENOVO\Downloads\boutique-gestion-projet-web\boutique-gestion\resources\views/sales/create.blade.php ENDPATH**/ ?>